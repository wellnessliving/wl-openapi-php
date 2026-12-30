<?php

namespace WlSdk\Wl\Business\Edit\General;

/**
 * Response from POST
 */
class GeneralPostResponse
{
    /**
     * Default language of the business. One of {@link \WlSdk\Core\Locale\Language\LocaleLanguageSid} constants.
     *
     * In a POST request: the new default language, one of the languages that a business may choose. `0` removes
     * the
     * default language: the language of the region of the business is used then. `null` if it is not sent: the
     * default
     * language is kept.
     *
     * In the result: the saved default language. `0` if the business has no default language: the language of the
     * region of the business is used.
     *
     * @var int|null
     * @see \WlSdk\Core\Locale\Language\LocaleLanguageSid
     */
    public ?int $id_language = null;

    /**
     * Whether the business has a shipping address of its own, different from its legal address.
     *
     * In a POST request: `true` to use the shipping address; the shipping street, postal code and city must be set
     * then, sent in this request or saved before. `false` to stop using it: the shipping street, postal code and
     * city
     * are removed, also when they are sent in this request. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_ship_address = null;

    /**
     * Key of the business type.
     *
     *
     * In a POST request: the key of an existing business type. `null` if it is not sent: the business type is
     * kept.
     *
     * In the result: the saved business type.
     *
     * @var string|null
     */
    public ?string $k_business_type = null;

    /**
     * Key of the city of the legal address of the business. The region and the country of the address are taken
     * from
     * the city.
     *
     *
     * In a POST request: the key of an existing city. `null` if it is not sent: the city is kept.
     *
     * In the result: the saved city. `null` if the legal address of the business has no city.
     *
     * @var string|null
     */
    public ?string $k_office_city = null;

    /**
     * Key of the city of the shipping address of the business. The region and the country of the shipping address
     * are
     * taken from the city.
     *
     *
     * In a POST request: the key of an existing city. Removed if the business does not use the shipping address,
     * see
     * {@link \WlSdk\Wl\Business\Edit\General\GeneralGetResponse::$is_ship_address}. `null` if it is not sent: the
     * city is kept.
     *
     * In the result: the saved city. `null` if the shipping address of the business has no city.
     *
     * @var string|null
     */
    public ?string $k_ship_city = null;

    /**
     * Copy email address of the business. This is the address of the business itself, not the email address of one
     * of
     * its locations.
     *
     * In a POST request: the new address, at most 255 characters. A valid email address, or an empty string to
     * remove
     * the address. `null` if it is not sent: the address is kept.
     *
     * In the result: the saved address. An empty string if the business has no copy email address.
     *
     * @var string|null
     */
    public ?string $text_mail = null;

    /**
     * Street of the legal address of the business, in the current language.
     *
     * In a POST request: the new street, not empty, at most 1024 characters. `null` if it is not sent: the street
     * is
     * kept.
     *
     * In the result: the saved street. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $text_office_address = null;

    /**
     * Postal code of the legal address of the business.
     *
     * In a POST request: the new postal code, not empty, at most 255 characters. `null` if it is not sent: the
     * postal
     * code is kept.
     *
     * In the result: the saved postal code. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $text_office_postal = null;

    /**
     * Phone number of the business.
     *
     * In a POST request: the new phone number, not empty, at most 25 characters: digits, spaces, `+` and `-`.
     * `null`
     * if it is not sent: the phone number is kept.
     *
     * In the result: the saved phone number.
     *
     * @var string|null
     */
    public ?string $text_phone = null;

    /**
     * Street of the shipping address of the business, in the current language.
     *
     * In a POST request: the new street, at most 1024 characters, not empty if the business uses the shipping
     * address.
     * Removed if the business does not use the shipping address, see {@link
     * \WlSdk\Wl\Business\Edit\General\GeneralGetResponse::$is_ship_address}. `null` if it
     * is not sent: the street is kept.
     *
     * In the result: the saved street. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $text_ship_address = null;

    /**
     * Postal code of the shipping address of the business.
     *
     * In a POST request: the new postal code, at most 255 characters, not empty if the business uses the shipping
     * address. Removed if the business does not use the shipping address, see {@link
     * \WlSdk\Wl\Business\Edit\General\GeneralGetResponse::$is_ship_address}.
     * `null` if it is not sent: the postal code is kept.
     *
     * In the result: the saved postal code. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $text_ship_postal = null;

    /**
     * Legal name of the business, in the current language.
     *
     * In a POST request: the new name, not empty, at most 2048 characters. `null` if it is not sent: the name is
     * kept.
     *
     * In the result: the saved name. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->id_language = isset($data['id_language']) ? (int)$data['id_language'] : null;
        $this->is_ship_address = isset($data['is_ship_address']) ? (bool)$data['is_ship_address'] : null;
        $this->k_business_type = isset($data['k_business_type']) ? (string)$data['k_business_type'] : null;
        $this->k_office_city = isset($data['k_office_city']) ? (string)$data['k_office_city'] : null;
        $this->k_ship_city = isset($data['k_ship_city']) ? (string)$data['k_ship_city'] : null;
        $this->text_mail = isset($data['text_mail']) ? (string)$data['text_mail'] : null;
        $this->text_office_address = isset($data['text_office_address']) ? (string)$data['text_office_address'] : null;
        $this->text_office_postal = isset($data['text_office_postal']) ? (string)$data['text_office_postal'] : null;
        $this->text_phone = isset($data['text_phone']) ? (string)$data['text_phone'] : null;
        $this->text_ship_address = isset($data['text_ship_address']) ? (string)$data['text_ship_address'] : null;
        $this->text_ship_postal = isset($data['text_ship_postal']) ? (string)$data['text_ship_postal'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
