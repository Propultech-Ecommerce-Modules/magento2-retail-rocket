<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Command;

use Linets\RetailRocket\Model\Command\CommandInterface;
use Linets\RetailRocket\Model\Command\RocketBulkReceiver;

class RocketBulkCommand implements CommandInterface
{

    /**
     * @var \Linets\RetailRocket\Model\Command\RocketBulkReceiver
     */
    private RocketBulkReceiver $receiver;

    /**
     * RocketBulkCommand constructor.
     * @param \Linets\RetailRocket\Model\Command\RocketBulkReceiver $receiver
     */
    public function __construct(
        RocketBulkReceiver $receiver
    ) {
        $this->receiver = $receiver;
    }

    /**
     * Method execute
     */
    public function execute(): void
    {
        $this->receiver->getResponse();
    }

    /**
     * Method getRocketResult
     *
     * @return array
     */
    public function getRocketResult(): array
    {
        return $this->receiver->getResponseBody();
    }
}
