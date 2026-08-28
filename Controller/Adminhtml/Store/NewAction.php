<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\ForwardFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * Class name is "NewAction" (not "New") because "new" is a reserved PHP keyword — same
 * convention as Magento\Cms\Controller\Adminhtml\Block\NewAction and TVTCommerce_TopBar's
 * Controller\Adminhtml\Item\NewAction. The URL segment is still tvt_storelocator/store/new.
 */
class NewAction extends Action
{
    public const ADMIN_RESOURCE = 'TVTCommerce_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly ForwardFactory $resultForwardFactory
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        return $this->resultForwardFactory->create()->forward('edit');
    }
}
