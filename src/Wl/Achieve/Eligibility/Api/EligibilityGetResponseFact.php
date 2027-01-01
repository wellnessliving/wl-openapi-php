<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

class EligibilityGetResponseFact
{
    /**
     * The two-letter codes of all the states of the United States that the client is recorded in, at least one. An
     * offer fits the client only if it operates in every one of them.
     *
     * @var string[]|null
     */
    public ?array $a_state = null;

    /**
     * The number of days that the business has been a paying customer. `null` if it has never paid or the date is
     * not
     * known; an offer that sets a minimum does not fit then.
     *
     * @var int|null
     */
    public ?int $dc_paid = null;

    /**
     * The age of the client in years: the lowest one by the date of birth given in the app and the dates of birth
     * in
     * the profiles of the businesses.
     *
     * @var int|null
     */
    public ?int $i_age = null;

    /**
     * The category of the business. One of {@link \WlSdk\RsBusinessCategorySid} constants. `null` if the business
     * is not
     * classified.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessCategorySid
     */
    public ?int $id_business_category = null;

    /**
     * `true` if the business is a part of a franchise, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_enterprise = null;

    /**
     * The system name of the type of the business, for example `yoga`.
     *
     * @var string|null
     */
    public ?string $s_business_type = null;

    /**
     * The two-letter code of the country that the client is recorded in, always `US`.
     *
     * @var string|null
     */
    public ?string $s_country = null;

    public function __construct(array $data)
    {
        $this->a_state = isset($data['a_state']) ? (array)$data['a_state'] : null;
        $this->dc_paid = isset($data['dc_paid']) ? (int)$data['dc_paid'] : null;
        $this->i_age = isset($data['i_age']) ? (int)$data['i_age'] : null;
        $this->id_business_category = isset($data['id_business_category']) ? (int)$data['id_business_category'] : null;
        $this->is_enterprise = isset($data['is_enterprise']) ? (bool)$data['is_enterprise'] : null;
        $this->s_business_type = isset($data['s_business_type']) ? (string)$data['s_business_type'] : null;
        $this->s_country = isset($data['s_country']) ? (string)$data['s_country'] : null;
    }
}
