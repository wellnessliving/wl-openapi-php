<?php

namespace WlSdk\Wl\Explorer\Program;

/**
 * Response from GET
 */
class ProgramGroupListGetResponse
{
    /**
     * The settings and the sets of schedules of the programs, for each requested location.
     *
     * Keys are location keys, as it was requested:  Every requested
     * location has an entry.
     *
     * @var array|null
     */
    public ?array $a_program = null;

    public function __construct(array $data)
    {
        $this->a_program = isset($data['a_program']) ? (array)$data['a_program'] : null;
    }
}
