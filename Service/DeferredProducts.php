<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Service;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Linets\RetailRocket\Model\ChangeLogFactory;
use Linets\RetailRocket\Model\ChangeLog;
use Linets\RetailRocket\Model\ResourceModel\ChangeLog\CollectionFactory;
use Linets\RetailRocket\Model\ResourceModel\ChangeLog as ObjectResource;
use Linets\RetailRocket\Api\Data\ChangeLogInterface;
use Linets\RetailRocket\Api\Data\ChangeLogInterfaceFactory;
use Linets\RetailRocket\Api\ChangeLogRepositoryInterface;
use Linets\RetailRocket\Helper\CustomLogger;
use Linets\RetailRocket\Service\IntegrationWithProductAPI;
use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SortOrder;
use Magento\Framework\Api\SortOrderBuilder;
use Magento\Framework\Phrase;
use Magento\Store\Model\Store;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Api\SearchResultsInterfaceFactory;

class DeferredProducts
{
    private const MAX_PRODUCTS_PER_RUN = 100;

    private const PRODUCT_TABLE = 'catalog_product_entity';

    private const IMPORT_BATCH_SIZE = 1000;

    /**
     * @var ChangeLogInterfaceFactory
     */
    private ChangeLogInterfaceFactory $changeLogInterfaceFactory;

    /**
     * @var ChangeLogRepositoryInterface
     */
    private ChangeLogRepositoryInterface $changeLogRepository;

    /**
     * @var FilterBuilder
     */
    private FilterBuilder $filterBuilder;

    /**
     * @var SearchCriteriaBuilder
     */
    private SearchCriteriaBuilder $searchCriteriaBuilder;

    /**
     * @var SortOrderBuilder
     */
    private SortOrderBuilder $sortOrderBuilder;

    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @var ObjectResource
     */
    private ObjectResource $changeLogResource;

    /**
     * @var int
     */
    private int $maxProductsPerRun;

    /**
     * @var CustomLogger
     */
    private CustomLogger $logger;

    /**
     * @var IntegrationWithProductAPI
     */
    private IntegrationWithProductAPI $integrationWithProductAPI;

    /**
     * @var ResourceConnection
     */
    private ResourceConnection $resourceConnection;

    /**
     * @var int
     */
    private int $importBatchSize;

    /**
     * @var SearchResultsInterfaceFactory
     */
    private SearchResultsInterfaceFactory $searchResultsFactory;

    /**
     * DeferredProducts constructor.
     * @param ChangeLogInterfaceFactory $changeLogInterfaceFactory
     * @param ChangeLogRepositoryInterface $changeLogRepository
     * @param FilterBuilder $filterBuilder
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param SortOrderBuilder $sortOrderBuilder
     * @param CollectionFactory $collectionFactory
     * @param ObjectResource $changeLogResource
     * @param CustomLogger $logger
     * @param IntegrationWithProductAPI $integrationWithProductAPI
     * @param ResourceConnection $resourceConnection
     * @param SearchResultsInterfaceFactory $searchResultsFactory
     * @param int|null $importBatchSize
     * @param int $maxProductsPerRun
     */
    public function __construct(
        ChangeLogInterfaceFactory $changeLogInterfaceFactory,
        ChangeLogRepositoryInterface $changeLogRepository,
        FilterBuilder $filterBuilder,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        SortOrderBuilder $sortOrderBuilder,
        CollectionFactory $collectionFactory,
        ObjectResource $changeLogResource,
        CustomLogger $logger,
        IntegrationWithProductAPI $integrationWithProductAPI,
        ResourceConnection $resourceConnection,
        SearchResultsInterfaceFactory $searchResultsFactory,
        ?int $importBatchSize = null,
        ?int $maxProductsPerRun = null
    ) {
        $this->changeLogInterfaceFactory = $changeLogInterfaceFactory;
        $this->changeLogRepository = $changeLogRepository;
        $this->filterBuilder = $filterBuilder;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->sortOrderBuilder = $sortOrderBuilder;
        $this->collectionFactory = $collectionFactory;
        $this->changeLogResource = $changeLogResource;
        $this->maxProductsPerRun = $maxProductsPerRun ?? self::MAX_PRODUCTS_PER_RUN;
        $this->logger = $logger;
        $this->integrationWithProductAPI = $integrationWithProductAPI;
        $this->importBatchSize = $importBatchSize ?? self::IMPORT_BATCH_SIZE;
        $this->resourceConnection = $resourceConnection;
        $this->searchResultsFactory = $searchResultsFactory;
    }

    /**
     * Method getChangeLogByProductID
     *
     * @param ProductInterface $product
     * @return ChangeLogInterface
     */
    public function getChangeLogByProductID(ProductInterface $product): ChangeLogInterface
    {
        try {
            if ($product->getId()) {
                $filterProduct = $this->filterBuilder->setField(ChangeLogInterface::ENTITY_ID)
                    ->setConditionType('in')
                    ->setValue((int)$product->getId() ?? "")
                    ->create();
                $filterProductSku = $this->filterBuilder->setField(ChangeLogInterface::SKU)
                    ->setConditionType('in')
                    ->setValue($product->getSku() ?? "")
                    ->create();
                $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterProduct, $filterProductSku])
                    ->create();
                $arrayChangeLog = $this->changeLogRepository->getList($searchCriteria)->getItems();
                $objectChangeLog = count($arrayChangeLog) ? reset($arrayChangeLog) :
                $this->changeLogInterfaceFactory->create();
            } else {
                $objectChangeLog = $this->changeLogInterfaceFactory->create();
            }
        } catch (Exception $e) {
            $this->logger->log(
                $e->getMessage(),
                CustomLogger::ERROR
            );
            $objectChangeLog = $this->changeLogInterfaceFactory->create();
        }

        return $objectChangeLog;
    }

    /**
     * Method get Change Log List By Sku List
     *
     * @param array $skus
     * @param int $pageNumber
     * @param int $pageSize
     * @return SearchResultsInterface
     */
    public function getChangeLogBySku(
        array $skus = [],
        int $pageNumber = 1,
        int $pageSize = 100
    ): SearchResultsInterface {
        try {
            $sortOrder = $this->sortOrderBuilder->setField(ChangeLogInterface::PRODUCT_CHANGE_ID)
                ->setDirection(SortOrder::SORT_ASC)
                ->create();
            $filterSku = $this->filterBuilder->setField(ChangeLogInterface::SKU)
                ->setConditionType('in')
                ->setValue(implode(',', $skus))
                ->create();
            $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterSku])
                ->setPageSize($pageSize)
                ->setCurrentPage($pageNumber)
                ->setSortOrders(
                    [$sortOrder]
                )->create();
            $arrayChangeLog = $this->changeLogRepository->getList($searchCriteria);
            return $arrayChangeLog;
        } catch (Exception $e) {
            $this->logger->log(
                $e->getMessage(),
                CustomLogger::ERROR
            );
            return $this->searchResultsFactory->create();
        }
    }

    /**
     * Method save Source Items To ChangeLog
     *
     * @param array $sourceItems
     * @param int $total
     */
    public function saveSourceItemsToChangeLog(array $sourceItems, int $total): void
    {
        try {
            $sourceItemsArray = $this->setSkuListBySourceItem($sourceItems);
            $changeLogList = $this->getChangeLogBySku($sourceItemsArray["sku_list"], 1, 3);
            $totalCount = $changeLogList->getTotalCount() ?? 0;
            if ($totalCount > 0) {
                $totalPages = $totalCount > 0 ? ceil($totalCount / $this->importBatchSize) : 1;
                $totalPages = (int)$totalPages;
                for ($currentPage = 1; $currentPage <= $totalPages; $currentPage++) {
                    $changeLogList = $this->getChangeLogBySku(
                        $sourceItemsArray["sku_list"],
                        $currentPage,
                        $this->importBatchSize
                    );
                    /** @var ChangeLogInterface $updateChangeLog */
                    foreach ($changeLogList->getItems() ?? [] as $updateChangeLog) {
                        $sku = $updateChangeLog->getSku() ?? '';
                        $itemsArray = $sourceItemsArray["params_by_sku"][$sku] ?? '';
                        $this->saveChangeLog($updateChangeLog, $sku, $itemsArray);
                    }
                }
            } else {
                $totalCount = $total > 0 ? ceil($total / $this->importBatchSize) : 1;
                $totalPages = (int)$totalCount;
                for ($currentPage = 1; $currentPage <= $totalPages; $currentPage++) {
                    foreach ($sourceItemsArray["sku_list"] ?? [] as $skuReady) {
                        /** @var ChangeLogInterface $newChangeLog */
                        $newChangeLog = $this->changeLogInterfaceFactory->create();
                        $itemsArray = $sourceItemsArray["params_by_sku"][$skuReady] ?? '';
                        $this->saveChangeLog($newChangeLog, $skuReady, $itemsArray);
                    }
                }
            }
        } catch (Exception $e) {
            $this->logger->log(
                "Error in save product to change log: ".$e->getMessage(),
                CustomLogger::ERROR
            );
        }
    }

    /**
     * Method save Change Log
     *
     * @param ChangeLogInterface $changeLogObject
     * @param string $sku
     * @param array $extraData
     * @param int $changeLogStatus
     */
    private function saveChangeLog(
        ChangeLogInterface $changeLogObject,
        string $sku,
        array $extraData,
        int $changeLogStatus = ChangeLogInterface::READY_FOR_BULK_PENDING
    ): void {
        $changeLogObject->setSku($sku ?? 0);
        $changeLogObject->setProductStatus($extraData["status"] ?? 0);
        $changeLogObject->setQty((int)$extraData["qty"] ?? 0);
        $changeLogObject->setReadyForBulk($changeLogStatus);
        $this->changeLogRepository->save($changeLogObject);
    }

    /**
     * Method set Sku List By Source Item
     *
     * @param array $sourceItemList
     * @return array
     */
    private function setSkuListBySourceItem(array $sourceItemList): array
    {
        $skuList = [];
        $paramsBySku = [];
        /** @var \Magento\Inventory\Model\SourceItem $item */
        foreach ($sourceItemList ?? [] as $item) {
            $sku = $item->getSku() ?? '';
            $qty = $item->getQuantity() ?? '';
            $status = $item->getStatus() ?? '';
            if (!empty($sku)) {
                $skuList[] = $sku;
                $paramsBySku[$sku] = [
                    "qty" => $qty,
                    "status" => $status
                ];
            }

        }

        return [
            "sku_list" => $skuList,
            "params_by_sku" => $paramsBySku,
        ];
    }

    /**
     * Method insert product data to change log
     *
     * @param ProductInterface $product
     * @param int $changeLogStatus
     * @return ChangeLogInterface
     */
    public function saveCustomChangeLog(
        ProductInterface $product,
        int $changeLogStatus = ChangeLogInterface::READY_FOR_BULK_PENDING
    ): ChangeLogInterface {
        try {
            /** @var ChangeLogInterface $newChangeLog */
            $newChangeLog = $this->getChangeLogByProductID($product);
            $newChangeLog->setProductEntityId((int)$product->getId() ?? '');
            $newChangeLog->setSku($product->getSku() ?? '');
            $newChangeLog->setProductStatus((int)$product->getStatus() ?? '');
            $newChangeLog->setTypeId($product->getTypeId());
            $newChangeLog->setReadyForBulk($changeLogStatus);
            $extensionAttributes = $product->getExtensionAttributes();
            $stockItem = !empty($extensionAttributes) && $extensionAttributes->getStockItem() ?
                $extensionAttributes->getStockItem() : "";
            $qty = !empty($stockItem) && $stockItem->getQty() ? $stockItem->getQty() : 0;
            $newChangeLog->setQty((int)$qty);
            $this->changeLogRepository->save($newChangeLog);
            $this->logger->log(
                "saved changelog: ".json_encode($newChangeLog->getData()),
                CustomLogger::INFO
            );
        } catch (Exception $e) {
            $this->logger->log(
                "Error in save product to change log: ".$e->getMessage(),
                CustomLogger::ERROR
            );
            $newChangeLog = $this->changeLogInterfaceFactory->create();
        }

        return $newChangeLog;
    }

    /**
     * Method get product list by bulk status in pending (2)
     *
     * @param int $storeId
     * @return array
     */
    public function getProductList(int $storeId = Store::DEFAULT_STORE_ID): array
    {
        $sortOrder = $this->sortOrderBuilder->setField(ChangeLogInterface::PRODUCT_CHANGE_ID)
            ->setDirection(SortOrder::SORT_ASC)
            ->create();
        $filterCustomStatus = $this->filterBuilder->setField(ChangeLogInterface::READY_FOR_BULK)
            ->setConditionType('in')
            ->setValue(ChangeLogInterface::READY_FOR_BULK_PENDING)
            ->create();
        $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterCustomStatus])
            ->setPageSize($this->maxProductsPerRun)
            ->setSortOrders(
                [$sortOrder]
            )->create();
        $changeLogListResult = $this->changeLogRepository->getList($searchCriteria)->getItems();
        $productList = [];
        /** @var ChangeLogInterface $changeLog */
        foreach ($changeLogListResult ?? [] as $changeLog) {
            $productId = (int)$changeLog->getProductEntityId() ?? "";
            $productSku = $changeLog->getSku() ?? "";
            $productIdToList = !empty($productId) ? $productId : $this->getProductIDBySKU($productSku);
            if (!empty($productIdToList)) {
                $productList[] = $productIdToList;
            }
        }

        return $productList;
    }

    /**
     * Method get Product ID By SKU
     *
     * @param string $sku
     * @return int
     */
    private function getProductIDBySKU(string $sku): int
    {
        $connection = $this->resourceConnection->getConnection();
        $select = $connection->select()
            ->from(
                $this->resourceConnection->getTableName(static::PRODUCT_TABLE),
                ['entity_id']
            )->where('sku IN (?)', $sku);
        $productValues = $connection->fetchRow($select);

        return (int)$productValues["entity_id"] ?? 0;
    }
}
