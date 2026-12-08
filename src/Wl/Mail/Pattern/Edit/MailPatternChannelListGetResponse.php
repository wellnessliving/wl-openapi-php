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
     * One item for a notification type without variants. For a notification type with variants, one item for each
     * variant of the business; one item for the system variant when the business has none.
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
