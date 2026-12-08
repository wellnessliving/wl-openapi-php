<?php

namespace WlSdk\Wl\Achieve\Eligibility\Api;

class ExposurePostRequest
{
    /**
     * What the widget reports. The identifier of one {@link
     * \WlSdk\Wl\Achieve\Eligibility\Exposure\ExposureActionEnum} case: offer shown, or slide-out
     * closed.
     *
     * @var int|null
     * @see \WlSdk\Wl\Achieve\Eligibility\Exposure\ExposureActionEnum
     */
    public ?int $id_action = null;

    /**
     * Business the widget is acting for, which the client must be a member of.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The offer the action is about.
     *
     * @var string|null
     */
    public ?string $s_offer = null;

    /**
     * The client the action is about. It must be the signed-in user.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_action' => $this->id_action,
            'k_business' => $this->k_business,
            's_offer' => $this->s_offer,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
