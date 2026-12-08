<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditDeleteResponseDeleteLink
{
    /**
     * The appointment types that offered the product as an add-on. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkAddon|null
     */
    public ?ProductEditDeleteResponseDeleteLinkAddon $a_addon = null;

    /**
     * The booked appointments that held the product as an add-on. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkAppointment|null
     */
    public ?ProductEditDeleteResponseDeleteLinkAppointment $a_appointment = null;

    /**
     * The automations that used the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkAutomation|null
     */
    public ?ProductEditDeleteResponseDeleteLinkAutomation $a_automation = null;

    /**
     * The classes that offered the product for a QUICK buy. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkClass|null
     */
    public ?ProductEditDeleteResponseDeleteLinkClass $a_class = null;

    /**
     * The gift cards that included the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkCoupon|null
     */
    public ?ProductEditDeleteResponseDeleteLinkCoupon $a_coupon = null;

    /**
     * The discount codes that applied to the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkDiscountCode|null
     */
    public ?ProductEditDeleteResponseDeleteLinkDiscountCode $a_discount_code = null;

    /**
     * The packages that included the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkPackage|null
     */
    public ?ProductEditDeleteResponseDeleteLinkPackage $a_package = null;

    /**
     * The bulk billing batches that included the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkPurchaseBatch|null
     */
    public ?ProductEditDeleteResponseDeleteLinkPurchaseBatch $a_purchase_batch = null;

    /**
     * The forms that were required for the product. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkQuiz|null
     */
    public ?ProductEditDeleteResponseDeleteLinkQuiz $a_quiz = null;

    /**
     * The assets that offered the product for a QUICK buy. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkResource|null
     */
    public ?ProductEditDeleteResponseDeleteLinkResource $a_resource = null;

    /**
     * The appointment types that offered the product for a QUICK buy. Each element:
     *
     * @var ProductEditDeleteResponseDeleteLinkService|null
     */
    public ?ProductEditDeleteResponseDeleteLinkService $a_service = null;

    public function __construct(array $data)
    {
        $this->a_addon = isset($data['a_addon']) ? new ProductEditDeleteResponseDeleteLinkAddon((array)$data['a_addon']) : null;
        $this->a_appointment = isset($data['a_appointment']) ? new ProductEditDeleteResponseDeleteLinkAppointment((array)$data['a_appointment']) : null;
        $this->a_automation = isset($data['a_automation']) ? new ProductEditDeleteResponseDeleteLinkAutomation((array)$data['a_automation']) : null;
        $this->a_class = isset($data['a_class']) ? new ProductEditDeleteResponseDeleteLinkClass((array)$data['a_class']) : null;
        $this->a_coupon = isset($data['a_coupon']) ? new ProductEditDeleteResponseDeleteLinkCoupon((array)$data['a_coupon']) : null;
        $this->a_discount_code = isset($data['a_discount_code']) ? new ProductEditDeleteResponseDeleteLinkDiscountCode((array)$data['a_discount_code']) : null;
        $this->a_package = isset($data['a_package']) ? new ProductEditDeleteResponseDeleteLinkPackage((array)$data['a_package']) : null;
        $this->a_purchase_batch = isset($data['a_purchase_batch']) ? new ProductEditDeleteResponseDeleteLinkPurchaseBatch((array)$data['a_purchase_batch']) : null;
        $this->a_quiz = isset($data['a_quiz']) ? new ProductEditDeleteResponseDeleteLinkQuiz((array)$data['a_quiz']) : null;
        $this->a_resource = isset($data['a_resource']) ? new ProductEditDeleteResponseDeleteLinkResource((array)$data['a_resource']) : null;
        $this->a_service = isset($data['a_service']) ? new ProductEditDeleteResponseDeleteLinkService((array)$data['a_service']) : null;
    }
}
