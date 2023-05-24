<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\Request;

use Magento\Catalog\Helper\Data;
use Linets\RetailRocket\Model\Builder\BuilderInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Registry;
use Magento\Catalog\Model\CategoryFactory;

class CategoryPathRequestBuilder implements BuilderInterface {

    /**
     * @var Data
     */
    private Data $helperCat;
    /**
     * @var Registry
     */
    private Registry $registry;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    /**
     * CategoryPathRequestBuilder constructor.
     * @param Data $helperCat
     * @param Registry $registry
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        Data $helperCat,
        Registry $registry,
        StoreManagerInterface $storeManager
    ) {
        $this->helperCat = $helperCat;
        $this->registry = $registry;
        $this->storeManager = $storeManager;
    }

    public function build(): array {
        $request = [];


        return $request;
    }

    public function getCategoryByRegistry() {

    }

    public function getCategoryPathByBreadcrumb() {
        $cat = '';
        foreach ($this->helperCat->getBreadcrumbPath() as $key => $value) {
            if ($key != 'product') {
                $cat .= $value['label'] . '/';
            }
        }

        return $cat ? rtrim($cat, '/') : '/';
    }

}
