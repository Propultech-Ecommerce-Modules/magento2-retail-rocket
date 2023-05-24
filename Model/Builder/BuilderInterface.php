<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder;

/**
 * Interface BuilderInterface
 */
interface BuilderInterface
{

    /**
     * Builds product and returns array using Retail Rocket format
     *
     * @return array
     */
    public function build(): array;
}
