<?php

namespace WlSdk\Wl\Staff;

/**
 * Response from POST
 */
class StaffElement79PostResponse
{
    /**
     * The appointment types that this call removed from the staff member in the business, because
     * {@link \WlSdk\Wl\Staff\StaffElement} was `false`.
     *
     * Empty if {@link \WlSdk\Wl\Staff\StaffElement} was not `false`, or if the staff member had no appointment
     * types in the business. Every element is one removed appointment type:
     *
     * @var StaffElement79PostResponseServiceRemove[]|null
     */
    public ?array $a_service_remove = null;

    /**
     * The key of the staff member resolved and used internally by this API.
     *
     * This property is populated from {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$uid_staff} in `post()` and
     * returned in API result for compatibility.
     *
     * Deprecated: returned only for a limited list of applications to keep backward compatibility, the others get
     * `null`. Use {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$uid_staff} instead.
     *
     * Passing `k_staff` in request payload is not supported and causes an error.
     *
     * @var string|null
     */
    public ?string $k_staff = null;

    /**
     * User key of a staff member.
     *
     *
     * In the request: the staff member to update. `null` to create a new staff member.
     * In the result: the user key of the saved staff member. It is returned after every successful save, for a
     * new staff member too.
     *
     * The value of the request is normalized into {@link \WlSdk\Wl\Staff\StaffElementPostResponse::$k_staff} in
     * `post()`.
     *
     * @var string|null
     */
    public ?string $uid_staff = null;

    public function __construct(array $data)
    {
        $this->a_service_remove = isset($data['a_service_remove']) ? array_map(static fn ($item) => new StaffElement79PostResponseServiceRemove((array)$item), (array)$data['a_service_remove']) : null;
        $this->k_staff = isset($data['k_staff']) ? (string)$data['k_staff'] : null;
        $this->uid_staff = isset($data['uid_staff']) ? (string)$data['uid_staff'] : null;
    }
}
