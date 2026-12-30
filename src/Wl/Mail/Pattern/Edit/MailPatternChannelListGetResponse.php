<?php

namespace WlSdk\Wl\Mail\Pattern\Edit;

/**
 * Response from GET
 */
class MailPatternChannelListGetResponse
{
    /**
     * The notifications of the page.
     *
     * One item for each notification type of the page.
     *
     * Every element has the following keys:
     *
     * @var MailPatternChannelListGetResponseMail[]|null
     */
    public ?array $a_mail = null;

    public function __construct(array $data)
    {
        $this->a_mail = isset($data['a_mail']) ? array_map(static fn ($item) => new MailPatternChannelListGetResponseMail((array)$item), (array)$data['a_mail']) : null;
    }
}
