<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Cron;

use Exception;
use Magento\Store\Model\Store;
use Linets\RetailRocket\Helper\CustomLogger;
use Linets\RetailRocket\Model\Command\RocketBulkReceiver;
use Linets\RetailRocket\Model\Command\Invoker;
use Linets\RetailRocket\Model\Command\RocketBulkCommand;
use Linets\RetailRocket\Service\DeferredProducts;

class DeferredUpdate
{
    /**
     * @var CustomLogger
     */
    private CustomLogger $logger;

    /**
     * @var RocketBulkReceiver
     */
    private RocketBulkReceiver $rocketBulkReceiver;

    /**
     * @var Invoker
     */
    private Invoker $invoker;

    /**
     * @var RocketBulkCommand
     */
    private RocketBulkCommand $rocketBulkCommand;

    /**
     * @var DeferredProducts
     */
    private DeferredProducts $deferredProducts;

    /**
     * DeferredUpdate constructor.
     * @param CustomLogger $logger
     * @param RocketBulkReceiver $rocketBulkReceiver
     * @param Invoker $invoker
     * @param RocketBulkCommand $rocketBulkCommand
     * @param DeferredProducts $deferredProducts
     */
    public function __construct(
        CustomLogger $logger,
        RocketBulkReceiver $rocketBulkReceiver,
        Invoker $invoker,
        RocketBulkCommand $rocketBulkCommand,
        DeferredProducts $deferredProducts
    ) {
        $this->logger = $logger;
        $this->rocketBulkReceiver = $rocketBulkReceiver;
        $this->invoker = $invoker;
        $this->rocketBulkCommand = $rocketBulkCommand;
        $this->deferredProducts = $deferredProducts;
    }

    /**
     * Push products registered in the change log table using events.
     *
     * @return void
     */
    public function execute(): void
    {
        try {
            $beginTime = microtime(true);
            $requestId = random_int(1, 100000000);
            $storeId = Store::DEFAULT_STORE_ID;
            $params = [
                "products" => $this->getChangeLogProductList(),
                "deferred" => true
            ];
            $this->rocketBulkReceiver->setRequest($params, $requestId, $storeId);
            $this->invoker->setCommand($this->rocketBulkCommand);
            $this->invoker->run();
            $result = $this->rocketBulkReceiver->getResponseBody();
            $this->logger->log(
                'Cron Execution time: ' . sprintf(
                    '[%s] %s %s',
                    date('Y-m-d H:i:s'),
                    __('Completed in')->getText(),
                    round(microtime(true) - $beginTime, 2)
                ),
                CustomLogger::INFO
            );
        } catch (Exception $e) {
            $message = 'Critical Exception: - '.$e->getMessage();
            $this->logger->log($message, CustomLogger::CRITICAL);
        }
    }

    /**
     * Method getChangeLogProductList
     *
     * @return array
     */
    private function getChangeLogProductList(): array
    {
        return $this->deferredProducts->getProductList();
    }
}
