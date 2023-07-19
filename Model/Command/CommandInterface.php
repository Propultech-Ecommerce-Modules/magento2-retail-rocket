<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Command;

interface CommandInterface
{

    /**
     * Method execute
     */
    public function execute(): void;
}
