<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

class EligibilityGetRequest
{
    /**
     * The placement the offer would be shown in. The identifier of one {@link
     * \WlSdk\Wl\Achieve\Eligibility\EligibilityPlacementEnum} case.
     *
     * @var int|null
     * @see \WlSdk\Wl\Achieve\Eligibility\EligibilityPlacementEnum
     */
    public ?int $id_placement = null;

    /**
     * Business the client is viewing, which the offer would be shown on.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The offer to weigh.
     *
     * @var string|null
     */
    public ?string $s_offer = null;

    /**
     * The client the offer would be shown to. It must be the signed-in user.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_placement' => $this->id_placement,
            'k_business' => $this->k_business,
            's_offer' => $this->s_offer,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
