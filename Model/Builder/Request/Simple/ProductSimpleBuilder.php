<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Simple;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Catalog\Model\ProductFactory;
use Linets\RetailRocket\Service\RRocketProductAttributes;
use Magento\Store\Model\StoreManagerInterface;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Images;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Api\Enum\SimpleJsonBody;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Category;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Price;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Stock;

class ProductSimpleBuilder implements BuilderInterface
{

    /**
     * @var \Magento\Catalog\Model\Product
     */
    private ?ProductInterface $product = null;
    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;
    /**
     * @var ProductFactory
     */
    private ProductFactory $productFactory;
    /**
     * @var Stock
     */
    private Stock $stockData;
    /**
     * @var RRocketProductAttributes
     */
    private RRocketProductAttributes $rocketProductAttributes;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;
    /**
     * @var Images
     */
    private Images $images;
    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var Category
     */
    private Category $categoryPaths;
    /**
     * @var Price
     */
    private Price $priceInformation;

    /**
     * SimpleRequestBuilder constructor.
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     * @param RRocketProductAttributes $rocketProductAttributes
     * @param StoreManagerInterface $storeManager
     * @param Images $images
     * @param Config $config
     * @param Category $categoryPaths
     * @param Price $priceInformation
     * @param Stock $stockData
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductFactory $productFactory,
        RRocketProductAttributes $rocketProductAttributes,
        StoreManagerInterface $storeManager,
        Images $images,
        Config $config,
        Category $categoryPaths,
        Price $priceInformation,
        Stock $stockData
    ) {
        $this->productRepository = $productRepository;
        $this->productFactory = $productFactory;
        $this->stockData = $stockData;
        $this->rocketProductAttributes = $rocketProductAttributes;
        $this->storeManager = $storeManager;
        $this->images = $images;
        $this->config = $config;
        $this->categoryPaths = $categoryPaths;
        $this->priceInformation = $priceInformation;
    }

    /**
     * @return array
     * @throws Exception
     * @throws NoSuchEntityException
     */
    public function build(): array
    {
        $request = [];

        if (empty($this->product)) {
            throw new Exception(
                __("The request does not have enough parameters. Please verify and try again.")
            );
        }

        $storeId = $this->storeManager->getStore()->getId() ?? [0];
        $rocketAttributes = $this->rocketProductAttributes->getAllAttributesByStore([$storeId]);
        $simplePrices = $this->priceInformation->setProduct($this->getProduct())->getData();
        $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL] = [
            "id" => $this->product->getEntityId(),
            "name" => html_entity_decode($this->product->getName()),
            "price" => $simplePrices["withDiscount"] ? $simplePrices["finalPrice"] : $simplePrices["price"],
            "pictureUrl" => $this->getMediaBaseUrl($this->product),
            "url" => $this->product->isVisibleInSiteVisibility() ? $this->product->getProductUrl() : null,
            "isAvailable" => $this->stockData->setProduct($this->product)->getData(),
            "categoryPaths" => $this->categoryPaths->setProduct($this->product)->getData(),
            "description" => !empty($this->product->getShortDescription()) ? html_entity_decode($this->product->getShortDescription()) : "",
            "oldPrice" => $simplePrices["price"],
        ];

        $arrayCustomAttributes = $this->setCustomSimpleAttributes($rocketAttributes);
        if (!empty($arrayCustomAttributes)) {
            $insertAfterKey = "description";
            $insertAfterPosition = array_search($insertAfterKey, array_keys($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL])) + 1;
            $firstPart = array_slice($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL], 0, $insertAfterPosition);
            $secondPart = array_slice($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL], $insertAfterPosition);
            $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL] = array_merge($firstPart, $arrayCustomAttributes, $secondPart);
            $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL][SimpleJsonBody::SIMPLE_PRODUCT_PARAMS] = $this->setSimpleParamsAttributes($rocketAttributes);
        }

        $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL_CHILDREN] = (int)$this->product->getEntityId();

        return $request;
    }

    /**
     * @param $rocketAttributes
     * @return array
     * @throws Exception
     */
    private function setSimpleParamsAttributes($rocketAttributes): array
    {
        $rocketCustomAttributes = [];
        $arrayCustomAttributes = $this->rocketProductAttributes->getSimpleParamsAttributes($this->product, $rocketAttributes);
        if (!empty($arrayCustomAttributes)) {
            foreach ($arrayCustomAttributes as $customAttribute => $productAttribute) {
                $value = count($productAttribute) ? reset($productAttribute) : [];
                $rocketCustomAttributes[$customAttribute] = count($value) ? reset($value) : [];
            }
        }

        return $rocketCustomAttributes;
    }

    /**
     * @param $rocketAttributes
     * @return array
     * @throws Exception
     */
    private function setCustomSimpleAttributes($rocketAttributes): array
    {
        $rocketCustomAttributes = [];
        $arrayCustomAttributes = $this->rocketProductAttributes->getSimpleAttributes($this->product, $rocketAttributes);
        if (!empty($arrayCustomAttributes)) {
            foreach ($arrayCustomAttributes as $customAttribute => $productAttribute) {
                $value = count($productAttribute) ? reset($productAttribute) : [];
                $rocketCustomAttributes[$customAttribute] = count($value) ? reset($value) : [];
            }
        }

        return $rocketCustomAttributes;
    }

    /**
     * @param $product
     * @return string
     */
    private function getMediaBaseUrl($product): string
    {
        $smallImageUrlNew = $this->getCatalogViewImages($product);
        return $smallImageUrlNew;
    }

    /**
     * @param $product
     * @return string
     */
    private function getCatalogViewImages($product): string
    {
        $image = $this->images->setProduct($product)->getImage();
        return $image->getData('url') ?? "";
    }

    /**
     * @return \Magento\Catalog\Model\Product
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * @param \Magento\Catalog\Model\Product $product
     * @return ProductSimpleBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }
}
