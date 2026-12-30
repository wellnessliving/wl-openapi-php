<?php

namespace WlSdk\Wl\Coupon\Editor;

/**
 * Response from GET
 */
class CouponEditorGetResponse
{
    /**
     * The amounts that a client chooses from when buying the Gift Card, in the currency of the business, for
     * example
     * `25.00`.
     *
     * Only a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid} has amounts: `null` in the result for the
     * other types, and
     * refused when sent for them.
     *
     * `null` if it is not sent: the saved amounts are kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var string[]|string|mixed|null
     */
    public $a_amount = null;

    /**
     * The items included in the Gift Card. Each item has the following structure:
     *
     * Only a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid} has items: `null` in the result for the other
     * types, and
     * refused when sent for them.
     *
     * `null` if it is not sent: the saved items are kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var CouponEditorGetResponseComponent|null
     */
    public ?CouponEditorGetResponseComponent $a_component = null;

    /**
     * The items that may be included in a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid}, to pick from:
     * the events,
     * the products and the purchase options of the business that the old page offers, and the items of the Gift
     * Card
     * among them. An empty list for the other types. Each item has the following structure:
     *
     * @var CouponEditorGetResponseComponentList[]|null
     */
    public ?array $a_component_list = null;

    /**
     * Keys of the franchise regions where the Gift Card is sold.
     *
     *
     * Only a Gift Card of a franchise has regions: `null` in the result when the regions are not available for the
     * Gift Card. A franchisee may not change them: a list that differs from the saved one is refused then.
     *
     * `null` if it is not sent: the saved regions are kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var string[]|string|mixed|null
     */
    public $a_franchise_region = null;

    /**
     * The images of the Gift Card that a client chooses from, in their order. The first one is the default image.
     *
     * An empty list for a new Gift Card. A Gift Card whose images were never changed shows the old gallery of the
     * business,
     * which all its Gift Cards shared.  Each image has the following structure:
     *
     * @var CouponEditorGetResponseImage[]|null
     */
    public ?array $a_image = null;

    /**
     * Keys of the login types that may buy the Gift Card. An empty list if any login type may buy it.
     *
     *
     * `null` if it is not sent: the saved list is kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var string[]|string|mixed|null
     */
    public $a_login_type = null;

    /**
     * The client types that may be picked to buy the Gift Card: the active types of the business, the ones of the
     * clients, the members and the prospects together, in the order of their priority, from the highest. Each type
     * has
     * the following structure:
     *
     * @var CouponEditorGetResponseLoginTypeList[]|null
     */
    public ?array $a_login_type_list = null;

    /**
     * Keys of the client groups that may buy the Gift Card. An empty list if any client may buy it.
     *
     *
     * `null` if it is not sent: the saved list is kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var string[]|string|mixed|null
     */
    public $a_member_group = null;

    /**
     * The client groups that may be picked to buy the Gift Card: the groups of the business. Each group has the
     * following structure:
     *
     * @var CouponEditorGetResponseMemberGroupList[]|null
     */
    public ?array $a_member_group_list = null;

    /**
     * The franchise regions that the Gift Card may be sold in, to pick from, in the order of their titles; an
     * empty
     * list when the regions are not available for the Gift Card ({@link
     * \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$has_region}). Each region
     * has the following structure:
     *
     * @var CouponEditorGetResponseRegionList[]|null
     */
    public ?array $a_region_list = null;

    /**
     * Keys of the store categories where the Gift Card is shown.
     *
     *
     * A Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid} has no categories: `null` in the result for it, and
     * refused when
     * sent for it.
     *
     * `null` if it is not sent: the saved list is kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var string[]|string|mixed|null
     */
    public $a_shop_category = null;

    /**
     * The store categories that the Gift Card may be shown in, to pick from, in the order of the store: the active
     * categories of the business. An empty list for a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid},
     * which is not sold in
     * the store. Each category has the following structure:
     *
     * @var CouponEditorGetResponseShopCategoryList[]|null
     */
    public ?array $a_shop_category_list = null;

    /**
     * The revenue categories of the Gift Card. Each of them has the following structure:
     *
     * `null` if it is not sent: the saved list is kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var CouponEditorGetResponseTag|null
     */
    public ?CouponEditorGetResponseTag $a_tag = null;

    /**
     * The local date when the Gift Card expires, for example `2027-12-31`.
     *
     * Only a Gift Card that expires on a date ({@link \WlSdk\Wl\Coupon\Edit\DurationTypeSid}) has it: `null` in
     * the result for the
     * other ways to expire, and refused when sent for them.
     *
     * `null` if it is not sent: the saved date is kept.
     *
     * @var string|null
     */
    public ?string $dl_expire = null;

    /**
     * The local date when the Gift Card starts, for example `2027-01-01`.
     *
     * Only a Gift Card that starts on a fixed date ({@link \WlSdk\Wl\Coupon\Edit\ActivationSid}) has it: `null` in
     * the result for the
     * other activations, and refused when sent for them. Such a Gift Card needs the date: when
     * {@link \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$id_activation} or this date is sent, the Gift Card
     * without the date is refused.
     *
     * `null` if it is not sent: the saved date is kept.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * `true` if the franchise regions are available for the Gift Card and the business: the business is in a
     * franchise, and the page shows the regional access.
     *
     * @var bool|null
     */
    public ?bool $has_region = null;

    /**
     * The number of the periods of {@link \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$id_duration} that the
     * Gift Card lasts, when it expires
     * after a period ({@link \WlSdk\Wl\Coupon\Edit\DurationTypeSid}). At most 10 years: 3650 days, 520 weeks or
     * 120 months.
     *
     * `null` if it is not sent: the saved number is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\Edit\DurationTypeSid
     */
    public ?int $i_duration = null;

    /**
     * How the Gift Card starts: when it is sold ({@link \WlSdk\Wl\Coupon\Edit\ActivationSid}) or on a fixed date
     * ({@link \WlSdk\Wl\Coupon\Edit\ActivationSid}). Another activation that the Gift Card already has is kept,
     * but cannot be chosen
     * here.
     *
     * `null` if it is not sent: the saved activation is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\Edit\ActivationSid
     */
    public ?int $id_activation = null;

    /**
     * The period of {@link \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$i_duration}.
     *
     * `null` if it is not sent: the saved period is kept.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * How the Gift Card expires: never, on a date or after a period.
     *
     * `null` if it is not sent: the saved way is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\Edit\DurationTypeSid
     */
    public ?int $id_duration_type = null;

    /**
     * Who may buy the Gift Card.
     *
     * `null` if it is not sent: the saved restriction is kept.
     *
     * @var int|null
     * @see \WlSdk\Wl\Shop\Product\PurchaseRestrictionSid
     */
    public ?int $id_restriction = null;

    /**
     * The type of the Gift Card.
     *
     * Required to create a Gift Card. For a saved Gift Card it may be omitted; a type that differs from the saved
     * one
     * is refused. The result is always the type of the Gift Card.
     *
     * @var int|null
     * @see \WlSdk\Wl\Coupon\TypeSid
     */
    public ?int $id_type = null;

    /**
     * `true` if the Gift Card is active and may be sold, `false` if it may not be sold.
     *
     * `null` if it is not sent: the saved value is kept.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if a client may enter an amount of their own when buying the Gift Card, `false` if the client chooses
     * one of {@link \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$a_amount}.
     *
     * Only a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid} has it: `null` in the result for the other
     * types, and
     * refused when sent for them.
     *
     * `null` if it is not sent: the saved value is kept.
     *
     * @var bool|null
     */
    public ?bool $is_custom = null;

    /**
     * `true` if clients may buy the Gift Card online, `false` if only the staff may sell it.
     *
     * `null` if it is not sent: the saved value is kept.
     *
     * @var bool|null
     */
    public ?bool $is_online_sell = null;

    /**
     * `true` if the Gift Card was ever purchased: it cannot be removed, and the page hides its Delete. `false` for
     * a
     * new Gift Card.
     *
     * @var bool|null
     */
    public ?bool $is_purchased = null;

    /**
     * `true` if the business may not change the franchise regions of the Gift Card: a franchisee sees them only.
     *
     * @var bool|null
     */
    public ?bool $is_region_readonly = null;

    /**
     * The title of the Gift Card, at most 127 characters. It must not be empty.
     *
     * `null` if it is not sent: the saved title is kept.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The link of the Gift Card in the online store (the product details link). An empty string for a new Gift
     * Card
     * and for a Gift Card of the type {@link \WlSdk\Wl\Coupon\TypeSid}, which the page shows no link for.
     *
     * @var string|null
     */
    public ?string $url_details = null;

    /**
     * The address of the old setup page of the Gift Card while the new one is switched off for the business: the
     * new
     * page sends staff there. An empty string while the new page is on.
     *
     * @var string|null
     */
    public ?string $url_legacy = null;

    /**
     * The advertisement of the Gift Card in HTML, at most 2048 characters.
     *
     * It is saved and returned as it is sent, without cleaning: a client cleans it before it shows it.
     *
     *
     * `null` if it is not sent: the saved advertisement is kept.
     *
     * @var string|null
     */
    public ?string $xml_advertisement = null;

    /**
     * The description of the Gift Card in HTML, at most 65535 bytes.
     *
     * It is saved and returned as it is sent, without cleaning: a client cleans it before it shows it.
     *
     *
     * `null` if it is not sent: the saved description is kept.
     *
     * @var string|null
     */
    public ?string $xml_description = null;

    public function __construct(array $data)
    {
        $this->a_amount = $data['a_amount'] ?? null;
        $this->a_component = isset($data['a_component']) ? new CouponEditorGetResponseComponent((array)$data['a_component']) : null;
        $this->a_component_list = isset($data['a_component_list']) ? array_map(static fn ($item) => new CouponEditorGetResponseComponentList((array)$item), (array)$data['a_component_list']) : null;
        $this->a_franchise_region = $data['a_franchise_region'] ?? null;
        $this->a_image = isset($data['a_image']) ? array_map(static fn ($item) => new CouponEditorGetResponseImage((array)$item), (array)$data['a_image']) : null;
        $this->a_login_type = $data['a_login_type'] ?? null;
        $this->a_login_type_list = isset($data['a_login_type_list']) ? array_map(static fn ($item) => new CouponEditorGetResponseLoginTypeList((array)$item), (array)$data['a_login_type_list']) : null;
        $this->a_member_group = $data['a_member_group'] ?? null;
        $this->a_member_group_list = isset($data['a_member_group_list']) ? array_map(static fn ($item) => new CouponEditorGetResponseMemberGroupList((array)$item), (array)$data['a_member_group_list']) : null;
        $this->a_region_list = isset($data['a_region_list']) ? array_map(static fn ($item) => new CouponEditorGetResponseRegionList((array)$item), (array)$data['a_region_list']) : null;
        $this->a_shop_category = $data['a_shop_category'] ?? null;
        $this->a_shop_category_list = isset($data['a_shop_category_list']) ? array_map(static fn ($item) => new CouponEditorGetResponseShopCategoryList((array)$item), (array)$data['a_shop_category_list']) : null;
        $this->a_tag = isset($data['a_tag']) ? new CouponEditorGetResponseTag((array)$data['a_tag']) : null;
        $this->dl_expire = isset($data['dl_expire']) ? (string)$data['dl_expire'] : null;
        $this->dl_start = isset($data['dl_start']) ? (string)$data['dl_start'] : null;
        $this->has_region = isset($data['has_region']) ? (bool)$data['has_region'] : null;
        $this->i_duration = isset($data['i_duration']) ? (int)$data['i_duration'] : null;
        $this->id_activation = isset($data['id_activation']) ? (int)$data['id_activation'] : null;
        $this->id_duration = isset($data['id_duration']) ? (int)$data['id_duration'] : null;
        $this->id_duration_type = isset($data['id_duration_type']) ? (int)$data['id_duration_type'] : null;
        $this->id_restriction = isset($data['id_restriction']) ? (int)$data['id_restriction'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_custom = isset($data['is_custom']) ? (bool)$data['is_custom'] : null;
        $this->is_online_sell = isset($data['is_online_sell']) ? (bool)$data['is_online_sell'] : null;
        $this->is_purchased = isset($data['is_purchased']) ? (bool)$data['is_purchased'] : null;
        $this->is_region_readonly = isset($data['is_region_readonly']) ? (bool)$data['is_region_readonly'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_details = isset($data['url_details']) ? (string)$data['url_details'] : null;
        $this->url_legacy = isset($data['url_legacy']) ? (string)$data['url_legacy'] : null;
        $this->xml_advertisement = isset($data['xml_advertisement']) ? (string)$data['xml_advertisement'] : null;
        $this->xml_description = isset($data['xml_description']) ? (string)$data['xml_description'] : null;
    }
}
