<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

/**
 * Injects per-row Edit/Delete links into the grid — same pattern as
 * Magento\Cms\Ui\Component\Listing\Column\BlockActions and TVTCommerce_TopBar's
 * Ui\Component\Listing\Column\ItemActions.
 */
class StoreActions extends Column
{
    private const URL_PATH_EDIT = 'tvt_storelocator/store/edit';
    private const URL_PATH_DELETE = 'tvt_storelocator/store/delete';

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        foreach ($dataSource['data']['items'] as & $item) {
            if (!isset($item['store_id'])) {
                continue;
            }

            $item[$this->getData('name')] = [
                'edit' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_EDIT, ['store_id' => $item['store_id']]),
                    'label' => __('Edit'),
                ],
                'delete' => [
                    'href' => $this->urlBuilder->getUrl(self::URL_PATH_DELETE, ['store_id' => $item['store_id']]),
                    'label' => __('Delete'),
                    'confirm' => [
                        'title' => __('Delete %1', $item['name'] ?? ''),
                        'message' => __('Are you sure you want to delete "%1"?', $item['name'] ?? ''),
                    ],
                ],
            ];
        }

        return $dataSource;
    }
}
