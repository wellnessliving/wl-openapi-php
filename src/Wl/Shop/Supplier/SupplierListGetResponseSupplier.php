<?php

namespace WlSdk\Wl\Shop\Supplier;

class SupplierListGetResponseSupplier
{
    /**
     * All the contact people of the supplier, a list. Each element is an array with the following fields:
     *
     * @var SupplierListGetResponseSupplierContact|null
     */
    public ?SupplierListGetResponseSupplierContact $a_contact = null;

    /**
     * Whether the supplier is active.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * The key of the supplier.
     *
     * @var string|null
     */
    public ?string $k_shop_supplier = null;

    /**
     * The address of the supplier. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * The title of the city of the supplier, in the language of the request. An empty string for no city.
     *
     * @var string|null
     */
    public ?string $text_city = null;

    /**
     * The note about the supplier, in the language of the request. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $text_note = null;

    /**
     * The postal code of the supplier. An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    /**
     * The name of the supplier, in the language of the request or in the nearest language that has it.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The URL of the website of the supplier, as it was typed: a full link (`https://example.com/shop`) or a bare
     *   domain (`example.com`). An empty string when there is none.
     *
     * @var string|null
     */
    public ?string $url_site = null;

    public function __construct(array $data)
    {
        $this->a_contact = isset($data['a_contact']) ? new SupplierListGetResponseSupplierContact((array)$data['a_contact']) : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->k_shop_supplier = isset($data['k_shop_supplier']) ? (string)$data['k_shop_supplier'] : null;
        $this->text_address = isset($data['text_address']) ? (string)$data['text_address'] : null;
        $this->text_city = isset($data['text_city']) ? (string)$data['text_city'] : null;
        $this->text_note = isset($data['text_note']) ? (string)$data['text_note'] : null;
        $this->text_postal = isset($data['text_postal']) ? (string)$data['text_postal'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_site = isset($data['url_site']) ? (string)$data['url_site'] : null;
    }
}
