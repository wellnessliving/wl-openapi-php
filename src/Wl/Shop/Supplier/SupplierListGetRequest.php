<?php

namespace WlSdk\Wl\Shop\Supplier;

class SupplierListGetRequest
{
    /**
     * The status the suppliers must have. One of {@link \WlSdk\Wl\Shop\Supplier\SupplierStatusEnum}.
     *
     * The default is every supplier: a request that sends no status gets all of them.
     *
     * @var int|null
     * @see \WlSdk\Wl\Shop\Supplier\SupplierStatusEnum
     */
    public ?int $id_status = 1;

    /**
     * The key of the business whose suppliers are returned.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The text to search for. An empty string for no search.
     *
     * A supplier passes when the text is contained, capitals ignored, in its name, or in the name or the email of
     * a
     * contact person, or when it is contained in the phone number of a contact person: for a phone number the
     * dashes
     * and the spaces of the text and of the saved number are ignored. The spaces at the start and at the end of
     * the text
     * are ignored. The search narrows the suppliers that the status lets through. At most 255 characters, counted
     * after the spaces at its start and at its end are removed, as much as the search field of the page takes.
     *
     * @var string|null
     */
    public ?string $text_search = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_status' => $this->id_status,
            'k_business' => $this->k_business,
            'text_search' => $this->text_search,
            ],
            static fn ($v) => $v !== null
        );
    }
}
