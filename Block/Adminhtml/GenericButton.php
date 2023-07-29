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
        Context  $context,
        Registry $registry
    ) {
        $this->urlBuilder = $context->getUrlBuilder();
        $this->registry = $registry;
    }

    /**
     * Method get ID
     *
     * @return string|null
     */
    public function getId(): ?string
    {
        $tabs = $this->registry->registry('linets_retail_rocket_attributes');
        return $tabs ? $tabs->getRocketAttributeId() : null;
    }

    /**
     * Get full url based on params
     *
     * @param string $route
     * @param array $params
     * @return string
     */
    public function getUrl(string $route = '', array $params = []): string
    {
        return $this->urlBuilder->getUrl($route, $params);
    }
}
