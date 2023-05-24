<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\RequiredAttributes;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\Image\UrlBuilder;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\Product\Gallery\ImagesConfigFactoryInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Data\Collection;

class Images
{

    /**
     * @var ProductInterface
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
        UrlBuilder $urlBuilder = null,
        array $galleryImagesConfig = []
    ) {
        $this->galleryImagesConfigFactory = $imagesConfigFactory ?: ObjectManager::getInstance()
            ->get(ImagesConfigFactoryInterface::class);
        $this->imageUrlBuilder = $urlBuilder ?? ObjectManager::getInstance()->get(UrlBuilder::class);
        $this->galleryImagesConfig = $galleryImagesConfig;
    }

    /**
     * @return DataObject
     */
    public function getImage(): DataObject
    {
        $images = $this->getGalleryImages()->getItems();
        $mainImage = array_shift($images);
        return $mainImage;
    }

    /**
     * @return mixed
     */
    public function getGalleryImages(): Collection
    {
        $images = $this->product->getMediaGalleryImages();
        if (!$images instanceof \Magento\Framework\Data\Collection) {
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
     * @return \Magento\Framework\Data\Collection
     */
    private function getGalleryImagesConfig(): Collection
    {
        $galleryImageConfig = $this->galleryImagesConfigFactory->create($this->galleryImagesConfig);
        return $galleryImageConfig;
    }

    /**
     * @return ProductInterface
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * @param ProductInterface $product
     * @return Images
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }
}
