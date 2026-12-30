<?php

namespace WlSdk\Wl\Lead;

class LeadPagePostRequest
{
    /**
     * List of lead fields: the profile fields of the form of a new lead.
     *
     * The GET returns all of them. The POST saves the rows that are sent; an empty list leaves the lead fields
     * unchanged. Saving the lead fields needs the privilege to manage the lead sources and the Advanced plan or
     * higher.
     * Every element has the following keys:
     *
     * @var array[]|null
     */
    public ?array $a_lead_field = null;

    /**
     * List of Lead Sources.
     *
     * The POST saves them only when Marketing Suite is active for the business, and skips them otherwise. Saving
     * them
     * needs the privilege to manage the lead sources.
     *
     * @var array[]|null
     */
    public ?array $a_lead_source = null;

    /**
     * Business key, taken by the POST from the request body.
     *
     * The GET takes the business from {@link \WlSdk\Wl\Lead\LeadPage} instead.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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

    public function params(): array
    {
        return array_filter(
            [
            'a_lead_field' => $this->a_lead_field,
            'a_lead_source' => $this->a_lead_source,
            'k_business' => $this->k_business,
            'o_lead_setting' => $this->o_lead_setting,
            ],
            static fn ($v) => $v !== null
        );
    }
}
