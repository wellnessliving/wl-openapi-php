<?php

namespace WlSdk\Wl\Promotion\Staff;

class PromotionStaffListGetResponseStaff
{
    /**
     * The rate of the commission: an amount of money when `id_commission_type` is the flat type, a percent of the
     * price when it is the percent type.
     *
     * @var string|null
     */
    public ?string $f_rate = null;

    /**
     * The type of the commission. One of {@link \WlSdk\RsCommissionTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type = null;

    /**
     * The key of the pay rate.
     *
     * @var string|null
     */
    public ?string $k_staff_pay = null;

    /**
     * The full name of the staff member, as plain text.
     *
     * @var string|null
     */
    public ?string $text_full_name = null;

    /**
     * The title of the pay rate, as plain text.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The key of the user of the staff member.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function __construct(array $data)
    {
        $this->f_rate = isset($data['f_rate']) ? (string)$data['f_rate'] : null;
        $this->id_commission_type = isset($data['id_commission_type']) ? (int)$data['id_commission_type'] : null;
        $this->k_staff_pay = isset($data['k_staff_pay']) ? (string)$data['k_staff_pay'] : null;
        $this->text_full_name = isset($data['text_full_name']) ? (string)$data['text_full_name'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
    }
}
