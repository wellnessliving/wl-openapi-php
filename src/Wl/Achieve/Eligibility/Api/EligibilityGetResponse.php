<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

/**
 * Response from GET
 */
class EligibilityGetResponse
{
    /**
     * The minimum age in years applied to the answer, or `null` if the age rule did not run.
     *
     * @var int|null
     */
    public ?int $i_age_min = null;

    /**
     * The reason the client is not eligible, the identifier of one {@link
     * \WlSdk\Wl\Achieve\Eligibility\EligibilityReasonEnum} case, or `null` when
     * the client is eligible.
     *
     * @var int|null
     * @see \WlSdk\Wl\Achieve\Eligibility\EligibilityReasonEnum
     */
    public ?int $id_reason = null;

    /**
     * `true` if the offer may be shown to the client, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_eligible = null;

    /**
     * The version of the offer policy's rule set used for the answer, or `null` if no policy could be loaded.
     *
     * @var string|null
     */
    public ?string $s_policy_version = null;

    public function __construct(array $data)
    {
        $this->i_age_min = isset($data['i_age_min']) ? (int)$data['i_age_min'] : null;
        $this->id_reason = isset($data['id_reason']) ? (int)$data['id_reason'] : null;
        $this->is_eligible = isset($data['is_eligible']) ? (bool)$data['is_eligible'] : null;
        $this->s_policy_version = isset($data['s_policy_version']) ? (string)$data['s_policy_version'] : null;
    }
}
