<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditGetRequest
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

    /**
     * Key of the category of a new asset. Not used for a saved asset.
     *
     * @var string|null
     */
    public ?string $k_resource_type = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_resource' => $this->k_resource,
            'k_resource_type' => $this->k_resource_type,
            ],
            static fn ($v) => $v !== null
        );
    }
}
