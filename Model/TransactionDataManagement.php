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
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderItemInterface;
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
     * @var \Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface
     */
    private MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId;

    /**
     * @param \Linets\RetailRocket\Api\Data\TransactionResultInterface $transactionResult
     * @param \Magento\Sales\Api\OrderRepositoryInterface $orderRepository
     * @param \Linets\RetailRocket\Api\Data\ItemInterfaceFactory $itemInterfaceFactory
     * @param \Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId
     */
    public function __construct(
        TransactionResultInterface $transactionResult,
        OrderRepositoryInterface   $orderRepository,
        ItemInterfaceFactory       $itemInterfaceFactory,
        MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId
    ) {
        $this->transactionResult = $transactionResult;
        $this->orderRepository = $orderRepository;
        $this->itemInterfaceFactory = $itemInterfaceFactory;
        $this->maskedQuoteIdToQuoteId = $maskedQuoteIdToQuoteId;
    }

    /**
     * @inheritdoc
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTransactionData(int $orderId, $quoteId): TransactionResultInterface
    {
        $order = $this->orderRepository->get($orderId);
        if (!is_numeric($quoteId)) {
            $quoteId = $this->maskedQuoteIdToQuoteId->execute($quoteId);
        }
        $this->validate($order, (int)$quoteId);

        $this->transactionResult->setIncrementId((string)$order->getIncrementId());
        $this->transactionResult->setEmail($order->getCustomerEmail());

        $items = [];
        /** @var OrderItemInterface $item */
        foreach ($order->getAllItems() as $item) {
            if ($item->getProductType() == 'configurable') {
                continue;
            }

            $qty = (int)$item->getQtyOrdered();
            $price = round((float)$item->getPriceInclTax());
            if ($item->getParentItemId()) {
                $price = round((float)$item->getParentItem()->getPriceInclTax());
            }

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
     * Validates coincidence between order and quote
     *
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @param int $quoteId
     * @return void
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    protected function validate(OrderInterface $order, int $quoteId)
    {
        if ($order->getQuoteId() != $quoteId) {
            throw new NoSuchEntityException(__('Invalid Quote <> Order'));
        }
    }
}
