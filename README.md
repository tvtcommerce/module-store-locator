# TVTCommerce_StoreLocator

**Free** Magento 2.4.x extension from [TVT Commerce](https://tvtcommerce.com).

A "Find Our Stores" page for merchants with physical retail locations: an admin CRUD grid to
manage store locations, and a storefront page listing active locations on a map.

## What it does

- **Admin grid** under **TVTCommerce > Store Locator > Stores** — standard
  Model/ResourceModel/Collection + UI Component grid, own table
  (`tvt_store_locator_store`). Fields: name, address, city, latitude, longitude, phone, hours
  (free text), is active, sort order. Add/Edit/Delete and grid mass-delete are all supported.
- **Storefront page** at `storelocator/index/index` — lists every *active* store (`is_active`
  = 1), ordered by sort order then name, each with name/address/city/phone/hours. The page can
  be turned off entirely (returns the standard "no route" 404 page) via **Stores >
  Configuration > TVTCommerce > Store Locator > Enable Store Locator Page**.
- **Settings** (Stores > Configuration > TVTCommerce > Store Locator, website scope): Enable,
  Page Title, Default Map Zoom Level.
- **Coordinate validation**: `Model/CoordinateValidator.php` rejects a store with a
  non-numeric or out-of-range latitude (-90 to 90) / longitude (-180 to 180) before it is ever
  saved — a bad coordinate would otherwise place a marker in the wrong place, or silently fail
  to render at all, on the storefront map. This is a plain, framework-free PHP class so it can
  be unit-tested in isolation (see `tests/Unit/Model/CoordinateValidatorTest.php`).
- Every dynamic value rendered into the storefront template (`view/frontend/templates/storelocator.phtml`)
  goes through `Escaper::escapeHtml()`/`escapeHtmlAttr()`. The map's marker data is emitted as a
  `<script type="application/json">` block (never an HTML attribute) using
  `JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP`, and the JS reads it with
  `JSON.parse()` and builds popup DOM nodes with `textContent`/`createTextNode()` — never
  `innerHTML` with interpolated store data. See "Security notes" below for the full reasoning.

## Map approach: self-hosted Leaflet + OpenStreetMap (not a CDN, not Google Maps)

Per this project's web-security convention (no unvetted third-party `<script src>` calls at
runtime), the map is **not** loaded from a CDN. Instead:

- **Leaflet 1.9.4** (BSD-2-Clause license) is vendored directly into this module at
  `view/frontend/web/lib/leaflet/` — `leaflet.js`, `leaflet.css`, the marker/layers PNG icons,
  and Leaflet's own `LICENSE` file. These were downloaded once, at build time, from Leaflet's
  official npm-published distribution (`https://unpkg.com/leaflet@1.9.4/dist/...` — unpkg
  serves exactly what is published to npm under the `leaflet` package; nothing here is a
  third-party mirror or an unofficial build) and committed into the module. **No Leaflet asset
  is ever fetched over the network by a live storefront request** — `view/frontend/requirejs-config.js`
  maps the `leaflet` module id to this local, module-owned path, so RequireJS loads it the same
  way it loads any other Magento frontend JS module.
- **Map tiles** (the actual map imagery) come from the public OpenStreetMap tile servers
  (`{s}.tile.openstreetmap.org`) — see `view/frontend/web/js/storelocator.js`. This is the one
  network dependency that is unavoidable with this approach: map tiles are images fetched
  per-viewport as the user pans/zooms, and self-hosting a usable slippy-map tile set (millions
  of pre-rendered PNG/WebP tiles per zoom level, refreshed as OSM data changes) is a
  server-operations undertaking, not something a Magento extension can vendor as static files.
  This is the same tradeoff every Leaflet+OSM integration makes, and it requires no API key,
  unlike Google Maps. If your store needs a fully offline/self-hosted tile server, point
  `storelocator.js`'s `L.tileLayer()` URL at your own tile server instead — no other code
  changes are needed.
- Why Leaflet+OSM over Google Maps: no API key to provision/rotate/bill, no Google Maps
  Platform account required, and the JS/CSS library itself is fully self-hostable (unlike the
  Google Maps JS API, which Google does not permit self-hosting).

**If your review process considers vendoring pre-built JS from unpkg unacceptable** (e.g. a
strict policy requiring every vendored asset to be rebuilt from source rather than downloaded
pre-built), replace the three files under `view/frontend/web/lib/leaflet/` with your own
Leaflet build — the rest of this module (requirejs-config.js path mapping, storelocator.js,
the CSS `<link>` in the layout XML) needs no changes as long as the replacement exposes the
same `leaflet.js`/`leaflet.css` filenames and the global Leaflet API (`L.map`, `L.tileLayer`,
`L.marker`).

## Security notes

- **XSS**: see "What it does" above for the specific mechanisms (server-side escaping +
  JSON_HEX_TAG, client-side textContent-only popup construction). No admin-entered field is
  ever passed through `innerHTML` on the storefront.
- **No external network calls at runtime** other than the OpenStreetMap tile requests
  described above — no license server, no telemetry, no third-party API.
- **Input validation**: `Model/CoordinateValidator.php` (latitude/longitude range and
  numeric-ness) is enforced server-side in `Controller/Adminhtml/Store/Save.php`; a rejected
  save shows an admin error message and never persists.

## Installation

1. Copy (or clone) this module into your Magento installation, e.g.
   `<magento-root>/app/code/TVTCommerce/StoreLocator`, **or** add it as a Composer path
   repository:

   ```json
   {
       "repositories": {
           "tvtcommerce-store-locator": {
               "type": "path",
               "url": "../path/to/module-store-locator"
           }
       }
   }
   ```

   then:

   ```bash
   composer require tvtcommerce/module-store-locator:@dev
   ```

2. Enable the module and run setup upgrade:

   ```bash
   bin/magento module:enable TVTCommerce_StoreLocator
   bin/magento setup:upgrade
   bin/magento cache:flush
   ```

3. Go to **TVTCommerce > Store Locator > Stores** to add your locations.

4. Go to **Stores > Configuration > TVTCommerce > Store Locator** to enable the storefront
   page, set the page title, and (optionally) the default map zoom.

5. Visit `/storelocator` on the storefront to see the page.

## Configuration reference

| Field | Path | Scope | Default |
|---|---|---|---|
| Enable Store Locator Page | `tvtcommerce_storelocator/general/enabled` | Website | No |
| Page Title | `tvtcommerce_storelocator/general/page_title` | Website | "Find Our Stores" |
| Default Map Zoom Level | `tvtcommerce_storelocator/general/default_zoom` | Website | 13 |

## Permissions (ACL)

- `TVTCommerce_StoreLocator::root` — root resource
  - `TVTCommerce_StoreLocator::store` — view the stores grid
    - `TVTCommerce_StoreLocator::store_save` — add/edit a store
    - `TVTCommerce_StoreLocator::store_delete` — delete/mass-delete stores
- `TVTCommerce_StoreLocator::config` — nested under `Magento_Config::config`, controls access
  to the settings page

## Running the unit tests

`Model/CoordinateValidator.php` has zero Magento dependencies and is covered by a standalone
PHPUnit suite, isolated from the module's own Composer manifest (which requires
`magento/module-*` packages that need repo.magento.com credentials) — mirrors
`module-email-otp-two-factor-auth/tests/` exactly:

```bash
cd tests
composer install
vendor/bin/phpunit
```

## License

MIT
