<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use TVTCommerce\StoreLocator\Model\Store\StoreFactory;

class Delete extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store_delete';

    public function __construct(
        Context $context,
        private readonly StoreFactory $storeFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $id = (int) $this->getRequest()->getParam('store_id');

        if (!$id) {
            $this->messageManager->addErrorMessage(__('We can\'t find a store to delete.'));

            return $resultRedirect->setPath('*/*/');
        }

        try {
            $model = $this->storeFactory->create();
            $model->load($id);

            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This store no longer exists.'));

                return $resultRedirect->setPath('*/*/');
            }

            $model->delete();
            $this->messageManager->addSuccessMessage(__('You deleted the store.'));

            return $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());

            return $resultRedirect->setPath('*/*/edit', ['store_id' => $id]);
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while deleting the store.'));

            return $resultRedirect->setPath('*/*/edit', ['store_id' => $id]);
        }
    }
}
