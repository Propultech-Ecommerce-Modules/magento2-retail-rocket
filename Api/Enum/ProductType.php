<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Api\Enum;

use Linets\RetailRocket\Api\Enum\AbstractEnum;
use \JsonSerializable;

final class ProductType extends AbstractEnum implements JsonSerializable {

    private const SIMPLE = 'simple';
    private const SIMPLE_LABEL = 'Simple Product';
    private const VIRTUAL = 'virtual';
    private const VIRTUAL_LABEL = 'Virtual Product';
    private const BUNDLE = 'bundle';
    private const BUNDLE_LABEL = 'Bundle Product';
    private const CONFIGURABLE = 'configurable';
    private const CONFIGURABLE_LABEL = 'Configurable Product';
    private const DOWNLOADABLE = 'downloadable';
    private const DOWNLOADABLE_LABEL = 'Downloadable Product';
    private const GIFTCARD = 'giftcard';
    private const GIFTCARD_LABEL = 'Gift Card';
    private const GROUPED = 'grouped';
    private const GROUPED_LABEL = 'Grouped Product';

    public static function simple(): self {
        return self::create(self::SIMPLE);
    }

    public static function simpleLabel(): self {
        return self::create(self::SIMPLE_LABEL);
    }

    public static function virtual(): self {
        return self::create(self::VIRTUAL);
    }

    public static function virtualLabel(): self {
        return self::create(self::VIRTUAL_LABEL);
    }

    public static function bundle(): self {
        return self::create(self::BUNDLE);
    }

    public static function bundleLabel(): self {
        return self::create(self::BUNDLE_LABEL);
    }

    public static function configurable(): self {
        return self::create(self::CONFIGURABLE);
    }

    public static function configurableLabel(): self {
        return self::create(self::CONFIGURABLE_LABEL);
    }

    public static function downloadable(): self {
        return self::create(self::DOWNLOADABLE);
    }

    public static function downloadableLabel(): self {
        return self::create(self::DOWNLOADABLE_LABEL);
    }

    public static function giftcard(): self {
        return self::create(self::GIFTCARD);
    }

    public static function giftcardLabel(): self {
        return self::create(self::GIFTCARD_LABEL);
    }

    public static function grouped(): self {
        return self::create(self::GROUPED);
    }

    public static function groupedLabel(): self {
        return self::create(self::GROUPED_LABEL);
    }

    public function jsonSerialize(): string {
        return (string) $this;
    }

}
