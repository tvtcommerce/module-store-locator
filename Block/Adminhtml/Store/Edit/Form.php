<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Block\Adminhtml\Store\Edit;

use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Framework\Data\Form as DataForm;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Registry;
use TVTCommerce\StoreLocator\Model\Source\Status as StatusSource;

class Form extends Generic
{
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        private readonly StatusSource $statusSource,
        array $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $data);
    }

    protected function _construct(): void
    {
        parent::_construct();
        $this->setId('tvt_store_locator_store_form');
    }

    protected function _prepareForm(): static
    {
        /** @var \TVTCommerce\StoreLocator\Model\Store\Store $model */
        $model = $this->_coreRegistry->registry('tvt_store_locator_store');

        $form = $this->_formFactory->create([
            'data' => [
                'id' => 'edit_form',
                'action' => $this->getUrl('*/*/save', ['_current' => true]),
                'method' => 'post',
            ],
        ]);
        // Magento\Framework\Data\Form::toHtml() only emits the actual <form> tag when this is
        // true (default is false/unset) — nothing in Generic/Widget\Form/Form\Container sets it
        // for you. Without it, the fields render as bare fieldsets with no wrapping <form id=
        // "edit_form">, so the Save/Delete buttons (which target #edit_form by that id) find
        // nothing to submit and silently do nothing. Same bug found and fixed across several
        // sibling modules (TVTCommerce_SizeGuide, TVTCommerce_FaqAccordion) — see their Form.php
        // for the live-verified repro.
        $form->setUseContainer(true);

        $this->addStoreFieldset($form, $model);

        $form->setValues($model->getData());
        $this->setForm($form);

        return parent::_prepareForm();
    }

    private function addStoreFieldset(DataForm $form, $model): void
    {
        $fieldset = $form->addFieldset('base_fieldset', ['legend' => __('Store Information')]);

        if ($model->getId()) {
            $fieldset->addField('store_id', 'hidden', ['name' => 'store_id']);
        }

        $fieldset->addField('name', 'text', [
            'name' => 'name',
            'label' => __('Store Name'),
            'title' => __('Store Name'),
            'required' => true,
        ]);

        $fieldset->addField('address', 'text', [
            'name' => 'address',
            'label' => __('Address'),
            'title' => __('Address'),
            'required' => true,
        ]);

        $fieldset->addField('city', 'text', [
            'name' => 'city',
            'label' => __('City'),
            'title' => __('City'),
            'required' => true,
        ]);

        $fieldset->addField('latitude', 'text', [
            'name' => 'latitude',
            'label' => __('Latitude'),
            'title' => __('Latitude'),
            'class' => 'validate-number',
            'note' => __('Decimal degrees, -90 to 90 (e.g. 40.7484405).'),
            'required' => true,
        ]);

        $fieldset->addField('longitude', 'text', [
            'name' => 'longitude',
            'label' => __('Longitude'),
            'title' => __('Longitude'),
            'class' => 'validate-number',
            'note' => __('Decimal degrees, -180 to 180 (e.g. -73.9856644).'),
            'required' => true,
        ]);

        $fieldset->addField('phone', 'text', [
            'name' => 'phone',
            'label' => __('Phone'),
            'title' => __('Phone'),
        ]);

        $fieldset->addField('hours', 'textarea', [
            'name' => 'hours',
            'label' => __('Opening Hours'),
            'title' => __('Opening Hours'),
            'note' => __('Free text — one line per day/period, e.g. "Mon-Fri: 9am-6pm".'),
            'style' => 'height:120px;',
        ]);

        $fieldset->addField('is_active', 'select', [
            'name' => 'is_active',
            'label' => __('Is Active'),
            'title' => __('Is Active'),
            'values' => $this->statusSource->toOptionArray(),
            'value' => $model->getId() ? $model->getData('is_active') : 1,
            'note' => __('Inactive stores are hidden from the storefront Find Our Stores page.'),
        ]);

        $fieldset->addField('sort_order', 'text', [
            'name' => 'sort_order',
            'label' => __('Sort Order'),
            'title' => __('Sort Order'),
            'class' => 'validate-number',
            'value' => $model->getId() ? $model->getData('sort_order') : 0,
        ]);
    }
}
