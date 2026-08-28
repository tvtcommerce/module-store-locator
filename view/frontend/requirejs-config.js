/**
 * Maps the bare "leaflet" module id to the self-hosted copy vendored into this module under
 * view/frontend/web/lib/leaflet/leaflet.js (downloaded from the official Leaflet 1.9.4 npm
 * distribution — see README.md). Leaflet's UMD build calls define(["exports"], factory) when
 * an AMD loader is present, so RequireJS loads it as a proper anonymous AMD module under this
 * id — no shim/exports config is needed (unlike a plain global-only script).
 */
var config = {
    paths: {
        'leaflet': 'TVTCommerce_StoreLocator/lib/leaflet/leaflet'
    }
};
