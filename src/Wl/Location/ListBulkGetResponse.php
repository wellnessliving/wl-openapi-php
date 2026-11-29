<?php

namespace WlSdk\Wl\Location;

/**
 * Response from GET
 */
class ListBulkGetResponse
{
    /**
     * Programs of Explorer of each location, on or off.
     *
     * Keys refer to location primary keys.
     * Every location of the result has an entry. Values refer to sub-arrays with the next keys:
     *
     *
     * The settings of the programs (the fill mode, the spots and the schedules) are not in the result.
     *
     * @var array|null
     */
    public ?array $a_explorer_program = null;

    /**
     * Short-form information about locations.
     *
     * Keys refer to location primary keys. Values refer to sub-arrays with the next keys:
     *
     * @var array|null
     */
    public ?array $a_location = null;

    /**
     * A list of models with full information about each location.
     *
     * @var array|null
     */
    public ?array $a_location_full = null;

    public function __construct(array $data)
    {
        $this->a_explorer_program = isset($data['a_explorer_program']) ? (array)$data['a_explorer_program'] : null;
        $this->a_location = isset($data['a_location']) ? (array)$data['a_location'] : null;
        $this->a_location_full = isset($data['a_location_full']) ? (array)$data['a_location_full'] : null;
    }
}
