<?php

namespace WlSdk\Wl\Profile\Activity;

/**
 * Response from GET
 */
class ListGetResponse
{
    /**
     * An array listing client activities, where each activity is provided as an ID number.
     *
     * The order of items in this array is the order in which the elements should be displayed.
     *
     * @var string[]|null
     */
    public ?array $a_activity = null;

    /**
     * The details of the activities of {@link \WlSdk\Wl\Profile\Activity\ListEndpointGetResponse::$a_activity}:
     * one row for each of them, in the same order.
     *
     * Empty if {@link \WlSdk\Wl\Profile\Activity\ListEndpoint} is `false` or {@link
     * \WlSdk\Wl\Profile\Activity\ListEndpointGetResponse::$a_activity} is empty. Each row:
     *
     * @var ListGetResponseActivityDetail[]|null
     */
    public ?array $a_activity_detail = null;

    public function __construct(array $data)
    {
        $this->a_activity = isset($data['a_activity']) ? (array)$data['a_activity'] : null;
        $this->a_activity_detail = isset($data['a_activity_detail']) ? array_map(static fn ($item) => new ListGetResponseActivityDetail((array)$item), (array)$data['a_activity_detail']) : null;
    }
}
