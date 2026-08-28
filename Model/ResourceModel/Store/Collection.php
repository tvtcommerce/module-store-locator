<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model\ResourceModel\Store;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store as StoreResource;
use TVTCommerce\StoreLocator\Model\Store\Store as StoreModel;

/**
 * Real collection (real Store model items) — used by the storefront block
 * (Block/StoreLocator.php) and by Controller\Adminhtml\Store\MassDelete's ->delete() calls.
 * The admin grid does NOT use this class; it uses the dedicated Grid\Collection sibling
 * instead (see that class for why).
 */
class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(StoreModel::class, StoreResource::class);
    }
}
