<?php

namespace WlSdk\Wl\Catalog\CatalogList;

class ListPostResponseProductDuplicate
{
    /**
     * Dates of an event. Returned for items with `id_sale` equal to {@link \WlSdk\RsSaleSid} only.
     *
     * @var ListPostResponseProductDuplicateData|null
     */
    public ?ListPostResponseProductDuplicateData $a_data = null;

    /**
     * Image of the item. The keys that every type of the items has are below; a type may have more.
     *
     * @var ListPostResponseProductDuplicateImage|null
     */
    public ?ListPostResponseProductDuplicateImage $a_image = null;

    /**
     * The list of location keys where the sale item is available.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * Keys of the options of a product. Returned for items with `id_sale` equal to {@link \WlSdk\RsSaleSid}
     * only.
     *
     * @var string[]|null
     */
    public ?array $a_option_keys = null;

    /**
     * Shop category keys the item belongs to.
     *
     * @var string[]|null
     */
    public ?array $a_shop_category = null;

    /**
     * How many tickets can be sold for the event and how many of those are still available. Empty if the
     * item is not a ticketed event.
     * Returned for items with `id_sale` equal to {@link \WlSdk\RsSaleSid} only.
     *
     * @var ListPostResponseProductDuplicateTicketInventory|null
     */
    public ?ListPostResponseProductDuplicateTicketInventory $a_ticket_inventory = null;

    /**
     * List of ticket options available for booking the event. Empty if the item is not a
     * ticketed event.
     * Each element contains the following keys:
     *
     * @var ListPostResponseProductDuplicateTickets|null
     */
    public ?ListPostResponseProductDuplicateTickets $a_tickets = null;

    /**
     * UTC creation date of the item in MySQL format.
     *
     * @var string|null
     */
    public ?string $dtu_create = null;

    /**
     * The item price.
     *
     * @var string|null
     */
    public ?string $f_price = null;

    /**
     * The lowest price of a product whose options have different prices, instead of `f_price`. In the fast mode,
     * also the lowest ticket price of a ticketed event whose ticket prices differ.
     *
     * @var string|null
     */
    public ?string $f_price_from = null;

    /**
     * The highest price of a product whose options have different prices, instead of `f_price`. In the fast
     * mode, also the highest ticket price of a ticketed event whose ticket prices differ.
     *
     * @var string|null
     */
    public ?string $f_price_to = null;

    /**
     * `true` if the item should be hidden from the application, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $hide_application = null;

    /**
     * Kind of a purchase option. One of {@link \WlSdk\RsProgramSid} constants. Returned only in the fast mode, for
     * the purchase options.
     *
     * @var int|null
     * @see \WlSdk\RsProgramSid
     */
    public ?int $id_program = null;

    /**
     * Type of the kind of a purchase option: a membership, a pass and so on. One of {@link
     * \WlSdk\RsProgramTypeSid}
     * constants. Returned only in the fast mode, for the purchase options.
     *
     * @var int|null
     * @see \WlSdk\RsProgramTypeSid
     */
    public ?int $id_program_type = null;

    /**
     * The sale category ID. One of the {@link \WlSdk\RsSaleSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsSaleSid
     */
    public ?int $id_sale = null;

    /**
     * `true` if the item was accessed via a direct purchase link, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_direct = null;

    /**
     * `true` if the item is an introductory offer, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_introductory = null;

    /**
     * `true` if the item is a ticketed event, `false` otherwise.
     * Returned for items with `id_sale` equal to {@link \WlSdk\RsSaleSid} only.
     *
     * @var bool|null
     */
    public ?bool $is_ticket = null;

    /**
     * `true` if a client can buy tickets without creating an account. `false` if the item is not a
     * ticketed event.
     * Returned for items with `id_sale` equal to {@link \WlSdk\RsSaleSid} only.
     *
     * @var bool|null
     */
    public ?bool $is_ticket_guest_allowed = null;

    /**
     * The item key.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * The primary shop category key for this item entry.
     *
     * @var string|null
     */
    public ?string $k_shop_category = null;

    /**
     * The unique string key identifying the item (product key combined with its DB SID).
     *
     * @var string|null
     */
    public ?string $s_key = null;

    /**
     * The item title.
     *
     * @var string|null
     */
    public ?string $s_title = null;

    /**
     * Direct URL to the catalog view page for this item.
     *
     * @var string|null
     */
    public ?string $url_catalog = null;

    public function __construct(array $data)
    {
        $this->a_data = isset($data['a_data']) ? new ListPostResponseProductDuplicateData((array)$data['a_data']) : null;
        $this->a_image = isset($data['a_image']) ? new ListPostResponseProductDuplicateImage((array)$data['a_image']) : null;
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->a_option_keys = isset($data['a_option_keys']) ? (array)$data['a_option_keys'] : null;
        $this->a_shop_category = isset($data['a_shop_category']) ? (array)$data['a_shop_category'] : null;
        $this->a_ticket_inventory = isset($data['a_ticket_inventory']) ? new ListPostResponseProductDuplicateTicketInventory((array)$data['a_ticket_inventory']) : null;
        $this->a_tickets = isset($data['a_tickets']) ? new ListPostResponseProductDuplicateTickets((array)$data['a_tickets']) : null;
        $this->dtu_create = isset($data['dtu_create']) ? (string)$data['dtu_create'] : null;
        $this->f_price = isset($data['f_price']) ? (string)$data['f_price'] : null;
        $this->f_price_from = isset($data['f_price_from']) ? (string)$data['f_price_from'] : null;
        $this->f_price_to = isset($data['f_price_to']) ? (string)$data['f_price_to'] : null;
        $this->hide_application = isset($data['hide_application']) ? (bool)$data['hide_application'] : null;
        $this->id_program = isset($data['id_program']) ? (int)$data['id_program'] : null;
        $this->id_program_type = isset($data['id_program_type']) ? (int)$data['id_program_type'] : null;
        $this->id_sale = isset($data['id_sale']) ? (int)$data['id_sale'] : null;
        $this->is_direct = isset($data['is_direct']) ? (bool)$data['is_direct'] : null;
        $this->is_introductory = isset($data['is_introductory']) ? (bool)$data['is_introductory'] : null;
        $this->is_ticket = isset($data['is_ticket']) ? (bool)$data['is_ticket'] : null;
        $this->is_ticket_guest_allowed = isset($data['is_ticket_guest_allowed']) ? (bool)$data['is_ticket_guest_allowed'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->k_shop_category = isset($data['k_shop_category']) ? (string)$data['k_shop_category'] : null;
        $this->s_key = isset($data['s_key']) ? (string)$data['s_key'] : null;
        $this->s_title = isset($data['s_title']) ? (string)$data['s_title'] : null;
        $this->url_catalog = isset($data['url_catalog']) ? (string)$data['url_catalog'] : null;
    }
}
