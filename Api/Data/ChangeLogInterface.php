<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Api\Data;

/**
 * Interface ChangeLogInterface
 *
 * @api
 */
interface ChangeLogInterface
{

    public const PRODUCT_CHANGE_ID = "product_change_id";
    public const ENTITY_ID = "product_entity_id";
    public const SKU = "sku";
    public const PRODUCT_STATUS = "product_status";
    public const TYPE_ID = "type_id";
    public const QTY = "qty";
    public const READY_FOR_BULK = "ready_for_bulk";
    public const CREATED_AT = "created_at";
    public const UPDATED_AT = "updated_at";
    public const READY_FOR_BULK_PENDING = 2;
    public const READY_FOR_BULK_DONE = 1;

    /**
     * Retrieve the ID of the change log row.
     *
     * @return string|null
     */
    public function getProductChangeId(): ?string;

    /**
     * Set the ID of the change log data.
     *
     * @param string $productChangeId
     * @return $this
     */
    public function setProductChangeId(string $productChangeId): self;

    /**
     * Retrieve the entity ID for a registered product.
     *
     * @return string
     */
    public function getProductEntityId(): ?string;

    /**
     * Set the data for a registered product.
     *
     * @param int $entityId
     * @return $this
     */
    public function setProductEntityId(int $entityId): self;

    /**
     * Retrieve the SKU for a registered product.
     *
     * @return string
     */
    public function getSku(): ?string;

    /**
     * Set the SKU for a registered product.
     *
     * @param string $sku
     * @return $this
     */
    public function setSku(string $sku): self;

    /**
     * Retrieve the current status of the registered product.
     *
     * @return int|null
     */
    public function getProductStatus(): ?int;

    /**
     * Set the data for a registered product.
     *
     * @param int $productStatus
     * @return $this
     */
    public function setProductStatus(int $productStatus): self;

    /**
     * Retrieve the product type.
     *
     * @return string
     */
    public function getTypeId(): ?string;

    /**
     * Set the product type.
     *
     * @param string $typeId
     * @return $this
     */
    public function setTypeId(string $typeId): self;

    /**
     * Retrieve the quantity of the current product.
     *
     * @return int|null
     */
    public function getQty(): ?int;

    /**
     * Set the quantity of the current product.
     *
     * @param int $qty
     * @return $this
     */
    public function setQty(int $qty): self;

    /**
     * Check if the product is ready for assignment in bulk operations.
     *
     * @return int|null
     */
    public function getReadyForBulk(): ?int;

    /**
     * Retrieve the status for the bulk operation of the current product.
     *
     * @param int $readyForBulk
     * @return $this
     */
    public function setReadyForBulk(int $readyForBulk): self;

    /**
     * Retrieve the creation date.
     *
     * @return string
     */
    public function getCreatedAt(): ?string;

    /**
     * Set the creation date for the row.
     *
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt(string $createdAt): self;

    /**
     * Retrieve the updated-at timestamp for the row.
     *
     * @return string Updated-at timestamp.
     */
    public function getUpdatedAt(): ?string;

    /**
     * Set the last update date and time.
     *
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt(string $updatedAt): self;
}
