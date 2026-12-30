<?php

namespace WlSdk\Wl\Business\Integration;

class IntegrationGetResponseLocation
{
    /**
     * `true` if the location is connected to `ClassPass`, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_class_pass = null;

    /**
     * `true` if the location is integrated with Wellhub: its Wellhub connection is active and has a gym ID.
     * `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_gym_pass = null;

    /**
     * Location key.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * ID of the gym of the location in Wellhub, also when its Wellhub connection is not active.
     * Empty if the location was never connected to Wellhub.
     *
     * @var string|null
     */
    public ?string $s_gym_id = null;

    /**
     * Location title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->is_class_pass = isset($data['is_class_pass']) ? (bool)$data['is_class_pass'] : null;
        $this->is_gym_pass = isset($data['is_gym_pass']) ? (bool)$data['is_gym_pass'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->s_gym_id = isset($data['s_gym_id']) ? (string)$data['s_gym_id'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
