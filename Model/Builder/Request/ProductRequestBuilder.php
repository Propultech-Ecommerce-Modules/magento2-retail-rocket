<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\TypeFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\LocalizedException as Exception;
use Linets\RetailRocket\Helper\Product\ProductTypePool;
use Linets\RetailRocket\Model\Builder\BuilderProductTypeInterface;

class ProductRequestBuilder implements BuilderInterface
{

    /**
     * @var int
     */
    private int $requestId = -1;
    /**
     * @var ProductInterface|null
     */
    private ?ProductInterface $product = null;
    /**
     * @var TypeFactory
     */
    private TypeFactory $productTypeFactory;
    /**
     * @var ProductTypePool
     */
    private $productBuilderTypePool;
    /**
     * @var int
     */
    private ?int $storeId;

    /**
     * ProductRequestBuilder constructor.
     * @param TypeFactory $productType
     * @param ProductTypePool $productBuilderTypePool
     */
    public function __construct(
        TypeFactory                $productType,
        ProductTypePool            $productBuilderTypePool
    ) {
        $this->productTypeFactory = $productType;
        $this->productBuilderTypePool = $productBuilderTypePool;
    }

    /**
     * Method build
     *
     * @return array
     * @throws Exception
     */
    public function build(): array
    {

        if ($this->requestId < 0 || empty($this->product)) {
            throw new LocalizedException(
                __("The request has not enough parameters. Verify and try again.")
            );
        }

        return $this->buildByProductType();
    }

    /**
     * Method build by product type
     *
     * @return array
     */
    private function buildByProductType(): array
    {
        $currentProductType = $this->product->getTypeId();
        $builderClass = $this->productBuilderTypePool->getByProductType($currentProductType);
        /** @var BuilderProductTypeInterface $builder */
        $builder = $this->productBuilderTypePool->get($builderClass);
        if (empty($this->storeId)) {
            return $builder->setProduct($this->product)->build();
        }

        return $builder->setProduct($this->product)->setStoreId((int)$this->storeId)->build();
    }

    /**
     * Method get request ID
     *
     * @return int
     */
    public function getRequestId(): int
    {
        return $this->requestId;
    }

    /**
     * Method set request ID
     *
     * @param int $requestId
     * @return ProductRequestBuilder
     */
    public function setRequestId(int $requestId): self
    {
        $this->requestId = $requestId;
        return $this;
    }

    /**
     * Method get product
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
     * @return ProductRequestBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }

    /**
     * Method get store ID
     *
     * @return int
     */
    public function getStoreId(): ?int
    {
        return $this->storeId;
    }

    /**
     * Method set store ID
     *
     * @param int $storeId
     * @return ProductRequestBuilder
     */
    public function setStoreId(?int $storeId): self
    {
        $this->storeId = $storeId;
        return $this;
    }

    /**
     * Method get product types
     *
     * @return array
     */
    private function getProductTypes(): array
    {
        $productTypeCollection = $this->productTypeFactory->create();
        $productTypeOptions = $productTypeCollection->getOptionArray();

        return $productTypeOptions ?? [];
    }
}
