<?php

namespace WlSdk\Wl\Reward\Action\ActionList;

class ActionListGetRequest
{
    /**
     * Key of the business whose reward rules are listed.
     *
     * `null` if the client did not send it; such a request is refused as one with a business that does not exist.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
