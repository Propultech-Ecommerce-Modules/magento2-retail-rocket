<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request;

use Linets\RetailRocket\Api\Enum\ProductTypeInterface as EnumProductType;
use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Linets\RetailRocket\Model\Builder\Request\Configurable\ProductConfigurableBuilder;
use Linets\RetailRocket\Model\Builder\Request\Simple\ProductSimpleBuilder;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\TypeFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\LocalizedException as Exception;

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
     * @var ProductConfigurableBuilder
     */
    private ProductConfigurableBuilder $productConfigurableBuilder;
    /**
     * @var ProductSimpleBuilder
     */
    private ProductSimpleBuilder $productSimpleBuilder;

    /**
     * ProductRequestBuilder constructor.
     * @param TypeFactory $productType
     * @param ProductConfigurableBuilder $productConfigurableBuilder
     * @param ProductSimpleBuilder $productSimpleBuilder
     */
    public function __construct(
        TypeFactory                $productType,
        ProductConfigurableBuilder $productConfigurableBuilder,
        ProductSimpleBuilder       $productSimpleBuilder
    ) {
        $this->productTypeFactory = $productType;
        $this->productConfigurableBuilder = $productConfigurableBuilder;
        $this->productSimpleBuilder = $productSimpleBuilder;
    }

    /**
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
     * @return array
     * @throws Exception
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    private function buildByProductType(): array
    {
        $currentProductType = $this->product->getTypeId();
        $result = [];
        switch ($currentProductType) {
            case EnumProductType::CONFIGURABLE === $currentProductType:
                $result = $this->productConfigurableBuilder->setProduct($this->product)->build();
                break;
            case EnumProductType::SIMPLE === $currentProductType:
                $result = $this->productSimpleBuilder->setProduct($this->product)->build();
                break;
            case EnumProductType::GROUPED === $currentProductType:
                // TODO: implement grouped product builder.
            case EnumProductType::BUNDLE === $currentProductType:
                // TODO: implement bundle product builder.
            case EnumProductType::DOWNLOADABLE === $currentProductType:
                // TODO: implement downloadable product builder.
            case EnumProductType::GIFTCARD === $currentProductType:
                // TODO: implement gift-card product builder.
            case EnumProductType::VIRTUAL === $currentProductType:
                // TODO: implement virtual product builder.
                break;
        }

        return $result;
    }

    /**
     * @return int
     */
    public function getRequestId(): int
    {
        return $this->requestId;
    }

    /**
     * @param int $requestId
     * @return ProductRequestBuilder
     */
    public function setRequestId(int $requestId): self
    {
        $this->requestId = $requestId;
        return $this;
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
     * @return ProductRequestBuilder
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }

    /**
     * @return array
     */
    private function getProductTypes(): array
    {
        $productTypeCollection = $this->productTypeFactory->create();
        $productTypeOptions = $productTypeCollection->getOptionArray();

        return $productTypeOptions ?? [];
    }
}
