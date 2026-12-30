<?php

namespace WlSdk\Wl\Holiday;

/**
 * Response from GET
 */
class HolidayListGetResponse
{
    /**
     * The numbers of the closed days of each quick filter that match the search
     * {@link \WlSdk\Wl\Holiday\HolidayList}, whatever filter {@link \WlSdk\Wl\Holiday\HolidayList} is chosen.
     *
     * @var HolidayListGetResponseCount|null
     */
    public ?HolidayListGetResponseCount $a_count = null;

    /**
     * The closed days of the requested page, in the requested order.
     *
     * @var HolidayListGetResponseHoliday[]|null
     */
    public ?array $a_holiday = null;

    /**
     * The number of the closed days of the chosen filter that match the search, on all the pages.
     *
     * @var int|null
     */
    public ?int $i_total = null;

    public function __construct(array $data)
    {
        $this->a_count = isset($data['a_count']) ? new HolidayListGetResponseCount((array)$data['a_count']) : null;
        $this->a_holiday = isset($data['a_holiday']) ? array_map(static fn ($item) => new HolidayListGetResponseHoliday((array)$item), (array)$data['a_holiday']) : null;
        $this->i_total = isset($data['i_total']) ? (int)$data['i_total'] : null;
    }
}
