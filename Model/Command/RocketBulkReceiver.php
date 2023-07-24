<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Command;

use Linets\RetailRocket\Model\Builder\Request\ProductRequestBuilder;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Store\Model\Store;
use Linets\RetailRocket\Api\Enum\ProductTypeInterface;
use Magento\Catalog\Model\Product\TypeFactory;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Linets\RetailRocket\Helper\CustomLogger;
use Linets\RetailRocket\Service\IntegrationWithProductAPI;
use Linets\RetailRocket\Api\Enum\SimpleJsonBodyInterface;
use Linets\RetailRocket\Api\Enum\ConfigurableJsonBodyInterface;
use Linets\RetailRocket\Service\DeferredProducts;
use Linets\RetailRocket\Api\Data\ChangeLogInterface;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable;
use Magento\Catalog\Api\Data\ProductSearchResultsInterface;

class RocketBulkReceiver
{

    private const BATCH_SIZE = 100;

    private const DATE_TIME_MYSQL = "Y-m-d H:i:s";

    /**
     * @var array
     */
    private array $requestBody = [];
    /**
     * @var array
     */
    private array $responseBody = [];
    /**
     * @var ProductRequestBuilder
     */
    private ProductRequestBuilder $productRequestBuilder;
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;
    /**
     * Batch size for product collection
     *
     * @var int
     */
    private int $batchSize;
    /**
     * @var bool
     */
    private bool $isChangeLog = false;
    /**
     * @var int
     */
    private int $storeId = Store::DEFAULT_STORE_ID;
    /**
     * @var TypeFactory
     */
    private TypeFactory $productTypeFactory;
    /**
     * @var DateTime
     */
    private DateTime $dateTime;
    /**
     * @var CustomLogger
     */
    private CustomLogger $logger;
    /**
     * @var IntegrationWithProductAPI
     */
    private IntegrationWithProductAPI $integrationAPI;
    /**
     * @var Configurable
     */
    private Configurable $productTypeConfigurable;
    /**
     * @var DeferredProducts
     */
    private DeferredProducts $deferredProducts;

    /**
     * RocketBulkReceiver constructor.
     * @param IntegrationWithProductAPI $integrationAPI
     * @param Configurable $productTypeConfigurable
     * @param TypeFactory $productTypeFactory
     * @param DateTime $dateTime
     * @param CustomLogger $logger
     * @param ProductRequestBuilder $productRequestBuilder
     * @param CollectionFactory $collectionFactory
     * @param DeferredProducts $deferredProducts
     * @param int $batchSize
     */
    public function __construct(
        IntegrationWithProductAPI $integrationAPI,
        Configurable $productTypeConfigurable,
        TypeFactory $productTypeFactory,
        DateTime $dateTime,
        CustomLogger $logger,
        ProductRequestBuilder $productRequestBuilder,
        CollectionFactory $collectionFactory,
        DeferredProducts $deferredProducts,
        ?int $batchSize = null
    ) {
        $this->productTypeFactory = $productTypeFactory;
        $this->dateTime = $dateTime;
        $this->logger = $logger;
        $this->productRequestBuilder = $productRequestBuilder;
        $this->collectionFactory = $collectionFactory;
        $this->batchSize = $batchSize ?? self::BATCH_SIZE;
        $this->integrationAPI = $integrationAPI;
        $this->productTypeConfigurable = $productTypeConfigurable;
        $this->deferredProducts = $deferredProducts;
    }

    /**
     * Method setRequest
     *
     * @param array $params
     * @param int $requestId
     * @param int $storeId
     */
    public function setRequest(array $params = [], int $requestId = 0, $storeId = Store::DEFAULT_STORE_ID): void
    {
        $this->requestBody["batch_size"] = isset($params["batch_size"]) && $params["batch_size"] > 0 ?
            $params["batch_size"] : self::BATCH_SIZE;
        $this->requestBody["store_id"] = $storeId;
        $this->requestBody["request_id"] = $requestId;
        $this->requestBody["is_deferred"] = $params["deferred"] ?? false;
        $this->requestBody["product_list"] = isset($params["products"]) && !empty($params["products"]) ?
            $params["products"] : [];
        if ($this->requestBody["is_deferred"]) {
            $this->setIsChangeLog(true);
        }
    }

    /**
     * Method getResponse
     *
     * @return array
     * @throws \Exception
     */
    public function getResponse(): array
    {
        if (empty($this->requestBody)) {
            return [];
        }

        return $this->collectByProductType();
    }

    /**
     * Method collectData
     *
     * @param string $productType
     * @param int $timeStamp
     * @return void
     */
    public function collectData(string $productType, int $timeStamp = 0): void
    {
        $jsonKey = "product_detail";
        if ($this->isChangeLog()) {
            $productList = $this->requestBody["product_list"] ?? [];
            $productCollection = $this->integrationAPI->getProductCollectionByList(
                $productType,
                $productList
            );
            $this->collectByProductCollection(
                $productCollection,
                $productType,
                $jsonKey,
                $timeStamp
            );
        } else {
            $totalPages = $this->getTotalPages($productType);
            for ($currentPage = 1; $currentPage <= $totalPages; $currentPage++) {
                /** @var \Magento\Catalog\Api\Data\ProductSearchResultsInterface $productCollection */
                $productCollection = $this->integrationAPI->getProductCollectionByType(
                    $productType,
                    $this->batchSize,
                    $currentPage
                );
                $this->collectByProductCollection(
                    $productCollection,
                    $productType,
                    $jsonKey,
                    $timeStamp
                );
            }
        }

        $this->responseBody = ["completed"];
    }

    /**
     * Method collectByProductCollection
     *
     * @param ProductSearchResultsInterface $productCollection
     * @param string $productType
     * @param string $jsonKey
     * @param int $timeStamp
     */
    private function collectByProductCollection(
        ProductSearchResultsInterface $productCollection,
        string $productType,
        string $jsonKey,
        int $timeStamp = 0
    ): void {
        /** @var \Magento\Catalog\Model\Product $product */
        foreach ($productCollection->getItems() ?? [] as $product) {
            try {
                switch ($productType) {
                    case ProductTypeInterface::CONFIGURABLE === $productType:
                        $jsonKey = ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL;
                        break;
                    case ProductTypeInterface::SIMPLE === $productType:
                        $jsonKey = SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL;
                        $productId = (int)$product->getEntityId();
                        $parentProductId = $this->productTypeConfigurable->getParentIdsByChild($productId);
                        break;
                    case ProductTypeInterface::GROUPED === $productType:
                        break;
                    case ProductTypeInterface::BUNDLE === $productType:
                        break;
                    case ProductTypeInterface::DOWNLOADABLE === $productType:
                        break;
                    case ProductTypeInterface::GIFTCARD === $productType:
                        break;
                    case ProductTypeInterface::VIRTUAL === $productType:
                        break;
                }
                //skip simple products from configurable
                if (isset($parentProductId) && isset($parentProductId[0])) {
                    continue;
                }
                $customStoreId = $this->requestBody["store_id"] ?? Store::DEFAULT_STORE_ID;
                $rocketData = $this->productRequestBuilder->setRequestId($timeStamp)
                    ->setProduct($product)
                    ->setStoreId((int)$customStoreId)
                    ->build();
                $this->integrationAPI->setProductId((int)$product->getEntityId());
                $params = $rocketData[$jsonKey] ?? [];
                $response = $this->integrationAPI->execute($params, $productType);
                if ($this->isChangeLog) {
                    $this->deferredProducts->saveCustomChangeLog(
                        $product,
                        ChangeLogInterface::READY_FOR_BULK_DONE
                    );
                }
                //$this->responseBody[$productType][(int)$product->getEntityId()] = $response;
            } catch (\Exception $e) {
                $this->logger->log(
                    $timeStamp ?? ""." Error processing information: ".$e->getMessage(),
                    CustomLogger::ERROR
                );
                $this->logger->log(
                    $timeStamp ?? ""." Product ID: ".$product->getEntityId() ?? "can't retrieve ID",
                    CustomLogger::ERROR
                );
                continue;
            }
        }
    }

    /**
     * Method to get total pages of product collection by product type
     *
     * @param string $productType
     * @return int
     */
    private function getTotalPages(string $productType): int
    {
        $initialPage = 1;
        /** @var \Magento\Catalog\Api\Data\ProductSearchResultsInterface $productCollection */
        $productCollection = $this->integrationAPI->getProductCollectionByType(
            $productType,
            5,
            $initialPage
        );
        $totalCount = $productCollection->getTotalCount() ?? 0;
        $totalPages = $totalCount > 0 ? ceil($totalCount / $this->batchSize) : 1;

        return (int)$totalPages;
    }

    /**
     * Method collectByProductType
     *
     * @return array
     * @throws \Exception
     */
    private function collectByProductType(): array
    {
        $timeStamp = $this->getCurrentTimeStamp();
        $requestId = random_int(1, 100000000);
        $productTypes = $this->getProductTypes();
        foreach ($productTypes ?? [] as $productType => $label) {
            switch ($productType) {
                case ProductTypeInterface::CONFIGURABLE === $productType:
                    $this->collectData($productType, $timeStamp ?? $requestId);
                    break;
                case ProductTypeInterface::SIMPLE === $productType:
                    $this->collectData($productType, $timeStamp ?? $requestId);
                    break;
                case ProductTypeInterface::GROUPED === $productType:
                    break;
                case ProductTypeInterface::BUNDLE === $productType:
                    break;
                case ProductTypeInterface::DOWNLOADABLE === $productType:
                    break;
                case ProductTypeInterface::GIFTCARD === $productType:
                    break;
                case ProductTypeInterface::VIRTUAL === $productType:
                    break;
            }
        }

        return $this->responseBody;
    }

    /**
     * Method getCollection
     *
     * @param string $productType
     * @param int $storeId
     * @return ProductCollection
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function getCollection(
        string $productType = ProductTypeInterface::SIMPLE,
        $storeId = Store::DEFAULT_STORE_ID
    ): ProductCollection {
        /** @var \Magento\Catalog\Model\ResourceModel\Product\Collection $collection */
        $collection = $this->collectionFactory->create();
        $collection->joinAttribute('status', 'catalog_product/status', 'entity_id', null, 'inner', $storeId);
        $collection->addAttributeToFilter('type_id', ['eq' => $productType]);
        $collection->setPageSize($this->batchSize);
        return $collection;
    }

    /**
     * Method getRequestBody
     *
     * @return array
     */
    public function getRequestBody(): array
    {
        return $this->requestBody;
    }

    /**
     * Method setRequestBody
     *
     * @param array $requestBody
     * @return RocketBulkReceiver
     */
    public function setRequestBody(array $requestBody): self
    {
        $this->requestBody = $requestBody;
        return $this;
    }

    /**
     * Method getResponseBody
     *
     * @return array
     */
    public function getResponseBody(): array
    {
        return $this->responseBody;
    }

    /**
     * Method setResponseBody
     *
     * @param array $responseBody
     * @return RocketBulkReceiver
     */
    public function setResponseBody(array $responseBody): self
    {
        $this->responseBody = $responseBody;
        return $this;
    }

    /**
     * Method get store id
     *
     * @return int
     */
    public function getStoreId(): int
    {
        return $this->storeId;
    }

    /**
     * Method set store id
     *
     * @param int $storeId
     * @return RocketBulkReceiver
     */
    public function setStoreId(int $storeId): self
    {
        $this->storeId = $storeId;
        return $this;
    }

    /**
     * Get all product types from Magento
     *
     * @return array
     */
    public function getProductTypes(): array
    {
        /** @var \Magento\Catalog\Model\Product\Type $productTypeCollection */
        $productTypeCollection = $this->productTypeFactory->create();
        $productTypeOptions = $productTypeCollection->getOptionArray();

        return $productTypeOptions ?? [];
    }

    /**
     * Method to get the current time stamp
     *
     * @return false|int
     */
    public function getCurrentTimeStamp()
    {
        $timeStamp = $this->dateTime->gmtDate(self::DATE_TIME_MYSQL);
        return strtotime($timeStamp);
    }

    /**
     * Method isChangeLog
     *
     * @return bool
     */
    public function isChangeLog(): bool
    {
        return $this->isChangeLog;
    }

    /**
     * Method setIsChangeLog
     *
     * @param bool $isChangeLog
     * @return RocketBulkReceiver
     */
    public function setIsChangeLog(bool $isChangeLog): self
    {
        $this->isChangeLog = $isChangeLog;
        return $this;
    }
}
