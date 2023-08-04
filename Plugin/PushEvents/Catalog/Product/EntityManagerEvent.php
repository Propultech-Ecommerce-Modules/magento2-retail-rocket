<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Plugin\PushEvents\Catalog\Product;

use Magento\Framework\EntityManager\CallbackHandler;
use Magento\Framework\EntityManager\EntityManager;
use Magento\Catalog\Api\Data\ProductInterface;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Service\DeferredProducts;

class EntityManagerEvent
{
    /**
     * @var DeferredProducts
     */
    private DeferredProducts $deferredProducts;
    /**
     * @var Config
     */
    private Config $config;

    /**
     * EntityManagerEvent constructor.
     *
     * @param DeferredProducts $deferredProducts
     * @param Config $config
     */
    public function __construct(
        DeferredProducts $deferredProducts,
        Config $config
    ) {
        $this->deferredProducts = $deferredProducts;
        $this->config = $config;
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
        if(!$this->config->isModuleEnabled() || !$this->config->isAutoPushEnabled()) {
            return $entity;
        }

        if ($entity instanceof ProductInterface) {
            $changeLog = $this->deferredProducts->saveCustomChangeLog($entity);
        }

        return $entity;
    }
}
