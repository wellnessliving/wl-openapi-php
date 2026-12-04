<?php

namespace WlSdk\Wl\Login\Attendance;

class AttendanceInfoByTokenGetResponseStaff
{
    /**
     * Data of staff member's photo. Empty if staff has no photo. Otherwise contains next keys:
     *
     * @var AttendanceInfoByTokenGetResponseStaffLogo|null
     */
    public ?AttendanceInfoByTokenGetResponseStaffLogo $a_logo = null;

    /**
     * deprecated Legacy staff key. Returned only for applications from allow-list.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * Key of the pay rate that pays the staff member for the session: the pay rate of the staff member in the
     * session, otherwise the default pay rate of the staff member in the business.
     *
     * `null` if the staff member has neither, or if the pay rate is not found in the business.
     * Returned only for a class session and only when the current user has the
     * {@link \WlSdk\Wl\Privilege\PrivilegeSid} privilege in the business.
     *
     * @var string|null
     */
    public ?string $k_staff_pay = null;

    /**
     * Title of the pay rate `k_staff_pay`. An empty string if `k_staff_pay` is `null`.
     * Returned only together with `k_staff_pay`.
     *
     * @var string|null
     */
    public ?string $text_staff_pay = null;

    /**
     * Staff user key.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    /**
     * Staff member's first name.
     *
     * @var string|null
     */
    public ?string $html_firstname = null;

    /**
     * Staff member's last name.
     *
     * @var string|null
     */
    public ?string $html_lastname = null;

    public function __construct(array $data)
    {
        $this->a_logo = isset($data['a_logo']) ? new AttendanceInfoByTokenGetResponseStaffLogo((array)$data['a_logo']) : null;
        $this->k_staff = isset($data['k_staff']) ? (string)$data['k_staff'] : null;
        $this->k_staff_pay = isset($data['k_staff_pay']) ? (string)$data['k_staff_pay'] : null;
        $this->text_staff_pay = isset($data['text_staff_pay']) ? (string)$data['text_staff_pay'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
        $this->html_firstname = isset($data['html_firstname']) ? (string)$data['html_firstname'] : null;
        $this->html_lastname = isset($data['html_lastname']) ? (string)$data['html_lastname'] : null;
    }
}
