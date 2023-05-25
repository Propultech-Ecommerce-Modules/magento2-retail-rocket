<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Api\Enum;

interface ProductTypeInterface
{

    public const SIMPLE = 'simple';
    public const SIMPLE_LABEL = 'Simple Product';
    public const VIRTUAL = 'virtual';
    public const VIRTUAL_LABEL = 'Virtual Product';
    public const BUNDLE = 'bundle';
    public const BUNDLE_LABEL = 'Bundle Product';
    public const CONFIGURABLE = 'configurable';
    public const CONFIGURABLE_LABEL = 'Configurable Product';
    public const DOWNLOADABLE = 'downloadable';
    public const DOWNLOADABLE_LABEL = 'Downloadable Product';
    public const GIFTCARD = 'giftcard';
    public const GIFTCARD_LABEL = 'Gift Card';
    public const GROUPED = 'grouped';
    public const GROUPED_LABEL = 'Grouped Product';
}
