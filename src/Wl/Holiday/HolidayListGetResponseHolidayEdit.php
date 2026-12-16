<?php

namespace WlSdk\Wl\Holiday;

class HolidayListGetResponseHolidayEdit
{
    /**
     * The date and the time of the last save, in UTC.
     *
     * @var string|null
     */
    public ?string $dtu_edit = null;

    /**
     * The name of the staff member who saved the closed day last, the word "Admin" for an administrator of
     *   WellnessLiving when the user is not one. An empty string if it is not known.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    public function __construct(array $data)
    {
        $this->dtu_edit = isset($data['dtu_edit']) ? (string)$data['dtu_edit'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
    }
}
