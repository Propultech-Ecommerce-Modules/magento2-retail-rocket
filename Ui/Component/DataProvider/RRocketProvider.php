<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Ui\Component\DataProvider;

use Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class RRocketProvider extends AbstractDataProvider
{

    /**
     * @var CollectionFactory
     */
    protected $collection;
    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    private $loadedData;

    /**
     * RRocketProvider constructor.
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param StoreManagerInterface $storeManager
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct(
            $name,
            $primaryFieldName,
            $requestFieldName,
            $meta,
            $data
        );
        $this->collection = $collectionFactory->create();
        $this->storeManager = $storeManager;
    }

    /**
     * @inheritdoc
     * @since 1.0.0
     */
    public function getData(): array
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $collection = $this->getCollection();
        $items = $collection->getItems();
        $this->loadedData = [];
        foreach ($items ?? [] as $model) {
            $this->loadedData[$model->getRocketAttributeId()] = $model->getData();
        }

        return $this->loadedData;
    }
}
