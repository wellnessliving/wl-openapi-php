<?php

namespace WlSdk\Wl\Classes\Period\Edit;

/**
 * Response from POST
 */
class PeriodEditPostResponse
{
    /**
     * The added schedules, one for every day of the week and every start time.
     *
     * Each schedule has the following structure:
     *
     * @var PeriodEditPostResponseClassPeriod[]|null
     */
    public ?array $a_class_period = null;

    /**
     * Whether the clients enrolled in the whole event are booked into the new sessions later, by a background
     * task,
     * because there are too many of them.
     *
     * @var bool|null
     */
    public ?bool $is_postpone = null;

    /**
     * Whether the new instance of the event is added, but it could not be linked to the tuition plan
     * {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     *
     * @var bool|null
     */
    public ?bool $is_tuition_fail = null;

    /**
     * Key of the new instance of the event, with {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     *
     *
     * `null` when no instance is added.
     *
     * @var string|null
     */
    public ?string $k_class_new = null;

    public function __construct(array $data)
    {
        $this->a_class_period = isset($data['a_class_period']) ? array_map(static fn ($item) => new PeriodEditPostResponseClassPeriod((array)$item), (array)$data['a_class_period']) : null;
        $this->is_postpone = isset($data['is_postpone']) ? (bool)$data['is_postpone'] : null;
        $this->is_tuition_fail = isset($data['is_tuition_fail']) ? (bool)$data['is_tuition_fail'] : null;
        $this->k_class_new = isset($data['k_class_new']) ? (string)$data['k_class_new'] : null;
    }
}
