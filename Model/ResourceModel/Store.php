<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Store extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('tvt_store_locator_store', 'store_id');
    }
}
