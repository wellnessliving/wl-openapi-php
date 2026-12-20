<?php

namespace WlSdk\Wl\Shop\Supplier\Edit;

class SupplierEditPostRequest
{
    /**
     * The key of the business that the supplier belongs to.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the supplier to read, to edit or to remove.
     *
     * `null` for `post()` creates a new supplier. `delete()` and
     * `get()` require the key.
     *
     * `post()` returns the key of the saved supplier in this field: the key of the new supplier
     * when a supplier is created.
     *
     * @var string|null
     */
    public ?string $k_shop_supplier = null;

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
     * @var array[]|null
     */
    public ?array $a_contact = null;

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

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_shop_supplier' => $this->k_shop_supplier,
            'a_contact' => $this->a_contact,
            'is_active' => $this->is_active,
            'k_city' => $this->k_city,
            'text_address' => $this->text_address,
            'text_note' => $this->text_note,
            'text_postal' => $this->text_postal,
            'text_title' => $this->text_title,
            'url_site' => $this->url_site,
            ],
            static fn ($v) => $v !== null
        );
    }
}
