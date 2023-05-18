<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel;

use Linets\RetailRocket\Api\ConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Configuration implements ArgumentInterface
{
    /**
     * @var \Linets\RetailRocket\Api\ConfigInterface
     */
    private ConfigInterface $config;

    /**
     * @param \Linets\RetailRocket\Api\ConfigInterface $config
     */
    public function __construct(
        ConfigInterface $config
    ) {
        $this->config = $config;
    }

    /**
     * @return string
     */
    public function getExitIntentBar() {
        return $this->config->getExitIntentBarBlockId();
    }

    /**
     * @return string
     */
    public function getPartnerId() {
        return $this->config->getPartnerId();
    }
}
