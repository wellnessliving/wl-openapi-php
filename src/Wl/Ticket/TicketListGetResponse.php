<?php

namespace WlSdk\Wl\Ticket;

/**
 * Response from GET
 */
class TicketListGetResponse
{
    /**
     * Location of the session. Has the next structure:
     *
     * @var TicketListGetResponseLocation|null
     */
    public ?TicketListGetResponseLocation $a_location = null;

    /**
     * Orders of the session, from the most recent purchase to the oldest one. Every item has the next structure:
     *
     * @var TicketListGetResponseOrder[]|null
     */
    public ?array $a_order = null;

    /**
     * Off-site location of the session: an asset of the Off-site Location category assigned to the class period of
     * the session, which the schedule shows instead of the location. `null` if the session has no off-site
     * location.
     * Has the next structure:
     *
     * @var TicketListGetResponseResourceLocation|null
     */
    public ?TicketListGetResponseResourceLocation $a_resource_location = null;

    /**
     * Staff members of the session, who lead it. Every item has the next structure:
     *
     * @var TicketListGetResponseStaff[]|null
     */
    public ?array $a_staff = null;

    /**
     * Tickets of the session, cancelled ones included. Every item has the next structure:
     *
     * @var TicketListGetResponseTicket[]|null
     */
    public ?array $a_ticket = null;

    /**
     * Ticket types of the event, including the ones with nothing sold. Hidden types are listed only if a ticket of
     * the type is in the session. Every item has the next structure:
     *
     * @var TicketListGetResponseTicketOption[]|null
     */
    public ?array $a_ticket_option = null;

    /**
     * Whether the current user may cancel this session, by the same check as the form that modifies the schedule:
     * the
     * form lets the user in, and accepts a change of this single session on save. A WL admin needs the
     * `rs.class.period.edit` privilege. A staff member needs a privilege to edit the schedule of events (of
     * classes for
     * a class), access to the class, and the privilege to edit the events (classes) of others or to own the class.
     * A
     * session that starts in the past also needs the privilege to edit the past schedule, and a session that
     * starts in
     * the future the privilege to edit the future schedule.
     *
     * Always the same as {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$can_substitute}.
     *
     * @var bool|null
     */
    public ?bool $can_cancel = null;

    /**
     * Whether the current user may refund a purchase in the business, by the same check as the refund panel. A
     * staff
     * member needs access to the business and the privilege to refund transactions. A WL admin needs the
     * `wl.pay.refund` privilege.
     *
     * @var bool|null
     */
    public ?bool $can_refund = null;

    /**
     * Whether the current user may sell in the store of the business for staff, where tickets of the session are
     * sold. A staff member needs the privilege to sell in the store. A WL admin always may.
     *
     * Unlike {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$is_sell}, it does not depend on free seats or on the
     * time of the session.
     *
     * @var bool|null
     */
    public ?bool $can_sell = null;

    /**
     * Whether the current user may substitute the instructor of this session, by the same check as the form that
     * modifies the schedule: the form lets the user in, and accepts a change of this single session on save. A WL
     * admin needs the `rs.class.period.edit` privilege. A staff member needs a privilege to edit the schedule of
     * events
     * (of classes for a class), access to the class, and the privilege to edit the events (classes) of others or
     * to own
     * the class. A session that starts in the past also needs the privilege to edit the past schedule, and a
     * session
     * that starts in the future the privilege to edit the future schedule.
     *
     * Always the same as {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$can_cancel}.
     *
     * @var bool|null
     */
    public ?bool $can_substitute = null;

    /**
     * End of the session, in the local time of the location, MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_end = null;

    /**
     * Start of the session, in the local time of the location, MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_start = null;

    /**
     * Number of tickets of the session that are checked in.
     *
     * @var int|null
     */
    public ?int $i_attend = null;

    /**
     * Number of tickets that can be sold for the event.
     *
     * @var int|null
     */
    public ?int $i_capacity = null;

    /**
     * Number of tickets sold for the session, not counting cancelled ones.
     *
     * Counts tickets, not buyers.
     *
     * @var int|null
     */
    public ?int $i_sold = null;

    /**
     * Whether the session has ended.
     *
     * @var bool|null
     */
    public ?bool $is_past = null;

    /**
     * Whether the current user can see the sales report, by the same check as the page of the sales report: a WL
     * admin
     * always can, a staff member needs the privilege to view the sales report. Money fields are always returned,
     * the
     * client hides them when this is `false`.
     *
     * @var bool|null
     */
    public ?bool $is_sales_report = null;

    /**
     * Whether tickets of the session can still be sold: there are free seats, and the session has not ended.
     *
     * @var bool|null
     */
    public ?bool $is_sell = null;

    /**
     * Key of the currency of all amounts of the answer.
     *
     * @var string|null
     */
    public ?string $k_currency = null;

    /**
     * Total paid for the tickets of the session, net of refunds. Decimal string, in the currency
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}.
     *
     * @var string|null
     */
    public ?string $m_total = null;

    /**
     * Name of the event, with no date in it.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * Link to book the event of the session directly. Empty: the event is not shown on any tab.
     *
     * @var string|null
     */
    public ?string $url_booking = null;

    /**
     * Link to the checkout page of the event of the session.
     *
     * @var string|null
     */
    public ?string $url_checkout = null;

    public function __construct(array $data)
    {
        $this->a_location = isset($data['a_location']) ? new TicketListGetResponseLocation((array)$data['a_location']) : null;
        $this->a_order = isset($data['a_order']) ? array_map(static fn ($item) => new TicketListGetResponseOrder((array)$item), (array)$data['a_order']) : null;
        $this->a_resource_location = isset($data['a_resource_location']) ? new TicketListGetResponseResourceLocation((array)$data['a_resource_location']) : null;
        $this->a_staff = isset($data['a_staff']) ? array_map(static fn ($item) => new TicketListGetResponseStaff((array)$item), (array)$data['a_staff']) : null;
        $this->a_ticket = isset($data['a_ticket']) ? array_map(static fn ($item) => new TicketListGetResponseTicket((array)$item), (array)$data['a_ticket']) : null;
        $this->a_ticket_option = isset($data['a_ticket_option']) ? array_map(static fn ($item) => new TicketListGetResponseTicketOption((array)$item), (array)$data['a_ticket_option']) : null;
        $this->can_cancel = isset($data['can_cancel']) ? (bool)$data['can_cancel'] : null;
        $this->can_refund = isset($data['can_refund']) ? (bool)$data['can_refund'] : null;
        $this->can_sell = isset($data['can_sell']) ? (bool)$data['can_sell'] : null;
        $this->can_substitute = isset($data['can_substitute']) ? (bool)$data['can_substitute'] : null;
        $this->dtl_end = isset($data['dtl_end']) ? (string)$data['dtl_end'] : null;
        $this->dtl_start = isset($data['dtl_start']) ? (string)$data['dtl_start'] : null;
        $this->i_attend = isset($data['i_attend']) ? (int)$data['i_attend'] : null;
        $this->i_capacity = isset($data['i_capacity']) ? (int)$data['i_capacity'] : null;
        $this->i_sold = isset($data['i_sold']) ? (int)$data['i_sold'] : null;
        $this->is_past = isset($data['is_past']) ? (bool)$data['is_past'] : null;
        $this->is_sales_report = isset($data['is_sales_report']) ? (bool)$data['is_sales_report'] : null;
        $this->is_sell = isset($data['is_sell']) ? (bool)$data['is_sell'] : null;
        $this->k_currency = isset($data['k_currency']) ? (string)$data['k_currency'] : null;
        $this->m_total = isset($data['m_total']) ? (string)$data['m_total'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_booking = isset($data['url_booking']) ? (string)$data['url_booking'] : null;
        $this->url_checkout = isset($data['url_checkout']) ? (string)$data['url_checkout'] : null;
    }
}
