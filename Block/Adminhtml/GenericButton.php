<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Block\Adminhtml;

use Magento\Backend\Block\Widget\Context;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;

abstract class GenericButton
{

    /**
     * @var Registry
     */
    protected $registry;
    /**
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * GenericButton constructor.
     * @param Context $context
     * @param Registry $registry
     */
    public function __construct(
        Context $context,
        Registry $registry
    ) {
        $this->urlBuilder = $context->getUrlBuilder();
        $this->registry = $registry;
    }

    /**
     * @return |null
     */
    public function getId()
    {
        $tabs = $this->registry->registry('linets_retail_rocket_attributes');
        return $tabs ? $tabs->getRocketAttributeId() : null;
    }

    /**
     * @param string $route
     * @param array $params
     * @return string
     */
    public function getUrl($route = '', $params = [])
    {
        return $this->urlBuilder->getUrl($route, $params);
    }
}
