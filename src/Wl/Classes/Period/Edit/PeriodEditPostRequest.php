<?php

namespace WlSdk\Wl\Classes\Period\Edit;

class PeriodEditPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of a class or of an event instance of the business.
     *
     * On POST the schedules are added to it, or, with {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}, it is the
     * instance that
     * the new instance copies. On DELETE it is the instance to remove: an instance of an event whose block has
     * another
     * active instance.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    /**
     * Days of the week of the schedules. One of {@link \WlSdk\ADateWeekSid} constants each.
     *
     * A schedule is added for every day and every start time of {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     * The days must fall
     * between {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit} and {@link
     * \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     *
     * @var int[]|null
     */
    public ?array $a_day = null;

    /**
     * Keys of the assets that the sessions of the schedules take. Each asset is of the location of the schedules
     * and of
     * a kind that the class may take.
     *
     * @var string[]|null
     */
    public ?array $a_resource = null;

    /**
     * Staff members who lead the sessions. At least one.
     *
     * Each staff member has the following structure:
     *
     * @var array[]|null
     */
    public ?array $a_staff = null;

    /**
     * Start times of the sessions, with their durations. At least one.
     *
     * Each start time has the following structure:
     *
     * @var array[]|null
     */
    public ?array $a_start = null;

    /**
     * Keys of the locations from which the clients may book the virtual sessions. Used for a virtual class with
     * {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit} set. Each is a location of the business.
     *
     * @var string[]|null
     */
    public ?array $a_virtual_location = null;

    /**
     * The last date of the schedules, local, in MySQL format: `2026-06-30`.
     *
     * `null` for a schedule of a class without an end. An event always has an end date: for a single date it is
     * equal
     * to {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * The first date of the schedules, local, in MySQL format: `2026-06-01`.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The date and the time when the sessions are shown to the clients, local, in MySQL format: `2026-05-25
     * 09:00:00`.
     *
     * `null` to show them at once.
     *
     * @var string|null
     */
    public ?string $dtl_publish = null;

    /**
     * The date and the time when the sessions are hidden from the clients, local, in MySQL format:
     * `2026-07-01 00:00:00`.
     *
     * `null` to not hide them.
     *
     * @var string|null
     */
    public ?string $dtl_unpublish = null;

    /**
     * Whether the clients of other locations, {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}, may book the
     * virtual
     * sessions. Used for a virtual class.
     *
     * @var bool|null
     */
    public ?bool $has_virtual_location = null;

    /**
     * The number of the spots of the sessions that are offered through `WellnessLiving` Promote, with
     * {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit} set. It is not more than the capacity.
     *
     * @var int|null
     */
    public ?int $i_available = null;

    /**
     * The capacity of the sessions.
     *
     * `null` to take the capacity of the class, or the capacity of the event that new sessions get.
     *
     * @var int|null
     */
    public ?int $i_capacity = null;

    /**
     * How many periods of {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit} the sessions repeat after: `2` with a
     * week for every other
     * week. A schedule of one date always takes the default.
     *
     * @var int|null
     */
    public ?int $i_repeat = 1;

    /**
     * The period that the sessions repeat by. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_repeat = null;

    /**
     * Whether a new instance of the event {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit} is added, a copy of it,
     * and the schedules
     * are added to the new instance. Used for an event only.
     *
     * @var bool|null
     */
    public ?bool $is_block_new = null;

    /**
     * Whether the sessions may be booked through `ClassPass`.
     *
     * @var bool|null
     */
    public ?bool $is_class_pass = null;

    /**
     * Whether a schedule of one date on a closed day of the location is confirmed.
     *
     * Without it such a schedule is refused with the error `holiday`, and its message asks whether to schedule.
     *
     * @var bool|null
     */
    public ?bool $is_confirm = null;

    /**
     * Whether the sessions may be booked through `GymPass`.
     *
     * @var bool|null
     */
    public ?bool $is_gym_pass = null;

    /**
     * Whether the new sessions are not promoted to the clients by the automations of the business.
     *
     * @var bool|null
     */
    public ?bool $is_notify_skip = null;

    /**
     * Whether a part of the spots of the sessions is offered through `WellnessLiving` Promote, see
     * {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}.
     *
     * @var bool|null
     */
    public ?bool $is_prospect = null;

    /**
     * Key of the location of the schedules. A location of the business.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * The price of a session for a drop-in.
     *
     * `null` to take the price of the class. The price of a block event is always the price of the event.
     * The column of the price is `decimal(30,2)`, so a longer amount is refused.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * The amount that the business gets for a visit booked through `ClassPass`.
     *
     * @var string|null
     */
    public ?string $m_revenue_class_pass = null;

    /**
     * The amount that the business gets for a visit booked through `GymPass`.
     *
     * @var string|null
     */
    public ?string $m_revenue_gym_pass = null;

    /**
     * The room of the sessions. 1024 characters at most.
     *
     * @var string|null
     */
    public ?string $s_room = null;

    /**
     * Special instructions for the clients of the sessions. 16384 characters at most.
     *
     * @var string|null
     */
    public ?string $s_special = null;

    /**
     * Key of the tuition plan that the new instance of the event is linked to, with
     * {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}. An active plan of the business.
     *
     * An empty string to not link the instance.
     *
     * @var string|null
     */
    public ?string $text_tuition_id = null;

    /**
     * The link to join the sessions of a virtual class of a service that is not integrated. 1024 characters at
     * most.
     * Another class refuses a link.
     *
     * @var string|null
     */
    public ?string $url_join = null;

    /**
     * The staff note of the schedules, which the staff sees on the attendance list. 600 visible characters at
     * most.
     * An event has no staff note, and this field is ignored for it.
     *
     * It is the XML of the visual editor; the server cleans it before it is saved. A longer XML is refused before
     * the
     * sanitizer reads it, because the limit of the visible text is checked only after the cleaning. 16383
     * characters
     * of 4 bytes of UTF-8 each fill the `blob` column of the note.
     *
     * @var string|null
     */
    public ?string $xml_staff_note = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_class' => $this->k_class,
            'a_day' => $this->a_day,
            'a_resource' => $this->a_resource,
            'a_staff' => $this->a_staff,
            'a_start' => $this->a_start,
            'a_virtual_location' => $this->a_virtual_location,
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'dtl_publish' => $this->dtl_publish,
            'dtl_unpublish' => $this->dtl_unpublish,
            'has_virtual_location' => $this->has_virtual_location,
            'i_available' => $this->i_available,
            'i_capacity' => $this->i_capacity,
            'i_repeat' => $this->i_repeat,
            'id_repeat' => $this->id_repeat,
            'is_block_new' => $this->is_block_new,
            'is_class_pass' => $this->is_class_pass,
            'is_confirm' => $this->is_confirm,
            'is_gym_pass' => $this->is_gym_pass,
            'is_notify_skip' => $this->is_notify_skip,
            'is_prospect' => $this->is_prospect,
            'k_location' => $this->k_location,
            'm_price' => $this->m_price,
            'm_revenue_class_pass' => $this->m_revenue_class_pass,
            'm_revenue_gym_pass' => $this->m_revenue_gym_pass,
            's_room' => $this->s_room,
            's_special' => $this->s_special,
            'text_tuition_id' => $this->text_tuition_id,
            'url_join' => $this->url_join,
            'xml_staff_note' => $this->xml_staff_note,
            ],
            static fn ($v) => $v !== null
        );
    }
}
