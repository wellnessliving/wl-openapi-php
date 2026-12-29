<?php

namespace WlSdk\Wl\Staff\Load;

/**
 * Response from GET
 */
class LoadGetResponse
{
    /**
     * Staff pay rates info.
     *
     * @var LoadGetResponsePayRate|null
     */
    public ?LoadGetResponsePayRate $a_pay_rate = null;

    /**
     * Staff work information.
     * Empty array if the staff member is currently clocked out, or if another person is clocked in at another
     * business
     * where the current user may not clock the staff members in. The own open shift is always returned.
     *
     * @var LoadGetResponseWork|null
     */
    public ?LoadGetResponseWork $a_work = null;

    /**
     * Whether staff member can manage staff clock in/out for other staff members.
     *
     * @var bool|null
     */
    public ?bool $is_time_manage = null;

    /**
     * Message, when the work has been started.
     *
     * @var string|null
     */
    public ?string $text_work_start = null;

    public function __construct(array $data)
    {
        $this->a_pay_rate = isset($data['a_pay_rate']) ? new LoadGetResponsePayRate((array)$data['a_pay_rate']) : null;
        $this->a_work = isset($data['a_work']) ? new LoadGetResponseWork((array)$data['a_work']) : null;
        $this->is_time_manage = isset($data['is_time_manage']) ? (bool)$data['is_time_manage'] : null;
        $this->text_work_start = isset($data['text_work_start']) ? (string)$data['text_work_start'] : null;
    }
}
