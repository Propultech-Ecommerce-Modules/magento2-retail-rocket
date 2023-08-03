<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Simple;

use Linets\RetailRocket\Api\Enum\SimpleJsonBodyInterface;
use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Category;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Images;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Price;
use Linets\RetailRocket\Model\Builder\RequiredAttributes\Stock;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Service\RRocketProductAttributes;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

class ProductSimpleBuilder implements BuilderInterface
{

    /**
     * @var ProductInterface|null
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
     * @var \Magento\Framework\Escaper
     */
    private Escaper $escaper;
    /**
     * @var int
     */
    private ?int $storeId;

    /**
     * SimpleRequestBuilder constructor.
     *
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     * @param RRocketProductAttributes $rocketProductAttributes
     * @param StoreManagerInterface $storeManager
     * @param Images $images
     * @param Config $config
     * @param Category $categoryPaths
     * @param Price $priceInformation
     * @param Stock $stockData
     * @param \Magento\Framework\Escaper $escaper
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductFactory             $productFactory,
        RRocketProductAttributes   $rocketProductAttributes,
        StoreManagerInterface      $storeManager,
        Images                     $images,
        Config                     $config,
        Category                   $categoryPaths,
        Price                      $priceInformation,
        Stock                      $stockData,
        Escaper                    $escaper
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
        $this->escaper = $escaper;
    }

    /**
     * Method build
     *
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

        $storeIdByManager = $this->storeManager->getStore()->getId() ?? 0;
        $storeId = !empty($this->storeId) ? $this->storeId : $storeIdByManager;
        $rocketAttributes = $this->rocketProductAttributes->getAllAttributesByStore([$storeId]);
        $simplePrices = $this->priceInformation->setProduct($this->getProduct())->getData();
        $arrayCustomAttributes = $this->setCustomSimpleAttributes($rocketAttributes);
        $productDescription = !empty($this->product->getName()) ?
            $this->escaper->escapeHtml($this->product->getName()) : "";
        $productDescriptionCustom = $arrayCustomAttributes["description"] ?? $productDescription;
        $request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL] = [
            "id" => (int)$this->product->getEntityId(),
            "name" => $this->escaper->escapeHtml($this->product->getName()),
            "price" => $simplePrices["withDiscount"] ? $simplePrices["finalPrice"] : $simplePrices["price"],
            "pictureUrl" => $this->getMediaBaseUrl($this->product),
            "url" => $this->product->isVisibleInSiteVisibility() ? $this->product->getProductUrl() : null,
            "isAvailable" => $this->stockData->setProduct($this->product)->getData(),
            "categoryPaths" => $this->categoryPaths->setProduct($this->product)
                ->setStoreId((int)$storeId)
                ->getData(),
            "description" => $productDescriptionCustom,
            "oldPrice" => $simplePrices["price"],
        ];

        if (!empty($arrayCustomAttributes)) {
            $insertAfterKey = "description";
            $insertAfterPosition = array_search(
                $insertAfterKey,
                array_keys($request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL])
            ) + 1;
            $firstPart = array_slice(
                $request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL],
                0,
                $insertAfterPosition
            );
            $secondPart = array_slice($request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL], $insertAfterPosition);
            $request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL] =
                array_merge($firstPart, $arrayCustomAttributes, $secondPart);
            $arrayParamsAttributes = $this->setSimpleParamsAttributes($rocketAttributes);
            if (!empty($arrayParamsAttributes)) {
                $request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL]
                [SimpleJsonBodyInterface::SIMPLE_PRODUCT_PARAMS] =
                    $this->setSimpleParamsAttributes($rocketAttributes);
            }
        }

        $request[SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL_CHILDREN] = (int)$this->product->getEntityId();

        return $request;
    }

    /**
     * Method getProduct
     *
     * @return \Magento\Catalog\Model\Product
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * Method setProduct
     *
     * @param \Magento\Catalog\Model\Product $product
     * @return ProductSimpleBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }

    /**
     * Method getMediaBaseUrl
     *
     * @param ProductInterface $product
     * @return string
     */
    private function getMediaBaseUrl(ProductInterface $product): string
    {
        $smallImageUrlNew = $this->getCatalogViewImages($product);
        return $smallImageUrlNew;
    }

    /**
     * Method getCatalogViewImages
     *
     * @param ProductInterface $product
     * @return string
     */
    private function getCatalogViewImages(ProductInterface $product): string
    {
        $image = $this->images->setProduct($product)->getImage();
        return $image->getData('url') ?? "";
    }

    /**
     * Method setCustomSimpleAttributes
     *
     * @param array $rocketAttributes
     * @return array
     * @throws Exception
     */
    private function setCustomSimpleAttributes(?array $rocketAttributes): array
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
     * Method setSimpleParamsAttributes
     *
     * @param array $rocketAttributes
     * @return array
     * @throws Exception
     */
    private function setSimpleParamsAttributes(?array $rocketAttributes): array
    {
        $rocketCustomAttributes = [];
        $arrayCustomAttributes = $this->rocketProductAttributes->getSimpleParamsAttributes(
            $this->product,
            $rocketAttributes
        );
        if (!empty($arrayCustomAttributes)) {
            foreach ($arrayCustomAttributes as $customAttribute => $productAttribute) {
                $value = count($productAttribute) ? reset($productAttribute) : [];
                $rocketCustomAttributes[$customAttribute] = count($value) ? reset($value) : [];
            }
        }

        return $rocketCustomAttributes;
    }

    /**
     * Method get store ID
     *
     * @return int|null
     */
    public function getStoreId(): ?int
    {
        return $this->storeId;
    }

    /**
     * Method set store ID
     *
     * @param int $storeId
     * @return ProductSimpleBuilder
     */
    public function setStoreId(?int $storeId): self
    {
        $this->storeId = $storeId;
        return $this;
    }
}
