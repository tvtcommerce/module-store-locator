<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Ui\Component\MassAction\Filter;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store\CollectionFactory;

/**
 * Uses Magento\Ui\Component\MassAction\Filter — see TVTCommerce_AdminAuditLog's MassDelete
 * for why a raw "selected" request param read is not sufficient (it misses the grid's
 * "select all N entries" exclude-mode submission).
 */
class MassDelete extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store_delete';

    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): Redirect
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);

        try {
            $collection = $this->filter->getCollection($this->collectionFactory->create());
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage(__('Please select at least one store.'));

            return $resultRedirect->setPath('*/*/index');
        }

        $deletedCount = 0;
        foreach ($collection as $item) {
            $item->delete();
            $deletedCount++;
        }

        $this->messageManager->addSuccessMessage(
            __('A total of %1 store(s) have been deleted.', $deletedCount)
        );

        return $resultRedirect->setPath('*/*/index');
    }
}
