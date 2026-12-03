<?php

namespace WlSdk\Wl\Shop\Category;

/**
 * Response from DELETE
 */
class CategoryElementDeleteResponse
{
    /**
     * Keys of the classes and the events that were in the removed category. With a substitute category they are in
     * that category now, without it they are not in the removed category any more.
     *
     * @var string[]|null
     */
    public ?array $a_class = null;

    /**
     * Keys of the discount codes that were in the removed category. With a substitute category they are in that
     * category now, without it they are not in the removed category any more.
     *
     * @var string[]|null
     */
    public ?array $a_coupon = null;

    /**
     * Keys of the Purchase Options that were in the removed category. With a substitute category they are in that
     * category now, without it they are not in the removed category any more.
     *
     * @var string[]|null
     */
    public ?array $a_promotion = null;

    /**
     * Keys of the products that were in the removed category. With a substitute category they are in that category
     * now, without it they are not in the removed category any more.
     *
     * @var string[]|null
     */
    public ?array $a_shop_product = null;

    public function __construct(array $data)
    {
        $this->a_class = isset($data['a_class']) ? (array)$data['a_class'] : null;
        $this->a_coupon = isset($data['a_coupon']) ? (array)$data['a_coupon'] : null;
        $this->a_promotion = isset($data['a_promotion']) ? (array)$data['a_promotion'] : null;
        $this->a_shop_product = isset($data['a_shop_product']) ? (array)$data['a_shop_product'] : null;
    }
}
