<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Plugin\PushEvents\Catalog\Product;

use Magento\Inventory\Model\ResourceModel\SourceItem\SaveMultiple;
use Magento\InventoryApi\Api\Data\SourceItemInterface;
use Magento\InventoryIndexer\Indexer\SourceItem\GetSourceItemIds;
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
     * SaveMultipleEvent constructor.
     * @param GetSourceItemIds $getSourceItemIds
     * @param DeferredProducts $deferredProducts
     */
    public function __construct(
        GetSourceItemIds $getSourceItemIds,
        DeferredProducts $deferredProducts
    ) {
        $this->getSourceItemIds = $getSourceItemIds;
        $this->deferredProducts = $deferredProducts;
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
        $total = count($sourceItems);
        if ($total) {
            $this->deferredProducts->saveSourceItemsToChangeLog($sourceItems, (int)$total);
        }
    }
}
