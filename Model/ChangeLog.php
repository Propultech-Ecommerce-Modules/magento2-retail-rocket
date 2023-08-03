<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\DataObject\IdentityInterface;
use Linets\RetailRocket\Api\Data\ChangeLogInterface;

class ChangeLog extends AbstractModel implements
    ChangeLogInterface,
    IdentityInterface
{
    public const CACHE_TAG = 'linets_retail_rocket_change_log';

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init(\Linets\RetailRocket\Model\ResourceModel\ChangeLog::class);
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * Retrieve the ID of the change log row.
     *
     * @return string|null
     */
    public function getProductChangeId(): ?string
    {
        return $this->getData(self::PRODUCT_CHANGE_ID);
    }

    /**
     * Set the ID of the change log data.
     *
     * @param string $productChangeId
     * @return ChangeLogInterface
     */
    public function setProductChangeId(string $productChangeId): ChangeLogInterface
    {
        $this->setData(self::PRODUCT_CHANGE_ID, $productChangeId);
        return $this;
    }

    /**
     * Retrieve the entity ID for a registered product.
     *
     * @return string|null
     */
    public function getProductEntityId(): ?string
    {
        return $this->getData(self::ENTITY_ID);
    }

    /**
     * Set the status data for a registered product.
     *
     * @param int $entityId
     * @return ChangeLogInterface
     */
    public function setProductEntityId(int $entityId): ChangeLogInterface
    {
        $this->setData(self::ENTITY_ID, $entityId);
        return $this;
    }

    /**
     * Retrieve the SKU for a registered product.
     *
     * @return string|null
     */
    public function getSku(): ?string
    {
        return $this->getData(self::SKU);
    }

    /**
     * Set the SKU for a registered product.
     *
     * @param string $sku
     * @return ChangeLogInterface
     */
    public function setSku(string $sku): ChangeLogInterface
    {
        $this->setData(self::SKU, $sku);
        return $this;
    }

    /**
     * Retrieve the current status of the registered product.
     *
     * @return int|null
     */
    public function getProductStatus(): ?int
    {
        return $this->getData(self::PRODUCT_STATUS);
    }

    /**
     * Set the status data for a registered product.
     *
     * @param int $productStatus
     * @return ChangeLogInterface
     */
    public function setProductStatus(int $productStatus): ChangeLogInterface
    {
        $this->setData(self::PRODUCT_STATUS, $productStatus);
        return $this;
    }

    /**
     * Retrieve the product type.
     *
     * @return string|null
     */
    public function getTypeId(): ?string
    {
        return $this->getData(self::TYPE_ID);
    }

    /**
     * Set the product type.
     *
     * @param string $typeId
     * @return ChangeLogInterface
     */
    public function setTypeId(string $typeId): ChangeLogInterface
    {
        $this->setData(self::TYPE_ID, $typeId);
        return $this;
    }

    /**
     * Retrieve the quantity of the current product.
     *
     * @return int|null
     */
    public function getQty(): ?int
    {
        return $this->getData(self::QTY);
    }

    /**
     * Set the quantity of the current product.
     *
     * @param int $qty
     * @return ChangeLogInterface
     */
    public function setQty(int $qty): ChangeLogInterface
    {
        $this->setData(self::QTY, $qty);
        return $this;
    }

    /**
     * Check if the product is ready for assignment in bulk operations.
     *
     * @return int|null
     */
    public function getReadyForBulk(): ?int
    {
        return $this->getData(self::READY_FOR_BULK);
    }

    /**
     * Retrieve the status for the bulk operation of the current product.
     *
     * @param int $readyForBulk
     * @return ChangeLogInterface
     */
    public function setReadyForBulk(int $readyForBulk): ChangeLogInterface
    {
        $this->setData(self::READY_FOR_BULK, $readyForBulk);
        return $this;
    }

    /**
     * Retrieve the creation date.
     *
     * @return string|null
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * Set the creation date for the row.
     *
     * @param string $createdAt
     * @return ChangeLogInterface
     */
    public function setCreatedAt(string $createdAt): ChangeLogInterface
    {
        $this->setData(self::CREATED_AT, $createdAt);
        return $this;
    }

    /**
     * Retrieve the updated-at timestamp for the row.
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * Set the last update date and time.
     *
     * @param string $updatedAt
     * @return ChangeLogInterface
     */
    public function setUpdatedAt(string $updatedAt): ChangeLogInterface
    {
        $this->setData(self::UPDATED_AT, $updatedAt);
        return $this;
    }
}
