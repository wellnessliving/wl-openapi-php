<?php

namespace WlSdk\Wl\Visit\Kiosk;

/**
 * Response from GET
 */
class EvaluateGetResponse
{
    /**
     * Every reason why the check-in would be refused, in the order of the check-in.
     *
     * Each is one of {@link \WlSdk\Wl\Visit\VisitDenyReasonSid} constants. The first one equals {@link
     * \WlSdk\Wl\Visit\Kiosk\EvaluateGetResponse::$id_deny_reason}.
     * Empty if no reason is found; the check-in still may be refused by the rules of the booking. A client already
     * checked in on the day gets only {@link \WlSdk\Wl\Visit\VisitDenyReasonSid}.
     *
     * @var int[]|null
     */
    public ?array $a_deny_reason = null;

    /**
     * Passes of the client that may pay for a gym visit.
     *
     * The pass that the check-in would take is marked with `is_use`. No pass is marked when the check-in would
     * take
     * the booked visit of the day at the location of the kiosk.
     *
     * @var EvaluateGetResponseLoginPromotion[]|null
     */
    public ?array $a_login_promotion = null;

    /**
     * Time of the check-in of the gym visit of the day, in UTC and MySQL format, for example `2026-11-05
     * 14:30:00`.
     *
     * The time of the visit when the visit has not been checked in. `null` if the client has no gym visit on the
     * day.
     *
     * @var string|null
     */
    public ?string $dtu_attend = null;

    /**
     * The first reason why the check-in would be refused, the first element of {@link
     * \WlSdk\Wl\Visit\Kiosk\EvaluateGetResponse::$a_deny_reason}.
     *
     * One of {@link \WlSdk\Wl\Visit\VisitDenyReasonSid} constants. `0` if no reason is found; the check-in still
     * may be refused by
     * the rules of the booking.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitDenyReasonSid
     */
    public ?int $id_deny_reason = null;

    /**
     * Reason why the pass of the client does not pay for the visit.
     *
     * One of {@link \WlSdk\Wl\Visit\VisitDenyReasonSid} constants. `0` if a pass pays for the visit.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\VisitDenyReasonSid
     */
    public ?int $id_unpaid_reason = null;

    /**
     * Whether the gym visit of the day is checked in.
     *
     * `false` also when the client has no gym visit on the day.
     *
     * @var bool|null
     */
    public ?bool $is_attend = null;

    /**
     * Whether the pass that the check-in would take has 2 or fewer visits left.
     *
     * `false` when no pass would be taken or the pass is unlimited.
     *
     * @var bool|null
     */
    public ?bool $is_pass_last_visit = null;

    /**
     * Whether a pass of the client has expired.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_expired = null;

    /**
     * Whether a pass of the client is on hold.
     *
     * @var bool|null
     */
    public ?bool $is_promotion_hold = null;

    /**
     * Location of the gym visit of the day; it may be another location of the business.
     *
     * `null` if the client has no gym visit on the day.
     *
     * @var string|null
     */
    public ?string $k_location_visit = null;

    /**
     * Gym visit of the client on the local day of the location.
     *
     * `null` if the client has no gym visit on the day.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    public function __construct(array $data)
    {
        $this->a_deny_reason = isset($data['a_deny_reason']) ? (array)$data['a_deny_reason'] : null;
        $this->a_login_promotion = isset($data['a_login_promotion']) ? array_map(static fn ($item) => new EvaluateGetResponseLoginPromotion((array)$item), (array)$data['a_login_promotion']) : null;
        $this->dtu_attend = isset($data['dtu_attend']) ? (string)$data['dtu_attend'] : null;
        $this->id_deny_reason = isset($data['id_deny_reason']) ? (int)$data['id_deny_reason'] : null;
        $this->id_unpaid_reason = isset($data['id_unpaid_reason']) ? (int)$data['id_unpaid_reason'] : null;
        $this->is_attend = isset($data['is_attend']) ? (bool)$data['is_attend'] : null;
        $this->is_pass_last_visit = isset($data['is_pass_last_visit']) ? (bool)$data['is_pass_last_visit'] : null;
        $this->is_promotion_expired = isset($data['is_promotion_expired']) ? (bool)$data['is_promotion_expired'] : null;
        $this->is_promotion_hold = isset($data['is_promotion_hold']) ? (bool)$data['is_promotion_hold'] : null;
        $this->k_location_visit = isset($data['k_location_visit']) ? (string)$data['k_location_visit'] : null;
        $this->k_visit = isset($data['k_visit']) ? (string)$data['k_visit'] : null;
    }
}
