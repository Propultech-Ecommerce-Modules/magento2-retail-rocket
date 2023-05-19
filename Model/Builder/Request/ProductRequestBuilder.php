<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request;

use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Framework\Exception\LocalizedException as Exception;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\TypeFactory;
use Linets\RetailRocket\Api\Enum\ProductType as EnumProductType;
use Linets\RetailRocket\Model\Builder\Request\Configurable\ProductConfigurableBuilder;
use Linets\RetailRocket\Model\Builder\Request\Simple\ProductSimpleBuilder;

class ProductRequestBuilder implements BuilderInterface {

    /**
     * @var int
     */
    private int $requestId = -1;
    /**
     * @var ProductInterface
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
        TypeFactory $productType,
        ProductConfigurableBuilder $productConfigurableBuilder,
        ProductSimpleBuilder $productSimpleBuilder
    ) {
        $this->productTypeFactory = $productType;
        $this->productConfigurableBuilder = $productConfigurableBuilder;
        $this->productSimpleBuilder = $productSimpleBuilder;
    }

    /**
     * @return array
     * @throws Exception
     */
    public function build(): array {
        $request = [];

        if ($this->requestId < 0 || empty($this->product)) {
            throw new Exception(
                __("The request has not enough parameters. Verify and try again.")
            );
        }

        $request = $this->BuildByProductType();

        return $request;
    }

    /**
     * @return array
     * @throws Exception
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    private function BuildByProductType(): array {
        $currentProductType = $this->product->getTypeId();
        switch ($currentProductType) {
            case EnumProductType::simple()->__toString() === $currentProductType :
                return $this->productSimpleBuilder->setProduct($this->product)->build();
            case EnumProductType::virtual()->__toString() === $currentProductType :
                break;
            case EnumProductType::bundle()->__toString() === $currentProductType :
                break;
            case EnumProductType::configurable()->__toString() === $currentProductType :
                return $this->productConfigurableBuilder->setProduct($this->product)->build();
            case EnumProductType::downloadable()->__toString() === $currentProductType :
                break;
            case EnumProductType::giftcard()->__toString() === $currentProductType :
                break;
            case EnumProductType::grouped()->__toString() === $currentProductType :
                break;
            default:
                return [];
        }

        return [];
    }

    /**
     * @return array
     */
    private function getProductTypes(): array {
        $productTypeCollection = $this->productTypeFactory->create();
        $productTypeOptions = $productTypeCollection->getOptionArray();

        return $productTypeOptions ?? [];
    }

    /**
     * @return int
     */
    public function getRequestId(): int {
        return $this->requestId;
    }

    /**
     * @param int $requestId
     * @return ProductRequestBuilder
     */
    public function setRequestId(int $requestId): self {
        $this->requestId = $requestId;
        return $this;
    }

    /**
     * @return ProductInterface
     */
    public function getProduct(): ProductInterface {
        return $this->product;
    }

    /**
     * @param ProductInterface $product
     * @return ProductRequestBuilder
     */
    public function setProduct(ProductInterface $product): self {
        $this->product = $product;
        return $this;
    }

}
