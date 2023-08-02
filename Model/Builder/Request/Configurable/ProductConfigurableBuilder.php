<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Configurable;

use Linets\RetailRocket\Api\Enum\ConfigurableJsonBodyInterface;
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
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollection;
use Magento\ConfigurableProduct\Helper\Data;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

class ProductConfigurableBuilder implements BuilderInterface
{

    private const PRODUCT_IMAGE_ID = "product_page_main_image_default";
    private const PRODUCT_IMAGE_ID_FALLBACK = "medium_image_url";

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
     * @var Data
     */
    private Data $configurableHelper;
    /**
     * @var Stock
     */
    private Stock $stockData;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;
    /**
     * @var Configurable
     */
    private Configurable $parent;
    /**
     * @var ProductCollection
     */
    private ProductCollection $productCollectionFactory;
    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var RRocketProductAttributes
     */
    private RRocketProductAttributes $rocketProductAttributes;
    /**
     * @var Images
     */
    private Images $images;
    /**
     * @var Price
     */
    private Price $priceInformation;
    /**
     * @var Category
     */
    private Category $categoryPaths;
    /**
     * @var \Magento\Framework\Escaper
     */
    private Escaper $escaper;
    /**
     * @var int
     */
    private ?int $storeId;

    /**
     * ConfigurableRequestBuilder constructor.
     *
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     * @param Data $configurableHelper
     * @param Stock $stockData
     * @param StoreManagerInterface $storeManager
     * @param Configurable $parent
     * @param ProductCollection $productCollectionFactory
     * @param Config $config
     * @param RRocketProductAttributes $rocketProductAttributes
     * @param Images $images
     * @param Price $priceInformation
     * @param Category $categoryPaths
     * @param \Magento\Framework\Escaper $escaper
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductFactory             $productFactory,
        Data                       $configurableHelper,
        Stock                      $stockData,
        StoreManagerInterface      $storeManager,
        Configurable               $parent,
        ProductCollection          $productCollectionFactory,
        Config                     $config,
        RRocketProductAttributes   $rocketProductAttributes,
        Images                     $images,
        Price                      $priceInformation,
        Category                   $categoryPaths,
        Escaper                    $escaper
    ) {
        $this->productRepository = $productRepository;
        $this->productFactory = $productFactory;
        $this->configurableHelper = $configurableHelper;
        $this->stockData = $stockData;
        $this->storeManager = $storeManager;
        $this->parent = $parent;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->config = $config;
        $this->rocketProductAttributes = $rocketProductAttributes;
        $this->images = $images;
        $this->priceInformation = $priceInformation;
        $this->categoryPaths = $categoryPaths;
        $this->escaper = $escaper;
    }

    /**
     * @inheritdoc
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
        $configurablePrices = $this->priceInformation->setProduct($this->getProduct())->getData();
        $childrenProducts = $this->setChildren($rocketAttributes);
        $arrayCustomAttributes = $this->rocketProductAttributes
            ->getConfigurableAttributes($this->product, $rocketAttributes);
        $productDescription = !empty($this->product->getName()) ?
            $this->escaper->escapeHtml($this->product->getName()) : "";
        $productDescriptionCustom = $arrayCustomAttributes["description"] ?? $productDescription;
        $configurablePrice = $this->configurablePrice($childrenProducts["price_child"], $configurablePrices);
        $request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL] = [
            "groupId" => (int)$this->product->getEntityId(),
            "name" => $this->escaper->escapeHtml($this->product->getName()),
            "price" => $configurablePrice["price"],
            "pictureUrl" => $this->getMediaBaseUrl($this->product),
            "url" => $this->product->isVisibleInSiteVisibility() ? $this->product->getProductUrl() : null,
            "isAvailable" => $this->isAvailable($childrenProducts["stock_values"] ?? []),
            "categoryPaths" => $this->categoryPaths->setProduct($this->product)
                ->setStoreId((int)$storeId)
                ->getData(),
            "description" => $productDescriptionCustom,
            ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT => $childrenProducts["values"] ?? [],
            "oldPrice" => $configurablePrice["oldPrice"],
        ];

        if (!empty($arrayCustomAttributes)) {
            $insertAfterKey = "description";
            $insertAfterPosition = array_search(
                $insertAfterKey,
                array_keys($request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL])
            ) + 1;
            $firstPart = array_slice(
                $request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL],
                0,
                $insertAfterPosition
            );
            $secondPart = array_slice(
                $request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL],
                $insertAfterPosition
            );
            $request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL] =
                array_merge($firstPart, $arrayCustomAttributes, $secondPart);
        }

        $request[ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL_CHILDREN] = $childrenProducts["keys"] ?? [];

        return $request;
    }

    /**
     * Method gt product
     *
     * @return ProductInterface
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * Method set product
     *
     * @param ProductInterface $product
     * @return ProductConfigurableBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }

    /**
     * Method configurable is available
     *
     * @param array $availabilityProducts
     * @return bool
     */
    private function isAvailable(array $availabilityProducts): bool
    {
        return array_key_exists('stock_ok', $availabilityProducts);
    }

    /**
     * Retrieve prices for configurable.
     *
     * It will pick the first price from the product children that it finds.
     *
     * @param array $childPrices
     * @param array $configurablePrices
     * @return array
     */
    private function configurablePrice(array $childPrices, array $configurablePrices): array
    {
        $price = 0;
        $oldPrice = 0;
        $configurablePrice = $configurablePrices["withDiscount"] ?
            $configurablePrices["finalPrice"] : $configurablePrices["price"];
        $configurableOldPrice = $configurablePrices["price"];
        if (!$configurablePrice > 0) {
            foreach ($childPrices ?? [] as $productId => $priceData) {
                if (!$price > 0) {
                    $price = $priceData["price"] ?? 0;
                }
                if (!$oldPrice > 0) {
                    $oldPrice = $priceData["oldPrice"] ?? 0;
                }
            }
        } else {
            return [
                "price" => $configurablePrice,
                "oldPrice" => $configurableOldPrice
            ];
        }

        return [
            "price" => $price,
            "oldPrice" => $oldPrice
        ];
    }

    /**
     * Method set children data
     *
     * @param array $rocketAttributes
     * @return array
     */
    private function setChildren(array $rocketAttributes): array
    {
        $keys = [];
        $childrenProducts = [];
        $childrenConfigurableAttributes = [];
        $availabilityProduct = [];
        $priceList = [];
        $configurableImageUrl = $this->getMediaBaseUrl($this->product);

        if (!method_exists($this->product->getTypeInstance(), 'getChildrenIds')) {
            return [
                'keys' => $keys,
                'values' => $childrenProducts,
            ];
        }
        $childrenListIds = $this->product->getTypeInstance()->getChildrenIds($this->product->getEntityId());
        if (!empty($childrenListIds) && is_array($childrenListIds)) {
            $childrenList = isset($childrenListIds[0]) && is_array($childrenListIds[0]) ? $childrenListIds[0] : [];
            $allChildProducts = [];
            foreach ($childrenList ?? [] as $key => $item) {
                try {
                    /** @var \Magento\Catalog\Model\Product $child */
                    $child = $this->productRepository->getById($key);
                } catch (NoSuchEntityException $e) {
                    /** @var \Magento\Catalog\Model\Product $child */
                    $child = $this->productFactory->create();
                }
                if (!empty($child->getId())) {
                    $allChildProducts[] = $child;
                }
            }

            $attributesAllData = $this->getConfigurableAttributeSwatchData($allChildProducts);
            foreach ($allChildProducts ?? [] as $key => $child) {
                try {
                    $customRocketAttributes = $this->rocketProductAttributes
                        ->getConfigurableChildAttributes($child, $rocketAttributes);
                } catch (Exception $e) {
                    $customRocketAttributes = [];
                }

                $sku = $child->getId();
                $isAvailable = $this->stockData->setProduct($child)->getData();
                $keys[] = (int)$sku;//1.0/event/groupView/
                $childPrices = $this->priceInformation->setProduct($child)->getData();
                if (!empty($attributesAllData)) {
                    $childAttributeData = $attributesAllData[$sku] ?? "";
                    foreach ($childAttributeData as $configurableOption) {
                        $childConfigAttributeOption = $configurableOption["attribute_code"] ?? "";
                        $childConfigOptionData = $this->filterCustomRocketAttributes(
                            $customRocketAttributes,
                            $childConfigAttributeOption
                        );
                        if (!empty($childConfigOptionData)) {
                            $childConfigAttributeLabel = $configurableOption["label"] ?? "";
                            $childrenConfigurableAttributes[$childConfigOptionData] = $childConfigAttributeLabel;
                        }
                    }
                }
                if (!$isAvailable) {
                    $availabilityProduct["stock_fail"][$sku] = true;
                } else {
                    $availabilityProduct["stock_ok"][$sku] = true;
                }
                $childrenProducts[$sku]['isAvailable'] = $isAvailable;
                $childrenProducts[$sku]['name'] = $child->getName() ?? '';
                foreach ($childrenConfigurableAttributes as $rocketKey => $customAttributeToJson) {
                    $childrenProducts[$sku][$rocketKey] = $customAttributeToJson;
                }
                $imageChild = $this->getMediaBaseUrl($child);
                $childrenProducts[$sku]['pictureUrl'] = !empty($imageChild) ? $imageChild : $configurableImageUrl;
                $childrenProducts[$sku]['price'] = $childPrices["withDiscount"] ?
                    $childPrices["finalPrice"] : $childPrices["price"];
                $childrenProducts[$sku]['oldPrice'] = $childPrices["price"];
                $priceList[$sku]['price'] = $childrenProducts[$sku]['price'];
                $priceList[$sku]['oldPrice'] = $childrenProducts[$sku]['oldPrice'];
            }
        }

        return [
            'keys' => $keys,
            'values' => $childrenProducts,
            'stock_values' => $availabilityProduct,
            'price_child' => $priceList
        ];
    }

    /**
     * Method get media base URL
     *
     * @param ProductInterface $product
     * @return string
     */
    public function getMediaBaseUrl(ProductInterface $product): string
    {
        $smallImageUrlNew = $this->getCatalogViewImages($product);
        if (!empty($smallImageUrlNew) && $smallImageUrlNew !== "") {
            return $smallImageUrlNew;
        }

        $imagesAll = $product->getMediaGalleryImages();
        $smallImageUrl = "";
        if (count($imagesAll) > 0) {
            foreach ($imagesAll as $singleItem) {
                $smallImageUrl = $singleItem->getData(self::PRODUCT_IMAGE_ID_FALLBACK);
            }
        }
        if (!empty($smallImageUrl) && $smallImageUrl !== "") {
            return $smallImageUrl;
        }

        try {
            $currentStore = $this->storeManager->getStore();
            $path = 'catalog/product' . $product->getImage();
            $oldImageUrl = $currentStore->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . $path;
        } catch (NoSuchEntityException $e) {
            $oldImageUrl = "";
        }

        return $oldImageUrl;
    }

    /**
     * Method get catalog view images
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
     * Method get configurable attribute swatch data
     *
     * @param array $allProducts
     * @return array
     */
    private function getConfigurableAttributeSwatchData(array $allProducts): array
    {
        if ($this->product && $allProducts) {
            $options = $this->getCustomOptions($allProducts);
            $attributeOptionsData = [];
            foreach ($this->product->getTypeInstance()->getConfigurableAttributes($this->product) as $attribute) {
                foreach ($attribute->getOptions() as $attributeOption) {
                    $optionId = $attributeOption['value_index'];
                    $productValue = isset($options[$attribute->getAttributeId()][$optionId]) ?
                        $options[$attribute->getAttributeId()][$optionId] : [];
                    foreach ($productValue as $productId) {
                        $attributeCode = !empty($attribute->getProductAttribute()->getAttributeCode()) ?
                            $attribute->getProductAttribute()->getAttributeCode() : "";
                        $attributeOptionsData[$productId][] = [
                            'id' => $optionId,
                            'label' => $attributeOption['label'],
                            'attribute_code' => $attributeCode
                        ];
                    }
                }
            }

            return $attributeOptionsData;
        }

        return [];
    }

    /**
     * Method get custom options
     *
     * @param array $allowedProducts
     * @return array
     */
    private function getCustomOptions(array $allowedProducts): array
    {
        $options = [];
        $allowAttributes = $this->configurableHelper->getAllowAttributes($this->product);
        foreach ($allowedProducts as $product) {
            $productId = $product->getId();
            foreach ($allowAttributes as $attribute) {
                $productAttribute = $attribute->getProductAttribute();
                $productAttributeId = $productAttribute->getId();
                $attributeValue = $product->getData($productAttribute->getAttributeCode());
                $options[$productAttributeId][$attributeValue][] = $productId;
                $options['index'][$productId][$productAttributeId] = $attributeValue;
            }
        }

        return $options;
    }

    /**
     * Method filter custom rocket attributes
     *
     * @param array $customRocketAttributes
     * @param string $childConfigAttributeOption
     * @return int|string
     */
    private function filterCustomRocketAttributes(
        array $customRocketAttributes,
        string $childConfigAttributeOption
    ): string {
        $childConfigOptionData = "";
        foreach ($customRocketAttributes as $customAttributeKey => $value) {
            if (in_array($childConfigAttributeOption, $value)) {
                $childConfigOptionData = $customAttributeKey;
                return $childConfigOptionData;
            }
        }

        return $childConfigOptionData;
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
     * @return ProductConfigurableBuilder
     */
    public function setStoreId(?int $storeId): self
    {
        $this->storeId = $storeId;
        return $this;
    }
}
