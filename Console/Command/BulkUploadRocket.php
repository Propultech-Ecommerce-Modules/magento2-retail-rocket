<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Console\Command;

use Magento\Framework\App\State;
use Magento\Framework\Exception\FileSystemException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\Store;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Magento\Framework\Console\Cli;
use Linets\RetailRocket\Helper\CustomLogger;
use Linets\RetailRocket\Model\Config;
use Linets\RetailRocket\Model\Command\RocketBulkReceiver;
use Linets\RetailRocket\Model\Command\Invoker;
use Linets\RetailRocket\Model\Command\RocketBulkCommand;

class BulkUploadRocket extends Command
{

    /** Command name */
    private const NAME = "linets:rocket:bulkupload";

    private const STORE_ID = "store";

    private const BATCH_SIZE = "batch";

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
     * @var Config
     */
    private Config $config;

    /**
     * BulkUploadRocket constructor.
     *
     * @param CustomLogger $logger
     * @param RocketBulkReceiver $rocketBulkReceiver
     * @param Invoker $invoker
     * @param RocketBulkCommand $rocketBulkCommand
     * @param Config $config
     */
    public function __construct(
        CustomLogger $logger,
        RocketBulkReceiver $rocketBulkReceiver,
        Invoker $invoker,
        RocketBulkCommand $rocketBulkCommand,
        Config $config
    ) {
        $this->logger = $logger;
        $this->rocketBulkReceiver = $rocketBulkReceiver;
        $this->invoker = $invoker;
        $this->rocketBulkCommand = $rocketBulkCommand;
        $this->config = $config;

        parent::__construct();
    }

    /**
     * @inheritdoc
     */
    protected function configure(): void
    {
        $this->setName(self::NAME)
            ->setDescription(
                'It will transmit all product data to an API provided by Retail Rocket..'// @codingStandardsIgnoreLine
            )
            ->setDefinition($this->getOptionsList());
        parent::configure();
    }

    /**
     * Bulk Upload command options list
     *
     * @return array
     */
    private function getOptionsList() : array
    {
        return [
            new InputOption(
                self::STORE_ID,
                'sto',
                InputOption::VALUE_REQUIRED,
                'Execute the process using only the selected store.'
            ),
            new InputOption(
                self::BATCH_SIZE,
                'bat',
                InputOption::VALUE_OPTIONAL,
                'Set a custom batch size.'
            )
        ];
    }

    /**
     * @inheritdoc
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        if(!$this->config->isModuleEnabled() || !$this->config->isAutoPushEnabled()) {
            return Cli::RETURN_FAILURE;
        }
        try {
            $beginTime = microtime(true);
            $requestId = random_int(1, 100000000);
            $options = $input->getOptions();
            $storeId = !empty($options["store"]) ? $options["store"] : Store::DEFAULT_STORE_ID;
            $customBatch = !empty($options["batch"]) ? $options["batch"] : 0;
            $params = [
                "batch_size" => $customBatch
            ];
            $this->rocketBulkReceiver->setRequest($params, $requestId, $storeId);
            $this->invoker->setCommand($this->rocketBulkCommand);
            $this->invoker->run();
            $result = $this->rocketBulkReceiver->getResponseBody();
            $output->writeln('<info>Execution time: ' . sprintf(
                '[%s] %s %s',
                date('Y-m-d H:i:s'),
                __('Completed in')->getText(),
                round(microtime(true) - $beginTime, 2)
            ).'</info>');
            $output->writeln('<info>Process successfully end</info>');
            $output->writeln('<info>logger with details in: var/log/rocket_bulk.log</info>');
        } catch (\Exception $e) {
            $message = 'Critical Exception: - '.$e->getMessage();
            $this->logger->log($message, CustomLogger::CRITICAL);
            $output->writeln('<error>' . $e->getMessage() . '</error>');
            return Cli::RETURN_FAILURE;
        }

        return Cli::RETURN_SUCCESS;
    }
}
