<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Configurable;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Catalog\Model\ProductFactory;
use Magento\ConfigurableProduct\Helper\Data;
use Magento\Inventory\Model\SourceItem\Command\GetSourceItemsBySku;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Store\Model\StoreManagerInterface;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollection;
use Linets\RetailRocket\Model\Config;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollection;
use Linets\RetailRocket\Service\RRocketProductAttributes;
use Linets\RetailRocket\Api\Enum\ConfigurableJsonBody;
use Magento\Catalog\Block\Product\ImageBuilder;
use Linets\RetailRocket\Model\Builder\Images;

class ProductConfigurableBuilder implements BuilderInterface
{

    private const PRODUCT_IMAGE_ID = "product_page_main_image_default";
    private const PRODUCT_IMAGE_ID_FALLBACK = "medium_image_url";

    /**
     * @var null|ProductInterface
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
     * @var GetSourceItemsBySku
     */
    private GetSourceItemsBySku $stockData;
    /**
     * @var ImageHelper
     */
    private ImageHelper $imageHelper;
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
     * @var CategoryRepositoryInterface
     */
    private CategoryRepositoryInterface $categoryRepository;
    /**
     * @var CategoryCollection
     */
    private CategoryCollection $categoryCollectionFactory;
    /**
     * @var RRocketProductAttributes
     */
    private RRocketProductAttributes $rocketProductAttributes;
    /**
     * @var ImageBuilder
     */
    private ImageBuilder $imageBuilder;
    /**
     * @var Images
     */
    private Images $images;

    /**
     * ConfigurableRequestBuilder constructor.
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     * @param Data $configurableHelper
     * @param GetSourceItemsBySku $stockData
     * @param ImageHelper $imageHelper
     * @param StoreManagerInterface $storeManager
     * @param Configurable $parent
     * @param ProductCollection $productCollectionFactory
     * @param Config $config
     * @param CategoryRepositoryInterface $categoryRepository
     * @param CategoryCollection $categoryCollectionFactory
     * @param RRocketProductAttributes $rocketProductAttributes
     * @param ImageBuilder $imageBuilder
     * @param Images $images
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductFactory $productFactory,
        Data $configurableHelper,
        GetSourceItemsBySku $stockData,
        ImageHelper $imageHelper,
        StoreManagerInterface $storeManager,
        Configurable $parent,
        ProductCollection $productCollectionFactory,
        Config $config,
        CategoryRepositoryInterface $categoryRepository,
        CategoryCollection $categoryCollectionFactory,
        RRocketProductAttributes $rocketProductAttributes,
        ImageBuilder $imageBuilder,
        Images $images
    ) {
        $this->productRepository = $productRepository;
        $this->productFactory = $productFactory;
        $this->configurableHelper = $configurableHelper;
        $this->stockData = $stockData;
        $this->imageHelper = $imageHelper;
        $this->storeManager = $storeManager;
        $this->parent = $parent;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->config = $config;
        $this->categoryRepository = $categoryRepository;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->rocketProductAttributes = $rocketProductAttributes;
        $this->imageBuilder = $imageBuilder;
        $this->images = $images;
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
        $configurablePrices = $this->getConfigurablePrice();
        $childrenProducts = $this->setChildren($rocketAttributes);
        $request[ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL] = [
            "groupId" => $this->product->getEntityId(),
            "name" => html_entity_decode($this->product->getName()),
            "price" => $configurablePrices["withDiscount"] ? $configurablePrices["finalPrice"] : $configurablePrices["price"],
            "pictureUrl" => $this->getMediaBaseUrl($this->product),
            "url" => $this->product->isVisibleInSiteVisibility() ? $this->product->getProductUrl() : null,
            "isAvailable" => $this->checkStockStatus($this->product),
            "categoryPaths" => $this->getCategoryMainPath($this->product),
            "description" => !empty($this->product->getShortDescription()) ? html_entity_decode($this->product->getShortDescription()) : "",
            ConfigurableJsonBody::CONFIGURABLE_PRODUCT => $childrenProducts["values"] ?? [],
            "oldPrice" => $configurablePrices["price"],
        ];

        $insertAfterKey = "description";
        $arrayCustomAttributes = $this->rocketProductAttributes->getConfigurableAttributes($this->product, $rocketAttributes);
        $insertAfterPosition = array_search($insertAfterKey, array_keys($request[ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL])) + 1;
        $firstPart = array_slice($request[ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL], 0, $insertAfterPosition);
        $secondPart = array_slice($request[ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL], $insertAfterPosition);
        $request[ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL] = array_merge($firstPart, $arrayCustomAttributes, $secondPart);

        $request["product_detail_children"] = $childrenProducts["keys"] ?? [];

        return $request;
    }


    /**
     * @param $product
     * @return string
     */
    public function getMediaBaseUrl($product): string
    {
        //$smallImageUrlNew = $this->getImageUrl($product, self::PRODUCT_IMAGE_ID);
        /*$imageData = $this->getOldImageUrl($product,self::PRODUCT_IMAGE_ID);
        $smallImageUrlNew = !empty($imageData) ? $imageData->getImageUrl() : "";*/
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
            $path = 'catalog/product'. $product->getImage();
            $oldImageUrl = $currentStore->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $path;
        } catch (NoSuchEntityException $e) {
            $oldImageUrl = "";
        }

        return $oldImageUrl;
    }

    /**
     * @return array
     * @throws NoSuchEntityException
     */
    private function getCategoryMainPath(): array
    {
        $result = [];
        $categoryMain = $this->getCategoriesFullPathName($this->product);
        foreach ($categoryMain as $category) {
            $result[] = $category;
        }
        $checkResult = $this->additionalFilter($result);

        return $checkResult;
    }

    /**
     * @param $categories
     * @return array
     */
    private function additionalFilter($categories): array
    {
        if (!empty($categories) && count($categories) > 1) {
            $paths = [];
            $categoriesUpper = [];
            foreach ($categories as $upperCategory) {
                $categoriesUpper[] = strtoupper($upperCategory);
            }
            foreach ($categoriesUpper as $key => $category) {
                $categoriesNode = explode('/', $category);
                $paths[$key]["categories"] = $categoriesNode;
                $paths[$key]["total"] = count($categoriesNode);

            }
            $count = 0;
            $countExists = 0;
            $existsValue = [];
            if (!empty($paths) && count($paths) > 1) {
                while ($count < count($paths)) {
                    foreach ($paths as $keyPath => $value) {
                        if ($keyPath > $count) {
                            $sameCategories = array_intersect($paths[$count]["categories"], $value["categories"]);
                            if (!empty($sameCategories)) {
                                $existsValue[$countExists]["same_category"] = $sameCategories;
                                $existsValue[$countExists]["key_value"] = $count;
                                $existsValue[$countExists]["key_comparison"] = $keyPath;
                                $countExists++;
                            }
                        }
                    }
                    $count++;
                }
            }

            if (!empty($existsValue)) {
                foreach ($existsValue as $key => $categoryPath) {
                    $removeIndex[] = $categoryPath["key_value"];
                }
            } else {
                return $categories;
            }

            $finalResult = [];
            if (!empty($removeIndex)) {
                foreach ($categories as $keyMain => $catPath) {
                    if (!in_array($keyMain, $removeIndex)) {
                        $finalResult[] = $catPath;
                    }
                }
            }

            return $finalResult;

        } else {
            return $categories;
        }
    }

    /**
     * @param $product
     * @return mixed
     * @throws NoSuchEntityException
     */
    private function getCategoriesFullPathName($product): array
    {
        $tcategoryIds = $product->getCategoryIds();
        $storeId = $this->storeManager->getStore()->getStoreId();
        $rootCategoryId = $this->storeManager->getStore($storeId)->getRootCategoryId();
        $categoryName = '';
        $cats = [];
        $listBlack = $this->config->getCategoriesBlackListIds();
        $categoryIds = [];
        foreach ($tcategoryIds as $item) {
            if (!in_array($item, $listBlack)) {
                $category = $this->getCategory($item);
                $path = !empty($category) ? $category->getPath() : null;
                if (isset($path) && $path!=null) {
                    $apath = explode('/', $path);
                    $sw = false;
                    foreach ($apath as $itemlist) {
                        if (in_array($itemlist, $listBlack)) {
                            $sw = true;
                        }
                    }
                    if (!$sw) {
                        $categoryIds[] = $item;
                    }
                } else {
                    $categoryIds[] = $item;
                }
            }
        }
        if (is_array($categoryIds) && count($categoryIds) > 0 && $storeId > 0) {
            $collection = $this->categoryCollectionFactory->create();
            $collection->addAttributeToSelect('path')
                ->addAttributeToFilter('is_active', 1)
                ->setStoreId($storeId)
                ->addAttributeToFilter('path', ['like' => "1/{$rootCategoryId}/%"])
                ->addAttributeToFilter('entity_id', ['in' => $categoryIds])
                ->addAttributeToSort('level', 'desc');

            // Retrive full path Id of each product category
            if ($collection) {
                foreach ($collection as $item) {
                    $pathIds = explode('/', $item->getPath());
                    unset($pathIds[0]);
                    if (is_array($pathIds) && count($pathIds) > 0) {
                        $collection2 = null;
                        $collection2 = $this->categoryCollectionFactory->create();
                        $collection2->addAttributeToSelect('name')
                            ->addAttributeToFilter('is_active', 1)
                            ->setStoreId($storeId)
                            ->addAttributeToFilter('entity_id', ['in' => $pathIds])
                            ->addAttributeToFilter('entity_id', ['neq' => $rootCategoryId])
                            ->addAttributeToSort('level', 'asc');

                        // Retrieve full path name of each product category
                        $categoryName = '';
                        if ($collection2) {
                            foreach ($collection2 as $cat) {
                                $categoryName .= $cat->getName() . '/';
                            }
                        }

                        $cats[] = rtrim($categoryName, '/');
                    }
                }
            }
        }

        return $this->getCleanCategories($cats);
    }

    /**
     * @param $cats
     * @return array
     */
    private function getCleanCategories($cats): array
    {
        $cats2 = [];
        if (is_array($cats)) {
            $arrayReverse = array_reverse($cats);
            $count = count($cats);
            foreach ($arrayReverse as $key => $item) {
                if (!empty($item)) {
                    for ($i=$count-1; $i>=0; $i--) {
                        if ($cats[$i] !== $item) {
                            $pos = strpos($cats[$i], $item);
                            if ($pos === 0) {
                                if (!in_array($item, $cats2)) {
                                    $cats2[] = $item;
                                }
                            }
                        }
                    }
                }
            }

            return array_values(array_diff($cats, $cats2));
        }

        return [];
    }

    /**
     * @param $categoryId
     * @return \Magento\Catalog\Api\Data\CategoryInterface|null
     */
    private function getCategory($categoryId)
    {
        try {
            $category = $this->categoryRepository->get($categoryId);
        } catch (NoSuchEntityException $e) {
            $category = null;
        }

        return $category;
    }

    /**
     * @return string
     */
    private function getUrlProductParent(): string
    {
        $productId = $this->product->getId();
        $parent = $this->parent->getParentIdsByChild($productId);

        if (isset($parent[0])) {
            $collection = $this->productCollectionFactory->create();
            $collection->addAttributeToFilter('entity_id', (int)$parent[0])
                ->setPageSize(1);

            /** @var \Magento\Catalog\Model\Product $value */
            foreach ($collection as $value) {
                return $value->getProductUrl();
            }
        } else {
            return $this->product->getProductUrl();
        }

        return "";
    }

    /**
     * @param $product
     * @param $imageId
     * @return string
     */
    private function getImageUrl($product, $imageId): string
    {
        $imageHelper = $this->imageHelper->init($product, $imageId);
        return !empty($imageHelper) ? $imageHelper->getUrl() : "";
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
     * @param $product
     * @param $imageId
     * @param array $attributes
     * @return \Magento\Catalog\Block\Product\Image
     */
    private function getOldImageUrl($product, $imageId, $attributes = []): \Magento\Catalog\Block\Product\Image
    {
        return $this->imageBuilder->setProduct($product)
            ->setImageId($imageId)
            ->setAttributes($attributes)
            ->create();
    }

    /**
     * @return array
     */
    private function getConfigurablePrice(): array
    {
        $priceData = [
            "price" => 0,
            "finalPrice" => 0,
            "withDiscount" => false
        ];
        $finalPriceModel = $this->product->getPriceInfo()->getPrice('final_price');
        $priceModel = $this->product->getPriceInfo()->getPrice('regular_price');
        $finalPrice = $finalPriceModel->getAmount()->getValue();
        $regularPrice = $priceModel->getAmount()->getValue();

        if ($finalPrice < $regularPrice) {
            $priceWithDiscount = number_format($finalPrice, 0, '', '');
            $normalPrice = number_format($regularPrice, 0, '', '');
            $priceData = [
                "price" => $normalPrice ,
                "finalPrice" => $priceWithDiscount,
                "withDiscount" => true
            ];
        } else {
            $normalPrice = number_format($finalPrice, 0, '', '');
            $priceData = [
                "price" => $normalPrice,
                "finalPrice" => $normalPrice,
                "withDiscount" => false
            ];
        }

        return $priceData;
    }

    /**
     * @param $rocketAttributes
     * @return array
     */
    private function setChildren($rocketAttributes): array
    {
        $keys = [];
        $childrenProducts = [];
        $childrenConfigurableAttributes = [];
        $configurableImageUrl = $this->getMediaBaseUrl($this->product);
        if (method_exists($this->product->getTypeInstance(), 'getChildrenIds')) {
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
                        $customRocketAttributes = $this->rocketProductAttributes->getConfigurableChildAttributes($child, $rocketAttributes);
                    } catch (Exception $e) {
                        $customRocketAttributes = [];
                    }

                    $sku = $child->getId();
                    $isAvailable = $this->checkStockStatus($child);
                    $keys[] = (int)$sku;//1.0/event/groupView/
                    $finalPriceModel = $child->getPriceInfo()->getPrice('final_price');
                    $priceModel = $child->getPriceInfo()->getPrice('regular_price');
                    $finalPrice = $finalPriceModel->getAmount()->getValue();
                    $regularPrice = $priceModel->getAmount()->getValue();
                    $finalPriceValue = number_format($finalPrice, 0, '', '');
                    $normalPrice = number_format($regularPrice, 0, '', '');
                    if (!empty($attributesAllData) && is_array($attributesAllData)) {
                        $childAttributeData = isset($attributesAllData[$sku]) ? $attributesAllData[$sku] : "";
                        foreach ($childAttributeData as $configurableOption) {
                            $childConfigAttributeOption = $configurableOption["attribute_code"] ?? "";
                            $childConfigOptionData = $this->filterCustomRocketAtrributes($customRocketAttributes, $childConfigAttributeOption);
                            if (!empty($childConfigOptionData)) {
                                $childConfigAttributeLabel = $configurableOption["label"] ?? "";
                                $childrenConfigurableAttributes[$childConfigOptionData] = $childConfigAttributeLabel;
                            }
                        }
                    }
                    $childrenProducts[$sku]['isAvailable'] = $isAvailable;
                    $childrenProducts[$sku]['name'] = $child->getName() ?? '';
                    foreach ($childrenConfigurableAttributes as $rocketKey => $customAttributeToJson) {
                        $childrenProducts[$sku][$rocketKey] = $customAttributeToJson;
                    }
                    //$childrenProducts[$sku]['pictureUrl'] = !empty($configurableImageUrl) ? $configurableImageUrl : $this->getMediaBaseUrl($child);
                    $imageChild = $this->getMediaBaseUrl($child);
                    $childrenProducts[$sku]['pictureUrl'] = !empty($imageChild) ? $imageChild : $configurableImageUrl;
                    $childrenProducts[$sku]['price'] = $finalPriceValue;
                    $childrenProducts[$sku]['oldPrice'] = $normalPrice;
                }
            }
        }

        return [
            'keys' => $keys,
            'values' => $childrenProducts,
        ];
    }

    /**
     * @param $customRocketAttributes
     * @param $childConfigAttributeOption
     * @return int|string
     */
    private function filterCustomRocketAtrributes(array $customRocketAttributes, string $childConfigAttributeOption): string
    {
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
     * @param $allProducts
     * @return array
     */
    private function getConfigurableAttributeSwatchData($allProducts): array
    {
        if ($this->product && $allProducts) {
            $options = $this->getCustomOptions($allProducts);
            $attributeOptionsData = [];
            foreach ($this->product->getTypeInstance()->getConfigurableAttributes($this->product) as $attribute) {
                foreach ($attribute->getOptions() as $attributeOption) {
                    $optionId = $attributeOption['value_index'];
                    $productValue = isset($options[$attribute->getAttributeId()][$optionId]) ? $options[$attribute->getAttributeId()][$optionId] : [];
                    foreach ($productValue as $productId) {
                        $attributeCode = !empty($attribute->getProductAttribute()->getAttributeCode()) ? $attribute->getProductAttribute()->getAttributeCode() : "";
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
     * @param $allowedProducts
     * @return array
     */
    private function getCustomOptions($allowedProducts): array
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
     * @param $product
     * @return bool
     */
    private function checkStockStatus($product): bool
    {
        $stock = $this->stockData->execute($product->getSku());
        /** @var \Magento\Inventory\Model\SourceItem $stockInformation */
        $stockInformation = array_shift($stock);
        $stockStatus = !empty($stockInformation) && $stockInformation->getData("status") ? $stockInformation->getData("status") : 0;
        if ($stockStatus > 0) {
            return true;
        }

        return false;
    }

    /**
     * @return ProductInterface
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * @param ProductInterface $product
     * @return ProductConfigurableBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }
}
