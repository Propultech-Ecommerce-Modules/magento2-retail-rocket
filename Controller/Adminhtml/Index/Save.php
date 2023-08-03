<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Exception;
use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterfaceFactory;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\SerializerInterface;

class Save extends Action
{

    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;
    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $repository;
    /**
     * @var ProductConfigAttributesInterfaceFactory
     */
    private ProductConfigAttributesInterfaceFactory $model;

    /**
     * Save constructor.
     *
     * @param Context $context
     * @param SerializerInterface $serializer
     * @param ProductConfigAttributesRepositoryInterface $repository
     * @param ProductConfigAttributesInterfaceFactory $attributesFactory
     */
    public function __construct(
        Context                                    $context,
        SerializerInterface                        $serializer,
        ProductConfigAttributesRepositoryInterface $repository,
        ProductConfigAttributesInterfaceFactory    $attributesFactory
    ) {
        $this->serializer = $serializer;
        $this->repository = $repository;
        $this->model = $attributesFactory;
        parent::__construct($context);
    }

    /**
     * Method execute
     *
     * @return ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface
     */
    public function execute(): ResultInterface
    {
        $data = $this->getRequest()->getPostValue();
        $data = $this->prepareData($data);
        $resultRedirect = $this->resultRedirectFactory->create();
        if ($this->getRequest()->isPost() && $data) {
            $id = $this->getRequest()->getParam('rocket_attribute_id');
            try {
                /** @var \Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface $model */
                $model = $this->repository->getById($id);
            } catch (NoSuchEntityException $e) {
                /** @var \Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface $model */
                $model = $this->model->create();
            } catch (LocalizedException $e) {
                /** @var \Linets\RetailRocket\Api\Data\ProductConfigAttributesInterface $model */
                $model = $this->model->create();
            }
            if (!$model->getRocketAttributeId() && $id) {
                $this->messageManager->addErrorMessage(__('This Row no longer exists.'));
                return $resultRedirect->setPath('*/*/');
            }

            try {
                if (isset($data['rule'])) {
                    $data['conditions'] = $data['rule']['conditions'];
                    unset($data['rule']);
                }
                unset($data['conditions_serialized']);
                unset($data['actions_serialized']);
                $data['condition'] = $this->serializer->serialize($data['conditions'] ?? '');
                $model->loadPost($data);

                $attributeData = $data['attribute_id_list'] ?? [];
                $attributeList = is_array($attributeData) && !empty($attributeData) ?
                    implode(',', $attributeData) : "";
                $storeData = $data['store_id_list'] ?? [];
                $storeList = is_array($storeData) && !empty($storeData) ? implode(',', $storeData) : "";
                $model->setAttributeId($data['attribute_id'] ?? '');
                $model->setAttributeIdList($attributeList);
                $model->setStoreIdList($storeList);
                $model->setConditionsSerialized($data['condition'] ?? '');
                $this->repository->save($model);
                $this->messageManager->addSuccessMessage(
                    __('Product attributes for Retail Rocket validation were saved successfully.')
                );
                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath(
                        '*/*/edit',
                        ['id' => $model->getRocketAttributeId()]
                    );
                }

                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath(
                    '*/*/edit',
                    ['id' => $model->getRocketAttributeId()]
                );
            } catch (Exception $e) {
                $this->messageManager->addExceptionMessage(
                    $e,
                    __('Something went wrong while saving the Product attributes for Retail Rocket.')
                );
            }
        }

        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Method prepare data
     *
     * @param array $data
     * @return array
     */
    protected function prepareData(array $data): array
    {
        if (isset($data['rule']['conditions'])) {
            $data['conditions'] = $data['rule']['conditions'];
        }
        unset($data['rule']);
        return $data;
    }
}
