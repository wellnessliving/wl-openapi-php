<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

/**
 * Response from POST
 */
class MethodEditPostResponse
{
    /**
     * The key of the saved custom payment method: the key of the new method when a method is added.
     *
     * @var string|null
     */
    public ?string $k_pay_method_save = null;

    public function __construct(array $data)
    {
        $this->k_pay_method_save = isset($data['k_pay_method_save']) ? (string)$data['k_pay_method_save'] : null;
    }
}
