<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

/**
 * Response from GET
 */
class SupplierEditGetResponse
{
    /**
     * The contact people of the supplier, a list. Each element is an array with the following fields:
     *
     * A sent list replaces all the contact people of the supplier: an empty list removes them all, and an element
     * whose
     * fields are all empty is skipped. `null` keeps the stored contact people of an edited supplier, and gives a
     * new
     * supplier none.
     *
     * `get()` returns all the contact people of the supplier in this field, each element with
     * the four fields above, a field that is not filled being an empty string.
     *
     * @var SupplierEditGetResponseContact[]|null
     */
    public ?array $a_contact = null;

    /**
     * The products of the store that use the supplier and that the user may open, in alphabetical order of the
     * title.
     * Filled by `get()`. Each element is an array with the following fields:
     *
     * The products that use the supplier and that the user may not open are only counted in
     * {@link \WlSdk\Wl\Shop\Supplier\Edit\SupplierEditGetResponse::$i_product_other}.
     *
     * @var SupplierEditGetResponseProduct[]|null
     */
    public ?array $a_product = null;

    /**
     * The number of the products of the store that use the supplier and that the user may not open. They are not
     * in
     * {@link \WlSdk\Wl\Shop\Supplier\Edit\SupplierEditGetResponse::$a_product}. Filled by `get()`.
     *
     * @var int|null
     */
    public ?int $i_product_other = null;

    /**
     * Whether the supplier is active.
     *
     * `null` keeps the stored value of an edited supplier, and makes a new supplier active.
     * `get()` returns the stored value.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * The key of the city of the supplier. The country and the region of the supplier are the ones of this city.
     *
     *
     * An empty string removes the city of an edited supplier. `null` keeps the stored city of an edited supplier,
     * and
     * gives a new supplier no city. `get()` returns the stored key, an empty string for no city.
     *
     * @var string|null
     */
    public ?string $k_city = null;

    /**
     * The address of the supplier, at most 255 bytes: a letter of several bytes counts as many.
     *
     * `null` keeps the stored address of an edited supplier, and gives a new supplier an empty one.
     *
     * @var string|null
     */
    public ?string $text_address = null;

    /**
     * The title of the city of the supplier, in the language of the request. An empty string when the supplier has
     * no
     * city. Filled by `get()`.
     *
     * @var string|null
     */
    public ?string $text_city = null;

    /**
     * The title of the country of the city of the supplier, in the language of the request. An empty string when
     * the
     * supplier has no city. Filled by `get()`.
     *
     * @var string|null
     */
    public ?string $text_country = null;

    /**
     * The note about the supplier, in the language of the request, at most 4098 bytes: a letter of several bytes
     * counts
     * as many.
     *
     * `null` keeps the stored note of an edited supplier, and gives a new supplier an empty one.
     *
     * @var string|null
     */
    public ?string $text_note = null;

    /**
     * The postal code of the supplier, at most 128 bytes: a letter of several bytes counts as many.
     *
     * `null` keeps the stored postal code of an edited supplier, and gives a new supplier an empty one.
     *
     * @var string|null
     */
    public ?string $text_postal = null;

    /**
     * The title of the region of the city of the supplier, in the language of the request. An empty string when
     * the
     * supplier has no city or the city has no region. Filled by `get()`.
     *
     * @var string|null
     */
    public ?string $text_region = null;

    /**
     * The name of the supplier, in the language of the request. The spaces at its start and at its end are
     * removed,
     * and the rest is at most 255 bytes: a letter of several bytes counts as many.
     *
     * Required for a new supplier. `null` keeps the stored name of an edited supplier.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * The URL of the website of the supplier, at most 255 bytes, for example `https://example.com/`.
     *
     * `null` keeps the stored URL of an edited supplier, and gives a new supplier an empty one.
     *
     * @var string|null
     */
    public ?string $url_site = null;

    public function __construct(array $data)
    {
        $this->a_contact = isset($data['a_contact']) ? array_map(static fn ($item) => new SupplierEditGetResponseContact((array)$item), (array)$data['a_contact']) : null;
        $this->a_product = isset($data['a_product']) ? array_map(static fn ($item) => new SupplierEditGetResponseProduct((array)$item), (array)$data['a_product']) : null;
        $this->i_product_other = isset($data['i_product_other']) ? (int)$data['i_product_other'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->k_city = isset($data['k_city']) ? (string)$data['k_city'] : null;
        $this->text_address = isset($data['text_address']) ? (string)$data['text_address'] : null;
        $this->text_city = isset($data['text_city']) ? (string)$data['text_city'] : null;
        $this->text_country = isset($data['text_country']) ? (string)$data['text_country'] : null;
        $this->text_note = isset($data['text_note']) ? (string)$data['text_note'] : null;
        $this->text_postal = isset($data['text_postal']) ? (string)$data['text_postal'] : null;
        $this->text_region = isset($data['text_region']) ? (string)$data['text_region'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
        $this->url_site = isset($data['url_site']) ? (string)$data['url_site'] : null;
    }
}
