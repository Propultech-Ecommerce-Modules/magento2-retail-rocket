<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Psr\Log\LoggerInterface as Logger;

class CustomLogger extends AbstractHelper
{
    public const INFO = 200;
    public const ERROR = 400;
    public const CRITICAL = 500;

    /**
     * @var Logger
     */
    private Logger $logger;

    /**
     * CustomLogger constructor.
     * @param Context $context
     * @param Logger $logger
     */
    public function __construct(
        Context $context,
        Logger $logger
    ) {
        $this->logger = $logger;
        parent::__construct($context);
    }

    /**
     * Method log
     *
     * @param string $message
     * @param int $type
     */
    public function log(string $message, int $type = self::INFO): void
    {
        switch ($type) {
            case self::INFO:
                $this->logger->info($message);
                break;
            case self::ERROR:
                $this->logger->error($message);
                break;
            case self::CRITICAL:
                $this->logger->critical($message);
                break;
            default:
                $this->logger->info($message);
                break;
        }
    }
}
