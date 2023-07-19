<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Command;

interface UndoableCommandInterface
{

    /**
     * Method undo
     */
    public function undo(): void;
}
