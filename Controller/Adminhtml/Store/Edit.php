<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use TVTCommerce\StoreLocator\Model\Store\StoreFactory;

class Edit extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly Registry $coreRegistry,
        private readonly StoreFactory $storeFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        $id = (int) $this->getRequest()->getParam('store_id');
        $model = $this->storeFactory->create();

        if ($id) {
            $model->load($id);
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This store no longer exists.'));
                $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

                return $resultRedirect->setPath('*/*/');
            }
        }

        $this->coreRegistry->register('tvt_store_locator_store', $model);

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('TVTCommerce_StoreLocator::store');
        $resultPage->getConfig()->getTitle()->prepend(__('Stores'));
        $resultPage->getConfig()->getTitle()->prepend(
            $model->getId() ? $model->getData('name') : __('New Store')
        );

        return $resultPage;
    }
}
