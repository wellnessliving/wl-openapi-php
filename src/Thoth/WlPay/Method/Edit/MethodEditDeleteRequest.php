<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

class MethodEditDeleteRequest
{
    /**
     * The key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the custom payment method to change or to delete.
     *
     * `''` in a POST request to add a new method.
     *
     * @var string|null
     */
    public ?string $k_pay_method = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_pay_method' => $this->k_pay_method,
            ],
            static fn ($v) => $v !== null
        );
    }
}
