<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

/**
 * Renders the stores grid (view/adminhtml/ui_component/tvt_storelocator_store_listing.xml).
 */
class Index extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('TVTCommerce_StoreLocator::store');
        $resultPage->getConfig()->getTitle()->prepend(__('Stores'));

        return $resultPage;
    }
}
