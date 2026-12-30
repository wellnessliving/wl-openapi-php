<?php

namespace WlSdk\Wl\Service\Editor;

/**
 * Response from POST
 */
class AppointmentMovePostResponse
{
    /**
     * The keys of all the appointment types of the category {@link
     * \WlSdk\Wl\Service\Editor\AppointmentMovePostResponse::$k_service_category_result},
     * in their order after the call.
     *
     * @var string[]|null
     */
    public ?array $a_service = null;

    /**
     * The key of the category of the appointment type after the call.
     *
     * @var string|null
     */
    public ?string $k_service_category_result = null;

    public function __construct(array $data)
    {
        $this->a_service = isset($data['a_service']) ? (array)$data['a_service'] : null;
        $this->k_service_category_result = isset($data['k_service_category_result']) ? (string)$data['k_service_category_result'] : null;
    }
}
