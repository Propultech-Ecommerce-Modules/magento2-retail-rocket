<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Plugin\PushEvents\Catalog\Product;

use Magento\Framework\EntityManager\CallbackHandler;
use Magento\Framework\EntityManager\EntityManager;
use Magento\Catalog\Api\Data\ProductInterface;
use Linets\RetailRocket\Service\DeferredProducts;

class EntityManagerEvent
{
    /**
     * @var DeferredProducts
     */
    private DeferredProducts $deferredProducts;

    /**
     * EntityManagerEvent constructor.
     * @param DeferredProducts $deferredProducts
     */
    public function __construct(
        DeferredProducts $deferredProducts
    ) {
        $this->deferredProducts = $deferredProducts;
    }

    /**
     * Plugin after save entity product
     *
     * @param EntityManager $subject
     * @param object $entity
     * @return object
     */
    public function afterSave(EntityManager $subject, $entity): object
    {
        if ($entity instanceof ProductInterface) {
            $changeLog = $this->deferredProducts->saveCustomChangeLog($entity);
        }

        return $entity;
    }
}
