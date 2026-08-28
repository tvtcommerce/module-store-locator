<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Reads Stores > Configuration > TVTCommerce > Store Locator (etc/adminhtml/system.xml).
 * Website scope only — see system.xml for why.
 */
class Config
{
    private const PREFIX = 'tvtcommerce_storelocator';
    private const DEFAULT_PAGE_TITLE = 'Find Our Stores';
    private const DEFAULT_ZOOM = 13;

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::PREFIX . '/general/enabled',
            ScopeInterface::SCOPE_WEBSITE
        );
    }

    public function getPageTitle(): string
    {
        $title = trim((string) $this->get('general/page_title'));

        return $title !== '' ? $title : self::DEFAULT_PAGE_TITLE;
    }

    public function getDefaultZoom(): int
    {
        $configured = (int) $this->get('general/default_zoom');

        return $configured > 0 ? $configured : self::DEFAULT_ZOOM;
    }

    private function get(string $path): mixed
    {
        return $this->scopeConfig->getValue(
            self::PREFIX . '/' . $path,
            ScopeInterface::SCOPE_WEBSITE
        );
    }
}
