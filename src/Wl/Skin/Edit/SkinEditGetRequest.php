<?php

namespace WlSdk\Wl\Skin\Edit;

class SkinEditGetRequest
{
    /**
     * Key of the business of the skin.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the skin.
     *
     * @var string|null
     */
    public ?string $k_skin = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_skin' => $this->k_skin,
            ],
            static fn ($v) => $v !== null
        );
    }
}
