<?php

namespace WlSdk\Wl\Calendar\Provider;

class ProviderStateGetResponseProvider
{
    /**
     * CID of the calendar provider. One of {@link \WlSdk\Wl\Calendar\Provider\CalendarProviderAbstract}
     * subclasses.
     *
     * @var int|null
     * @see \WlSdk\Wl\Calendar\Provider\CalendarProviderAbstract
     */
    public ?int $cid_provider = null;

    /**
     * `true` if a calendar of this provider is recorded for the user, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $has_calendar = null;

    /**
     * `true` if the user has granted access to the account of this provider and the grant is marked as expired:
     * only connecting the account again renews it. `false` if the grant is not expired, or if there is no grant.
     *
     * @var bool|null
     */
    public ?bool $is_expire = null;

    /**
     * `true` if the user has granted access to the account of this provider, `false` otherwise. `false` does not
     * tell whether the user never connected the account, or the grant was removed after the provider refused it.
     *
     * @var bool|null
     */
    public ?bool $is_link = null;

    public function __construct(array $data)
    {
        $this->cid_provider = isset($data['cid_provider']) ? (int)$data['cid_provider'] : null;
        $this->has_calendar = isset($data['has_calendar']) ? (bool)$data['has_calendar'] : null;
        $this->is_expire = isset($data['is_expire']) ? (bool)$data['is_expire'] : null;
        $this->is_link = isset($data['is_link']) ? (bool)$data['is_link'] : null;
    }
}
