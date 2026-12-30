<?php

namespace WlSdk\Wl\Login\Type\Edit;

class LoginTypeEditGetResponseDiscount
{
    /**
     * Value of the discount: a percent, more than `0` and not more than `100`, if `is_percent` is `true`; an
     * amount of money, more than `0`, otherwise.
     *
     * @var string|null
     */
    public ?string $f_discount = null;

    /**
     * Category of purchases that the discount applies to. One of {@link \WlSdk\Wl\Login\Type\Discount\DiscountSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\Discount\DiscountSid
     */
    public ?int $id_login_type_discount = null;

    /**
     * `true` if `f_discount` is a percent, `false` if it is an amount of money.
     *
     * @var bool|null
     */
    public ?bool $is_percent = null;

    /**
     * Key of the item of the category that the discount applies to. `0` applies the discount to all the items
     * of the category.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    public function __construct(array $data)
    {
        $this->f_discount = isset($data['f_discount']) ? (string)$data['f_discount'] : null;
        $this->id_login_type_discount = isset($data['id_login_type_discount']) ? (int)$data['id_login_type_discount'] : null;
        $this->is_percent = isset($data['is_percent']) ? (bool)$data['is_percent'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
    }
}
