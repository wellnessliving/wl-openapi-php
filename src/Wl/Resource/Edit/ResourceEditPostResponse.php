<?php

namespace WlSdk\Wl\Resource\Edit;

/**
 * Response from POST
 */
class ResourceEditPostResponse
{
    /**
     * Key of the saved asset. The key of the new asset when an asset is created.
     *
     * @var string|null
     */
    public ?string $k_resource_save = null;

    public function __construct(array $data)
    {
        $this->k_resource_save = isset($data['k_resource_save']) ? (string)$data['k_resource_save'] : null;
    }
}
