<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Api;

interface ConfigInterface
{
    const XML_CONFIG_PATH_SECTION = 'linets_retailrocket/';
    const XML_CONFIG_PATH_GROUP_GENERAL = 'general/';

    const XML_CONFIG_PATH_MODULE_ENABLED = 'enabled';

    public function getSection(string $group = ''): array;

    public function isModuleEnabled(): bool;

    public function getPartnerId(): string;

    public function getCategoriesBlackListIds(): array;

    public function getExitIntentBarBlockId(): string;

}
