<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\App\ResponseInterface;
use Magento\Backend\App\Action\Context;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Magento\Framework\Controller\ResultInterface;

class Delete extends Action
{

    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $productConfigAttributesRepository;

    /**
     * Delete constructor.
     * @param Context $context
     * @param ProductConfigAttributesRepositoryInterface $productConfigAttributesRepository
     */
    public function __construct(
        Context $context,
        ProductConfigAttributesRepositoryInterface $productConfigAttributesRepository
    ) {
        $this->productConfigAttributesRepository = $productConfigAttributesRepository;
        parent::__construct($context);
    }

    /**
     * @return ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface
     */
    public function execute(): ResultInterface
    {
        $id = $this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($id) {
            try {
                $this->productConfigAttributesRepository->deleteById($id);
                $this->messageManager->addSuccessMessage(__('Product Attribute row has been deleted successfully.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('We can\'t find Product Attribute row to delete.'));
        return $resultRedirect->setPath('*/*/');
    }
}
