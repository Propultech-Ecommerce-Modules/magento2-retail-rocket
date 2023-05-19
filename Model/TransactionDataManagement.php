<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Model;

use Linets\RetailRocket\Api\Data\ItemInterfaceFactory;
use Linets\RetailRocket\Api\Data\TransactionResultInterface;
use Linets\RetailRocket\Api\TransactionDataManagementInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderRepositoryInterface;

class TransactionDataManagement implements TransactionDataManagementInterface
{

    /**
     * @var \Linets\RetailRocket\Api\Data\TransactionResultInterface
     */
    private TransactionResultInterface $transactionResult;
    /**
     * @var \Magento\Sales\Api\OrderRepositoryInterface
     */
    private OrderRepositoryInterface $orderRepository;
    /**
     * @var \Linets\RetailRocket\Api\Data\ItemInterfaceFactory
     */
    private ItemInterfaceFactory $itemInterfaceFactory;

    /**
     * @param \Linets\RetailRocket\Api\Data\TransactionResultInterface $transactionResult
     * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
     * @param \Linets\RetailRocket\Api\Data\ItemInterfaceFactory $itemInterfaceFactory
     */
    public function __construct(
        TransactionResultInterface $transactionResult,
        OrderRepositoryInterface   $orderRepository,
        ItemInterfaceFactory       $itemInterfaceFactory
    )
    {
        $this->transactionResult = $transactionResult;
        $this->orderRepository = $orderRepository;
        $this->itemInterfaceFactory = $itemInterfaceFactory;
    }

    /**
     * @param int $orderId
     * @param int $quoteId
     * @return \Linets\RetailRocket\Api\Data\TransactionResultInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTransactionData(int $orderId, int $quoteId): TransactionResultInterface
    {
        $order = $this->orderRepository->get($orderId);
        $this->validate($order, $quoteId);

        $this->transactionResult->setIncrementId((string)$order->getIncrementId());
        $this->transactionResult->setEmail($order->getCustomerEmail());

        $items = [];
        /** @var \Magento\Sales\Api\Data\OrderItemInterface $item */
        foreach ($order->getAllItems() as $item) {
            if ($item->getProductType() == 'configurable') {
                continue;
            }

            $qty = (int)$item->getQtyOrdered();
            $price = round((float)$item->getPrice());

            $itemInterface = $this->itemInterfaceFactory->create();
            $itemInterface->setId((int)$item->getProductId());
            $itemInterface->setQnt($qty);
            $itemInterface->setPrice($price);

            $items[] = $itemInterface;
        }

        $this->transactionResult->setItems($items);

        return $this->transactionResult;
    }

    /**
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    protected function validate(OrderInterface $order, int $quoteId)
    {
        if ($order->getQuoteId() != $quoteId) {
            throw new NoSuchEntityException(__('Invalid Quote <> Order'));
        }
    }
}
