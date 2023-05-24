<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel\DataLayer;

use Linets\RetailRocket\Api\ConfigInterface;
use Linets\RetailRocket\ViewModel\Configuration;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Search\Model\QueryFactory;
use Magento\Search\Model\QueryInterface;

class Search extends Configuration
{

    /**
     * @var \Magento\Search\Model\QueryFactory
     */
    private QueryFactory $queryFactory;

    /**
     * @param \Linets\RetailRocket\Api\ConfigInterface $config
     * @param \Magento\Framework\Serialize\SerializerInterface $serializer
     * @param \Magento\Search\Model\QueryFactory $queryFactory
     */
    public function __construct(
        ConfigInterface     $config,
        SerializerInterface $serializer,
        QueryFactory        $queryFactory
    ) {
        $this->queryFactory = $queryFactory;
        parent::__construct($config, $serializer);
    }

    /**
     * Retrieves search query text
     *
     * @return string
     */
    public function getPhrase(): string
    {
        return $this->getQuery()->getQueryText();
    }

    /**
     * Retrieves current Search Query
     *
     * @return \Magento\Search\Model\QueryInterface
     */
    public function getQuery(): QueryInterface
    {
        $query = $this->queryFactory->get();
        $storeId = $this->getStoreId();
        $query->setStoreId($storeId);
        return $query;
    }

    /**
     * Retrieves if search has results or not
     *
     * @return bool
     */
    public function hasResults(): bool
    {
        return $this->getQuery()->getNumResults() > 0;
    }
}
