<?php

namespace WlSdk\Wl\Holiday;

class HolidayListGetResponseHoliday
{
    /**
     * Who added the closed day and when.
     *
     * @var HolidayListGetResponseHolidayCreate|null
     */
    public ?HolidayListGetResponseHolidayCreate $a_create = null;

    /**
     * Who saved the closed day last and when. `null` if the closed day was never saved again after it was
     * added.
     *
     * @var HolidayListGetResponseHolidayEdit|null
     */
    public ?HolidayListGetResponseHolidayEdit $a_edit = null;

    /**
     * The locations that the closed day closes, in alphabetical order. Empty for a closed day of all the
     * locations. A location that was removed since is listed too.
     *
     * @var HolidayListGetResponseHolidayLocation|null
     */
    public ?HolidayListGetResponseHolidayLocation $a_location = null;

    /**
     * Whether the user may edit the closed day: the user has the access to every location of it, and to all the
     * locations for a closed day of all the locations or of selected locations none of which is left.
     *
     * @var bool|null
     */
    public ?bool $can_edit = null;

    /**
     * Whether the user may remove the closed day, by the same rule as the removal itself: the user has the
     * access to every location of it, and for a closed day of all the locations or of selected locations none of
     * which is left also the access to all the locations and the privilege to edit the business.
     *
     * @var bool|null
     */
    public ?bool $can_remove = null;

    /**
     * The last date of the closed day, in the time zone of its locations. For example `2026-12-31`.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first date of the closed day, in the time zone of its locations. For example `2026-12-24`.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * Whether the closed day closes all the locations of the business, the ones added later included.
     *
     * @var bool|null
     */
    public ?bool $is_location_all = null;

    /**
     * The key of the closed day.
     *
     * @var string|null
     */
    public ?string $k_holiday = null;

    /**
     * The message of the closed day that the clients see on the schedule.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_create = isset($data['a_create']) ? new HolidayListGetResponseHolidayCreate((array)$data['a_create']) : null;
        $this->a_edit = isset($data['a_edit']) ? new HolidayListGetResponseHolidayEdit((array)$data['a_edit']) : null;
        $this->a_location = isset($data['a_location']) ? new HolidayListGetResponseHolidayLocation((array)$data['a_location']) : null;
        $this->can_edit = isset($data['can_edit']) ? (bool)$data['can_edit'] : null;
        $this->can_remove = isset($data['can_remove']) ? (bool)$data['can_remove'] : null;
        $this->dl_end = isset($data['dl_end']) ? (string)$data['dl_end'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->is_location_all = isset($data['is_location_all']) ? (bool)$data['is_location_all'] : null;
        $this->k_holiday = isset($data['k_holiday']) ? (string)$data['k_holiday'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
