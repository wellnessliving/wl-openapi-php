<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

class MethodEditGetResponseMethod
{
    /**
     * Whether the method may be deleted: `false` if any payment was ever recorded with it.
     *
     * @var bool|null
     */
    public ?bool $can_remove = null;

    /**
     * The standard payment method that this one works like. One of {@link \WlSdk\RsPayMethodSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayMethodSid
     */
    public ?int $id_pay_method = null;

    /**
     * Whether clients may go into a negative account balance with this method. Always `false` while `is_client`
     * is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_account_negative = null;

    /**
     * Whether the method is turned on.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Whether clients may pay with this method in the online store.
     *
     * @var bool|null
     */
    public ?bool $is_client = null;

    /**
     * The key of the method.
     *
     * @var string|null
     */
    public ?string $k_pay_method = null;

    /**
     * The name of the method.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->can_remove = isset($data['can_remove']) ? (bool)$data['can_remove'] : null;
        $this->id_pay_method = isset($data['id_pay_method']) ? (int)$data['id_pay_method'] : null;
        $this->is_account_negative = isset($data['is_account_negative']) ? (bool)$data['is_account_negative'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_client = isset($data['is_client']) ? (bool)$data['is_client'] : null;
        $this->k_pay_method = isset($data['k_pay_method']) ? (string)$data['k_pay_method'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
