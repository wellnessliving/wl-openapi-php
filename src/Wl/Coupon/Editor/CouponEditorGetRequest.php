<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetRequest
{
    /**
     * The type of the Gift Card.
     *
     * Required to create a Gift Card. For a saved Gift Card it may be omitted; a type that differs from the saved
     * one
     * is refused. The result is always the type of the Gift Card.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\TypeSid
     */
    public ?int $id_type = null;

    /**
     * Key of the business of the Gift Card.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the Gift Card to show or to change.
     *
     * `null` for a new Gift Card.
     *
     * @var string|null
     */
    public ?string $k_coupon = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_type' => $this->id_type,
            'k_business' => $this->k_business,
            'k_coupon' => $this->k_coupon,
            ],
            static fn ($v) => $v !== null
        );
    }
}
