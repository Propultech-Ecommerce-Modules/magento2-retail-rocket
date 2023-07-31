<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Builder\RequiredAttributes;

use Magento\Catalog\Api\Data\ProductInterface;

class Price
{

    /**
     * @var ProductInterface|null
     */
    private ?ProductInterface $product = null;

    /**
     * @var string
     */
    private string $price = '';

    /**
     * @var string
     */
    private string $finalPrice = '';

    /**
     * @var bool
     */
    private bool $withDiscount = false;

    /**
     * Method getData
     *
     * @return array
     */
    public function getData(): array
    {
        $finalPriceModel = $this->product->getPriceInfo()->getPrice('final_price');
        $priceModel = $this->product->getPriceInfo()->getPrice('regular_price');
        $finalPrice = $finalPriceModel->getAmount()->getValue();
        $regularPrice = $priceModel->getAmount()->getValue();
        if ($finalPrice < $regularPrice) {
            $this->finalPrice = number_format($finalPrice, 0, '', '');
            $this->price = number_format($regularPrice, 0, '', '');
            $this->withDiscount = true;
            $priceData = [
                "price" => $this->price,
                "finalPrice" => $this->finalPrice,
                "withDiscount" => $this->withDiscount
            ];
        } else {
            $this->price = number_format($finalPrice, 0, '', '');
            $this->finalPrice = $this->getPrice();
            $this->setWithDiscount(false);
            $priceData = [
                "price" => $this->price,
                "finalPrice" => $this->finalPrice,
                "withDiscount" => $this->isWithDiscount()
            ];
        }

        return $priceData;
    }

    /**
     * Method getPrice
     *
     * @return string
     */
    public function getPrice(): string
    {
        return $this->price;
    }

    /**
     * Method setPrice
     *
     * @param string $price
     * @return Price
     */
    public function setPrice(string $price): self
    {
        $this->price = $price;
        return $this;
    }

    /**
     * Method isWithDiscount
     *
     * @return bool
     */
    public function isWithDiscount(): bool
    {
        return $this->withDiscount;
    }

    /**
     * Method setWithDiscount
     *
     * @param bool $withDiscount
     * @return Price
     */
    public function setWithDiscount(bool $withDiscount): self
    {
        $this->withDiscount = $withDiscount;
        return $this;
    }

    /**
     * Method getProduct
     *
     * @return \Magento\Catalog\Model\Product
     */
    public function getProduct(): ProductInterface
    {
        return $this->product;
    }

    /**
     * Method setProduct
     *
     * @param ProductInterface $product
     * @return Price
     */
    public function setProduct(ProductInterface $product): self
    {
        $this->product = $product;
        return $this;
    }

    /**
     * Method getFinalPrice
     *
     * @return string
     */
    public function getFinalPrice(): string
    {
        return $this->finalPrice;
    }

    /**
     * Method setFinalPrice
     *
     * @param string $finalPrice
     * @return Price
     */
    public function setFinalPrice(string $finalPrice): self
    {
        $this->finalPrice = $finalPrice;
        return $this;
    }
}
