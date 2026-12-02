<?php

namespace WlSdk\Wl\Ticket;

/**
 * Response from GET
 */
class TicketContractGetResponse
{
    /**
     * Time of the decision on the contract, in the local time of the location of the session, MySQL format.
     *
     * For an agreed contract, the time when the buyer agreed. For a skipped contract, the time when the order was
     * bought: the contract is skipped at the sale, and the time of the skip is not kept. `null` if the contract is
     * not
     * required.
     *
     * @var string|null
     */
    public ?string $dtl_contract = null;

    /**
     * Text of the contract that the order was sold with, ready for the output to a page.
     *
     * It is the copy saved at the sale: a later change of the terms of the event does not change it. `null` if the
     * contract is not required.
     *
     * @var string|null
     */
    public ?string $html_contract = null;

    /**
     * Status of the contract of the order. One of {@link \WlSdk\Wl\Ticket\TicketContractStatusEnum} cases: `1` the
     * buyer agreed, `2`
     * the staff member who made the sale skipped the contract, `3` the event had no terms when the order was sold,
     * so
     * the contract is not required.
     *
     * A contract skipped at the sale and agreed later is agreed.
     *
     * @var int|null
     * @see \WlSdk\Wl\Ticket\TicketContractStatusEnum
     */
    public ?int $id_contract_status = null;

    /**
     * Full name of the staff member who skipped the contract: the user who was signed in at the sale.
     *
     * The name is read from the account of the staff member when the contract is loaded, so it follows a later
     * change
     * of the name. `null` if the contract is not skipped, or if the account of the staff member is deleted.
     *
     * @var string|null
     */
    public ?string $text_contract_skip_staff = null;

    /**
     * Number of the order, the same as {@link \WlSdk\Wl\Ticket\TicketContract}.
     *
     * @var string|null
     */
    public ?string $text_order_number = null;

    /**
     * Name of the event, with no date in it. The current name of the event, not the one at the sale. `null` if the
     * contract is not required.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->dtl_contract = isset($data['dtl_contract']) ? (string)$data['dtl_contract'] : null;
        $this->html_contract = isset($data['html_contract']) ? (string)$data['html_contract'] : null;
        $this->id_contract_status = isset($data['id_contract_status']) ? (int)$data['id_contract_status'] : null;
        $this->text_contract_skip_staff = isset($data['text_contract_skip_staff']) ? (string)$data['text_contract_skip_staff'] : null;
        $this->text_order_number = isset($data['text_order_number']) ? (string)$data['text_order_number'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
