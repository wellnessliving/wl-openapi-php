<?php

namespace WlSdk\Wl\Business\Edit\Mail;

/**
 * Response from POST
 */
class MailSettingPostResponse
{
    /**
     * Email domain of the business, for example `example.com`.
     *
     * `null` if the business has no email domain.
     *
     * @var string|null
     */
    public ?string $text_domain = null;

    /**
     * Sender address on the email domain of the business: the part before `@`, for example `info` for
     * `info@example.com`.
     *
     * In a POST request: the new part before `@`, at most 64 characters, and at most 255 characters together with
     * `@`
     * and the email domain. The email domain of the business must be verified. An empty string removes the sender
     * address. `null` if it is not sent: the sender address is kept.
     *
     * In the result: the saved part before `@`. `null` if the business has no email domain, or no sender address
     * on it.
     *
     * @var string|null
     */
    public ?string $text_domain_mail = null;

    /**
     * Reply-to email address of the business.
     *
     * In a POST request: the new address, at most 255 characters. A valid email address, or an empty string while
     * the business has no address yet: an address that is set cannot be removed. `null` if it is not sent: the
     * address is kept.
     *
     * In the result: the saved address. An empty string if the business has no address.
     *
     * @var string|null
     */
    public ?string $text_reply_mail = null;

    /**
     * Sender name of the email that the business sends (the name in the "From" field).
     *
     * In a POST request: the new name, at most 255 characters. An empty string is allowed. `null` if it is not
     * sent:
     * the name is kept.
     *
     * In the result: the saved name. An empty string if the business has no sender name.
     *
     * @var string|null
     */
    public ?string $text_reply_name = null;

    /**
     * Email signature of the business in the current language, in the markup of the visual editor. The emails of
     * the
     * business show it converted to HTML.
     *
     * In a POST request: the new signature, at most 402400 characters. `null` if it is not sent: the signature is
     * kept.
     *
     * In the result: the saved signature. An empty string if the business has no signature.
     *
     * @var string|null
     */
    public ?string $xml_signature = null;

    public function __construct(array $data)
    {
        $this->text_domain = isset($data['text_domain']) ? (string)$data['text_domain'] : null;
        $this->text_domain_mail = isset($data['text_domain_mail']) ? (string)$data['text_domain_mail'] : null;
        $this->text_reply_mail = isset($data['text_reply_mail']) ? (string)$data['text_reply_mail'] : null;
        $this->text_reply_name = isset($data['text_reply_name']) ? (string)$data['text_reply_name'] : null;
        $this->xml_signature = isset($data['xml_signature']) ? (string)$data['xml_signature'] : null;
    }
}
