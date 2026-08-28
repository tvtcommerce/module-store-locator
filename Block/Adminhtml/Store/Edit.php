<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Block\Adminhtml\Store;

use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Block\Widget\Form\Container;
use Magento\Framework\AuthorizationInterface;
use Magento\Framework\Phrase;
use Magento\Framework\Registry;

class Edit extends Container
{
    private readonly AuthorizationInterface $authorization;

    public function __construct(
        Context $context,
        private readonly Registry $coreRegistry,
        array $data = []
    ) {
        $this->authorization = $context->getAuthorization();
        parent::__construct($context, $data);
    }

    protected function _construct(): void
    {
        $this->_objectId = 'store_id';
        $this->_blockGroup = 'TVTCommerce_StoreLocator';
        $this->_controller = 'adminhtml_store';

        parent::_construct();

        $this->buttonList->update('save', 'label', __('Save Store'));
        $this->buttonList->update('delete', 'label', __('Delete Store'));
        $this->buttonList->add(
            'saveandcontinue',
            [
                'label' => __('Save and Continue Edit'),
                'class' => 'save',
                'data_attribute' => [
                    'mage-init' => [
                        'button' => ['event' => 'saveAndContinueEdit', 'target' => '#edit_form'],
                    ],
                ],
            ],
            -100
        );

        // Magento 2 has no _isAllowedAction() (that was a Magento 1 Widget\Container method,
        // never ported) — the real ACL check is AuthorizationInterface::isAllowed(), available
        // via Widget\Context::getAuthorization() since this block doesn't otherwise get a
        // reference to $context after construction.
        if (!$this->authorization->isAllowed('TVTCommerce_StoreLocator::store_save')) {
            $this->buttonList->remove('save');
            $this->buttonList->remove('saveandcontinue');
        }
        if (!$this->authorization->isAllowed('TVTCommerce_StoreLocator::store_delete')) {
            $this->buttonList->remove('delete');
        }
    }

    public function getHeaderText(): Phrase
    {
        $store = $this->coreRegistry->registry('tvt_store_locator_store');

        if ($store && $store->getId()) {
            return __('Edit Store "%1"', $this->escapeHtml((string) $store->getData('name')));
        }

        return __('New Store');
    }
}
