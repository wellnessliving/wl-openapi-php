<?php

namespace WlSdk\Wl\Holiday\Edit;

class HolidayAffectGetResponseClientVisit
{
    /**
     * The end of the visit, the date and the time in the time zone of its location. For example
     * `2026-12-24 10:00:00`.
     *
     * @var string|null
     */
    public ?string $dtl_end = null;

    /**
     * The start of the visit, the date and the time in the time zone of its location. For example
     * `2026-12-24 09:00:00`.
     *
     * @var string|null
     */
    public ?string $dtl_start = null;

    /**
     * The key of the visit.
     *
     * @var string|null
     */
    public ?string $k_visit = null;

    /**
     * The title of the class, the event or the service of the visit.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->dtl_end = isset($data['dtl_end']) ? (string)$data['dtl_end'] : null;
        $this->dtl_start = isset($data['dtl_start']) ? (string)$data['dtl_start'] : null;
        $this->k_visit = isset($data['k_visit']) ? (string)$data['k_visit'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
