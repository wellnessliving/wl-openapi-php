<?php

namespace WlSdk\Core\Passport\Login\Enter;

/**
 * Response from POST
 */
class EnterPostResponse
{
    /**
     * Optional URL to get captcha image.
     *
     * This field is filled in a case when a captcha code is required to sign in.
     *
     * @var string|null
     */
    public ?string $url_captcha = null;

    /**
     * An optional URL for redirection after the user has signed in to the web application.
     *
     * @var string|null
     */
    public ?string $url_redirect = null;

    public function __construct(array $data)
    {
        $this->url_captcha = isset($data['url_captcha']) ? (string)$data['url_captcha'] : null;
        $this->url_redirect = isset($data['url_redirect']) ? (string)$data['url_redirect'] : null;
    }
}
