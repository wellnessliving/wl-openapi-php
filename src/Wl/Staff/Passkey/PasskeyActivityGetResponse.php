<?php

namespace WlSdk\Wl\Staff\Passkey;

/**
 * Response from GET
 */
class PasskeyActivityGetResponse
{
    /**
     * Events of the requested page, the newest first.
     *
     * @var PasskeyActivityGetResponseActivity[]|null
     */
    public ?array $a_activity = null;

    /**
     * Number of the events of the business, the page not applied.
     *
     * A client knows by it how many pages the list has, see `PAGE_SIZE`. `0` while the
     * business has no events.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    public function __construct(array $data)
    {
        $this->a_activity = isset($data['a_activity']) ? array_map(static fn ($item) => new PasskeyActivityGetResponseActivity((array)$item), (array)$data['a_activity']) : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
    }
}
