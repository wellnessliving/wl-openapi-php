<?php

namespace WlSdk\Wl\Resource\Edit;

/**
 * Response from DELETE
 */
class ResourceEditDeleteResponse
{
    /**
     * Count of the records of the removed asset that were removed with it.
     *
     * Each count is the count of the records that existed right before the removal:
     *
     * @var ResourceEditDeleteResponseDelete|null
     */
    public ?ResourceEditDeleteResponseDelete $a_delete = null;

    public function __construct(array $data)
    {
        $this->a_delete = isset($data['a_delete']) ? new ResourceEditDeleteResponseDelete((array)$data['a_delete']) : null;
    }
}
