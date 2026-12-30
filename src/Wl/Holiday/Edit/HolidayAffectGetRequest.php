<?php

namespace WlSdk\Wl\Holiday\Edit;

class HolidayAffectGetRequest
{
    /**
     * The classes that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is `false`.
     *
     * `null` means an empty list.
     *
     * @var string[]|null
     */
    public ?array $a_class = null;

    /**
     * The events that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is `false`.
     *
     * `null` means an empty list.
     *
     * @var string[]|null
     */
    public ?array $a_event = null;

    /**
     * The locations that the closed day closes, a list of keys. Each location is closed on the dates of the closed
     * day
     * in its own time zone.
     *
     * `null` or an empty list closes the whole business, unless {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is
     * sent. Must not
     * be sent together with {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect}.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * The services that the closed day cancels, a list of keys. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is `false`.
     *
     * `null` means an empty list.
     *
     * @var string[]|null
     */
    public ?array $a_service = null;

    /**
     * The last date of the closed day, in the time zone of each of its locations or, for the whole business, of
     * the
     * business. For example `2026-12-31`. Required.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first date of the closed day, in the time zone of each of its locations or, for the whole business, of
     * the
     * business. For example `2026-12-24`. Required.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * Whether the closed day cancels all the classes.
     *
     * `true` cancels all the classes, `false` only the ones of {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect}.
     * `null` means
     * `false` when {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is sent, and `true` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_all_class = null;

    /**
     * Whether the closed day cancels all the events.
     *
     * `true` cancels all the events, `false` only the ones of {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect}. `null`
     * means
     * `false` when {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is sent, and `true` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_all_event = null;

    /**
     * Whether the closed day cancels all the services.
     *
     * `true` cancels all the services, `false` only the ones of {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect}.
     * `null` means
     * `false` when {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is sent, and `true` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_all_service = null;

    /**
     * The key of the business of the closed day.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the one location that the closed day closes: the same as {@link
     * \WlSdk\Wl\Holiday\Edit\HolidayAffect} of that
     * one location. `null` or an empty string for a closed day of the whole business, unless
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect} is sent. Must not be sent together with
     * {@link \WlSdk\Wl\Holiday\Edit\HolidayAffect}.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_class' => $this->a_class,
            'a_event' => $this->a_event,
            'a_location' => $this->a_location,
            'a_service' => $this->a_service,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'is_all_class' => $this->is_all_class,
            'is_all_event' => $this->is_all_event,
            'is_all_service' => $this->is_all_service,
            'k_business' => $this->k_business,
            'k_location' => $this->k_location,
            ],
            static fn ($v) => $v !== null
        );
    }
}
