<?php

namespace WlSdk\Wl\Staff\Role;

class StaffRoleElementGetResponseReport
{
    /**
     * The IDs of the reports of the category that the role may open.
     *
     * @var int[]|null
     */
    public ?array $a_report_id = null;

    /**
     * The report category. One of {@link \WlSdk\RsReportCategorySid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsReportCategorySid
     */
    public ?int $id_report_category = null;

    public function __construct(array $data)
    {
        $this->a_report_id = isset($data['a_report_id']) ? (array)$data['a_report_id'] : null;
        $this->id_report_category = isset($data['id_report_category']) ? (int)$data['id_report_category'] : null;
    }
}
