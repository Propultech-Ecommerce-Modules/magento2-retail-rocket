<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Plugin\PushEvents\Catalog\Product;

use Magento\Inventory\Model\ResourceModel\SourceItem\SaveMultiple;
use Magento\InventoryApi\Api\Data\SourceItemInterface;
use Magento\InventoryIndexer\Indexer\SourceItem\GetSourceItemIds;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Service\DeferredProducts;

class SaveMultipleEvent
{
    /**
     * @var GetSourceItemIds
     */
    private GetSourceItemIds $getSourceItemIds;
    /**
     * @var DeferredProducts
     */
    private DeferredProducts $deferredProducts;
    /**
     * @var Config
     */
    private Config $config;

    /**
     * SaveMultipleEvent constructor.
     *
     * @param GetSourceItemIds $getSourceItemIds
     * @param DeferredProducts $deferredProducts
     * @param Config $config
     */
    public function __construct(
        GetSourceItemIds $getSourceItemIds,
        DeferredProducts $deferredProducts,
        Config $config
    ) {
        $this->getSourceItemIds = $getSourceItemIds;
        $this->deferredProducts = $deferredProducts;
        $this->config = $config;
    }

    /**
     * Method afterExecute
     *
     * @param SaveMultiple $subject
     * @param void $result
     * @param SourceItemInterface[] $sourceItems
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterExecute(
        SaveMultiple $subject,
        $result,
        array $sourceItems
    ): void {
        if(!$this->config->isModuleEnabled() || !$this->config->isAutoPushEnabled()) {
            return;
        }

        $total = count($sourceItems);
        if ($total) {
            $this->deferredProducts->saveSourceItemsToChangeLog($sourceItems, (int)$total);
        }
    }
}
