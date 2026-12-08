<?php

namespace WlSdk\Wl\Sms\A2p;

/**
 * Response from GET
 */
class A2pRegistrationStatusGetResponse
{
    /**
     * Errors of the registration, each one an HTML text.
     *
     * The details of the errors are shown to an administrator of the system alone. Another user gets one message
     * that the application is reviewed, if there are errors. An empty array if the registration has no errors.
     *
     * @var string[]|null
     */
    public ?array $a_registration_error = null;

    /**
     * Date and time in UTC by which the business must complete the registration.
     *
     * `null` if the business has no such date.
     *
     * @var string|null
     */
    public ?string $dtu_registration_deadline = null;

    /**
     * Status of the registration of the brand of the business. One of {@link
     * \WlSdk\Core\Sms\A2p\BrandRegistrationStatusSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Core\Sms\A2p\BrandRegistrationStatusSid
     */
    public ?int $id_brand_status = null;

    /**
     * Status of the registration of the campaign of the business. One of {@link
     * \WlSdk\Core\Sms\A2p\CampaignRegistrationStatusSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Core\Sms\A2p\CampaignRegistrationStatusSid
     */
    public ?int $id_campaign_status = null;

    /**
     * Status of the registration of the business. One of {@link \WlSdk\Wl\Sms\A2p\RegistrationStatusSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Sms\A2p\RegistrationStatusSid
     */
    public ?int $id_registration_status = null;

    public function __construct(array $data)
    {
        $this->a_registration_error = isset($data['a_registration_error']) ? (array)$data['a_registration_error'] : null;
        $this->dtu_registration_deadline = isset($data['dtu_registration_deadline']) ? (string)$data['dtu_registration_deadline'] : null;
        $this->id_brand_status = isset($data['id_brand_status']) ? (int)$data['id_brand_status'] : null;
        $this->id_campaign_status = isset($data['id_campaign_status']) ? (int)$data['id_campaign_status'] : null;
        $this->id_registration_status = isset($data['id_registration_status']) ? (int)$data['id_registration_status'] : null;
    }
}
