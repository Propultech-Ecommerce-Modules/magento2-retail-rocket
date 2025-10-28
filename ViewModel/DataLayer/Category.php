<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel\DataLayer;

use Linets\RetailRocket\Api\ConfigInterface;
use Linets\RetailRocket\ViewModel\Configuration;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Category as CategoryModel;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\SerializerInterface;

class Category extends Configuration
{
    /**
     * @var Resolver
     */
    private Resolver $layerResolver;
    /**
     * @var CategoryRepositoryInterface
     */
    private CategoryRepositoryInterface $categoryRepository;

    /**
     * @param ConfigInterface $config
     * @param SerializerInterface $serializer
     * @param CategoryRepositoryInterface $categoryRepository
     * @param Resolver $layerResolver
     */
    public function __construct(
        ConfigInterface             $config,
        SerializerInterface         $serializer,
        CategoryRepositoryInterface $categoryRepository,
        Resolver                    $layerResolver
    ) {
        $this->layerResolver = $layerResolver;
        $this->categoryRepository = $categoryRepository;
        parent::__construct($config, $serializer);
    }

    /**
     * Get string path for current category if not blacklisted
     *
     * @return string
     * @throws NoSuchEntityException
     */
    public function getCategoryPath(): string
    {
        $categoryPath = '';
        $currentCategory = $this->layerResolver->get()->getCurrentCategory();
        $pathIds = $currentCategory->getPathIds();
        if (!$this->isBlackListed()) {
            $categoryPath = $this->getPath($pathIds);
        }

        return $categoryPath;
    }

    /**
     * Retrieves if current category is blacklisted
     *
     * @return bool
     * @throws NoSuchEntityException
     */
    public function isBlackListed(): bool
    {
        $blackList = $this->getCategoryBlackList();
        $currentCategory = $this->layerResolver->get()->getCurrentCategory();
        $pathIds = $currentCategory->getPathIds();
        return count(array_intersect($pathIds, $blackList)) > 0;
    }

    /**
     * Get string path for current category
     *
     * @param array $pathIds
     * @return string
     * @throws NoSuchEntityException
     */
    protected function getPath(array $pathIds): string
    {
        $storeRootCategoryId = $this->getRootCategoryId();
        $categoryPathsNames = [];

        foreach ($pathIds as $categoryId) {
            if (in_array($categoryId, [CategoryModel::TREE_ROOT_ID, $storeRootCategoryId])) {
                continue;
            }
            $categoryPathsNames[] = $this->categoryRepository->get($categoryId)->getName();
        }

        return implode('/', $categoryPathsNames);
    }
}
