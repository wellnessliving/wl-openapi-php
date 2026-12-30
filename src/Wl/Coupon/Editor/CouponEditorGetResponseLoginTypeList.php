<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorGetResponseLoginTypeList
{
    /**
     * The kind of the clients of the type. One of {@link \WlSdk\Wl\Login\Type\ClientTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\ClientTypeSid
     */
    public ?int $id_client_type = null;

    /**
     * Key of the type.
     *
     * @var string|null
     */
    public ?string $k_login_type = null;

    /**
     * Title of the type, plain text.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->id_client_type = isset($data['id_client_type']) ? (int)$data['id_client_type'] : null;
        $this->k_login_type = isset($data['k_login_type']) ? (string)$data['k_login_type'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
