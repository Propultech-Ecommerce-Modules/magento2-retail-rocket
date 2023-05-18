<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */
declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel\Category;

use Linets\RetailRocket\ViewModel\AbstractDataLayerViewModel;

class Data extends AbstractDataLayerViewModel
{

    /**
     * Data constructor.
     *
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return string
     */
    public function getJsonData(): string
    {

        return '';
    }
}

