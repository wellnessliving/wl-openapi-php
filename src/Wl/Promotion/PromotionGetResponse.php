<?php

namespace WlSdk\Wl\Promotion;

/**
 * Response from GET
 */
class PromotionGetResponse
{
    /**
     * Promotion information.
     * When an existing promotion is edited (`k_promotion` is set), a key that is not sent keeps the stored value.
     * The keys that are present only for a user with access to the backend of the business are given to every such
     * user, also without the privilege to manage Purchase Options.
     *
     * @var PromotionGetResponsePromotion[]|null
     */
    public ?array $a_promotion = null;

    /**
     * Guest passes settings for promotion. This will be `null` if there are no guest pass settings for the
     * promotion.
     *
     * @var array|mixed|null
     */
    public $o_guest_settings = null;

    public function __construct(array $data)
    {
        $this->a_promotion = isset($data['a_promotion']) ? array_map(static fn ($item) => new PromotionGetResponsePromotion((array)$item), (array)$data['a_promotion']) : null;
        $this->o_guest_settings = $data['o_guest_settings'] ?? null;
    }
}
