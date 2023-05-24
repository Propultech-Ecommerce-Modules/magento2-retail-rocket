<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Ui\Component\Listing\Grid;

use Magento\Framework\Api\Filter;
use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes\CollectionFactory;

class DataProvider extends AbstractDataProvider
{

    /**
     * @var RequestInterface $request,
     */
    private RequestInterface $request;


    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param RequestInterface $request
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        RequestInterface $request,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->collection = $collectionFactory->create();
        $this->request = $request;
    }

    /**
     * @return array
     */
    public function getData(): array
    {
        $collection = $this->getCollection();
        $data['items'] = [];

        $data = $collection->toArray();

        return $data;
    }
}
