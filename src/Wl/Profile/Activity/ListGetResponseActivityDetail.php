<?php

namespace WlSdk\Wl\Profile\Activity;

class ListGetResponseActivityDetail
{
    /**
     * The date and time of the activity in UTC in MySQL format, for example `2026-03-29 14:03:01`. The same value
     *   as {@link \WlSdk\Wl\Profile\Activity\ElementGetResponse::$dt_date_gmt} gives for this activity.
     *
     * @var string|null
     */
    public ?string $dtu_date = null;

    /**
     * The type of the activity. One of {@link \WlSdk\RsLoginActivityTypeSid} constants.
     *
     * @var int|null
     * @see \WlSdk\RsLoginActivityTypeSid
     */
    public ?int $id_type = null;

    /**
     * Key of the object of the activity, for example the class of a cancel of a class. `null` if the activity has
     *   no object.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * Key of the activity.
     *
     * @var string|null
     */
    public ?string $k_login_activity = null;

    /**
     * The description of the activity: what was done and by whom, the same text that
     *   {@link \WlSdk\Wl\Profile\Activity\ElementGetResponse::$s_message} gives for this activity. Empty if the
     * activity is corrupted and its
     *   description can not be made.
     *
     * @var string|null
     */
    public ?string $text_message = null;

    public function __construct(array $data)
    {
        $this->dtu_date = isset($data['dtu_date']) ? (string)$data['dtu_date'] : null;
        $this->id_type = isset($data['id_type']) ? (int)$data['id_type'] : null;
        $this->k_id = isset($data['k_id']) ? (string)$data['k_id'] : null;
        $this->k_login_activity = isset($data['k_login_activity']) ? (string)$data['k_login_activity'] : null;
        $this->text_message = isset($data['text_message']) ? (string)$data['text_message'] : null;
    }
}
