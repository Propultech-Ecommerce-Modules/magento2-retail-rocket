<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Api;

use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface;
use Magento\Framework\Api\SearchCriteriaInterface;

/**
 * Interface ProductConfigAttributesRepositoryInterface
 *
 * @api
 */
interface ProductConfigAttributesRepositoryInterface
{

    /**
     * Create or update a ProductConfigAttributes.
     *
     * @param ProductConfigAttributesInterface $object
     * @return ProductConfigAttributesInterface
     */
    public function save(ProductConfigAttributesInterface $object);

    /**
     * Get a ProductConfigAttributes by Id
     *
     * @param int $id
     * @return ProductConfigAttributesInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ProductConfigAttributes with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getById($id);

    /**
     * Retrieve ProductConfigAttributes which match a specified criteria.
     *
     * @param SearchCriteriaInterface $criteria
     * @return ProductConfigAttributesInterface[]
     */
    public function getList(SearchCriteriaInterface $criteria);

    /**
     * Delete a ProductConfigAttributes
     *
     * @param ProductConfigAttributesInterface $object
     * @return bool True if the entity was deleted
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ProductConfigAttributes with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(ProductConfigAttributesInterface $object);

    /**
     * Delete a ProductConfigAttributes by Id
     *
     * @param int $id
     * @return bool True if the entity was deleted
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ProductConfigAttributes with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($id);
}
