<?php

namespace WlSdk\Wl\Business\Config;

class BusinessPolicyPostResponsePenalty
{
    /**
     * The appointment types the penalty applies to, while `is_appointment_all` is `false`.
     *
     * @var string[]|null
     */
    public ?array $a_appointment = null;

    /**
     * The classes the penalty applies to, while `is_class_all` is `false`.
     *
     * @var string[]|null
     */
    public ?array $a_class = null;

    /**
     * The events the penalty applies to, while `is_event_all` is `false`.
     *
     * @var string[]|null
     */
    public ?array $a_event = null;

    /**
     * The client types the penalty applies to. Must not be empty.
     *
     * @var string[]|null
     */
    public ?array $a_login_type = null;

    /**
     * The assets the penalty applies to, while `is_resource_all` is `false`.
     *
     * @var string[]|null
     */
    public ?array $a_resource = null;

    /**
     * The number of late cancellations or no-shows after which the penalty is applied.
     *
     * @var int|null
     */
    public ?int $i_blame = null;

    /**
     * The period in which the late cancellations and no-shows are counted, in the unit of `id_cancel_period`.
     *
     * @var int|null
     */
    public ?int $i_cancel_period = null;

    /**
     * The size of the charge: an amount of money or a percentage, see `is_charge_measure_money`.
     *
     * @var int|null
     */
    public ?int $i_charge_measure = null;

    /**
     * What is counted: late cancellations, no-shows or both. One of {@link \WlSdk\Wl\Business\Policy\BlameSid}
     * constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Policy\BlameSid
     */
    public ?int $id_blame = null;

    /**
     * Unit of `i_cancel_period`. One of {@link \WlSdk\ADurationSid} constants.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_cancel_period = null;

    /**
     * The kind of the penalty. One of {@link \WlSdk\Wl\Business\Policy\ChargeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Business\Policy\ChargeSid
     */
    public ?int $id_charge = null;

    /**
     * `true` if the penalty applies to all the appointment types, `false` to the ones of `a_appointment`.
     *
     * @var bool|null
     */
    public ?bool $is_appointment_all = null;

    /**
     * `true` if `i_charge_measure` is an amount of money, `false` if it is a percentage.
     *
     * @var bool|null
     */
    public ?bool $is_charge_measure_money = null;

    /**
     * `true` if the penalty applies to all the classes, `false` to the ones of `a_class`.
     *
     * @var bool|null
     */
    public ?bool $is_class_all = null;

    /**
     * `true` if the penalty is on, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_enable_cancel_charge = null;

    /**
     * `true` if the penalty applies to all the events, `false` to the ones of `a_event`.
     *
     * @var bool|null
     */
    public ?bool $is_event_all = null;

    /**
     * `true` if the penalty applies to all the assets, `false` to the ones of `a_resource`.
     *
     * @var bool|null
     */
    public ?bool $is_resource_all = null;

    /**
     * `true` if the penalty applies to all the services, `false` to the ones chosen by the other keys.
     *
     * @var bool|null
     */
    public ?bool $is_service_all = null;

    public function __construct(array $data)
    {
        $this->a_appointment = isset($data['a_appointment']) ? (array)$data['a_appointment'] : null;
        $this->a_class = isset($data['a_class']) ? (array)$data['a_class'] : null;
        $this->a_event = isset($data['a_event']) ? (array)$data['a_event'] : null;
        $this->a_login_type = isset($data['a_login_type']) ? (array)$data['a_login_type'] : null;
        $this->a_resource = isset($data['a_resource']) ? (array)$data['a_resource'] : null;
        $this->i_blame = isset($data['i_blame']) ? (int)$data['i_blame'] : null;
        $this->i_cancel_period = isset($data['i_cancel_period']) ? (int)$data['i_cancel_period'] : null;
        $this->i_charge_measure = isset($data['i_charge_measure']) ? (int)$data['i_charge_measure'] : null;
        $this->id_blame = isset($data['id_blame']) ? (int)$data['id_blame'] : null;
        $this->id_cancel_period = isset($data['id_cancel_period']) ? (int)$data['id_cancel_period'] : null;
        $this->id_charge = isset($data['id_charge']) ? (int)$data['id_charge'] : null;
        $this->is_appointment_all = isset($data['is_appointment_all']) ? (bool)$data['is_appointment_all'] : null;
        $this->is_charge_measure_money = isset($data['is_charge_measure_money']) ? (bool)$data['is_charge_measure_money'] : null;
        $this->is_class_all = isset($data['is_class_all']) ? (bool)$data['is_class_all'] : null;
        $this->is_enable_cancel_charge = isset($data['is_enable_cancel_charge']) ? (bool)$data['is_enable_cancel_charge'] : null;
        $this->is_event_all = isset($data['is_event_all']) ? (bool)$data['is_event_all'] : null;
        $this->is_resource_all = isset($data['is_resource_all']) ? (bool)$data['is_resource_all'] : null;
        $this->is_service_all = isset($data['is_service_all']) ? (bool)$data['is_service_all'] : null;
    }
}
