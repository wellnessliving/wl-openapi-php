<?php

namespace WlSdk\Wl\Staff\Passkey;

class PasskeyActivityGetRequest
{
    /**
     * Number of the page to return, `1` for the first one.
     *
     * A page beyond the end of the list is empty, while {@link
     * \WlSdk\Wl\Staff\Passkey\PasskeyActivityGetResponse::$i_count} still tells how many
     * events the business has. The list never holds more events than the search of the log gives at once, so a
     * page
     * number above the last possible page is refused.
     *
     * @var int|null
     */
    public ?int $i_page = 1;

    /**
     * Key of the business whose passkey activity to list.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'i_page' => $this->i_page,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
