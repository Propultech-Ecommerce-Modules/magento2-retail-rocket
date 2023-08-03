<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Controller\Adminhtml\Index;

use Linets\RetailRocket\Api\Data\ProductConfigAttributesInterfaceFactory;
use Linets\RetailRocket\Api\ProductConfigAttributesRepositoryInterface;
use Linets\RetailRocket\Model\ProductConfigAttributes;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Session;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{

    /**
     * @var Registry
     */
    private Registry $coreRegistry;

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * @var ProductConfigAttributesRepositoryInterface
     */
    private ProductConfigAttributesRepositoryInterface $attributesRepository;

    /**
     * @var Session
     */
    private Session $session;

    /**
     * @var \Linets\RetailRocket\Model\ProductConfigAttributes
     */
    private ProductConfigAttributes $model;

    /**
     * @var SerializerInterface
     */
    private SerializerInterface $serializer;

    /**
     * Edit constructor.
     *
     * @param Context $context
     * @param Registry $coreRegistry
     * @param PageFactory $resultPageFactory
     * @param ProductConfigAttributesRepositoryInterface $attributesRepository
     * @param Session $session
     * @param SerializerInterface $serializer
     * @param ProductConfigAttributesInterfaceFactory $attributesInterfaceFactory
     */
    public function __construct(
        Context                                    $context,
        Registry                                   $coreRegistry,
        PageFactory                                $resultPageFactory,
        ProductConfigAttributesRepositoryInterface $attributesRepository,
        Session                                    $session,
        SerializerInterface                        $serializer,
        ProductConfigAttributesInterfaceFactory    $attributesInterfaceFactory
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
     * @inheritdoc
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(): ResultInterface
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
     * Method init page
     *
     * @param Page $resultPage
     * @return mixed
     */
    protected function initPage(Page $resultPage): Page
    {
        $resultPage->setActiveMenu('Linets_RetailRocket::linets_rrocket')
            ->addBreadcrumb(__('Retail Rocket'), __('Attribute'));

        return $resultPage;
    }
}
