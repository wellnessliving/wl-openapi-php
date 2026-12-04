<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

class MethodEditGetResponseAccount
{
    /**
     * Whether clients may go into a negative account balance when they pay online. Always `false` while
     * `is_client` is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_account_negative = null;

    /**
     * Whether clients may pay from their account balance in the online store.
     *
     * @var bool|null
     */
    public ?bool $is_client = null;

    public function __construct(array $data)
    {
        $this->is_account_negative = isset($data['is_account_negative']) ? (bool)$data['is_account_negative'] : null;
        $this->is_client = isset($data['is_client']) ? (bool)$data['is_client'] : null;
    }
}
