<?php

namespace WlSdk\Wl\Coupon\Editor;

class CouponEditorPostRequest
{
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
     * Key of the business of the Gift Card.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the Gift Card to show or to change.
     *
     * `null` for a new Gift Card.
     *
     * @var string|null
     */
    public ?string $k_coupon = null;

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
     * @var array|null
     */
    public ?array $a_component = null;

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
     * The commands of the image upload controls of the images, applied after the Gift Card is saved.
     *
     * Keys are the indexes of the images (`i_index` of {@link
     * \WlSdk\Wl\Coupon\Editor\CouponEditorGetResponse::$a_image}, or a new index), values are the
     * commands of the image upload control (`delete`, `upload 0 0 200 122 0`). For a new Gift Card with
     * {@link \WlSdk\Wl\Coupon\Editor\CouponEditor}, the image number `n` of the source has the index `n`. A key is
     * smaller than the
     * last taken index plus seven, so the list is bounded. A
     * command is 56 characters at most: `copy`, `delete`, `save`, or `upload` with five whole numbers (the left,
     * the
     * top, the width, the height and the turn of the crop).
     * An empty command leaves the image as it is.
     *
     * `null` if it is not sent: the images stay as they are.
     *
     * @var string[]|null
     */
    public ?array $a_image_command = null;

    /**
     * The order of the images: the indexes of all the images that the Gift Card has after the commands of
     * {@link \WlSdk\Wl\Coupon\Editor\CouponEditor}, the new ones too. The first one is the default image.
     *
     * `null` if it is not sent: the order is kept, and new images go to the end.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var int[]|string|mixed|null
     */
    public $a_image_order = null;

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
     * The revenue categories of the Gift Card. Each of them has the following structure:
     *
     * `null` if it is not sent: the saved list is kept.
     * An empty string is an empty list: the post of a form of a page drops an empty array.
     *
     * @var array|null
     */
    public ?array $a_tag = null;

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
     * Key of the Gift Card that the new one is a copy of (Duplicate): the new Gift Card gets its images and their
     * order.
     *  It is a Gift Card of the same business that is not removed. The other
     * settings are not copied from it: they come with the request.
     *
     * `null` if the Gift Card is not a copy, always for a saved Gift Card.
     *
     * @var string|null
     */
    public ?string $k_coupon_source = null;

    /**
     * The title of the Gift Card, at most 127 characters. It must not be empty.
     *
     * `null` if it is not sent: the saved title is kept.
     *
     * @var string|null
     */
    public ?string $text_title = null;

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

    public function params(): array
    {
        return array_filter(
            [
            'id_type' => $this->id_type,
            'k_business' => $this->k_business,
            'k_coupon' => $this->k_coupon,
            'a_amount' => $this->a_amount,
            'a_component' => $this->a_component,
            'a_franchise_region' => $this->a_franchise_region,
            'a_image_command' => $this->a_image_command,
            'a_image_order' => $this->a_image_order,
            'a_login_type' => $this->a_login_type,
            'a_member_group' => $this->a_member_group,
            'a_shop_category' => $this->a_shop_category,
            'a_tag' => $this->a_tag,
            'dl_expire' => $this->dl_expire,
            'dl_start' => $this->dl_start,
            'i_duration' => $this->i_duration,
            'id_activation' => $this->id_activation,
            'id_duration' => $this->id_duration,
            'id_duration_type' => $this->id_duration_type,
            'id_restriction' => $this->id_restriction,
            'is_active' => $this->is_active,
            'is_custom' => $this->is_custom,
            'is_online_sell' => $this->is_online_sell,
            'k_coupon_source' => $this->k_coupon_source,
            'text_title' => $this->text_title,
            'xml_advertisement' => $this->xml_advertisement,
            'xml_description' => $this->xml_description,
            ],
            static fn ($v) => $v !== null
        );
    }
}
