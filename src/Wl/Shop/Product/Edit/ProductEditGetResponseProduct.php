<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProduct
{
    /**
     * The keys of the member groups whose clients may buy the product when `id_restriction` is
     * {@link \WlSdk\Wl\Shop\Product\PurchaseRestrictionSid}.
     *
     * @var string[]|null
     */
    public ?array $a_group_only = null;

    /**
     * The options of the product, in the order of `i_order`. A product of one option has one. A sent list is the
     * full list of the options: a saved option that is left out is removed, and an option without
     * `k_shop_product_option` is created. Each element:
     *
     * @var ProductEditGetResponseProductOption|null
     */
    public ?ProductEditGetResponseProductOption $a_option = null;

    /**
     * The keys of the classes that offer the product for a QUICK buy.
     *
     * @var string[]|null
     */
    public ?array $a_quick_buy_class = null;

    /**
     * The keys of the appointment types that offer the product for a QUICK buy.
     *
     * @var string[]|null
     */
    public ?array $a_quick_buy_service = null;

    /**
     * The keys of the categories of the store of the product.
     *
     * @var string[]|null
     */
    public ?array $a_shop_category = null;

    /**
     * The commissions of the active staff members for the sales of the product. Each element:
     *
     * @var ProductEditGetResponseProductStaffRate|null
     */
    public ?ProductEditGetResponseProductStaffRate $a_staff_rate = null;

    /**
     * The revenue categories of the product. Each element:
     *
     * @var ProductEditGetResponseProductTag|null
     */
    public ?ProductEditGetResponseProductTag $a_tag = null;

    /**
     * The keys of the taxes of the product. A new product has the taxes of the business that have a rate when the
     * business charges taxes on products.
     *
     * @var string[]|null
     */
    public ?array $a_tax = null;

    /**
     * The keys of the client types whose clients may buy the product when `id_restriction` is
     * {@link \WlSdk\Wl\Shop\Product\PurchaseRestrictionSid}.
     *
     * @var string[]|null
     */
    public ?array $a_type_only = null;

    /**
     * Whether the product is hidden in the application. Only an administrator may change it.
     *
     * @var bool|null
     */
    public ?bool $hide_application = null;

    /**
     * Who may buy the product. One of the {@link \WlSdk\Wl\Shop\Product\PurchaseRestrictionSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Shop\Product\PurchaseRestrictionSid
     */
    public ?int $id_restriction = null;

    /**
     * Whether the product is active. A product that is switched off is removed from all the packages.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * Whether the product may be a component of a package only.
     *
     * @var bool|null
     */
    public ?bool $is_component = null;

    /**
     * Whether the stock of the product is tracked.
     *
     * @var bool|null
     */
    public ?bool $is_inventory = null;

    /**
     * Whether the product has several options.
     *
     * @var bool|null
     */
    public ?bool $is_multiple = null;

    /**
     * Whether the product is sold online.
     *
     * @var bool|null
     */
    public ?bool $is_online_sell = null;

    /**
     * Whether the product is offered for a QUICK buy.
     *
     * @var bool|null
     */
    public ?bool $is_quick_buy = null;

    /**
     * Whether the product is shipped.
     *
     * @var bool|null
     */
    public ?bool $is_ship = null;

    /**
     * Whether the purchased quantity of the product is shown on the profile of a client. May be changed only when
     * the business shows the purchased quantity of products.
     *
     * @var bool|null
     */
    public ?bool $is_track = null;

    /**
     * The key of the supplier of the product. An empty string for none.
     *
     * @var string|null
     */
    public ?string $k_shop_supplier = null;

    /**
     * The barcode, unique in the business, at most 15 characters.
     *
     * @var string|null
     */
    public ?string $s_barcode = null;

    /**
     * The description, in the language of the request. Only staff who may create products may change it.
     *
     * @var string|null
     */
    public ?string $s_description = null;

    /**
     * The manufacturer, at most 255 bytes.
     *
     * @var string|null
     */
    public ?string $s_manufacture = null;

    /**
     * The SKU, at most 255 bytes.
     *
     * @var string|null
     */
    public ?string $s_sku = null;

    /**
     * The title, in the language of the request, from 3 to 100 characters. Only staff who may create products may
     * change it.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    public function __construct(array $data)
    {
        $this->a_group_only = isset($data['a_group_only']) ? (array)$data['a_group_only'] : null;
        $this->a_option = isset($data['a_option']) ? new ProductEditGetResponseProductOption((array)$data['a_option']) : null;
        $this->a_quick_buy_class = isset($data['a_quick_buy_class']) ? (array)$data['a_quick_buy_class'] : null;
        $this->a_quick_buy_service = isset($data['a_quick_buy_service']) ? (array)$data['a_quick_buy_service'] : null;
        $this->a_shop_category = isset($data['a_shop_category']) ? (array)$data['a_shop_category'] : null;
        $this->a_staff_rate = isset($data['a_staff_rate']) ? new ProductEditGetResponseProductStaffRate((array)$data['a_staff_rate']) : null;
        $this->a_tag = isset($data['a_tag']) ? new ProductEditGetResponseProductTag((array)$data['a_tag']) : null;
        $this->a_tax = isset($data['a_tax']) ? (array)$data['a_tax'] : null;
        $this->a_type_only = isset($data['a_type_only']) ? (array)$data['a_type_only'] : null;
        $this->hide_application = isset($data['hide_application']) ? (bool)$data['hide_application'] : null;
        $this->id_restriction = isset($data['id_restriction']) ? (int)$data['id_restriction'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_component = isset($data['is_component']) ? (bool)$data['is_component'] : null;
        $this->is_inventory = isset($data['is_inventory']) ? (bool)$data['is_inventory'] : null;
        $this->is_multiple = isset($data['is_multiple']) ? (bool)$data['is_multiple'] : null;
        $this->is_online_sell = isset($data['is_online_sell']) ? (bool)$data['is_online_sell'] : null;
        $this->is_quick_buy = isset($data['is_quick_buy']) ? (bool)$data['is_quick_buy'] : null;
        $this->is_ship = isset($data['is_ship']) ? (bool)$data['is_ship'] : null;
        $this->is_track = isset($data['is_track']) ? (bool)$data['is_track'] : null;
        $this->k_shop_supplier = isset($data['k_shop_supplier']) ? (string)$data['k_shop_supplier'] : null;
        $this->s_barcode = isset($data['s_barcode']) ? (string)$data['s_barcode'] : null;
        $this->s_description = isset($data['s_description']) ? (string)$data['s_description'] : null;
        $this->s_manufacture = isset($data['s_manufacture']) ? (string)$data['s_manufacture'] : null;
        $this->s_sku = isset($data['s_sku']) ? (string)$data['s_sku'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
    }
}
