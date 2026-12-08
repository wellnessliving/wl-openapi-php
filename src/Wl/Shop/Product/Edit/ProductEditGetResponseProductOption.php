<?php

namespace WlSdk\Wl\Shop\Product\Edit;

class ProductEditGetResponseProductOption
{
    /**
     * The appointment types that offer the option as an add-on. Not sent: the stored add-ons of the option
     * stay. Each element:
     *
     * @var ProductEditGetResponseProductOptionAddon|null
     */
    public ?ProductEditGetResponseProductOptionAddon $a_addon = null;

    /**
     * The stock of the option at the locations that the user may edit. The stock at other locations is not
     * returned and stays as it is. Each element:
     *
     * @var ProductEditGetResponseProductOptionInventory|null
     */
    public ?ProductEditGetResponseProductOptionInventory $a_inventory = null;

    /**
     * The price.
     *
     * @var string|null
     */
    public ?string $f_price = null;

    /**
     * The discount price. Used only when `is_discount` is set.
     *
     * @var string|null
     */
    public ?string $f_price_discount = null;

    /**
     * The weight, in the unit of `id_unit`. Saved only for a product that is shipped.
     *
     * @var string|null
     */
    public ?string $f_weight = null;

    /**
     * The cost.
     *
     * @var string|null
     */
    public ?string $f_wholesale = null;

    /**
     * The position of the option among the options. Not sent for a new option: its place in the list.
     *
     * @var int|null
     */
    public ?int $i_order = null;

    /**
     * The unit of the weight. One of the {@link \WlSdk\RsShopProductUnitSid} constants. Saved only for a product
     * that is shipped.
     *
     * @var int|null
     * @see \WlSdk\RsShopProductUnitSid
     */
    public ?int $id_unit = null;

    /**
     * Whether the option is sold at the discount price. Only a product of one option has a discount.
     *
     * @var bool|null
     */
    public ?bool $is_discount = null;

    /**
     * The key of the option. An empty string for an option that is not saved yet.
     *
     * @var string|null
     */
    public ?string $k_shop_product_option = null;

    /**
     * The title of the option, in the language of the request. Required for a product of several options.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    public function __construct(array $data)
    {
        $this->a_addon = isset($data['a_addon']) ? new ProductEditGetResponseProductOptionAddon((array)$data['a_addon']) : null;
        $this->a_inventory = isset($data['a_inventory']) ? new ProductEditGetResponseProductOptionInventory((array)$data['a_inventory']) : null;
        $this->f_price = isset($data['f_price']) ? (string)$data['f_price'] : null;
        $this->f_price_discount = isset($data['f_price_discount']) ? (string)$data['f_price_discount'] : null;
        $this->f_weight = isset($data['f_weight']) ? (string)$data['f_weight'] : null;
        $this->f_wholesale = isset($data['f_wholesale']) ? (string)$data['f_wholesale'] : null;
        $this->i_order = isset($data['i_order']) ? (int)$data['i_order'] : null;
        $this->id_unit = isset($data['id_unit']) ? (int)$data['id_unit'] : null;
        $this->is_discount = isset($data['is_discount']) ? (bool)$data['is_discount'] : null;
        $this->k_shop_product_option = isset($data['k_shop_product_option']) ? (string)$data['k_shop_product_option'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
    }
}
