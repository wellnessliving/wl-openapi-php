<?php

namespace WlSdk\Wl\Appointment\View;

/**
 * Response from GET
 */
class LinkJoinInfoGetResponse
{
    /**
     * Join link entered for the appointment, for example `https://example.com/join/123`.
     *
     * An empty string when no link was entered, when the appointment is not for a service, or when the virtual
     * provider of the service is not non-integrated.
     *
     * @var string|null
     */
    public ?string $url_join = null;

    public function __construct(array $data)
    {
        $this->url_join = isset($data['url_join']) ? (string)$data['url_join'] : null;
    }
}
