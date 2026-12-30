<?php

namespace WlSdk\Wl\Profile\Activity;

class ListGetRequest
{
    /**
     * Ending date of the date range. Optional.
     *
     * This is local business timezone date. This day is included in the result.
     *
     * @var string|null
     */
    public ?string $dl_end = null;

    /**
     * Starting date of the date range. Optional.
     *
     * This is local business timezone date. This day is included in the result.
     *
     * @var string|null
     */
    public ?string $dl_start = null;

    /**
     * The group of the types of the activities to list. One of {@link
     * \WlSdk\Wl\Profile\Activity\LoginActivityFilterSid} constants.
     *
     * Only the activities of the types of this group are listed, among the types that the current user may see.
     * `0` to list the activities of every type that the current user may see.
     *
     * @var int|null
     * @see \WlSdk\Wl\Profile\Activity\LoginActivityFilterSid
     */
    public ?int $id_login_activity_filter = null;

    /**
     * Whether to return the details of the listed activities in {@link
     * \WlSdk\Wl\Profile\Activity\ListEndpointGetResponse::$a_activity_detail}.
     *
     * `true` to return them, `false` to return the keys of the activities in {@link
     * \WlSdk\Wl\Profile\Activity\ListEndpointGetResponse::$a_activity} alone.
     *
     * @var bool|null
     */
    public ?bool $is_detail = null;

    /**
     * The key of the business to show information for.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the client to show information for.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'dl_end' => $this->dl_end,
            'dl_start' => $this->dl_start,
            'id_login_activity_filter' => $this->id_login_activity_filter,
            'is_detail' => $this->is_detail,
            'k_business' => $this->k_business,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
