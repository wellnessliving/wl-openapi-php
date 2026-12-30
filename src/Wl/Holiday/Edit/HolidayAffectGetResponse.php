<?php

namespace WlSdk\Wl\Holiday\Edit;

/**
 * Response from GET
 */
class HolidayAffectGetResponse
{
    /**
     * The clients whose visits the closed day would cancel, a list. Each element is an array:
     *
     * @var HolidayAffectGetResponseClient[]|null
     */
    public ?array $a_client = null;

    public function __construct(array $data)
    {
        $this->a_client = isset($data['a_client']) ? array_map(static fn ($item) => new HolidayAffectGetResponseClient((array)$item), (array)$data['a_client']) : null;
    }
}
