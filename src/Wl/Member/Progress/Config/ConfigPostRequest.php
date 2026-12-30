<?php

namespace WlSdk\Wl\Member\Progress\Config;

class ConfigPostRequest
{
    /**
     * Key of the business whose settings are read or saved.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Day of the month on which a period starts, from `1` to `31`.
     *
     * It is used only when {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_duration} is {@link
     * \WlSdk\ADurationSid} and
     * {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_date_month} is {@link
     * \WlSdk\Wl\Member\Progress\Config\MonthDateSid}. In the result it is `null` in the other
     * cases, and sent in them it is refused.
     *
     * `null` on `post()` means that the stored value is kept.
     *
     * @var int|null
     */
    public ?int $i_day_month = null;

    /**
     * Number of days before the due date of a required update in which an update of a client already counts.
     *
     * `0` means that an update counts only from the due date. It is used only when {@link
     * \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$is_require}
     * is `true`, and the result is `0` when it is `false`; a number other than `0` sent then is refused. A
     * negative
     * number and a number greater than `2147483647` are refused.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var int|null
     */
    public ?int $i_day_prior = null;

    /**
     * Number of periods of {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_duration} between two
     * required updates, from `1` to `31`.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Day of the month on which a period starts.
     *
     * It is used only when {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_duration} is {@link
     * \WlSdk\ADurationSid}. In the result it is `null`
     * in the other cases, and when it is not set; sent with another period it is refused.
     *
     * `null` on `post()` means that the stored value is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Member\Progress\Config\MonthDateSid
     */
    public ?int $id_date_month = null;

    /**
     * Day of the week on which a period starts.
     *
     * It is used only when {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$id_duration} is {@link
     * \WlSdk\ADurationSid}, and is required then: a
     * weekly period without it is refused. In the result it is `null` in the other cases, and sent with another
     * period it is refused.
     *
     * `null` on `post()` means that the stored value is kept.
     *
     * @var int|null
     * @see \WlSdk\ADateWeekSid
     */
    public ?int $id_date_week = null;

    /**
     * Period between two required updates: a day, a week or a month.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * `true` if clients can add their own measurements, `false` otherwise.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var bool|null
     */
    public ?bool $is_client = null;

    /**
     * `true` if clients must add updates, `false` otherwise.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var bool|null
     */
    public ?bool $is_require = null;

    /**
     * `true` if staff must verify the measurements that clients add, `false` otherwise.
     *
     * It works only when {@link \WlSdk\Wl\Member\Progress\Config\ConfigGetResponse::$is_client} is `true`: the
     * result is `false` when clients cannot add
     * measurements, and `true` sent then is refused.
     *
     * `null` on `post()` means that the stored value is kept. Not `null` in the result.
     *
     * @var bool|null
     */
    public ?bool $is_staff = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'i_day_month' => $this->i_day_month,
            'i_day_prior' => $this->i_day_prior,
            'i_duration' => $this->i_duration,
            'id_date_month' => $this->id_date_month,
            'id_date_week' => $this->id_date_week,
            'id_duration' => $this->id_duration,
            'is_client' => $this->is_client,
            'is_require' => $this->is_require,
            'is_staff' => $this->is_staff,
            ],
            static fn ($v) => $v !== null
        );
    }
}
