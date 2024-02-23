<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Service;

use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface;
use Linets\RetailRocket\Api\Enum\ConfigurableJsonBodyInterface;
use Linets\RetailRocket\Api\Enum\ProductTypeInterface as EnumProductType;
use Linets\RetailRocket\Api\Enum\SimpleJsonBodyInterface;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Magento\Catalog\Api\Data\ProductAttributeInterface;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\Source\SpecificSourceInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use Magento\Framework\Api\FilterBuilder;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\SortOrder;
use Magento\Framework\Api\SortOrderBuilder;
use Magento\Store\Model\Store;

class RRocketProductAttributes
{

    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $repository;
    /**
     * @var FilterBuilder
     */
    private FilterBuilder $filterBuilder;
    /**
     * @var SearchCriteriaBuilder
     */
    private SearchCriteriaBuilder $searchCriteriaBuilder;
    /**
     * @var SortOrderBuilder
     */
    private SortOrderBuilder $sortOrderBuilder;
    /**
     * @var AttributeRepositoryInterface
     */
    private AttributeRepositoryInterface $attributeRepository;
    /**
     * @var Config
     */
    private Config $eavConfig;

    /**
     * RRocketProductAttributes constructor.
     * @param ProductConfigAttributesRepositoryInterface $repository
     * @param FilterBuilder $filterBuilder
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param SortOrderBuilder $sortOrderBuilder
     * @param AttributeRepositoryInterface $attributeRepository
     * @param Config $eavConfig
     */
    public function __construct(
        ProductConfigAttributesRepositoryInterface $repository,
        FilterBuilder                              $filterBuilder,
        SearchCriteriaBuilder                      $searchCriteriaBuilder,
        SortOrderBuilder                           $sortOrderBuilder,
        AttributeRepositoryInterface               $attributeRepository,
        Config                                     $eavConfig
    )
    {
        $this->repository = $repository;
        $this->filterBuilder = $filterBuilder;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->sortOrderBuilder = $sortOrderBuilder;
        $this->attributeRepository = $attributeRepository;
        $this->eavConfig = $eavConfig;
    }

    /**
     * Method get attribute by store
     *
     * @param string $field
     * @param mixed $value
     * @param array $storeList
     * @return array|mixed|string
     */
    public function getAttributeByStore(string $field, $value, array $storeList = [Store::DEFAULT_STORE_ID])
    {
        if (!empty($field) && !empty($value)) {
            $sortOrder = $this->sortOrderBuilder->setField(ProductConfigAttributesInterface::ROCKET_ATTRIBUTE_ID)
                ->setDirection(SortOrder::SORT_DESC)
                ->create();
            if (is_array($value)) {
                $filterSet = $this->filterBuilder->setField($field)
                    ->setConditionType('in')
                    ->setValue(implode(",", $value))
                    ->create();
            } else {
                $filterSet = $this->filterBuilder->setField($field)
                    ->setConditionType('in')
                    ->setValue($value)
                    ->create();
            }
            $filterStore = $this->filterBuilder->setField(ProductConfigAttributesInterface::STORE_ID_LIST)
                ->setConditionType('in')
                ->setValue(implode(",", $storeList))
                ->create();
            $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterSet, $filterStore])
                ->setSortOrders(
                    [$sortOrder]
                )->create();
            $dataArray = $this->repository->getList($searchCriteria)
                ->getItems();
            $object = count($dataArray) ? reset($dataArray) : [];
            return $object;
        }

        return "";
    }

    /**
     * Method get all attributes by store
     *
     * @param array $storeList
     * @return array|mixed
     */
    public function getAllAttributesByStore(array $storeList = [Store::DEFAULT_STORE_ID])
    {
        $sortOrder = $this->sortOrderBuilder->setField(ProductConfigAttributesInterface::ROCKET_ATTRIBUTE_ID)
            ->setDirection(SortOrder::SORT_DESC)
            ->create();
        $filterStore = $this->filterBuilder->setField(ProductConfigAttributesInterface::STORE_ID_LIST)
            ->setConditionType('in')
            ->setValue(implode(",", $storeList))
            ->create();
        $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterStore])
            ->setSortOrders(
                [$sortOrder]
            )->create();
        $dataArray = $this->repository->getList($searchCriteria)
            ->getItems();
        if (empty($dataArray)) {
            $filterStore = $this->filterBuilder->setField(ProductConfigAttributesInterface::STORE_ID_LIST)
                ->setConditionType('in')
                ->setValue(Store::DEFAULT_STORE_ID)
                ->create();
            $searchCriteria = $this->searchCriteriaBuilder->addFilters([$filterStore])
                ->setSortOrders(
                    [$sortOrder]
                )->create();
            $dataArray = $this->repository->getList($searchCriteria)
                ->getItems();
        }

        return $dataArray;
    }

    /**
     * Method get configurable attributes
     *
     * @param ProductInterface $product
     * @param array $data
     * @param array $storeList
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getConfigurableAttributes(
        ProductInterface $product,
        array            $data,
        array            $storeList = [Store::DEFAULT_STORE_ID]
    ): array
    {
        //TODO $storeList implementation
        if ($product->getId() && !empty($data)) {
            $attributeObjectList = [];
            $attributeCodes = [];
            $options = [];
            /** @var \Linets\RetailRocket\Model\ProductConfigAttributes $item */
            foreach ($data as $key => $item) {
                if ($item->getProductType() === EnumProductType::CONFIGURABLE &&
                    $item->getProductJsonBody() === ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL) {
                    $mainProductAttributeCode = $item->getCustomAttributeCode() ?? '';
                    $attributeList = $item->getAttributeIdList();
                    $attributeListData = explode(',', $attributeList);
                    foreach ($attributeListData as $attribute) {
                        $searchCriteria = $this->searchCriteriaBuilder->addFilter('attribute_id', $attribute)
                            ->create();
                        $attributeObjectList = $this->attributeRepository->getList(
                            ProductAttributeInterface::ENTITY_TYPE_CODE,
                            $searchCriteria
                        )->getItems();
                    }
                    foreach ($attributeObjectList as $attributeObject) {
                        $attributeModel = $this->eavConfig->getAttribute(
                            $attributeObject->getEntityTypeId(),
                            $attributeObject->getAttributeCode()
                        );
                        /*$attributeOptions = $attributeModel->getSource()->getAllOptions();
                        $attributeCodes[$attributeObject->getId()] = [
                            $attributeObject->getAttributeCode() => $attributeOptions,
                        ];*/
                        $sourceAttribute = $attributeModel->getSource();
                        $attributeCode = $attributeObject->getAttributeCode() ?? "";
                        $productAttributeValue = $product->getData($attributeCode) ?
                            $product->getData($attributeCode) : "";
                        if ($sourceAttribute instanceof Table) {
                            $options = $sourceAttribute->getOptionText($productAttributeValue);
                        } elseif ($sourceAttribute instanceof SpecificSourceInterface) {
                            $options = $sourceAttribute->getOptionsFor($product);
                        } else {
                            $options = $sourceAttribute->getAllOptions(true, true);
                        }
                        if (!empty($productAttributeValue) && !empty($mainProductAttributeCode)) {
                            $attributeCodes[$mainProductAttributeCode] = $options;
                        } elseif (!empty($productAttributeValue) && !empty($attributeCode)) {
                            $attributeCodes[$attributeCode] = $productAttributeValue;
                        }
                    }
                }
            }

            return $attributeCodes;
        }

        return [];
    }

    /**
     * Method get configurable child attributes
     *
     * @param \Magento\Catalog\Model\Product $child
     * @param array $data
     * @param array $storeList
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getConfigurableChildAttributes(
        $child,
        array $data,
        array $storeList = [Store::DEFAULT_STORE_ID]
    ): array
    {
        if ($child->getId() && !empty($data)) {
            $attributeObjectList = [];
            $attributeCodes = [];
            $selectedAttributeCodes = [];
            $options = [];
            /** @var \Linets\RetailRocket\Model\ProductConfigAttributes $item */
            foreach ($data as $key => $item) {
                if ($item->getProductType() === EnumProductType::CONFIGURABLE &&
                    $item->getProductJsonBody() === ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT) {
                    $mainProductAttributeCode = $item->getCustomAttributeCode() ?? '';
                    $attributeList = $item->getAttributeIdList();
                    $attributeListData = explode(',', $attributeList);
                    $searchCriteria = $this->searchCriteriaBuilder->addFilter(
                        'attribute_id',
                        $attributeListData,
                        'in'
                    )->create();
                    $attributeObjectList = $this->attributeRepository->getList(
                        ProductAttributeInterface::ENTITY_TYPE_CODE,
                        $searchCriteria
                    )->getItems();

                    foreach ($attributeObjectList as $attributeObject) {
                        $attributeCode = $attributeObject->getAttributeCode() ?? "";
                        $selectedAttributeCodes[] = $attributeCode;
                    }
                    $attributeCodes[$mainProductAttributeCode] = $selectedAttributeCodes;
                    $selectedAttributeCodes = [];
                }
            }
            return $attributeCodes;
        }

        return [];
    }

    /**
     * Method get simple attributes
     *
     * @param ProductInterface $product
     * @param array $data
     * @param array $storeList
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getSimpleAttributes(
        ProductInterface $product,
        array            $data,
        array            $storeList = [Store::DEFAULT_STORE_ID]
    ): array
    {
        // TODO: $storeList implementation
        if ($product->getId() && !empty($data)) {
            $attributeObjectList = [];
            $attributeCodes = [];
            $options = [];
            /** @var \Linets\RetailRocket\Model\ProductConfigAttributes $item */
            foreach ($data as $key => $item) {
                if ($item->getProductType() === EnumProductType::SIMPLE &&
                    $item->getProductJsonBody() === SimpleJsonBodyInterface::SIMPLE_PRODUCT_DETAIL) {
                    $mainProductAttributeCode = $item->getCustomAttributeCode() ?? '';
                    $attributeList = $item->getAttributeIdList();
                    $attributeListData = explode(',', $attributeList);

                    foreach ($attributeListData as $attribute) {
                        $searchCriteria = $this->searchCriteriaBuilder->addFilter(
                            'attribute_id',
                            $attribute
                        )->create();
                        $attributeObjectList = $this->attributeRepository->getList(
                            ProductAttributeInterface::ENTITY_TYPE_CODE,
                            $searchCriteria
                        )->getItems();
                    }

                    foreach ($attributeObjectList as $attributeObject) {
                        $attributeModel = $this->eavConfig->getAttribute(
                            $attributeObject->getEntityTypeId(),
                            $attributeObject->getAttributeCode()
                        );
                        $sourceAttribute = $attributeModel->getSource();
                        $attributeCode = $attributeObject->getAttributeCode() ?? "";
                        $productAttributeValue = $product->getData($attributeCode) ?
                            $product->getData($attributeCode) : "";
                        if($attributeModel->getFrontendInput() == 'price') {
                            $options = is_numeric($productAttributeValue) &&
                            floor((float)$productAttributeValue) != $productAttributeValue ?
                                (float)$productAttributeValue : (int)$productAttributeValue;
                        } elseif ($sourceAttribute instanceof Table) {
                            $options = $sourceAttribute->getOptionText($productAttributeValue);
                        } elseif ($sourceAttribute instanceof SpecificSourceInterface) {
                            $options = $sourceAttribute->getOptionsFor($product);
                        } else {
                            $options = $sourceAttribute->getAllOptions(true, true);
                        }

                        if (!empty($productAttributeValue) && !empty($mainProductAttributeCode)) {
                            $attributeCodes[$mainProductAttributeCode][$attributeCode][] = $options;
                        }
                    }
                }
            }

            return $attributeCodes;
        }

        return [];
    }

    /**
     * Method get simple params attributes
     *
     * @param ProductInterface $product
     * @param array $data
     * @param array $storeList
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getSimpleParamsAttributes(
        ProductInterface $product,
        array            $data,
        array            $storeList = [Store::DEFAULT_STORE_ID]
    ): array
    {
        //TODO $storeList implementationgetSimpleParamsAttributes
        if ($product->getId() && !empty($data)) {
            $attributeObjectList = [];
            $attributeCodes = [];
            $options = [];
            /** @var \Linets\RetailRocket\Model\ProductConfigAttributes $item */
            foreach ($data as $key => $item) {
                if ($item->getProductType() === EnumProductType::SIMPLE &&
                    $item->getProductJsonBody() === SimpleJsonBodyInterface::SIMPLE_PRODUCT_PARAMS) {
                    $mainProductAttributeCode = $item->getCustomAttributeCode() ?? '';
                    $attributeList = $item->getAttributeIdList();
                    $attributeListData = explode(',', $attributeList);
                    foreach ($attributeListData as $attribute) {
                        $searchCriteria = $this->searchCriteriaBuilder->addFilter(
                            'attribute_id',
                            $attribute
                        )->create();
                        $attributeObjectList = $this->attributeRepository->getList(
                            ProductAttributeInterface::ENTITY_TYPE_CODE,
                            $searchCriteria
                        )->getItems();
                    }
                    foreach ($attributeObjectList as $attributeObject) {
                        $attributeModel = $this->eavConfig->getAttribute(
                            $attributeObject->getEntityTypeId(),
                            $attributeObject->getAttributeCode()
                        );

                        $sourceAttribute = $attributeModel->getSource();
                        $attributeCode = $attributeObject->getAttributeCode() ?? "";
                        $productAttributeValue = $product->getData($attributeCode) ?
                            $product->getData($attributeCode) : "";
                        if ($sourceAttribute instanceof Table) {
                            $options = $sourceAttribute->getOptionText($productAttributeValue);
                        } elseif ($sourceAttribute instanceof SpecificSourceInterface) {
                            $options = $sourceAttribute->getOptionsFor($product);
                        } else {
                            $options = $sourceAttribute->getAllOptions(true, true);
                        }

                        if (!empty($productAttributeValue) && !empty($mainProductAttributeCode)) {
                            $attributeCodes[$mainProductAttributeCode][$attributeCode][] = $options;
                        }
                    }
                }
            }

            return $attributeCodes;
        }

        return [];
    }
}
