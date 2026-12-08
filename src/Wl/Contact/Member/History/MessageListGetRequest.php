<?php

namespace WlSdk\Wl\Contact\Member\History;

class MessageListGetRequest
{
    /**
     * Last day of the period of the messages, in the format `YYYY-MM-DD`, the day included.
     *
     * The days are the days of the business. Required. The period is at most
     * `PERIOD_DAY_MAX` days long.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * First day of the period of the messages, in the format `YYYY-MM-DD`, the day included.
     *
     * The days are the days of the business. Required.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * Number of the page to return, `1` for the first one.
     *
     * A page beyond the end of the list is empty, while {@link
     * \WlSdk\Wl\Contact\Member\History\MessageListGetResponse::$i_count} still tells how many
     * messages the period has.
     *
     * @var int|null
     */
    public ?int $i_page = 1;

    /**
     * Key of the business whose messages to list.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the client whose messages to list.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'i_page' => $this->i_page,
            'k_business' => $this->k_business,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
