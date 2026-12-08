<?php

namespace WlSdk\Wl\Resource\Schedule\Edit;

/**
 * Response from DELETE
 */
class EditDeleteResponse
{
    /**
     * The clients booked to the appointments of the asset that the change impacts.
     *
     * For a call that cancels the bookings (DELETE, or PUT with {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}
     * set), these bookings are
     * cancelled when the change is saved. For PUT without {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit}, the
     * bookings stay as they are.
     *
     * Each element is one client of one appointment:
     *
     * @var EditDeleteResponseBooking[]|null
     */
    public ?array $a_booking = null;

    /**
     * The periods of the asset that the change inserted or updated, as they are after the change.
     *
     * Empty if nothing was saved, see {@link \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$is_save}.
     *
     * Each element is one period:
     *
     * @var EditDeleteResponseResourcePeriod[]|null
     */
    public ?array $a_resource_period = null;

    /**
     * Keys of the periods of the asset that the change deleted.
     *
     * Empty if nothing was saved, see {@link \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$is_save}.
     *
     * @var string[]|null
     */
    public ?array $a_resource_period_remove = null;

    /**
     * Whether the change was saved.
     *
     * `true` if the change was saved.
     * `false` if nothing was saved, because the change cancels the bookings listed in {@link
     * \WlSdk\Wl\Resource\Schedule\Edit\EditPutResponse::$a_booking}
     * and {@link \WlSdk\Wl\Resource\Schedule\Edit\Edit} is not set.
     *
     * @var bool|null
     */
    public ?bool $is_save = null;

    public function __construct(array $data)
    {
        $this->a_booking = isset($data['a_booking']) ? array_map(static fn ($item) => new EditDeleteResponseBooking((array)$item), (array)$data['a_booking']) : null;
        $this->a_resource_period = isset($data['a_resource_period']) ? array_map(static fn ($item) => new EditDeleteResponseResourcePeriod((array)$item), (array)$data['a_resource_period']) : null;
        $this->a_resource_period_remove = isset($data['a_resource_period_remove']) ? (array)$data['a_resource_period_remove'] : null;
        $this->is_save = isset($data['is_save']) ? (bool)$data['is_save'] : null;
    }
}
