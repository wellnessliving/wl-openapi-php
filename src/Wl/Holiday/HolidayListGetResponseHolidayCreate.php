<?php

namespace WlSdk\Wl\Holiday;

class HolidayListGetResponseHolidayCreate
{
    /**
     * The date and the time when the closed day was added, in UTC. `null` if it is not known, as for some
     *   closed days of old.
     *
     * @var string|null
     */
    public ?string $dtu_create = null;

    /**
     * The name of the staff member who added the closed day, the word "Admin" for an administrator of
     *   WellnessLiving when the user is not one. An empty string if it is not known.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    public function __construct(array $data)
    {
        $this->dtu_create = isset($data['dtu_create']) ? (string)$data['dtu_create'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
    }
}
