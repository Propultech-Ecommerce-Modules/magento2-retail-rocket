<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

namespace Linets\RetailRocket\Model;

use Linets\RetailRocket\Api\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

class Config implements ConfigInterface
{
    /**
     * @var \Magento\Framework\App\Config\ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig
    )
    {
        $this->scopeConfig = $scopeConfig;
    }


    public function getSection(string $group = ''): array
    {
        $section = ConfigInterface::XML_CONFIG_PATH_SECTION . (!empty($group) ? $group : '');
        return (array)$this->scopeConfig->getValue($section);
    }

    public function isModuleEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            ConfigInterface::XML_CONFIG_PATH_SECTION .
            ConfigInterface::XML_CONFIG_PATH_GROUP_GENERAL .
            ConfigInterface::XML_CONFIG_PATH_MODULE_ENABLED
        );
    }

    public function getPartnerId(): string
    {
        // TODO: Implement getPartnerId() method.
    }

    public function getCategoriesBlackListIds(): array
    {
        // TODO: Implement getCategoriesBlackListIds() method.
    }

    public function getExitIntentBarBlockId(): string
    {
        // TODO: Implement getExitIntentBarBlockId() method.
    }
}
