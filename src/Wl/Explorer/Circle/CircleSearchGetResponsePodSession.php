<?php

namespace WlSdk\Wl\Explorer\Circle;

class CircleSearchGetResponsePodSession
{
    /**
     * The start, in UTC, in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_session = null;

    /**
     * The distance from the point of the search of the member to the location, in kilometers, to 0.1.
     *
     * @var float|null
     */
    public ?float $f_distance_km = null;

    /**
     * The duration of the class, in minutes.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * Key of the business of the class.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the class.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * Key of the schedule.
     *
     * @var string|null
     */
    public ?string $k_class_period = null;

    /**
     * Key of the location.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The area of the location: the name of its city. Empty if the location has no city.
     *
     * @var string|null
     */
    public ?string $text_area = null;

    /**
     * The name of the class.
     *
     * @var string|null
     */
    public ?string $text_class = null;

    /**
     * The name of the studio: the name of the location.
     *
     * @var string|null
     */
    public ?string $text_location = null;

    public function __construct(array $data)
    {
        $this->dtu_session = isset($data['dtu_session']) ? (string)$data['dtu_session'] : null;
        $this->f_distance_km = isset($data['f_distance_km']) ? (float)$data['f_distance_km'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->k_business = isset($data['k_business']) ? (string)$data['k_business'] : null;
        $this->k_class = isset($data['k_class']) ? (string)$data['k_class'] : null;
        $this->k_class_period = isset($data['k_class_period']) ? (string)$data['k_class_period'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->text_area = isset($data['text_area']) ? (string)$data['text_area'] : null;
        $this->text_class = isset($data['text_class']) ? (string)$data['text_class'] : null;
        $this->text_location = isset($data['text_location']) ? (string)$data['text_location'] : null;
    }
}
