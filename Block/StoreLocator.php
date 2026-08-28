<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Block;

use Magento\Framework\View\Element\Template;
use TVTCommerce\StoreLocator\Model\Config;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store\Collection;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store\CollectionFactory;

/**
 * Storefront block for the "Find Our Stores" page (view/frontend/templates/storelocator.phtml).
 * Provides the active store list both as escaped HTML (rendered directly by the phtml, so the
 * page is fully usable even if the map/JS fails to load) and as a JSON payload consumed by
 * view/frontend/web/js/storelocator.js to place markers on the self-hosted Leaflet map.
 */
class StoreLocator extends Template
{
    private ?Collection $storeCollection = null;

    public function __construct(
        Template\Context $context,
        private readonly CollectionFactory $collectionFactory,
        private readonly Config $config,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getDefaultZoom(): int
    {
        return $this->config->getDefaultZoom();
    }

    /**
     * Active stores, ordered by sort_order then name — loaded once per block instance.
     */
    public function getStoreCollection(): Collection
    {
        if ($this->storeCollection === null) {
            $this->storeCollection = $this->collectionFactory->create();
            $this->storeCollection->addFieldToFilter('is_active', 1)
                ->setOrder('sort_order', Collection::SORT_ORDER_ASC)
                ->setOrder('name', Collection::SORT_ORDER_ASC);
        }

        return $this->storeCollection;
    }

    /**
     * JSON payload for the map markers, embedded via a <script type="application/json"> tag
     * (see the template) rather than injected into an HTML attribute. JSON_HEX_TAG encodes
     * "<"/">" as </>, which is what actually prevents a store name/address containing
     * "</script>" from breaking out of the tag — this is the safety-relevant flag, not merely
     * decorative. Only stores with both coordinates present are included; a store missing either
     * one simply won't get a marker (it still appears in the plain-list fallback below the map).
     */
    public function getStoresJson(): string
    {
        $stores = [];

        foreach ($this->getStoreCollection() as $store) {
            $latitude = $store->getData('latitude');
            $longitude = $store->getData('longitude');

            if ($latitude === null || $longitude === null || $latitude === '' || $longitude === '') {
                continue;
            }

            $stores[] = [
                'name' => (string) $store->getData('name'),
                'address' => (string) $store->getData('address'),
                'city' => (string) $store->getData('city'),
                'phone' => (string) $store->getData('phone'),
                'hours' => (string) $store->getData('hours'),
                'lat' => (float) $latitude,
                'lng' => (float) $longitude,
            ];
        }

        $json = json_encode($stores, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

        return $json !== false ? $json : '[]';
    }
}
