<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\RequiredAttributes;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\Gallery\ImagesConfigFactoryInterface;
use Magento\Catalog\Model\Product\Image\UrlBuilder;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Data\Collection;
use Magento\Framework\DataObject;

class Images
{

    /**
     * @var ProductInterface|null
     */
    private ?ProductInterface $product = null;

    /**
     * @var UrlBuilder
     */
    private UrlBuilder $imageUrlBuilder;

    /**
     * @var array
     */
    private array $galleryImagesConfig;

    /**
     * @var ImagesConfigFactoryInterface
     */
    private ImagesConfigFactoryInterface $galleryImagesConfigFactory;

    /**
     * Images constructor.
     * @param ImagesConfigFactoryInterface|null $imagesConfigFactory
     * @param UrlBuilder|null $urlBuilder
     * @param array $galleryImagesConfig
     */
    public function __construct(
        ImagesConfigFactoryInterface $imagesConfigFactory = null,
        UrlBuilder                   $urlBuilder = null,
        array                        $galleryImagesConfig = []
    ) {
        $this->galleryImagesConfigFactory = $imagesConfigFactory ?: ObjectManager::getInstance()
            ->get(ImagesConfigFactoryInterface::class);
        $this->imageUrlBuilder = $urlBuilder ?? ObjectManager::getInstance()->get(UrlBuilder::class);
        $this->galleryImagesConfig = $galleryImagesConfig;
    }

    /**
     * Method getImage
     *
     * @return DataObject
     */
    public function getImage(): DataObject
    {
        $images = $this->getGalleryImages()->getItems();
        return array_shift($images);
    }

    /**
     * Method getGalleryImages
     *
     * @return mixed
     */
    public function getGalleryImages(): Collection
    {
        $images = $this->product->getMediaGalleryImages();
        if (!$images instanceof Collection) {
            return $images;
        }

        foreach ($images as $image) {
            $galleryImagesConfig = $this->getGalleryImagesConfig()->getItems();
            foreach ($galleryImagesConfig as $imageConfig) {
                $image->setData(
                    $imageConfig->getData('data_object_key'),
                    $this->imageUrlBuilder->getUrl($image->getFile(), $imageConfig['image_id'])
                );
            }
        }

        return $images;
    }

    /**
     * Method getGalleryImagesConfig
     *
     * @return \Magento\Framework\Data\Collection
     */
    private function getGalleryImagesConfig(): Collection
    {
        return $this->galleryImagesConfigFactory->create($this->galleryImagesConfig);
    }

    /**
     * Method getProduct
     *
     * @return ProductInterface
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * Method setProduct
     *
     * @param ProductInterface $product
     * @return Images
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }
}
