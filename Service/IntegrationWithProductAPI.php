<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Service;

use GuzzleHttp\Client;
use GuzzleHttp\ClientFactory;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ResponseFactory;
use Magento\Framework\Webapi\Rest\Request;
use Linets\RetailRocket\Api\Enum\ProductTypeInterface;
use Linets\RetailRocket\Api\ConfigInterface;
use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SortOrder;
use Magento\Framework\Api\SortOrderBuilder;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Store\Model\Store;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Serialize\Serializer\Json as JsonSerializer;
use Linets\RetailRocket\Helper\CustomLogger;
use Magento\Catalog\Api\Data\ProductSearchResultsInterface;

class IntegrationWithProductAPI
{

    /**
     * API request URI
     */
    private const API_REQUEST_URI = 'https://cdn.retailrocket.net/';
    /**
     * API request endpoint
     */
    private const API_REQUEST_ENDPOINT = 'api/1.0/partner/';
    /**
     * API request endpoint simple products
     */
    private const API_REQUEST_ENDPOINT_SIMPLE = '/products/';
    /**
     * API request endpoint configurable products
     */
    private const API_REQUEST_ENDPOINT_GROUP = '/productsgroup/';

    /**
     * @var ClientFactory
     */
    private ClientFactory $clientFactory;
    /**
     * @var ResponseFactory
     */
    private ResponseFactory $responseFactory;
    /**
     * @var ConfigInterface
     */
    private ConfigInterface $config;
    /**
     * @var int
     */
    private int $productId = 0;
    /**
     * @var FilterBuilder
     */
    private FilterBuilder $filterBuilder;
    /**
     * @var SearchCriteriaBuilder
     */
    private SearchCriteriaBuilder $searchCriteriaBuilder;
    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;
    /**
     * @var SortOrderBuilder
     */
    private SortOrderBuilder $sortOrderBuilder;
    /**
     * @var JsonSerializer
     */
    private JsonSerializer $serializer;
    /**
     * @var CustomLogger
     */
    private CustomLogger $logger;

    /**
     * IntegrationWithProductAPI constructor.
     * @param CustomLogger $logger
     * @param ClientFactory $clientFactory
     * @param ResponseFactory $responseFactory
     * @param ConfigInterface $config
     * @param FilterBuilder $filterBuilder
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param ProductRepositoryInterface $productRepository
     * @param SortOrderBuilder $sortOrderBuilder
     * @param JsonSerializer $serializer
     */
    public function __construct(
        CustomLogger $logger,
        ClientFactory $clientFactory,
        ResponseFactory $responseFactory,
        ConfigInterface $config,
        FilterBuilder $filterBuilder,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        ProductRepositoryInterface $productRepository,
        SortOrderBuilder $sortOrderBuilder,
        JsonSerializer $serializer = null
    ) {
        $this->clientFactory = $clientFactory;
        $this->responseFactory = $responseFactory;
        $this->config = $config;
        $this->filterBuilder = $filterBuilder;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->productRepository = $productRepository;
        $this->sortOrderBuilder = $sortOrderBuilder;
        $this->serializer = $serializer ?: ObjectManager::getInstance()
            ->get(JsonSerializer::class);
        $this->logger = $logger;
    }

    /**
     * Method execute
     *
     * @param array $params
     * @param string $productType
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(array $params = [], string $productType = ProductTypeInterface::SIMPLE): array
    {
        if (!empty($this->productId)) {
            $endPoint = $this->getRequestEndpointByType($productType);
            $response = $this->doRequest($endPoint, $params, Request::METHOD_POST);
            $status = $response->getStatusCode();
            $responseBody = $response->getBody();
            $responseContent = $responseBody->getContents();
            return [
                "status" => $status ?? "",
                "response_body" => $responseBody ?? "",
                "response_content" => $responseContent ?? "",
            ];
        } else {
            $this->logger->log(
                "Product ID is not set",
                CustomLogger::INFO
            );
            return [
                "status" => 500,
                "response_body" => "",
                "response_content" => "",
            ];
        }
    }

    /**
     * Method getRequestEndpointByType
     *
     * @param string $productType
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    private function getRequestEndpointByType(string $productType = ProductTypeInterface::SIMPLE): string
    {
        $endpoint = "";
        $partnerId = $this->config->getPartnerId() ?? '';
        if ($productType === ProductTypeInterface::SIMPLE) {
            $endpoint = static::API_REQUEST_ENDPOINT.$partnerId.
                static::API_REQUEST_ENDPOINT_SIMPLE.(string)$this->productId;
        } elseif ($productType === ProductTypeInterface::CONFIGURABLE) {
            $endpoint = static::API_REQUEST_ENDPOINT.$partnerId.
                static::API_REQUEST_ENDPOINT_GROUP.(string)$this->productId;
        }

        return $endpoint;
    }

    /**
     * Method do request
     *
     * @param string $uriEndpoint
     * @param array $params
     * @param string $requestMethod
     * @return Response
     * @throws \Exception
     */
    private function doRequest(
        string $uriEndpoint = "",
        array $params = [],
        string $requestMethod = Request::HTTP_METHOD_GET
    ): Response {
        $requestId = random_int(1, 100000000);
        $requestId = (string)$requestId;
        /** @var Client $client */
        $client = $this->clientFactory->create(['config' => [
            'base_uri' => self::API_REQUEST_URI
        ]]);
        $paramsJson = $this->serializer->serialize($params);
        $this->logger->log(
            $requestId. " Starting a request at: ".self::API_REQUEST_URI.$uriEndpoint .
            " with data: " .$paramsJson,
            CustomLogger::INFO
        );
        try {
            $response = $client->request(
                $requestMethod,
                $uriEndpoint,
                [
                    'json' => $params,
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Content-Length: ' . strlen($paramsJson)
                    ],
                ]
            );
        } catch (GuzzleException $exception) {
            /** @var Response $response */
            $response = $this->responseFactory->create([
                'status' => $exception->getCode(),
                'reason' => $exception->getMessage()
            ]);
            $this->logger->log(
                $requestId. " API integration error: ".$this->serializer->serialize($response),
                CustomLogger::ERROR
            );
        }
        $this->logger->log(
            $requestId. " Request completed, Status: ".
            $this->serializer->serialize($response->getStatusCode() ?? "").
            " Response body: " .$this->serializer->serialize($response->getBody() ?? "").
            " Response content: ".$this->serializer->serialize($response->getBody()->getContents() ?? ""),
            CustomLogger::INFO
        );

        return $response;
    }

    /**
     * Method getProductCollectionByType
     *
     * @param string $productType
     * @param int $batchSize
     * @param int $pageNumber
     * @param array $storeList
     * @return ProductSearchResultsInterface
     */
    public function getProductCollectionByType(
        string $productType,
        int $batchSize = 100,
        int $pageNumber = 1,
        array $storeList = [Store::DEFAULT_STORE_ID]
    ): ProductSearchResultsInterface {
        $sortOrder = $this->sortOrderBuilder->setField('entity_id')
            ->setDirection(SortOrder::SORT_ASC)
            ->create();
        $filterType = $this->filterBuilder->setField(ProductInterface::TYPE_ID)
            ->setConditionType('in')
            ->setValue($productType)
            ->create();
        $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterType])
            ->setSortOrders(
                [$sortOrder]
            )->setPageSize($batchSize)->setCurrentPage($pageNumber)->create();
        $productResult = $this->productRepository->getList($searchCriteria);

        return $productResult;
    }

    /**
     * Method getProductCollectionByList
     *
     * @param string $productType
     * @param array $productList
     * @param array $storeList
     * @return ProductSearchResultsInterface
     */
    public function getProductCollectionByList(
        string $productType,
        array $productList = [],
        array $storeList = [Store::DEFAULT_STORE_ID]
    ): ProductSearchResultsInterface {
        $sortOrder = $this->sortOrderBuilder->setField('entity_id')
            ->setDirection(SortOrder::SORT_ASC)
            ->create();
        $filterProductList = $this->filterBuilder->setField('entity_id')
            ->setConditionType('in')
            ->setValue(implode(",", $productList))
            ->create();
        $filterType = $this->filterBuilder->setField(ProductInterface::TYPE_ID)
            ->setConditionType('in')
            ->setValue($productType)
            ->create();
        $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterType])
            ->addFilters([$filterProductList])
            ->setSortOrders(
                [$sortOrder]
            )->create();
        $productResult = $this->productRepository->getList($searchCriteria);

        return $productResult;
    }

    /**
     * Method getProductId
     *
     * @return int
     */
    public function getProductId(): int
    {
        return $this->productId;
    }

    /**
     * Method setProductId
     *
     * @param int $productId
     * @return IntegrationWithProductAPI
     */
    public function setProductId(int $productId): self
    {
        $this->productId = $productId;
        return $this;
    }
}
