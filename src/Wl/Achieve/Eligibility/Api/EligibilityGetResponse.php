<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

/**
 * Response from GET
 */
class EligibilityGetResponse
{
    /**
     * The facts about the client and the business, or `null` when the client does not pass the platform rules.
     *
     * @var EligibilityGetResponseFact|null
     */
    public ?EligibilityGetResponseFact $a_fact = null;

    /**
     * The reason the client does not pass the platform rules, the identifier of one {@link
     * \WlSdk\Wl\Achieve\Eligibility\EligibilityReasonEnum} case,
     * or `null` when the client passes it.
     *
     * @var int|null
     * @see \WlSdk\Wl\Achieve\Eligibility\EligibilityReasonEnum
     */
    public ?int $id_reason = null;

    /**
     * `true` if the client passes the platform rules, `false` if no health offer may be shown to the client at
     * all.
     *
     * @var bool|null
     */
    public ?bool $is_eligible = null;

    public function __construct(array $data)
    {
        $this->a_fact = isset($data['a_fact']) ? new EligibilityGetResponseFact((array)$data['a_fact']) : null;
        $this->id_reason = isset($data['id_reason']) ? (int)$data['id_reason'] : null;
        $this->is_eligible = isset($data['is_eligible']) ? (bool)$data['is_eligible'] : null;
    }
}
