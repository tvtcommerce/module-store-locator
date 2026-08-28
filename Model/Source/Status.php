<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Shared between the grid's Status column and the Edit form's "Is Active" field so both
 * always show the same labels for the same underlying 1/0 value.
 */
class Status implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '1', 'label' => __('Enabled')],
            ['value' => '0', 'label' => __('Disabled')],
        ];
    }
}
