<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Api\Data;

interface ProductConfigAttributesInterface
{

    public const ROCKET_ATTRIBUTE_ID = "rocket_attribute_id";

    public const STORE_ID_LIST = "store_id_list";

    public const ATTRIBUTE_ID_LIST = "attribute_id_list";

    public const CUSTOM_ATTRIBUTE_CODE = "custom_attribute_code";

    public const PRODUCT_TYPE = "product_type";

    public const PRODUCT_JSON_BODY = "product_json_body";

    public const CONDITIONS_SERIALIZED = "conditions";

    public const CREATED_AT = "created_at";

    public const UPDATED_AT = "updated_at";

    /**
     * Retrieve id of the rocket attribute.
     *
     * @return int|null
     */
    public function getRocketAttributeId(): ?string;

    /**
     * Set id of the rocket attribute.
     *
     * @param int $rocketAttributeId
     * @return $this
     */
    public function setRocketAttributeId($rocketAttributeId);

    /**
     * Retrieve a list of registered store id.
     *
     * @return string
     */
    public function getStoreIdList(): ?string;

    /**
     * Set a list of store id.
     *
     * @param string $storeIdList
     * @return $this
     */
    public function setStoreIdList($storeIdList);

    /**
     * Retrieve a list of product attributes IDs.
     *
     * @return string
     */
    public function getAttributeIdList(): ?string;

    /**
     * Set a list of product attributes IDs.
     *
     * @param string $attributeIdList
     * @return $this
     */
    public function setAttributeIdList($attributeIdList);

    /**
     * Retrieve the key string of a product attribute.
     *
     * @return string
     */
    public function getCustomAttributeCode(): ?string;

    /**
     * Set a key string for a product attribute.
     *
     * @param string $customAttributeCode
     * @return $this
     */
    public function setCustomAttributeCode($customAttributeCode);

    /**
     * Retrieve the selected product type.
     *
     * @return string
     */
    public function getProductType(): ?string;

    /**
     * Set a code string for a product type.
     *
     * @param string $productType
     * @return $this
     */
    public function setProductType($productType);

    /**
     * Retrieve the selected key string to use in the product JSON body.
     *
     * @return string
     */
    public function getProductJsonBody(): ?string;

    /**
     * Set a key string for a product in the JSON body.
     *
     * @param string $productJsonBody
     * @return $this
     */
    public function setProductJsonBody($productJsonBody);

    /**
     * Retrieve serialized conditions for product attributes.
     *
     * @return string
     */
    public function getConditionsSerialized(): ?string;

    /**
     * Set conditions for product attributes.
     *
     * @param string $conditionsSerialized
     * @return $this
     */
    public function setConditionsSerialized($conditionsSerialized);

    /**
     * get created date
     *
     * @return string
     */
    public function getCreatedAt(): ?string;

    /**
     * Set the date the row is created
     *
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt($createdAt);

    /**
     * Gets the updated-at timestamp for the row.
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
    public function setUpdatedAt($updatedAt);
}
