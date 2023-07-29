<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\RequiredAttributes;

use Linets\RetailRocket\Model\Config;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Api\Data\CategoryInterface;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\ResourceModel\Category\Collection;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

class Category
{

    /**
     * @var ProductInterface|null
     */
    private ?ProductInterface $product = null;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;
    /**
     * @var Config
     */
    private Config $config;
    /**
     * @var CategoryRepositoryInterface
     */
    private CategoryRepositoryInterface $categoryRepository;
    /**
     * @var CategoryCollectionFactory
     */
    private CategoryCollectionFactory $categoryCollectionFactory;
    /**
     * @var int
     */
    private ?int $storeId;

    /**
     * Category constructor.
     *
     * @param StoreManagerInterface $storeManager
     * @param Config $config
     * @param CategoryRepositoryInterface $categoryRepository
     * @param CategoryCollectionFactory $categoryCollectionFactory
     */
    public function __construct(
        StoreManagerInterface       $storeManager,
        Config                      $config,
        CategoryRepositoryInterface $categoryRepository,
        CategoryCollectionFactory   $categoryCollectionFactory
    ) {
        $this->storeManager = $storeManager;
        $this->config = $config;
        $this->categoryRepository = $categoryRepository;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    /**
     * Method getData
     *
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getData(): array
    {
        $categories = [];
        try {
            return $this->getCategoryMainPath();
        } catch (NoSuchEntityException $e) {
            return $categories;
        }
    }

    /**
     * Method getCategoryMainPath
     *
     * @return array
     * @throws NoSuchEntityException|\Magento\Framework\Exception\LocalizedException
     */
    private function getCategoryMainPath(): array
    {
        $result = [];
        $categoryMain = $this->getCategoriesFullPathName($this->product);
        foreach ($categoryMain as $category) {
            $result[] = $category;
        }
        $checkResult = $this->removeToExchangeCategories($result);

        return $checkResult;
    }

    /**
     * Method getCategoriesFullPathName
     *
     * @return mixed
     * @throws NoSuchEntityException|\Magento\Framework\Exception\LocalizedException
     */
    private function getCategoriesFullPathName(): array
    {
        $storeId = empty($this->storeId) ?
            $this->storeManager->getStore()->getStoreId() : $this->storeId;
        $rootCategoryId = $this->storeManager->getStore($storeId)->getRootCategoryId();
        $fullPathCategories = [];
        $categoryIds = $this->removeBlackListedCategories();
        if (is_array($categoryIds) && count($categoryIds) > 0 && $storeId > 0) {
            $collection = $this->categoryCollectionFactory->create();
            $collection->addAttributeToSelect('path')
                ->addAttributeToFilter('is_active', 1)
                ->setStoreId($storeId)
                ->addAttributeToFilter('path', ['like' => "1/{$rootCategoryId}/%"])
                ->addAttributeToFilter('entity_id', ['in' => $categoryIds])
                ->addAttributeToSort('level', 'desc');

            // Retrieve full path Id of each product category
            $fullPathCategories = $this->retrieveFullPathId($collection, (int)$storeId, (int)$rootCategoryId);
        } else {
            return [];
        }

        return $this->getOnlyDeepestCategories($fullPathCategories);
    }

    /**
     * Method removeBlackListedCategories
     *
     * @return array
     * @throws NoSuchEntityException
     */
    private function removeBlackListedCategories(): array
    {
        $productCategoryIds = $this->product->getCategoryIds();
        $blackList = $this->config->getCategoriesBlackListIds();
        $categoryIds = [];
        foreach ($productCategoryIds as $categoryId) {
            if (!in_array($categoryId, $blackList)) {
                $category = $this->getCategoryById((int)$categoryId);
                $categoryPath = !empty($category) ? $category->getPath() : null;

                if (empty($categoryPath) || !$this->hasForbiddenCategory($categoryPath, $blackList)) {
                    $categoryIds[] = $categoryId;
                }
            }
        }

        return $categoryIds;
    }

    /**
     * Method getCategoryById
     *
     * @param int $categoryId
     * @return \Magento\Catalog\Api\Data\CategoryInterface|null
     */
    private function getCategoryById(int $categoryId): ?CategoryInterface
    {
        try {
            $category = $this->categoryRepository->get($categoryId);
        } catch (NoSuchEntityException $e) {
            $category = null;
        }

        return $category;
    }

    /**
     * Method hasForbiddenCategory
     *
     * @param string $categoryPath
     * @param array $blackList
     * @return bool
     */
    private function hasForbiddenCategory(?string $categoryPath, array $blackList): bool
    {
        $arrayCategoryPathId = explode('/', $categoryPath);
        foreach ($arrayCategoryPathId as $categoryFromPathId) {
            if (in_array($categoryFromPathId, $blackList)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Method retrieveFullPathId
     *
     * @param \Magento\Catalog\Model\ResourceModel\Category\Collection $collection
     * @param int $storeId
     * @param int $rootCategoryId
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function retrieveFullPathId(Collection $collection, int $storeId, int $rootCategoryId): array
    {
        $categories = [];
        foreach ($collection ?? [] as $productCategory) {
            $pathIds = explode('/', $productCategory->getPath());
            array_shift($pathIds);
            if (is_array($pathIds) && count($pathIds) > 0) {
                $collectionProductCategories = $this->categoryCollectionFactory->create();
                $collectionProductCategories->addAttributeToSelect('name')
                    ->addAttributeToFilter('is_active', 1)
                    ->setStoreId($storeId)
                    ->addAttributeToFilter('entity_id', ['in' => $pathIds])
                    ->addAttributeToFilter('entity_id', ['neq' => $rootCategoryId])
                    ->addAttributeToSort('level', 'asc');

                // Retrieve full path name of each product category
                $categoryName = '';
                foreach ($collectionProductCategories ?? [] as $pathCategories) {
                    $categoryName .= $pathCategories->getName() . '/';
                }
                $categories[] = rtrim($categoryName, '/');
            }
        }

        return $categories;
    }

    /**
     * It retrieves the deepest category with the same nodes.
     *
     * @param array $categories
     * @return array
     */
    private function getOnlyDeepestCategories(array $categories): array
    {
        $longestPath = [];
        foreach ($categories as $category) {
            $isLongestPath = true;
            foreach ($categories as $compareCategory) {
                if ($category !== $compareCategory && strpos($compareCategory, $category) === 0) {
                    $isLongestPath = false;
                    break;
                }
            }
            if ($isLongestPath) {
                $longestPath[] = $category;
            }
        }

        return $longestPath;
    }

    /**
     * Method removeToExchangeCategories
     *
     * @param array $categories
     * @return array
     */
    private function removeToExchangeCategories(array $categories): array
    {
        $filteredCategories = [];
        foreach ($categories as $category) {
            $isDuplicate = false;
            foreach ($filteredCategories as $filteredCategory) {
                if ($this->canExchange($category, $filteredCategory)) {
                    $isDuplicate = true;
                    break;
                }
            }
            if (!$isDuplicate) {
                $filteredCategories[] = $category;
            }
        }

        return $filteredCategories;
    }

    /**
     * Method canExchange
     *
     * @param string $category1
     * @param string $category2
     * @return bool
     */
    private function canExchange(string $category1, string $category2): bool
    {
        $path1 = explode('/', $category1);
        $path2 = explode('/', $category2);
        $path1Length = count($path1);
        $path2Length = count($path2);
        if ($path1Length !== $path2Length) {
            return false;
        }
        sort($path1);
        sort($path2);
        for ($i = 0; $i < $path1Length; $i++) {
            if ($path1[$i] !== $path2[$i]) {
                return false;
            }
        }

        return true;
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
     * @param ProductInterface $product
     * @return Category
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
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
     * @return Category
     */
    public function setStoreId(?int $storeId): self
    {
        $this->storeId = $storeId;
        return $this;
    }
}
