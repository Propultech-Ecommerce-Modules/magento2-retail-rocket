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
    protected Registry $registry;
    /**
     * @var UrlInterface
     */
    protected UrlInterface $urlBuilder;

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
    public function getId(): ?int
    {
        $tabs = $this->registry->registry('linets_retail_rocket_attributes');
        return $tabs ? $tabs->getRocketAttributeId() : null;
    }

    /**
     * @param string $route
     * @param array $params
     * @return string
     */
    public function getUrl($route = '', $params = []): string
    {
        return $this->urlBuilder->getUrl($route, $params);
    }
}
