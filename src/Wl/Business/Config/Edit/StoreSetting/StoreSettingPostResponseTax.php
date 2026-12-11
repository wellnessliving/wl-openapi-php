<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

class StoreSettingPostResponseTax
{
    /**
     * The keys of the locations where the tax applies. Empty, or not sent, when the tax applies to all the
     * locations. In a POST request a location must be an active location of the business, or one that the tax
     * already has.
     *
     * @var string[]|null
     */
    public ?array $a_location = null;

    /**
     * The value of the tax. Its meaning depends on `id_tax`: a percent of the price for a percent tax. In a POST
     * request a value sent as a string is 20 characters at most.
     *
     * @var float|null
     */
    public ?float $f_value = null;

    /**
     * The type of the tax. One of {@link \WlSdk\RsTaxSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsTaxSid
     */
    public ?int $id_tax = null;

    /**
     * `true` if the tax applies to all the locations of the business, the locations added later included; then
     * `a_location` is empty. `false`, or not sent, if the tax applies to the locations of `a_location`.
     *
     * @var bool|null
     */
    public ?bool $is_location_all = null;

    /**
     * The key of the tax. Not sent, or empty, in a POST request for a new tax.
     *
     * @var string|null
     */
    public ?string $k_tax = null;

    /**
     * The name of the tax.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->f_value = isset($data['f_value']) ? (float)$data['f_value'] : null;
        $this->id_tax = isset($data['id_tax']) ? (int)$data['id_tax'] : null;
        $this->is_location_all = isset($data['is_location_all']) ? (bool)$data['is_location_all'] : null;
        $this->k_tax = isset($data['k_tax']) ? (string)$data['k_tax'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
