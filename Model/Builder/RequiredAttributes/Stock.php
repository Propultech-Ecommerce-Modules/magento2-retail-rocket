<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\RequiredAttributes;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Inventory\Model\SourceItem\Command\GetSourceItemsBySku;

class Stock
{

    /**
     * @var \Magento\Catalog\Model\Product
     */
    private ?ProductInterface $product = null;
    /**
     * @var GetSourceItemsBySku
     */
    private GetSourceItemsBySku $stockData;
    /**
     * @var bool
     */
    private bool $stockStatus = false;

    /**
     * Stock constructor.
     * @param GetSourceItemsBySku $stockData
     */
    public function __construct(
        GetSourceItemsBySku $stockData
    ) {
        $this->stockData = $stockData;
    }

    /**
     * Method getData
     *
     * @return bool
     */
    public function getData(): bool
    {
        $this->checkStockStatus();
        return $this->isStockStatus();
    }

    /**
     * Method checkStockStatus
     *
     * @return void
     */
    private function checkStockStatus(): void
    {
        $qty = 0;
        $stock = $this->stockData->execute($this->product->getSku());
        /** @var \Magento\Inventory\Model\SourceItem $stockInformation */
        $stockInformation = count($stock) ? reset($stock) : [];
        $stockStatus = !empty($stockInformation) && $stockInformation->getData("status") ?
            $stockInformation->getData("status") : 0;
        if ((int)$stockStatus > 0) {
            $qty = $stockInformation->getData("quantity") ?? 0;
        }
        $this->setStockStatus((int)$qty > 0);
    }

    /**
     * Method isStockStatus
     *
     * @return bool
     */
    public function isStockStatus(): bool
    {
        return $this->stockStatus;
    }

    /**
     * Method setStockStatus
     *
     * @param bool $stockStatus
     * @return Stock
     */
    public function setStockStatus(bool $stockStatus): self
    {
        $this->stockStatus = $stockStatus;
        return $this;
    }

    /**
     * Method getProduct
     *
     * @return \Magento\Catalog\Model\Product
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * Method setProduct
     *
     * @param \Magento\Catalog\Model\Product $product
     * @return Stock
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }
}
