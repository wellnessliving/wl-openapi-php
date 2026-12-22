<?php

namespace WlSdk\Wl\Ticket;

class TicketListGetResponseOrder
{
    /**
     * Ticket types of the order, not counting cancelled tickets. Every item has the next structure:
     *
     * @var TicketListGetResponseOrderType|null
     */
    public ?TicketListGetResponseOrderType $a_type = null;

    /**
     * Time of the decision on the contract, in the local time of the location like `dtl_purchase`, MySQL
     * format. For an agreed contract, the time when the buyer agreed. For a skipped contract, the time when the
     * order was bought: the contract is skipped at the sale, and the time of the skip is not kept. `null` if the
     * contract is not required.
     *
     * @var string|null
     */
    public ?string $dtl_contract = null;

    /**
     * Time when the order was bought, in the local time of the location, MySQL format.
     *
     * @var string|null
     */
    public ?string $dtl_purchase = null;

    /**
     * `true` if the buyer agreed to the terms and conditions of the event. `false` if the terms were skipped,
     * or if the event has no terms.
     *
     * @var bool|null
     */
    public ?bool $has_terms_agree = null;

    /**
     * Number of tickets of the order that are checked in.
     *
     * @var int|null
     */
    public ?int $i_attend = null;

    /**
     * Number of tickets in the order, cancelled ones included.
     *
     * @var int|null
     */
    public ?int $i_ticket = null;

    /**
     * Status of the contract of the order: the terms and conditions of the event that the order was sold with.
     * One of {@link \WlSdk\Wl\Ticket\TicketContractStatusEnum} cases: `1` the buyer agreed, `2` the staff member
     * who made the sale
     * skipped the contract, `3` the event had no terms when the order was sold, so the contract is not required.
     * A contract skipped at the sale and agreed later is agreed. A refund does not change the status.
     *
     * @var int|null
     * @see \WlSdk\Wl\Ticket\TicketContractStatusEnum
     */
    public ?int $id_contract_status = null;

    /**
     * `true` if the buyer has an email address on file. `false` for a guest.
     *
     * @var bool|null
     */
    public ?bool $is_email = null;

    /**
     * `true` if the order was bought by a guest, who has no profile. In this case `text_name` is the name the
     * guest gave with the order.
     *
     * @var bool|null
     */
    public ?bool $is_guest = null;

    /**
     * `true` while the refund panel of the purchase lists a line with an amount left to refund: the items with
     * their taxes, the tip, the penalty fee for a late payment, the card and the ACH surcharge. `false` when
     * everything is refunded, for a free order, and for an order with no purchase. Returned to every staff member
     * whatever {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$is_sales_report} is; whether the current user may
     * refund is
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$can_refund}.
     *
     * @var bool|null
     */
    public ?bool $is_refundable = null;

    /**
     * Number of the order: key of the purchase the tickets were bought with. Key of the purchase.
     *
     * @var string|null
     */
    public ?string $k_purchase = null;

    /**
     * Discounts applied to the tickets of the order, with the currency {@link
     * \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}.
     * `0` if there are none. Decimal string.
     *
     * @var string|null
     */
    public ?string $m_discount = null;

    /**
     * Amount refunded for the tickets of the order, with the currency {@link
     * \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}.
     * The refunds include their taxes, see `m_tax_refund`. A refunded surcharge and a refunded tip are not
     * included: the refunded surcharge is `m_surcharge_refund`. Decimal string.
     *
     * @var string|null
     */
    public ?string $m_refund = null;

    /**
     * Amount of the tickets of the order before discounts, with the currency
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}. It is counted the same way as the subtotal of
     * the cart
     * ({@link \WlSdk\Wl\Catalog\Cart\CartGetResponse::$m_subtotal}): it does not include the taxes in a locale
     * where taxes are
     * added to the prices, and includes them in a locale where taxes are included in the prices. Not net of
     * refunds. Decimal string. Always `m_subtotal - m_discount + m_tax = m_total + m_refund` where taxes are added
     * to the prices, and `m_subtotal - m_discount = m_total + m_refund` where taxes are included in the prices.
     *
     * @var string|null
     */
    public ?string $m_subtotal = null;

    /**
     * Surcharge taken for the purchase of the order. `0` if there is none. Decimal string. It is the surcharge
     * taken at the sale, and a refund of the surcharge does not change it: the refunded surcharge is told by
     * `m_surcharge_refund`, and whether anything is left to refund is told by `is_refundable`.
     *
     * @var string|null
     */
    public ?string $m_surcharge = null;

    /**
     * Surcharge refunded so far for the purchase of the order, the card and the ACH surcharge together: the sum
     * of all refunds of the purchase, with the currency {@link
     * \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}. `0.00` if none. Never
     * more than `m_surcharge`, because a refund does not allow refunding more surcharge than is left. A refunded
     * tip is not included. Decimal string.
     *
     * @var string|null
     */
    public ?string $m_surcharge_refund = null;

    /**
     * Taxes of the tickets of the order, with the currency {@link
     * \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}. Decimal string.
     *
     * @var string|null
     */
    public ?string $m_tax = null;

    /**
     * Tax part of the refunds of the tickets of the order: the refund tax of every refund, with the currency
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}. It covers the same refunds as `m_refund`, so
     * `m_refund - m_tax_refund` is
     * the amount refunded before tax. `0` if nothing was refunded or no tax was refunded. Decimal string.
     *
     * @var string|null
     */
    public ?string $m_tax_refund = null;

    /**
     * Total paid for the tickets of the order after discounts and with taxes, net of refunds, with the currency
     * {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$k_currency}. The surcharge of the purchase is not included,
     * see `m_surcharge`.
     * Decimal string.
     *
     * @var string|null
     */
    public ?string $m_total = null;

    /**
     * Full name of the staff member who skipped the contract, see `uid_contract_skip`. The name is read from the
     * account of the staff member when the list is loaded, so it follows a later change of the name. `null` if the
     * contract is not skipped, or if the account of the staff member is deleted.
     *
     * @var string|null
     */
    public ?string $text_contract_skip_staff = null;

    /**
     * Email that the confirmation of the order goes to when it is sent again without an address, the one
     * {@link \WlSdk\Wl\Ticket\Purchase\TicketPurchaseMail} sends to when it gets no `text_mail`. That is the email
     * of
     * the account of the client who placed the order, or for a guest the email given with the order. `null` when
     * there is nowhere to send to (a walk-in, a guest who gave no email, a client whose account has no email), and
     * for every order when {@link \WlSdk\Wl\Ticket\TicketListGetResponse::$is_sales_report} is `false`.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * Full name of the buyer. For a guest, the name given at the time of the order. Empty if a guest gave
     * none.
     *
     * @var string|null
     */
    public ?string $text_name = null;

    /**
     * Key of the buyer, for the link to the profile. `null` for a guest.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Key of the staff member who skipped the contract: the user who was signed in at the sale. `null` if the
     * contract is not skipped, or if the account of the staff member is deleted.
     *
     * @var string|null
     */
    public ?string $uid_contract_skip = null;

    /**
     * Link to the PDF file with the tickets of the order for the event of the list, not for its other instances.
     * The browser opens the file, it does not save it. .
     *
     * @var string|null
     */
    public ?string $url_pdf = null;

    /**
     * Full link to the page for staff with the details of the transaction of the sale of the order: the first
     * payment of the purchase of the order, where failed attempts of the sale and top-ups of an account are not
     * counted. The page lists the other transactions of the purchase too. Empty when the order has no payment
     * transaction, or when the current user may not open the page.
     *
     * @var string|null
     */
    public ?string $url_transaction = null;

    /**
     * Link to the page with the tickets of the order for the event of the list, not for its other instances, to
     * view and print them. .
     *
     * @var string|null
     */
    public ?string $url_viewer = null;

    public function __construct(array $data)
    {
        $this->a_type = isset($data['a_type']) ? new TicketListGetResponseOrderType((array)$data['a_type']) : null;
        $this->dtl_contract = isset($data['dtl_contract']) ? (string)$data['dtl_contract'] : null;
        $this->dtl_purchase = isset($data['dtl_purchase']) ? (string)$data['dtl_purchase'] : null;
        $this->has_terms_agree = isset($data['has_terms_agree']) ? (bool)$data['has_terms_agree'] : null;
        $this->i_attend = isset($data['i_attend']) ? (int)$data['i_attend'] : null;
        $this->i_ticket = isset($data['i_ticket']) ? (int)$data['i_ticket'] : null;
        $this->id_contract_status = isset($data['id_contract_status']) ? (int)$data['id_contract_status'] : null;
        $this->is_email = isset($data['is_email']) ? (bool)$data['is_email'] : null;
        $this->is_guest = isset($data['is_guest']) ? (bool)$data['is_guest'] : null;
        $this->is_refundable = isset($data['is_refundable']) ? (bool)$data['is_refundable'] : null;
        $this->k_purchase = isset($data['k_purchase']) ? (string)$data['k_purchase'] : null;
        $this->m_discount = isset($data['m_discount']) ? (string)$data['m_discount'] : null;
        $this->m_refund = isset($data['m_refund']) ? (string)$data['m_refund'] : null;
        $this->m_subtotal = isset($data['m_subtotal']) ? (string)$data['m_subtotal'] : null;
        $this->m_surcharge = isset($data['m_surcharge']) ? (string)$data['m_surcharge'] : null;
        $this->m_surcharge_refund = isset($data['m_surcharge_refund']) ? (string)$data['m_surcharge_refund'] : null;
        $this->m_tax = isset($data['m_tax']) ? (string)$data['m_tax'] : null;
        $this->m_tax_refund = isset($data['m_tax_refund']) ? (string)$data['m_tax_refund'] : null;
        $this->m_total = isset($data['m_total']) ? (string)$data['m_total'] : null;
        $this->text_contract_skip_staff = isset($data['text_contract_skip_staff']) ? (string)$data['text_contract_skip_staff'] : null;
        $this->text_mail = isset($data['text_mail']) ? (string)$data['text_mail'] : null;
        $this->text_name = isset($data['text_name']) ? (string)$data['text_name'] : null;
        $this->uid = isset($data['uid']) ? (string)$data['uid'] : null;
        $this->uid_contract_skip = isset($data['uid_contract_skip']) ? (string)$data['uid_contract_skip'] : null;
        $this->url_pdf = isset($data['url_pdf']) ? (string)$data['url_pdf'] : null;
        $this->url_transaction = isset($data['url_transaction']) ? (string)$data['url_transaction'] : null;
        $this->url_viewer = isset($data['url_viewer']) ? (string)$data['url_viewer'] : null;
    }
}
