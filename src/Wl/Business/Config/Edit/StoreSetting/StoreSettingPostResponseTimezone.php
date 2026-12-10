<?php

namespace WlSdk\Wl\Business\Config\Edit\StoreSetting;

class StoreSettingPostResponseTimezone
{
    /**
     * Key of the time zone, the value of {@link
     * \WlSdk\Wl\Business\Config\Edit\StoreSetting\StoreSettingGetResponse::$k_timezone_batch_report}.
     *
     * @var string|null
     */
    public ?string $k_timezone = null;

    /**
     * The name of the time zone, for example `(GMT-05:00) Eastern Time - Toronto`.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->k_timezone = isset($data['k_timezone']) ? (string)$data['k_timezone'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
