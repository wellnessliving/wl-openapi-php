<?php

namespace WlSdk\Wl\Member\Progress\Field;

class FieldListGetResponseField
{
    /**
     * The units allowed for the measurement. Each one of {@link \WlSdk\Wl\Member\Progress\Field\MeasurementSid}
     * constants.
     * Empty if the measurement has no units.
     *
     * @var int[]|null
     */
    public ?array $a_measurement = null;

    /**
     * The types of the value allowed for the measurement. Each one of {@link
     * \WlSdk\Wl\Member\Progress\Field\TypeSid} constants.
     *
     * @var int[]|null
     */
    public ?array $a_type = null;

    /**
     * ID of the measurement. One of {@link \WlSdk\Wl\Member\Progress\Field\ProgressFieldSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Member\Progress\Field\ProgressFieldSid
     */
    public ?int $id_field = null;

    /**
     * The current unit of the measurement. One of {@link \WlSdk\Wl\Member\Progress\Field\MeasurementSid}
     * constants.
     * `null` if no unit is set for the measurement.
     *
     * @var int|null
     * @see \WlSdk\Wl\Member\Progress\Field\MeasurementSid
     */
    public ?int $id_measurement_unit = null;

    /**
     * The current type of the value of the measurement. One of {@link \WlSdk\Wl\Member\Progress\Field\TypeSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Member\Progress\Field\TypeSid
     */
    public ?int $id_type = null;

    /**
     * `true` if the measurement is active and is shown in the Progress Log, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the measurement is visible to clients, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_public = null;

    /**
     * `true` if a value of the measurement is required from clients, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_require = null;

    /**
     * `true` if a value of the measurement is required from staff members, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_require_staff = null;

    /**
     * The key of the measurement. Pass it as `k_field` to {@link \WlSdk\Wl\Member\Progress\Field\State} and
     * {@link \WlSdk\Wl\Member\Progress\Field\Edit\Field}.
     *
     * @var string|null
     */
    public ?string $k_field = null;

    /**
     * The title of the measurement: the title set by the business for a custom measurement (the goals), the
     * default title otherwise.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_measurement = isset($data['a_measurement']) ? (array)$data['a_measurement'] : null;
        $this->a_type = isset($data['a_type']) ? (array)$data['a_type'] : null;
        $this->id_field = isset($data['id_field']) ? (int)$data['id_field'] : null;
        $this->id_measurement_unit = isset($data['id_measurement_unit']) ? (int)$data['id_measurement_unit'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_public = isset($data['is_public']) ? (bool)$data['is_public'] : null;
        $this->is_require = isset($data['is_require']) ? (bool)$data['is_require'] : null;
        $this->is_require_staff = isset($data['is_require_staff']) ? (bool)$data['is_require_staff'] : null;
        $this->k_field = isset($data['k_field']) ? (string)$data['k_field'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
