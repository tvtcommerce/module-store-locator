/**
 * Renders the self-hosted Leaflet map for the "Find Our Stores" page. Loaded via
 * x-magento-init on #tvt-storelocator-map (see view/frontend/templates/storelocator.phtml).
 *
 * Store data is read from a <script type="application/json"> tag (never an HTML attribute)
 * and parsed with JSON.parse — not eval, not innerHTML. Marker popups are built with
 * document.createElement/textContent, never innerHTML with interpolated store data, so a
 * store name/address/phone/hours value can never be interpreted as HTML even though the
 * server-side JSON_HEX_TAG encoding (see Block\StoreLocator::getStoresJson()) already makes
 * that specific attack (breaking out of the <script> tag) impossible on its own.
 */
define([
    'jquery',
    'leaflet'
], function ($, L) {
    'use strict';

    return function (config, element) {
        var dataElement = document.getElementById(config.dataElementId);
        var stores = [];

        if (dataElement) {
            try {
                stores = JSON.parse(dataElement.textContent || '[]');
            } catch (error) {
                stores = [];
            }
        }

        if (!Array.isArray(stores) || stores.length === 0) {
            // No coordinates to plot — the plain-list fallback in the template already covers
            // this case, so just leave the map container empty rather than showing a blank
            // world map with no markers.
            element.style.display = 'none';

            return;
        }

        var zoom = parseInt(element.getAttribute('data-zoom'), 10) || 13;
        var firstStore = stores[0];
        var map = L.map(element, {
            scrollWheelZoom: false
        }).setView([firstStore.lat, firstStore.lng], zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" ' +
                'target="_blank" rel="noopener">OpenStreetMap</a> contributors'
        }).addTo(map);

        var bounds = [];

        $.each(stores, function (index, store) {
            var latLng = [store.lat, store.lng];

            bounds.push(latLng);
            L.marker(latLng)
                .addTo(map)
                .bindPopup(buildPopupContent(store));
        });

        if (bounds.length > 1) {
            map.fitBounds(bounds, {padding: [30, 30]});
        }

        /**
         * @param {Object} store
         * @return {HTMLElement}
         */
        function buildPopupContent(store) {
            var wrapper = document.createElement('div');
            var name = document.createElement('strong');

            name.textContent = store.name || '';
            wrapper.appendChild(name);
            wrapper.appendChild(document.createElement('br'));

            wrapper.appendChild(document.createTextNode(store.address || ''));
            wrapper.appendChild(document.createElement('br'));
            wrapper.appendChild(document.createTextNode(store.city || ''));

            if (store.phone) {
                wrapper.appendChild(document.createElement('br'));
                wrapper.appendChild(document.createTextNode(store.phone));
            }

            return wrapper;
        }
    };
});
