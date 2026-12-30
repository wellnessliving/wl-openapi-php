<?php

namespace WlSdk\Wl\Business\Waiver;

/**
 * Response from POST
 */
class WaiverSettingPostResponse
{
    /**
     * Number of the current signed waivers of the business: the waivers that the clients signed for the saved
     * text.
     * A new text makes them old, and then the clients sign the waiver again.
     *
     * `0` if no client signed the saved text. `0` also for a franchisee whose franchisor makes the clients sign
     * one
     * waiver across all the locations: the signatures belong to the franchisor, and the franchisee can not change
     * the
     * text, so no change of its own makes a client sign again.
     *
     * @var int|null
     */
    public ?int $i_agree_current = null;

    /**
     * Age up to which a client may sign the waiver on behalf of a minor linked to the account, from 1 to 120
     * years.
     *
     * In a POST request: the new age. `null` if it is not sent: the age is kept.
     *
     * In the result: the saved age. `18` if the business has not set one.
     *
     * @var int|null
     */
    public ?int $i_contract_minor_age = null;

    /**
     * Whether the waiver is on: the clients sign it upon registration, or only when they book a service (see
     * {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$is_contract_book_only}).
     *
     * In a POST request: `true` to turn the waiver on, `false` to turn it off. `false` turns off
     * {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$is_contract_book_only} as well, and is refused
     * when
     * {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$is_contract_book_only} is sent as `true`. `null`
     * if it is not sent: the waiver stays
     * on or off, except that {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$is_contract_book_only}
     * sent as `true` turns it on.
     *
     * In the result: `true` if the waiver is on, `false` if it is off.
     *
     * @var bool|null
     */
    public ?bool $is_contract = null;

    /**
     * Whether the clients sign the waiver only when they book a service, and not upon registration.
     *
     * In a POST request: `true` to make the clients sign the waiver only when they book a service; it turns the
     * waiver
     * on as well. `false` to make them sign it upon registration while the waiver is on. `null` if it is not sent:
     * the
     * value is kept, except that {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$is_contract} sent as
     * `false` turns it off.
     *
     * In the result: `true` if the clients sign the waiver only when they book a service. `false` if they sign it
     * upon registration, or if the waiver is off.
     *
     * @var bool|null
     */
    public ?bool $is_contract_book_only = null;

    /**
     * Whether a client may sign the waiver on behalf of a minor linked to the account, up to the age
     * {@link \WlSdk\Wl\Business\Waiver\WaiverSettingGetResponse::$i_contract_minor_age}.
     *
     * In a POST request: the new value. `null` if it is not sent: the value is kept.
     *
     * In the result: the saved value.
     *
     * @var bool|null
     */
    public ?bool $is_contract_minor = null;

    /**
     * Text of the waiver in the current language, in the markup of the visual editor.
     *
     * In a POST request: the new text. Its text without the markup may have at most 102400 characters, and may not
     * be
     * empty when the clients sign the waiver upon registration. A new text makes the current signed waivers old:
     * the
     * clients sign the new text. `null` if it is not sent: the text is kept, and the signed waivers stay current.
     *
     * In the result: the saved text. An empty string if the business has no text.
     *
     * @var string|null
     */
    public ?string $xml_contract = null;

    /**
     * Instructions shown to the clients with the waiver, in the markup of the visual editor.
     *
     * In a POST request: the new instructions, at most 300 characters. `null` if they are not sent: the
     * instructions
     * are kept.
     *
     * In the result: the saved instructions. An empty string if the business has none.
     *
     * @var string|null
     */
    public ?string $xml_description = null;

    public function __construct(array $data)
    {
        $this->i_agree_current = isset($data['i_agree_current']) ? (int)$data['i_agree_current'] : null;
        $this->i_contract_minor_age = isset($data['i_contract_minor_age']) ? (int)$data['i_contract_minor_age'] : null;
        $this->is_contract = isset($data['is_contract']) ? (bool)$data['is_contract'] : null;
        $this->is_contract_book_only = isset($data['is_contract_book_only']) ? (bool)$data['is_contract_book_only'] : null;
        $this->is_contract_minor = isset($data['is_contract_minor']) ? (bool)$data['is_contract_minor'] : null;
        $this->xml_contract = isset($data['xml_contract']) ? (string)$data['xml_contract'] : null;
        $this->xml_description = isset($data['xml_description']) ? (string)$data['xml_description'] : null;
    }
}
