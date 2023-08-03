<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Helper\Product;

use Magento\Framework\ObjectManagerInterface;
use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Linets\RetailRocket\Helper\Product\Type\ProductTypePoolInterface;
use Linets\RetailRocket\Model\Builder\Request\Simple\ProductSimpleBuilder;
use Linets\RetailRocket\Model\Builder\Request\Configurable\ProductConfigurableBuilder;
use Linets\RetailRocket\Model\Builder\BuilderProductTypeInterface;
use Linets\RetailRocket\Api\Enum\ProductTypeInterface as EnumProductType;

class ProductTypePool implements ProductTypePoolInterface
{
    public const DEFAULT_PRODUCT_TYPE = "default";

    private const BUILDER_CLASS_DEFAULT = [
        EnumProductType::SIMPLE => ProductSimpleBuilder::class,
        EnumProductType::CONFIGURABLE => ProductConfigurableBuilder::class,
        EnumProductType::VIRTUAL => BuilderProductTypeInterface::class,
        EnumProductType::BUNDLE => BuilderProductTypeInterface::class,
        EnumProductType::DOWNLOADABLE => BuilderProductTypeInterface::class,
        EnumProductType::GIFTCARD => BuilderProductTypeInterface::class,
        EnumProductType::GROUPED => BuilderProductTypeInterface::class,
        self::DEFAULT_PRODUCT_TYPE => BuilderProductTypeInterface::class,
    ];

    /**
     * @var ObjectManagerInterface
     */
    protected ObjectManagerInterface $_objectManager;

    /**
     * @var BuilderInterface[]
     */
    private array $_instances = [];

    /**
     * @var array
     */
    private array $instancesByProductBuilderType;

    /**
     * ProductTypePool constructor.
     * @param ObjectManagerInterface $_objectManager
     * @param array $instancesByProductBuilderType
     */
    public function __construct(
        ObjectManagerInterface $_objectManager,
        ?array $instancesByProductBuilderType = null
    ) {
        $this->_objectManager = $_objectManager;
        $this->instancesByProductBuilderType = $instancesByProductBuilderType ?? self::BUILDER_CLASS_DEFAULT;
    }

    /**
     * Method get instance by class name
     *
     * @param string $className
     * @return BuilderInterface
     * @throws \LogicException
     */
    public function get(string $className): BuilderInterface
    {
        if (!isset($this->_instances[$className])) {
            /** @var BuilderInterface $productBuilderInstance */
            $productBuilderInstance = $this->_objectManager->get($className);
            if (false ===
                $productBuilderInstance instanceof BuilderInterface
            ) {
                throw new \LogicException(
                    "{$className} doesn't implement " .
                    BuilderInterface::class
                );
            }
            $this->_instances[$className] = $productBuilderInstance;
        }
        return $this->_instances[$className];
    }

    /**
     * Method get instance by product type
     *
     * @param string $productType
     * @return string
     */
    public function getByProductType(string $productType): string
    {
        if (!isset($this->instancesByProductBuilderType[$productType])) {
            return $this->instancesByProductBuilderType[self::DEFAULT_PRODUCT_TYPE];
        }
        return $this->instancesByProductBuilderType[$productType];
    }
}
