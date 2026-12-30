<?php

namespace WlSdk\Wl\Business\Account\Subscription;

/**
 * Response from GET
 */
class SubscriptionInfoGetResponse
{
    /**
     * Date since which the currently active plan of the subscription is active.
     *
     * A local date of the business in MySQL format (`Y-m-d`). `null` if the subscription is not active, or if it
     * is
     * active only because of a trial and its plan is not a paid one.
     *
     * @var string|null
     */
    public ?string $dl_activate = null;

    /**
     * Locale ID of the business which subscription information is requested for.
     *
     * @var int|null
     * @see \WlSdk\Core\Locale\LocaleSid
     */
    public ?int $id_locale = null;

    /**
     * Currently active plan ID for requested subscription.
     *
     * Depending on subscription type constant from one of {@link \WlSdk\Wl\Business\Account\Subscription\PlanSid}
     * inheritors.
     *
     * @var int|null
     */
    public $id_plan = null;

    /**
     * Whether subscription is active.
     *
     * `true` if subscription is active, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    public function __construct(array $data)
    {
        $this->dl_activate = isset($data['dl_activate']) ? (string)$data['dl_activate'] : null;
        $this->id_locale = isset($data['id_locale']) ? (int)$data['id_locale'] : null;
        $this->id_plan = $data['id_plan'] ?? null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
    }
}
