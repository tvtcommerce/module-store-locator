<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultFactory;
use TVTCommerce\StoreLocator\Model\CoordinateValidator;
use TVTCommerce\StoreLocator\Model\Store\StoreFactory;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store_save';

    public function __construct(
        Context $context,
        private readonly StoreFactory $storeFactory,
        private readonly CoordinateValidator $coordinateValidator
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $data = $this->getRequest()->getPostValue();

        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $id = (int) $this->getRequest()->getParam('store_id');
        $model = $this->storeFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This store no longer exists.'));

                return $resultRedirect->setPath('*/*/');
            }
        }

        try {
            $data = $this->validateAndNormalize($data);
        } catch (\InvalidArgumentException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->_getSession()->setFormData($data);

            return $resultRedirect->setPath('*/*/edit', ['store_id' => $id]);
        }

        $model->setData($data);
        if ($id) {
            $model->setId($id);
        } else {
            $model->unsetData('store_id');
        }

        try {
            $model->save();
            $this->messageManager->addSuccessMessage(__('You saved the store.'));

            if ($this->getRequest()->getParam('back')) {
                return $resultRedirect->setPath('*/*/edit', ['store_id' => $model->getId()]);
            }

            return $resultRedirect->setPath('*/*/');
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the store.'));
        }

        $this->_getSession()->setFormData($data);

        return $resultRedirect->setPath('*/*/edit', ['store_id' => $id]);
    }

    /**
     * @throws \InvalidArgumentException On the first invalid field found — the whole save is
     *                                    rejected rather than persisting a partially-invalid store.
     */
    private function validateAndNormalize(array $data): array
    {
        $data['name'] = trim((string) ($data['name'] ?? ''));
        if ($data['name'] === '') {
            throw new \InvalidArgumentException((string) __('Name is required.'));
        }

        $data['address'] = trim((string) ($data['address'] ?? ''));
        if ($data['address'] === '') {
            throw new \InvalidArgumentException((string) __('Address is required.'));
        }

        $data['city'] = trim((string) ($data['city'] ?? ''));
        if ($data['city'] === '') {
            throw new \InvalidArgumentException((string) __('City is required.'));
        }

        $data['latitude'] = $this->coordinateValidator->assertValidLatitude((string) ($data['latitude'] ?? ''));
        $data['longitude'] = $this->coordinateValidator->assertValidLongitude((string) ($data['longitude'] ?? ''));

        $data['phone'] = trim((string) ($data['phone'] ?? ''));
        $data['phone'] = $data['phone'] !== '' ? $data['phone'] : null;

        $data['hours'] = trim((string) ($data['hours'] ?? ''));
        $data['hours'] = $data['hours'] !== '' ? $data['hours'] : null;

        $data['is_active'] = !empty($data['is_active']) ? 1 : 0;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
