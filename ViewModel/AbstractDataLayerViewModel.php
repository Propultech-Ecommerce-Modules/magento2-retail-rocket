<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel;

use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Block\ArgumentInterface;

abstract class AbstractDataLayerViewModel extends DataObject implements ArgumentInterface
{

    public abstract function getJsonData(): string;

}
