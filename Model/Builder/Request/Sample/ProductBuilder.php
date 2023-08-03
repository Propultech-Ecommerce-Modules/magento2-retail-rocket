<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request\Sample;

use Linets\RetailRocket\Model\Builder\BuilderProductTypeInterface;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Exception\LocalizedException as Exception;

class ProductBuilder implements BuilderProductTypeInterface
{
    public const JSON_KEY_PRODUCT_DETAIL = "product_detail";
    public const JSON_KEY_PRODUCT_DETAIL_CHILDREN = "product_detail_children";

    /**
     * @var ProductInterface|null
     */
    private ?ProductInterface $product = null;
    /**
     * @var int
     */
    private ?int $storeId;

    /**
     * @inheritdoc
     *
     * @return array
     * @throws Exception
     */
    public function build(): array
    {
        $request = [];

        if (empty($this->product)) {
            throw new Exception( // @codingStandardsIgnoreLine
                __("The request does not have enough parameters. Please verify and try again.")
            );
        }

        //These keys are called in the frontend area, so we have added them to avoid exceptions.
        $request[self::JSON_KEY_PRODUCT_DETAIL] = [];
        $request[self::JSON_KEY_PRODUCT_DETAIL_CHILDREN] = [];

        return $request;
    }

    /**
     * Method get product
     *
     * @return ProductInterface|null
     */
    public function getProduct(): ?ProductInterface
    {
        return $this->product;
    }

    /**
     * Method set product
     *
     * @param ProductInterface|null $product
     * @return BuilderProductTypeInterface
     */
    public function setProduct(?ProductInterface $product): BuilderProductTypeInterface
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
     * @return BuilderProductTypeInterface
     */
    public function setStoreId(?int $storeId): BuilderProductTypeInterface
    {
        $this->storeId = $storeId;
        return $this;
    }
}
