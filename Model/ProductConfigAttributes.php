<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model;

use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface;
use Magento\CatalogRule\Model\Rule\Action\CollectionFactory;
use Magento\CatalogRule\Model\Rule\Condition\CombineFactory;
use Magento\Framework\Api\AttributeValueFactory;
use Magento\Framework\Api\ExtensionAttributesFactory;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Rule\Model\AbstractModel;
use Magento\Rule\Model\Action\Collection as RuleCollection;
use Magento\Rule\Model\Condition\Combine;

/**
 * Class ProductConfigAttributes
 */
class ProductConfigAttributes extends AbstractModel implements
    ProductConfigAttributesInterface,
    IdentityInterface
{

    public const CACHE_TAG = 'linets_retail_rocket_attributes';

    /**
     * @var CombineFactory
     */
    public CombineFactory $condCombineFactory;

    /**
     * @var CollectionFactory
     */
    public CollectionFactory $condProdCombineF;

    public function __construct(
        Context                    $context,
        Registry                   $registry,
        FormFactory                $formFactory,
        TimezoneInterface          $localeDate,
        CombineFactory             $condCombineFactory,
        CollectionFactory          $condProdCombineF,
        AbstractResource           $resource = null,
        AbstractDb                 $resourceCollection = null,
        array                      $data = [],
        ExtensionAttributesFactory $extensionFactory = null,
        AttributeValueFactory      $customAttributeFactory = null,
        Json                       $serializer = null
    ) {
        $this->condCombineFactory = $condCombineFactory;
        $this->condProdCombineF = $condProdCombineF;
        parent::__construct($context, $registry, $formFactory, $localeDate, $resource, $resourceCollection, $data, $extensionFactory, $customAttributeFactory, $serializer);
    }

    /**
     * @param string $formName
     * @return string
     */
    public function getConditionsFieldSetId($formName = ''): string
    {
        return $formName . 'rule_conditions_fieldset_' . $this->getId();
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * @return int|mixed|null
     */
    public function getRocketAttributeId(): ?string
    {
        return $this->getData(self::ROCKET_ATTRIBUTE_ID);
    }

    /**
     * @param int $rocketAttributeId
     * @return $this|ProductConfigAttributesInterface
     */
    public function setRocketAttributeId($rocketAttributeId): self
    {
        $this->setData(self::ROCKET_ATTRIBUTE_ID, $rocketAttributeId);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getStoreIdList(): ?string
    {
        return $this->getData(self::STORE_ID_LIST);
    }

    /**
     * @param string $storeIdList
     * @return $this|ProductConfigAttributesInterface
     */
    public function setStoreIdList($storeIdList): self
    {
        $this->setData(self::STORE_ID_LIST, $storeIdList);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getAttributeIdList(): ?string
    {
        return $this->getData(self::ATTRIBUTE_ID_LIST);
    }

    /**
     * @param string $attributeIdList
     * @return $this|ProductConfigAttributesInterface
     */
    public function setAttributeIdList($attributeIdList): self
    {
        $this->setData(self::ATTRIBUTE_ID_LIST, $attributeIdList);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getCustomAttributeCode(): ?string
    {
        return $this->getData(self::CUSTOM_ATTRIBUTE_CODE);
    }

    /**
     * @param string $customAttributeCode
     * @return $this|ProductConfigAttributesInterface
     */
    public function setCustomAttributeCode($customAttributeCode): self
    {
        $this->setData(self::CUSTOM_ATTRIBUTE_CODE, $customAttributeCode);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getProductType(): ?string
    {
        return $this->getData(self::PRODUCT_TYPE);
    }

    /**
     * @param string $productType
     * @return $this|ProductConfigAttributesInterface
     */
    public function setProductType($productType): self
    {
        $this->setData(self::PRODUCT_TYPE, $productType);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getProductJsonBody(): ?string
    {
        return $this->getData(self::PRODUCT_JSON_BODY);
    }

    /**
     * @param string $productJsonBody
     * @return $this|ProductConfigAttributesInterface
     */
    public function setProductJsonBody($productJsonBody): self
    {
        $this->setData(self::PRODUCT_JSON_BODY, $productJsonBody);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getConditionsSerialized(): ?string
    {
        return $this->getData(self::CONDITIONS_SERIALIZED);
    }

    /**
     * @param string $conditionsSerialized
     * @return $this|ProductConfigAttributesInterface
     */
    public function setConditionsSerialized($conditionsSerialized): self
    {
        $this->setData(self::CONDITIONS_SERIALIZED, $conditionsSerialized);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @param string $createdAt
     * @return $this|ProductConfigAttributesInterface
     */
    public function setCreatedAt($createdAt): self
    {
        $this->setData(self::CREATED_AT, $createdAt);
        return $this;
    }

    /**
     * @return mixed|string
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @param string $updatedAt
     * @return $this|ProductConfigAttributesInterface
     */
    public function setUpdatedAt($updatedAt): self
    {
        $this->setData(self::UPDATED_AT, $updatedAt);
        return $this;
    }

    /**
     * Getter for rule combine conditions instance
     *
     * @return \Magento\Rule\Model\Condition\Combine
     */
    public function getConditionsInstance(): Combine
    {
        return $this->condCombineFactory->create();
    }

    /**
     * Getter for rule actions collection instance
     *
     * @return \Magento\Rule\Model\Action\Collection
     */
    public function getActionsInstance(): RuleCollection
    {
        return $this->condProdCombineF->create();
    }

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        parent::_construct();
        $this->_init(ResourceModel\ProductConfigAttributes::class);
        $this->setIdFieldName(self::ROCKET_ATTRIBUTE_ID);
    }
}
