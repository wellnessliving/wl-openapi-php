<?php

namespace WlSdk\Wl\Appointment\Book\Conflict;

class Conflict56GetResponseConflictSession
{
    /**
     * The clients who hold the session, one for each booked, attended or pending visit, in the order of the
     *   visits:
     *
     * @var Conflict56GetResponseConflictSessionClient|null
     */
    public ?Conflict56GetResponseConflictSessionClient $a_client = null;

    /**
     * The clients of the request who are already on the wait list of the session, in the order of the request.
     *
     * @var string[]|null
     */
    public ?array $a_uid_wait = null;

    /**
     * Number of the clients on the wait list of the session, including the clients awaiting
     *   confirmation.
     *
     * @var int|null
     */
    public ?int $i_wait = null;

    /**
     * Number of the clients on the wait list of the session who are awaiting confirmation, and only
     *   them.
     *
     * @var int|null
     */
    public ?int $i_wait_confirm = null;

    /**
     * `true` if the wait list of the service is on, so clients may be added to the wait list of the session;
     *   `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait_enabled = null;

    /**
     * `true` if no client may join the session, also not by the wait list: the wait list is full, or the wait
     *   lists are off and the session is full. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_wait_full = null;

    /**
     * Key of the appointment of the session, the lowest key among its appointments with a booked, attended
     *   or pending visit.
     *
     * @var string|null
     */
    public ?string $k_appointment = null;

    public function __construct(array $data)
    {
        $this->a_client = isset($data['a_client']) ? new Conflict56GetResponseConflictSessionClient((array)$data['a_client']) : null;
        $this->a_uid_wait = isset($data['a_uid_wait']) ? (array)$data['a_uid_wait'] : null;
        $this->i_wait = isset($data['i_wait']) ? (int)$data['i_wait'] : null;
        $this->i_wait_confirm = isset($data['i_wait_confirm']) ? (int)$data['i_wait_confirm'] : null;
        $this->is_wait_enabled = isset($data['is_wait_enabled']) ? (bool)$data['is_wait_enabled'] : null;
        $this->is_wait_full = isset($data['is_wait_full']) ? (bool)$data['is_wait_full'] : null;
        $this->k_appointment = isset($data['k_appointment']) ? (string)$data['k_appointment'] : null;
    }
}
