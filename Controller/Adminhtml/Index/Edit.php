<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Session;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Magento\Backend\App\Action;
use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterfaceFactory;
use Magento\Framework\Serialize\SerializerInterface;

class Edit extends Action
{

    /**
     * @var Registry
     */
    private $coreRegistry;
    /**
     * @var PageFactory
     */
    private $resultPageFactory;
    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private $attributesRepository;
    /**
     * @var Session
     */
    private $session;
    /**
     * @var \Linets\RetailRocket\Model\ProductConfigAttributes
     */
    private $model;
    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * Edit constructor.
     * @param Context $context
     * @param Registry $coreRegistry
     * @param PageFactory $resultPageFactory
     * @param ProductConfigAttributesRepositoryInterface $attributesRepository
     * @param Session $session
     * @param SerializerInterface $serializer
     * @param ProductConfigAttributesInterfaceFactory $attributesInterfaceFactory
     */
    public function __construct(
        Context $context,
        Registry $coreRegistry,
        PageFactory $resultPageFactory,
        ProductConfigAttributesRepositoryInterface $attributesRepository,
        Session $session,
        SerializerInterface $serializer,
        ProductConfigAttributesInterfaceFactory $attributesInterfaceFactory
    ) {
        $this->coreRegistry = $coreRegistry;
        $this->resultPageFactory = $resultPageFactory;
        $this->attributesRepository = $attributesRepository;
        $this->session = $session;
        $this->model = $attributesInterfaceFactory->create();
        $this->serializer = $serializer;
        parent::__construct($context);
    }

    /**
     * @return ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface|\Magento\Framework\View\Result\Page
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $id = $this->getRequest()->getParam('id');

        if ($id) {
            $this->model = $this->attributesRepository->getById($id);
            if (!$this->model->getData('rocket_attribute_id')) {
                $this->messageManager->addError(__('This row is no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
            /*$conditionsRules = $this->model->getConditionsSerialized() ?? "";
            $conditions = !empty($conditionsRules) ? $this->serializer->unserialize($conditionsRules) : "";
            if (!empty($conditions)) {
                $this->model->setConditionsSerialized($conditions["conditions"]);
            }*/
            $this->model->getConditions()->setFormName('retail_rocket_attributes_form');
            $this->model->getConditions()->setJsFormObject(
                $this->model->getConditionsFieldSetId($this->model->getConditions()->getFormName())
            );
            $this->model->getActions()->setFormName('retail_rocket_attributes_form');
            $this->model->getActions()->setJsFormObject(
                $this->model->getActionsFieldSetId($this->model->getActions()->getFormName())
            );
        }

        $this->coreRegistry->register('linets_retail_rocket_attributes', $this->model);

        $resultPage = $this->initPage($resultPage);
        $resultPage->addBreadcrumb(
            $id ? __('Edit Product Attributes Row') : __('New Row'),
            $id ? __('Edit Product Attributes Row') : __('New Row')
        );
        $resultPage->getConfig()->getTitle()
            ->prepend($this->model->getRocketAttributeId() ? $this->model->getRocketAttributeId() : __('New Row'));

        return $resultPage;
    }

    /**
     * @param $resultPage
     * @return mixed
     */
    protected function initPage($resultPage)
    {
        $resultPage->setActiveMenu('Linets_RetailRocket::linets_rrocket')
            ->addBreadcrumb(__('Retail Rocket'), __('Attribute'));

        return $resultPage;
    }
}
