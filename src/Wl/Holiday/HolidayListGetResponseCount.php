<?php

namespace WlSdk\Wl\Holiday;

class HolidayListGetResponseCount
{
    /**
     * The number of every closed day that matches the search.
     *
     * @var int|null
     */
    public ?int $i_all = null;

    /**
     * The number of the closed days that match the search and ended before today in the time zones of all
     * their locations.
     *
     * @var int|null
     */
    public ?int $i_past = null;

    /**
     * The number of the closed days that match the search and end today or later in the time zone of at least
     * one of their locations, those that are running now included. The locations of a closed day of all the
     * locations are the locations of the business.
     *
     * @var int|null
     */
    public ?int $i_upcoming = null;

    public function __construct(array $data)
    {
        $this->i_all = isset($data['i_all']) ? (int)$data['i_all'] : null;
        $this->i_past = isset($data['i_past']) ? (int)$data['i_past'] : null;
        $this->i_upcoming = isset($data['i_upcoming']) ? (int)$data['i_upcoming'] : null;
    }
}
