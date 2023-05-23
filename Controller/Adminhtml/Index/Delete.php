<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Framework\App\ResponseInterface;
use Magento\Backend\App\Action\Context;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;

class Delete extends Action
{

    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private $productConfigAttributesRepository;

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

    public function execute()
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
