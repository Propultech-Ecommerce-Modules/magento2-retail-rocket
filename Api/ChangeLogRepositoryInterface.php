<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Linets\RetailRocket\Api\Data\ChangeLogInterface;
use Magento\Framework\Api\SearchResultsInterface;

/**
 * Interface ChangeLogRepositoryInterface
 *
 * @api
 */
interface ChangeLogRepositoryInterface
{
    /**
     * Create or update a ChangeLog.
     *
     * @param ChangeLogInterface $object
     * @return ChangeLogInterface
     */
    public function save(ChangeLogInterface $object): ChangeLogInterface;

    /**
     * Get a IndexerBatchSizeData by Id
     *
     * @param string $id
     * @return ChangeLogInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ChangeLog with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getById(string $id): ChangeLogInterface;

    /**
     * Retrieve ChangeLog which match a specified criteria.
     *
     * @param SearchCriteriaInterface $criteria
     * @return SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $criteria): SearchResultsInterface;

    /**
     * Delete a ChangeLog
     *
     * @param ChangeLogInterface $object
     * @return bool True if the entity was deleted
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ChangeLog with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(ChangeLogInterface $object): bool;

    /**
     * Delete a ChangeLog by Id
     *
     * @param string $id
     * @return bool True if the entity was deleted
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * If ChangeLog with the specified ID does not exist.
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById(string $id): bool;
}
