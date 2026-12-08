<?php

namespace WlSdk\Wl\Resource\Edit;

class ResourceEditGetResponseResourceTag
{
    /**
     * `true` if the category is the primary one, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_primary = null;

    public function __construct(array $data)
    {
        $this->is_primary = isset($data['is_primary']) ? (bool)$data['is_primary'] : null;
    }
}
