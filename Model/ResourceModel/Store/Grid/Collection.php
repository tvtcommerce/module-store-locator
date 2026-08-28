<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model\ResourceModel\Store\Grid;

use Magento\Framework\Api\Search\AggregationInterface;
use Magento\Framework\Api\Search\SearchResultInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\Framework\View\Element\UiComponent\DataProvider\Document;
use TVTCommerce\StoreLocator\Model\ResourceModel\Store as StoreResource;

/**
 * Dedicated grid-only collection — see TVTCommerce_AdminAuditLog's Grid\Collection (and the
 * "magento-dataprovider-collectionfactory-gotcha" project memory) for the full explanation of
 * why this must be separate from the real Collection sibling and must use the generic Document
 * item type instead of the real Store model: DataProvider::searchResultToOutput() calls
 * getCustomAttributes() on every row, which only Document (a generic DataObject) implements.
 */
class Collection extends AbstractCollection implements SearchResultInterface
{
    /**
     * @var AggregationInterface|null
     */
    private $aggregations;

    protected function _construct(): void
    {
        $this->_init(Document::class, StoreResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getAggregations()
    {
        return $this->aggregations;
    }

    /**
     * @inheritDoc
     */
    public function setAggregations($aggregations)
    {
        $this->aggregations = $aggregations;

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getSearchCriteria()
    {
        return null;
    }

    /**
     * @inheritDoc
     */
    public function setSearchCriteria(SearchCriteriaInterface $searchCriteria = null)
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function getTotalCount()
    {
        return $this->getSize();
    }

    /**
     * @inheritDoc
     */
    public function setTotalCount($totalCount)
    {
        return $this;
    }

    /**
     * @inheritDoc
     */
    public function setItems(array $items = null)
    {
        return $this;
    }
}
