<?php

namespace WlSdk\Wl\Staff\PayRate;

class ListGetResponsePayRateData
{
    /**
     * The ranges of the count of clients of a range pay rate. Each range:
     *
     * @var ListGetResponsePayRateDataRange|null
     */
    public ?ListGetResponsePayRateDataRange $a_range = null;

    /**
     * Bonus per client above `i_client` clients. Paid when `is_bonus` is set.
     *
     * @var string|null
     */
    public ?string $f_bonus = null;

    /**
     * The maximum amount paid for a session. Applied when `is_cap` is set.
     *
     * @var string|null
     */
    public ?string $f_cap = null;

    /**
     * The maximum amount paid per day. Applied when `is_cap_day` is set.
     *
     * @var string|null
     */
    public ?string $f_cap_day = null;

    /**
     * Base rate per client.
     *
     * @var string|null
     */
    public ?string $f_client = null;

    /**
     * Rate for a session without clients. Paid when `is_empty` is set.
     *
     * @var string|null
     */
    public ?string $f_empty = null;

    /**
     * Base rate: per session, per hour or the commission, depending on `id_staff_pay`.
     *
     * @var string|null
     */
    public ?string $f_rate = null;

    /**
     * The count of clients above which `f_bonus` is paid.
     *
     * @var int|null
     */
    public ?int $i_client = null;

    /**
     * Type of the commission. One of {@link \WlSdk\RsCommissionTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsCommissionTypeSid
     */
    public ?int $id_commission_type = null;

    /**
     * Whether the bonus `f_bonus` is paid.
     *
     * @var bool|null
     */
    public ?bool $is_bonus = null;

    /**
     * Whether the cap `f_cap` is applied.
     *
     * @var bool|null
     */
    public ?bool $is_cap = null;

    /**
     * Whether the cap per day `f_cap_day` is applied.
     *
     * @var bool|null
     */
    public ?bool $is_cap_day = null;

    /**
     * Whether a session without clients is paid by `f_empty`.
     *
     * @var bool|null
     */
    public ?bool $is_empty = null;

    /**
     * Whether the base rate `f_rate` is paid.
     *
     * @var bool|null
     */
    public ?bool $is_rate = null;

    public function __construct(array $data)
    {
        $this->a_range = isset($data['a_range']) ? new ListGetResponsePayRateDataRange((array)$data['a_range']) : null;
        $this->f_bonus = isset($data['f_bonus']) ? (string)$data['f_bonus'] : null;
        $this->f_cap = isset($data['f_cap']) ? (string)$data['f_cap'] : null;
        $this->f_cap_day = isset($data['f_cap_day']) ? (string)$data['f_cap_day'] : null;
        $this->f_client = isset($data['f_client']) ? (string)$data['f_client'] : null;
        $this->f_empty = isset($data['f_empty']) ? (string)$data['f_empty'] : null;
        $this->f_rate = isset($data['f_rate']) ? (string)$data['f_rate'] : null;
        $this->i_client = isset($data['i_client']) ? (int)$data['i_client'] : null;
        $this->id_commission_type = isset($data['id_commission_type']) ? (int)$data['id_commission_type'] : null;
        $this->is_bonus = isset($data['is_bonus']) ? (bool)$data['is_bonus'] : null;
        $this->is_cap = isset($data['is_cap']) ? (bool)$data['is_cap'] : null;
        $this->is_cap_day = isset($data['is_cap_day']) ? (bool)$data['is_cap_day'] : null;
        $this->is_empty = isset($data['is_empty']) ? (bool)$data['is_empty'] : null;
        $this->is_rate = isset($data['is_rate']) ? (bool)$data['is_rate'] : null;
    }
}
