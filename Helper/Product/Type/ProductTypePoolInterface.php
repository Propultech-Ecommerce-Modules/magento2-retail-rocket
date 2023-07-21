<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Helper\Product\Type;

use Linets\RetailRocket\Model\Builder\BuilderInterface;

interface ProductTypePoolInterface
{

    /**
     * Method get instance by class name
     *
     * @param string $className
     * @return BuilderInterface
     * @throws \LogicException
     */
    public function get(string $className): BuilderInterface;

    /**
     * Method get instance by product type
     *
     * @param string $productType
     * @return string
     */
    public function getByProductType(string $productType): string;
}
