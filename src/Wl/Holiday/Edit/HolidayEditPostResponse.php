<?php

namespace WlSdk\Wl\Holiday\Edit;

/**
 * Response from POST
 */
class HolidayEditPostResponse
{
    /**
     * The key of the saved closed day: the key of the new closed day when a closed day is created.
     *
     * @var string|null
     */
    public ?string $k_holiday_save = null;

    public function __construct(array $data)
    {
        $this->k_holiday_save = isset($data['k_holiday_save']) ? (string)$data['k_holiday_save'] : null;
    }
}
