<?php

namespace WlSdk\Wl\Promotion;

class PromotionGetResponsePromotion
{
    /**
     * Information about services that can be attended with this pass or membership.
     *
     * @var PromotionGetResponsePromotionAccess|null
     */
    public ?PromotionGetResponsePromotionAccess $a_access = null;

    /**
     * A list of franchise regions where a guest may redeem this Guest Pass, in addition to the location that
     * sold it. Only meaningful when `is_regional_access` is `true` and `is_regional` is `true`.
     *
     * @var string[]|null
     */
    public ?array $a_franchise_region = null;

    /**
     * Information about Purchase Option image.
     * This will be an empty array if the Purchase Option doesn't have an image.
     *
     * @var PromotionGetResponsePromotionImage|null
     */
    public ?PromotionGetResponsePromotionImage $a_image = null;

    /**
     * A list of locations where this promotion is available.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * A list of login types linked with this promotion.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * A list of login types linked with this promotion.
     *
     * @var string[]|null
     */
    public ?array $a_member_group = null;

    /**
     * The items of the package: its Purchase Options, events and products. A deactivated Purchase Option is
     * listed too, a removed one is not. An event is listed only when the events are turned on in the business.
     * Present only for a user with access to the backend of the business and only for a package or a deal
     * (`id_program` is {@link \WlSdk\RsProgramSid} or {@link \WlSdk\RsProgramSid}). Not saved by the POST
     * method.
     *
     * @var PromotionGetResponsePromotionPackageItem|null
     */
    public ?PromotionGetResponsePromotionPackageItem $a_package_item = null;

    /**
     * List of selected tags.
     *
     * @var string[]|null
     */
    public ?array $a_tag = null;

    /**
     * The video categories that the Purchase Option gives access to.
     * Present only for a user with access to the backend of the business and only for a video program (the
     * category of `id_program` is {@link \WlSdk\RsProgramCategorySid}). Not saved by the POST method.
     *
     * @var string[]|null
     */
    public ?array $a_video_category = null;

    /**
     * The local expiration date. This is the last day when the Purchase Option is active.
     *  This is used only when the 'Expires on a certain date' duration type is set.
     *
     * @var string|null
     */
    public ?string $dl_expire = null;

    /**
     * Date when promotion should be terminated. `null` if there is no terminate date.
     *
     * @var string|null
     */
    public ?string $dl_terminate = null;

    /**
     * The local date and time from which clients can buy the Purchase Option online.
     * `null` if the Purchase Option is published at once.
     * The value has no time zone: the store reads it in the time zone of the location of the sale (of the only
     * location of the business when no location is selected), or of the business when there is no location.
     * Present only for a user with access to the backend of the business. Not saved by the POST method.
     *
     * @var string|null
     */
    public ?string $dtl_publish = null;

    /**
     * The local date and time from which clients can no longer buy the Purchase Option online.
     * `null` if the Purchase Option stays published until it is removed.
     * The value has no time zone: the store reads it in the time zone of the location of the sale (of the only
     * location of the business when no location is selected), or of the business when there is no location.
     * Present only for a user with access to the backend of the business. Not saved by the POST method.
     *
     * @var string|null
     */
    public ?string $dtl_unpublish = null;

    /**
     * Approximate revenue per session value.
     *
     * @var string|null
     */
    public ?string $f_revenue_single = null;

    /**
     * The number of periods for the 'Period' duration type.
     * For example, if the duration of the Purchase Option is 12 months, this field will be 12.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * The number of visits that the owner can use for the Purchase Option.
     * This will be `0` if the Purchase Option allows for unlimited visits.
     *
     * @var int|null
     */
    public ?int $i_limit = null;

    /**
     * The number of `id_duration` periods between payments for memberships.
     *
     * @var int|null
     */
    public ?int $i_payment_period = null;

    /**
     * The type of period for the 'Period' duration type.
     * For example, if the duration of the Purchase Option is 12 months, this field will display the ID of the
     * month.
     * For all possible options, see {@link \WlSdk\ADurationSid}.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * The duration type. Possible duration types can be 'Without End', 'Expires on a certain date', 'Period'.
     * For more information, see {@link \WlSdk\RsDurationTypeSid}.
     *
     * @var int|null
     * @see \WlSdk\RsDurationTypeSid
     */
    public ?int $id_duration_type = null;

    /**
     * The scheme of processing of on-hold periods of the purchases of this Purchase Option.
     * One of {@link \WlSdk\Wl\Promotion\Pay\PromotionPayHoldSid} constants for a membership, `0` for the other
     * types that can be put on
     * hold. Present only for a user with access to the backend of the business and only for a Purchase Option
     * that can be put on hold; for a type other than a membership, only when its hold settings were saved.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\Pay\PromotionPayHoldSid
     */
    public ?int $id_hold = null;

    /**
     * The Purchase Option type. For more information, see {@link \WlSdk\RsProgramSid}.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * Purchase restriction for this product, one of {@link \WlSdk\Wl\Promotion\PurchaseRestrictionSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Promotion\PurchaseRestrictionSid
     */
    public ?int $id_restriction = null;

    /**
     * Video category access flag, one of {@link \WlSdk\AFlagSid} constants.
     * {@link \WlSdk\AFlagSid} if `a_video_category` holds every video category of the business: when staff choose
     * all the categories, each category of the business is saved.
     * {@link \WlSdk\AFlagSid} if only the categories in `a_video_category` are available.
     * Present only for a user with access to the backend of the business and only for a video program (the
     * category of `id_program` is {@link \WlSdk\RsProgramCategorySid}). Not saved by the POST method.
     *
     * @var int|null
     * @see \WlSdk\AFlagSid
     */
    public ?int $id_video_category_access = null;

    /**
     * Whether this promotion is active.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Whether this promotion is available for all locations of the business.
     *
     * @var bool|null
     */
    public ?bool $is_business_wide = null;

    /**
     * `true` if new holds can be added to the purchases of this Purchase Option, `false` otherwise.
     * Present only for a user with access to the backend of the business and only for a Purchase Option that can
     * be put on hold: a membership, a pass, a limited pass or a duration pass.
     *
     * @var bool|null
     */
    public ?bool $is_hold = null;

    /**
     * If `true`, this promotion is for introductory clients. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_introductory = null;

    /**
     * If `true`, this promotion is available for online purchase. Otherwise, this will be `false`.
     *
     * @var bool|null
     */
    public ?bool $is_online = null;

    /**
     * Whether clients who purchase this item excluded from payroll calculations.
     *
     * @var bool|null
     */
    public ?bool $is_payroll = null;

    /**
     * Whether a guest may redeem this Guest Pass at other locations within the regions listed in
     * `a_franchise_region`, in addition to the location that sold it. `false` means the pass can only be
     * redeemed at the location that sold it. Only meaningful when `is_regional_access` is `true`.
     *
     * @var bool|null
     */
    public ?bool $is_regional = null;

    /**
     * Whether the regional access setting can be configured for this Guest Pass promotion and business at all.
     * `false` if the business does not take part in a franchise region, in which case `is_regional`
     * and `a_franchise_region` should be ignored.
     *
     * @var bool|null
     */
    public ?bool $is_regional_access = null;

    /**
     * Whether the regional access setting is read-only for this business. `true` for a franchisee location,
     * which can only view the regions selected by the franchisor.
     *
     * @var bool|null
     */
    public ?bool $is_regional_access_readonly = null;

    /**
     * If `true` need to add approximate revenue per session value.
     *
     * @var bool|null
     */
    public ?bool $is_revenue_single = null;

    /**
     * Whether promotion can be used for booking. `null` if there is no termination.
     *
     * @var bool|null
     */
    public ?bool $is_use = null;

    /**
     * `true` if the Purchase Option gives access to gym visits, `false` otherwise.
     * Present only for a user with access to the backend of the business. Not saved by the POST method.
     *
     * @var bool|null
     */
    public ?bool $is_visit = null;

    /**
     * The key of the promotion.
     *
     * @var string|null
     */
    public ?string $k_promotion = null;

    /**
     * Primary tag.
     *
     * @var string|null
     */
    public ?string $k_tag_primary = null;

    /**
     * The price.
     *
     * @var string|null
     */
    public ?string $m_price = null;

    /**
     * The description of the Purchase Option.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * The title of the Purchase Option.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The direct URL to the promotion purchase page.
     *
     * @var string|null
     */
    public ?string $url_buy = null;

    /**
     * The direct URL to the promotion details page in the online store.
     *
     * @var string|null
     */
    public ?string $url_catalog = null;

    public function __construct(array $data)
    {
        $this->a_access = isset($data['a_access']) ? new PromotionGetResponsePromotionAccess((array)$data['a_access']) : null;
        $this->a_franchise_region = isset($data['a_franchise_region']) ? (array)$data['a_franchise_region'] : null;
        $this->a_image = isset($data['a_image']) ? new PromotionGetResponsePromotionImage((array)$data['a_image']) : null;
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->a_login_type = isset($data['a_login_type']) ? (array)$data['a_login_type'] : null;
        $this->a_member_group = isset($data['a_member_group']) ? (array)$data['a_member_group'] : null;
        $this->a_package_item = isset($data['a_package_item']) ? new PromotionGetResponsePromotionPackageItem((array)$data['a_package_item']) : null;
        $this->a_tag = isset($data['a_tag']) ? (array)$data['a_tag'] : null;
        $this->a_video_category = isset($data['a_video_category']) ? (array)$data['a_video_category'] : null;
        $this->dl_expire = isset($data['dl_expire']) ? (string)$data['dl_expire'] : null;
        $this->dl_terminate = isset($data['dl_terminate']) ? (string)$data['dl_terminate'] : null;
        $this->dtl_publish = isset($data['dtl_publish']) ? (string)$data['dtl_publish'] : null;
        $this->dtl_unpublish = isset($data['dtl_unpublish']) ? (string)$data['dtl_unpublish'] : null;
        $this->f_revenue_single = isset($data['f_revenue_single']) ? (string)$data['f_revenue_single'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->i_limit = isset($data['i_limit']) ? (int)$data['i_limit'] : null;
        $this->i_payment_period = isset($data['i_payment_period']) ? (int)$data['i_payment_period'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_duration_type = isset($data['id_duration_type']) ? (int)$data['id_duration_type'] : null;
        $this->id_hold = isset($data['id_hold']) ? (int)$data['id_hold'] : null;
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->id_restriction = isset($data['id_restriction']) ? (int)$data['id_restriction'] : null;
        $this->id_video_category_access = isset($data['id_video_category_access']) ? (int)$data['id_video_category_access'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_business_wide = isset($data['is_business_wide']) ? (bool)$data['is_business_wide'] : null;
        $this->is_hold = isset($data['is_hold']) ? (bool)$data['is_hold'] : null;
        $this->is_introductory = isset($data['is_introductory']) ? (bool)$data['is_introductory'] : null;
        $this->is_online = isset($data['is_online']) ? (bool)$data['is_online'] : null;
        $this->is_payroll = isset($data['is_payroll']) ? (bool)$data['is_payroll'] : null;
        $this->is_regional = isset($data['is_regional']) ? (bool)$data['is_regional'] : null;
        $this->is_regional_access = isset($data['is_regional_access']) ? (bool)$data['is_regional_access'] : null;
        $this->is_regional_access_readonly = isset($data['is_regional_access_readonly']) ? (bool)$data['is_regional_access_readonly'] : null;
        $this->is_revenue_single = isset($data['is_revenue_single']) ? (bool)$data['is_revenue_single'] : null;
        $this->is_use = isset($data['is_use']) ? (bool)$data['is_use'] : null;
        $this->is_visit = isset($data['is_visit']) ? (bool)$data['is_visit'] : null;
        $this->k_promotion = isset($data['k_promotion']) ? (string)$data['k_promotion'] : null;
        $this->k_tag_primary = isset($data['k_tag_primary']) ? (string)$data['k_tag_primary'] : null;
        $this->m_price = isset($data['m_price']) ? (string)$data['m_price'] : null;
        $this->text_description = isset($data['text_description']) ? (string)$data['text_description'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_buy = isset($data['url_buy']) ? (string)$data['url_buy'] : null;
        $this->url_catalog = isset($data['url_catalog']) ? (string)$data['url_catalog'] : null;
    }
}
