<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Command;

use Linets\RetailRocket\Model\Command\CommandInterface;

class Invoker
{

    /**
     * @var CommandInterface
     */
    private CommandInterface $command;

    /**
     * Method setCommand
     *
     * @param \Linets\RetailRocket\Model\Command\CommandInterface $commandData
     */
    public function setCommand(CommandInterface $commandData): void
    {
        $this->command = $commandData;
    }

    /**
     * Method run
     */
    public function run(): void
    {
        $this->command->execute();
    }
}
