<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditDeleteResponseDelete
{
    /**
     * Records of the asset in the bundles of services.
     *
     * @var int|null
     */
    public ?int $i_bundle = null;

    /**
     * Records of the use of the asset by bookings.
     *
     * @var int|null
     */
    public ?int $i_busy = null;

    /**
     * Records of the asset in the Book Now tabs.
     *
     * @var int|null
     */
    public ?int $i_class_tab = null;

    /**
     * Records of the asset in the discount codes.
     *
     * @var int|null
     */
    public ?int $i_discount_code = null;

    /**
     * Records of the asset in the drop-in purchases.
     *
     * @var int|null
     */
    public ?int $i_drop_in = null;

    /**
     * Records of the asset in the make-up policy of the business.
     *
     * @var int|null
     */
    public ?int $i_makeup_policy = null;

    /**
     * Records of the asset in the purchase options.
     *
     * @var int|null
     */
    public ?int $i_promotion = null;

    /**
     * Session passes of the asset.
     *
     * @var int|null
     */
    public ?int $i_session_pass = null;

    /**
     * Records of the QUICK buy products of the asset.
     *
     * @var int|null
     */
    public ?int $i_shop_product = null;

    /**
     * Records of the working hours of the asset.
     *
     * @var int|null
     */
    public ?int $i_work_period = null;

    public function __construct(array $data)
    {
        $this->i_bundle = isset($data['i_bundle']) ? (int)$data['i_bundle'] : null;
        $this->i_busy = isset($data['i_busy']) ? (int)$data['i_busy'] : null;
        $this->i_class_tab = isset($data['i_class_tab']) ? (int)$data['i_class_tab'] : null;
        $this->i_discount_code = isset($data['i_discount_code']) ? (int)$data['i_discount_code'] : null;
        $this->i_drop_in = isset($data['i_drop_in']) ? (int)$data['i_drop_in'] : null;
        $this->i_makeup_policy = isset($data['i_makeup_policy']) ? (int)$data['i_makeup_policy'] : null;
        $this->i_promotion = isset($data['i_promotion']) ? (int)$data['i_promotion'] : null;
        $this->i_session_pass = isset($data['i_session_pass']) ? (int)$data['i_session_pass'] : null;
        $this->i_shop_product = isset($data['i_shop_product']) ? (int)$data['i_shop_product'] : null;
        $this->i_work_period = isset($data['i_work_period']) ? (int)$data['i_work_period'] : null;
    }
}
