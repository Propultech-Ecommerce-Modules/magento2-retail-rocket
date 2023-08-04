<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Cron;

use Exception;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Linets\RetailRocket\Helper\CustomLogger;
use Linets\RetailRocket\Model\Config;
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
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;
    /**
     * @var Config
     */
    private Config $config;

    /**
     * DeferredUpdate constructor.
     *
     * @param CustomLogger $logger
     * @param RocketBulkReceiver $rocketBulkReceiver
     * @param Invoker $invoker
     * @param RocketBulkCommand $rocketBulkCommand
     * @param DeferredProducts $deferredProducts
     * @param StoreManagerInterface $storeManager
     * @param Config $config
     */
    public function __construct(
        CustomLogger $logger,
        RocketBulkReceiver $rocketBulkReceiver,
        Invoker $invoker,
        RocketBulkCommand $rocketBulkCommand,
        DeferredProducts $deferredProducts,
        StoreManagerInterface $storeManager,
        Config $config
    ) {
        $this->logger = $logger;
        $this->rocketBulkReceiver = $rocketBulkReceiver;
        $this->invoker = $invoker;
        $this->rocketBulkCommand = $rocketBulkCommand;
        $this->deferredProducts = $deferredProducts;
        $this->storeManager = $storeManager;
        $this->config = $config;
    }

    /**
     * Push products registered in the change log table using events.
     *
     * @return void
     */
    public function execute(): void
    {
        if(!$this->config->isModuleEnabled() || !$this->config->isAutoPushEnabled()) {
            return;
        }
        try {
            $beginTime = microtime(true);
            $requestId = random_int(1, 100000000);
            $params = [
                "products" => $this->getChangeLogProductList(),
                "deferred" => true
            ];
            $storeId = Store::DEFAULT_STORE_ID;
            $storeIds = $this->getStoreIds();
            $totalStores = count($storeIds);
            if ($totalStores > 1) {
                foreach ($storeIds ?? [] as $storeId) {
                    $result = $this->executeProcess($params, $requestId, (int)$storeId);
                }
            } else {
                $storeId = count($storeIds) ? reset($storeIds) : $storeId;
                $result = $this->executeProcess($params, $requestId, (int)$storeId);
            }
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

    /**
     * Method get stores IDs
     *
     * @return array
     */
    private function getStoreIds(): array
    {
        return array_keys($this->storeManager->getStores());
    }

    /**
     * Method execute process
     *
     * @param array $params
     * @param int $requestId
     * @param int $storeId
     * @return array
     */
    private function executeProcess(array $params, int $requestId, int $storeId): array
    {
        $this->rocketBulkReceiver->setRequest($params, $requestId, $storeId);
        $this->invoker->setCommand($this->rocketBulkCommand);
        $this->invoker->run();
        return $this->rocketBulkReceiver->getResponseBody();
    }
}
