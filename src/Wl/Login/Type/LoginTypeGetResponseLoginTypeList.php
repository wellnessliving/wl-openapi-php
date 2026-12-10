<?php

namespace WlSdk\Wl\Login\Type;

class LoginTypeGetResponseLoginTypeList
{
    /**
     * The rank of the login type among the login types with the same `id_client_type`. A higher value ranks
     * higher: when several login types fit a client, the client gets the one with the highest rank.
     * If `is_franchisor` is `true`, the ranks compare only within the login types of one franchisee.
     * `null` for the predefined login types other than {@link \WlSdk\Wl\Login\Type\SystemSid}.
     *
     * @var int|null
     */
    public ?int $i_priority = null;

    /**
     * Client Type ID. One of {@link \WlSdk\Wl\Login\Type\ClientTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\ClientTypeSid
     */
    public ?int $id_client_type = null;

    /**
     * The predefined kind of the login type. One of {@link \WlSdk\Wl\Login\Type\SystemSid} constants.
     * `null` for a custom login type, created by the business.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\SystemSid
     */
    public ?int $id_login_type_system = null;

    /**
     * Deprecated Use `id_client_type` instead.
     * It will be `1` if the record contains a type of member.
     * It will be `0` if record contains some other type of client.
     * It will be `null` if the record contains some type of prospect.
     *
     * @var bool|null
     */
    public ?bool $is_member = null;

    /**
     * The login type key.
     *
     * @var string|null
     */
    public ?string $k_login_type = null;

    /**
     * The name of the login type.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    /**
     * Same as `s_title` offset.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->i_priority = isset($data['i_priority']) ? (int)$data['i_priority'] : null;
        $this->id_client_type = isset($data['id_client_type']) ? (int)$data['id_client_type'] : null;
        $this->id_login_type_system = isset($data['id_login_type_system']) ? (int)$data['id_login_type_system'] : null;
        $this->is_member = isset($data['is_member']) ? (bool)$data['is_member'] : null;
        $this->k_login_type = isset($data['k_login_type']) ? (string)$data['k_login_type'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
