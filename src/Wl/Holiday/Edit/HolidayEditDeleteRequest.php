<?php

namespace WlSdk\Wl\Holiday\Edit;

class HolidayEditDeleteRequest
{
    /**
     * The key of the business of the closed day.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the closed day to show, to edit or to remove.
     *
     * `null` for `get()` returns the values of a new closed day, and for
     * `post()` creates a new closed day. `delete()` requires the key.
     *
     * @var string|null
     */
    public ?string $k_holiday = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_holiday' => $this->k_holiday,
            ],
            static fn ($v) => $v !== null
        );
    }
}
