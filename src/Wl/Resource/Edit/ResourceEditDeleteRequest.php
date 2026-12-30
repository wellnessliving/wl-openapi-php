<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditDeleteRequest
{
    /**
     * Key of the business of the asset.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the asset. `'0'` for a new asset.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_resource' => $this->k_resource,
            ],
            static fn ($v) => $v !== null
        );
    }
}
