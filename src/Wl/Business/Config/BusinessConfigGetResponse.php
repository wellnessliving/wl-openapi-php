<?php

namespace WlSdk\Wl\Business\Config;

/**
 * Response from GET
 */
class BusinessConfigGetResponse
{
    /**
     * All business policies connected to clients and bookings.
     *
     * @var BusinessConfigGetResponseBusinessPolicy|null
     */
    public ?BusinessConfigGetResponseBusinessPolicy $a_business_policy = null;

    /**
     * A list of business penalties.
     *
     * @var BusinessConfigGetResponsePenalty|null
     */
    public ?BusinessConfigGetResponsePenalty $a_penalty = null;

    /**
     * The account balance priority policy of the business for automatic payments, as it is now.
     *
     * It is set in Setup > Business > Business Policies > Payments & Statements.
     *
     *
     *
     * If `true`, a positive account balance of the client pays a scheduled automatic payment first: a balance that
     * covers the payment pays all of it, and a smaller balance pays a part while the saved card or ACH account
     * pays the
     * rest. If `false`, the saved card or ACH account pays the whole amount. If the client has no saved recurring
     * card
     * or ACH account, the account balance pays in both cases.
     *
     * `null` if the current user is not a staff member of the business.
     *
     * @var bool|null
     */
    public ?bool $is_account = null;

    /**
     * Whether client must select a location at checkout.
     *
     * @var bool|null
     */
    public ?bool $is_location_client_select = null;

    /**
     * Determines whether staff members should select a location at checkout.
     *
     * If `true`, staff members should select a location at checkout. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_location_select = null;

    /**
     * Determines whether the business has white label setting enabled in the admin settings.
     *
     * If `true`, admin settings are enabled. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_white_label = null;

    public function __construct(array $data)
    {
        $this->a_business_policy = isset($data['a_business_policy']) ? new BusinessConfigGetResponseBusinessPolicy((array)$data['a_business_policy']) : null;
        $this->a_penalty = isset($data['a_penalty']) ? new BusinessConfigGetResponsePenalty((array)$data['a_penalty']) : null;
        $this->is_account = isset($data['is_account']) ? (bool)$data['is_account'] : null;
        $this->is_location_client_select = isset($data['is_location_client_select']) ? (bool)$data['is_location_client_select'] : null;
        $this->is_location_select = isset($data['is_location_select']) ? (bool)$data['is_location_select'] : null;
        $this->is_white_label = isset($data['is_white_label']) ? (bool)$data['is_white_label'] : null;
    }
}
