<?php

namespace WlSdk\Wl\Tax;

class TaxPostRequest
{
    /**
     * Key of the business of the tax to create, to change or to remove.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The tax key to get information for, to change or to remove.
     *
     * `''` or `'0'` in a `POST` request to create a new tax.
     *
     * @var string|null
     */
    public ?string $k_tax = null;

    /**
     * Keys of the locations where the tax applies.
     *
     * Every key must be an active location of the business. Must not be sent together with
     * {@link \WlSdk\Wl\Tax\Tax}. `null` to keep the locations of an existing tax.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * Value of the tax.
     *
     * Its meaning depends on the type of the tax, {@link \WlSdk\Wl\Tax\Tax}: a percent of the price for a percent
     * tax.
     * Must be at least `0.001` and not greater than `1000`. `null` to keep the value of an existing tax.
     *
     * @var float|null
     */
    public ?float $f_value = null;

    /**
     * Type of the tax. One of {@link \WlSdk\RsTaxSid} constants.
     *
     * `null` to keep the type of an existing tax.
     *
     * @var int|null
     * @see \WlSdk\RsTaxSid
     */
    public ?int $id_tax = null;

    /**
     * `true` if the tax applies to all the locations of the business, the locations added later included.
     *
     * Must not be sent together with {@link \WlSdk\Wl\Tax\Tax}. `false` or `null` if the tax applies to the
     * locations
     * of {@link \WlSdk\Wl\Tax\Tax}, or keeps the locations of an existing tax when that list is not sent either.
     *
     * @var bool|null
     */
    public ?bool $is_location_all = null;

    /**
     * Name of the tax: 64 characters at most, unique among the active taxes of the business.
     *
     * `null` to keep the name of an existing tax.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_tax' => $this->k_tax,
            'a_location' => $this->a_location,
            'f_value' => $this->f_value,
            'id_tax' => $this->id_tax,
            'is_location_all' => $this->is_location_all,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
