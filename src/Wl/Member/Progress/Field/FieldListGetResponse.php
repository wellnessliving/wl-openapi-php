<?php

namespace WlSdk\Wl\Member\Progress\Field;

/**
 * Response from GET
 */
class FieldListGetResponse
{
    /**
     * Every Progress Log measurement of the business, active and inactive, public and not, sorted by the default
     * order
     * of the measurements.
     *
     * Each element has the following structure:
     *
     * @var FieldListGetResponseField[]|null
     */
    public ?array $a_field = null;

    public function __construct(array $data)
    {
        $this->a_field = isset($data['a_field']) ? array_map(static fn ($item) => new FieldListGetResponseField((array)$item), (array)$data['a_field']) : null;
    }
}
