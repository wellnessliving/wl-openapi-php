<?php

namespace WlSdk\Wl\Staff\Load;

/**
 * Response from PUT
 */
class LoadPutResponse
{
    /**
     * Staff work information.
     * Empty array if the staff member is currently clocked out, or if another person is clocked in at another
     * business
     * where the current user may not clock the staff members in. The own open shift is always returned.
     *
     * @var LoadPutResponseWork|null
     */
    public ?LoadPutResponseWork $a_work = null;

    /**
     * `true` if staff member has been clocked in; `false` if clocked out.
     *
     * @var bool|null
     */
    public ?bool $is_start = null;

    public function __construct(array $data)
    {
        $this->a_work = isset($data['a_work']) ? new LoadPutResponseWork((array)$data['a_work']) : null;
        $this->is_start = isset($data['is_start']) ? (bool)$data['is_start'] : null;
    }
}
