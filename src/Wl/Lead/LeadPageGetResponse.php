<?php

namespace WlSdk\Wl\Lead;

/**
 * Response from GET
 */
class LeadPageGetResponse
{
    /**
     * List of lead fields: the profile fields of the form of a new lead.
     *
     * The GET returns all of them. The POST saves the rows that are sent; an empty list leaves the lead fields
     * unchanged. Saving the lead fields needs the privilege to manage the lead sources and the Advanced plan or
     * higher.
     * Every element has the following keys:
     *
     * @var LeadPageGetResponseLeadField[]|null
     */
    public ?array $a_lead_field = null;

    /**
     * Settings for added leads.
     *
     * The GET always returns them: the default ones when the business has not saved them yet (the welcome email is
     * sent and no promotion is given). The POST saves them when they are sent; `null` (not sent) leaves them
     * unchanged. Saving them needs the privilege to manage the lead creation settings and the Advanced plan or
     * higher.
     *
     * @var array|mixed|null
     */
    public $o_lead_setting = null;

    public function __construct(array $data)
    {
        $this->a_lead_field = isset($data['a_lead_field']) ? array_map(static fn ($item) => new LeadPageGetResponseLeadField((array)$item), (array)$data['a_lead_field']) : null;
        $this->o_lead_setting = $data['o_lead_setting'] ?? null;
    }
}
