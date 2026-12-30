<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

class StoreSettingPostResponsePayMethodStandard
{
    /**
     * The payment method. One of {@link \WlSdk\RsPayMethodSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsPayMethodSid
     */
    public ?int $id_pay_method = null;

    /**
     * `true` if the payment method has settings of its own, such as the payment from the account balance;
     * `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_editable = null;

    /**
     * The name of the payment method, in the language of the user.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->id_pay_method = isset($data['id_pay_method']) ? (int)$data['id_pay_method'] : null;
        $this->is_editable = isset($data['is_editable']) ? (bool)$data['is_editable'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
