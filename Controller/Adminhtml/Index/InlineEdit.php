<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Exception;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;

class InlineEdit extends Action
{

    /**
     * @var JsonFactory
     */
    private JsonFactory $jsonFactory;
    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $repository;
    
    /**
     * InlineEdit constructor.
     * @param Context $context
     * @param JsonFactory $jsonFactory
     * @param ProductConfigAttributesRepositoryInterface $repository
     */
    public function __construct(
        Context                                    $context,
        JsonFactory                                $jsonFactory,
        ProductConfigAttributesRepositoryInterface $repository
    ) {
        $this->jsonFactory = $jsonFactory;
        $this->repository = $repository;
        parent::__construct($context);
    }

    /**
     * Method execute
     *
     * @return ResponseInterface|\Magento\Framework\Controller\Result\Json|\Magento\Framework\Controller\ResultInterface
     */
    public function execute(): ResultInterface
    {
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];
        if ($this->getRequest()->getParam('isAjax')) {
            $postItems = $this->getRequest()->getParam('items', []);
            if (!count($postItems)) {
                $messages[] = __('Please correct the data sent.');
                $error = true;
            } else {
                foreach (array_keys($postItems) as $modelId) {
                    try {
                        /** @var \Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface $model */
                        $model = $this->repository->getById($modelId);
                        $model->setData(array_merge($model->getData(), $postItems[$modelId]));// @codingStandardsIgnoreLine
                        $this->repository->save($model);
                    } catch (Exception $e) {
                        $messages[] = "[Row Product Attributes ID: {$modelId}]  {$e->getMessage()}";
                        $error = true;
                    }
                }
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }
}
