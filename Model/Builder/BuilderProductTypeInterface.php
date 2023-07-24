<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Catalog\Api\Data\ProductInterface;

interface BuilderProductTypeInterface extends BuilderInterface
{

    /**
     * The build method returns product information per product type.
     *
     * @return array
     */
    public function build(): array;

    /**
     * Method get product
     *
     * @return ProductInterface|null
     */
    public function getProduct(): ?ProductInterface;

    /**
     * Method set product
     *
     * @param ProductInterface|null $product
     * @return BuilderProductTypeInterface
     */
    public function setProduct(?ProductInterface $product): BuilderProductTypeInterface;

    /**
     * Method get store ID
     *
     * @return int|null
     */
    public function getStoreId(): ?int;

    /**
     * Method set store ID
     *
     * @param int $storeId
     * @return BuilderProductTypeInterface
     */
    public function setStoreId(?int $storeId): BuilderProductTypeInterface;
}
