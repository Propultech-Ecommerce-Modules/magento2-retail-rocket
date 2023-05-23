<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Simple;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Catalog\Model\ProductFactory;
use Magento\Inventory\Model\SourceItem\Command\GetSourceItemsBySku;
use Linets\RetailRocket\Service\RRocketProductAttributes;
use Magento\Store\Model\StoreManagerInterface;
use Linets\RetailRocket\Model\Builder\Images;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollection;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Api\Enum\SimpleJsonBody;
use Magento\Catalog\Api\CategoryRepositoryInterface;

class ProductSimpleBuilder implements BuilderInterface
{

    private const PRODUCT_IMAGE_ID = "product_page_main_image_default";
    private const PRODUCT_IMAGE_ID_FALLBACK = "medium_image_url";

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
     * @var GetSourceItemsBySku
     */
    private GetSourceItemsBySku $stockData;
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
     * @var CategoryCollection
     */
    private CategoryCollection $categoryCollectionFactory;
    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var CategoryRepositoryInterface
     */
    private CategoryRepositoryInterface $categoryRepository;

    /**
     * SimpleRequestBuilder constructor.
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     * @param GetSourceItemsBySku $stockData
     * @param RRocketProductAttributes $rocketProductAttributes
     * @param StoreManagerInterface $storeManager
     * @param Images $images
     * @param CategoryCollection $categoryCollectionFactory
     * @param Config $config
     * @param CategoryRepositoryInterface $categoryRepository
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        ProductFactory $productFactory,
        GetSourceItemsBySku $stockData,
        RRocketProductAttributes $rocketProductAttributes,
        StoreManagerInterface $storeManager,
        Images $images,
        CategoryCollection $categoryCollectionFactory,
        Config $config,
        CategoryRepositoryInterface $categoryRepository
    ) {
        $this->productRepository = $productRepository;
        $this->productFactory = $productFactory;
        $this->stockData = $stockData;
        $this->rocketProductAttributes = $rocketProductAttributes;
        $this->storeManager = $storeManager;
        $this->images = $images;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->config = $config;
        $this->categoryRepository = $categoryRepository;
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
        $simplePrices = $this->getSimplePrice();
        $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL] = [
            "id" => $this->product->getEntityId(),
            "name" => html_entity_decode($this->product->getName()),
            "price" => $simplePrices["withDiscount"] ? $simplePrices["finalPrice"] : $simplePrices["price"],
            "pictureUrl" => $this->getMediaBaseUrl($this->product),
            "url" => $this->product->isVisibleInSiteVisibility() ? $this->product->getProductUrl() : null,
            "isAvailable" => $this->checkStockStatus($this->product),
            "categoryPaths" => $this->getCategoryMainPath($this->product),
            "description" => !empty($this->product->getShortDescription()) ? html_entity_decode($this->product->getShortDescription()) : "",
            "oldPrice" => $simplePrices["price"],
        ];

        $insertAfterKey = "description";
        $arrayCustomAttributes = $this->setCustomSimpleAttributes($rocketAttributes);
        $insertAfterPosition = array_search($insertAfterKey, array_keys($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL])) + 1;
        $firstPart = array_slice($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL], 0, $insertAfterPosition);
        $secondPart = array_slice($request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL], $insertAfterPosition);
        $request[SimpleJsonBody::SIMPLE_PRODUCT_DETAIL] = array_merge($firstPart, $arrayCustomAttributes, $secondPart);

        $customParams = $this->setSimpleParamsAttributes($rocketAttributes);
        if (count($customParams) > 0) {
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
     * @return array
     */
    private function getSimplePrice(): array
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
     * @return array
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
