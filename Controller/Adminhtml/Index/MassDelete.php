<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes\CollectionFactory;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Ui\Component\MassAction\Filter;

class MassDelete extends Action
{

    /**
     * @var Filter
     */
    private Filter $filter;
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;
    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $repository;

    /**
     * MassDelete constructor.
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param ProductConfigAttributesRepositoryInterface $repository
     */
    public function __construct(
        Context                                    $context,
        Filter                                     $filter,
        CollectionFactory                          $collectionFactory,
        ProductConfigAttributesRepositoryInterface $repository
    ) {
        $this->filter = $filter;
        $this->collectionFactory = $collectionFactory;
        $this->repository = $repository;
        parent::__construct($context);
    }

    /**
     * Method execute
     *
     * @return ResponseInterface|\Magento\Framework\Controller\ResultInterface
     * @throws LocalizedException
     */
    public function execute(): ResultInterface
    {
        $collection = $this->filter->getCollection($this->collectionFactory->create());
        $collectionSize = $collection->getSize();
        $recordDeleted = 0;
        /** @var \Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface $item */
        foreach ($collection ?? [] as $item) {
            $item->setId($item->getRocketAttributeId());
            try {
                $this->repository->delete($item);
                $this->messageManager->addSuccessMessage(__(
                    'A total of %1 record(s) have been deleted.',
                    $collectionSize
                ));
            } catch (NoSuchEntityException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
            $recordDeleted++;
        }

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        return $resultRedirect->setPath('*/*/');
    }
}
