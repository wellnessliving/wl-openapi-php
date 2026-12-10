<?php

namespace WlSdk\Wl\Business\Integration;

/**
 * Response from GET
 */
class IntegrationGetResponse
{
    /**
     * Keys of the classes of the business that are connected to Wellhub.
     *
     * @var string[]|null
     */
    public ?array $a_class_gym_pass = null;

    /**
     * The state of the `ClassPass` and Wellhub integrations of every location of the business, removed locations
     * included, in the order of the locations. Each element has the next structure:
     *
     * @var IntegrationGetResponseLocation[]|null
     */
    public ?array $a_location = null;

    /**
     * The state of the `ClassPass` and Wellhub integrations of the business, as the business turned them on or
     * off,
     * in this order: `ClassPass`, then Wellhub.
     *
     * @var IntegrationGetResponsePartner[]|null
     */
    public ?array $a_partner = null;

    public function __construct(array $data)
    {
        $this->a_class_gym_pass = isset($data['a_class_gym_pass']) ? (array)$data['a_class_gym_pass'] : null;
        $this->a_location = isset($data['a_location']) ? array_map(static fn ($item) => new IntegrationGetResponseLocation((array)$item), (array)$data['a_location']) : null;
        $this->a_partner = isset($data['a_partner']) ? array_map(static fn ($item) => new IntegrationGetResponsePartner((array)$item), (array)$data['a_partner']) : null;
    }
}
