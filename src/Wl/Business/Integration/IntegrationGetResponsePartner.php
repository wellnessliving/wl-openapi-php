<?php

namespace WlSdk\Wl\Business\Integration;

class IntegrationGetResponsePartner
{
    /**
     * Date and time in UTC when the integration was last turned on or off, in the MySQL format:
     * `2026-11-01 10:00:00`. `null` if the integration was never turned on or off in the business.
     *
     * @var string|null
     */
    public ?string $dtu_change = null;

    /**
     * ID of the integration. One of {@link \WlSdk\Wl\Business\Integration\Sid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Integration\Sid
     */
    public ?int $id_business_integration = null;

    /**
     * `true` if the integration is turned on in the business,
     * `false` if it is turned off or was never turned on.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    public function __construct(array $data)
    {
        $this->dtu_change = isset($data['dtu_change']) ? (string)$data['dtu_change'] : null;
        $this->id_business_integration = isset($data['id_business_integration']) ? (int)$data['id_business_integration'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
    }
}
