<?php

namespace WlSdk\Wl\Classes\ClassView;

class ElementGetResponseClassListNotificationConfirmation
{
    /**
     * `true` if the class has its own active template of this notification, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the own template of the class is sent by email, `false` otherwise or if the class has no own
     * template.
     *
     * @var bool|null
     */
    public ?bool $is_mail = null;

    /**
     * `true` if the own template of the class is sent as a push notification, `false` otherwise or if the class
     * has
     * no own template.
     *
     * @var bool|null
     */
    public ?bool $is_push = null;

    /**
     * `true` if the own template of the class is sent by SMS, `false` otherwise or if the class has no own
     * template.
     *
     * @var bool|null
     */
    public ?bool $is_sms = null;

    public function __construct(array $data)
    {
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_mail = isset($data['is_mail']) ? (bool)$data['is_mail'] : null;
        $this->is_push = isset($data['is_push']) ? (bool)$data['is_push'] : null;
        $this->is_sms = isset($data['is_sms']) ? (bool)$data['is_sms'] : null;
    }
}
