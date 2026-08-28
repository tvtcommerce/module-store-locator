<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model\Store;

use Magento\Framework\Model\AbstractModel;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store as StoreResource;

/**
 * Data model for a single tvt_store_locator_store row — backs both the admin grid/form
 * (see view/adminhtml/ui_component/tvt_storelocator_store_listing.xml,
 * Block/Adminhtml/Store/Edit/Form.php) and the storefront block (Block/StoreLocator.php).
 */
class Store extends AbstractModel
{
    public const CACHE_TAG = 'tvt_store_locator_store';

    protected $_eventPrefix = 'tvt_store_locator_store';

    protected function _construct(): void
    {
        $this->_init(StoreResource::class);
    }

    public function getIdentities(): array
    {
        return [self::CACHE_TAG];
    }
}
