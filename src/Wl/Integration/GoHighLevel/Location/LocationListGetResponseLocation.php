<?php

namespace WlSdk\Wl\Integration\GoHighLevel\Location;

class LocationListGetResponseLocation
{
    /**
     * Date and time in UTC when the location was connected to `GoHighLevel` for the first time.
     * `null` if the location is not connected.
     *
     * @var string|null
     */
    public ?string $dtu_connect = null;

    /**
     * Date and time in UTC when the token of the location was changed for the last time.
     * `null` if the location is not connected, or if its token was not changed since the connection.
     *
     * @var string|null
     */
    public ?string $dtu_refresh = null;

    /**
     * `true` if the location is connected to `GoHighLevel`, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_connected = null;

    /**
     * Location key.
     *
     * @var string|null
     */
    public ?string $k_location = null;

    /**
     * Name of the `GoHighLevel` account of the location. `null` if the location is not connected.
     *
     * @var string|null
     */
    public ?string $text_account = null;

    /**
     * Title of the location.
     *
     * @var string|null
     */
    public ?string $text_location = null;

    /**
     * `GoHighLevel` location ID given when the location was connected. `null` if the location is not
     * connected.
     *
     * @var string|null
     */
    public ?string $text_location_id = null;

    public function __construct(array $data)
    {
        $this->dtu_connect = isset($data['dtu_connect']) ? (string)$data['dtu_connect'] : null;
        $this->dtu_refresh = isset($data['dtu_refresh']) ? (string)$data['dtu_refresh'] : null;
        $this->is_connected = isset($data['is_connected']) ? (bool)$data['is_connected'] : null;
        $this->k_location = isset($data['k_location']) ? (string)$data['k_location'] : null;
        $this->text_account = isset($data['text_account']) ? (string)$data['text_account'] : null;
        $this->text_location = isset($data['text_location']) ? (string)$data['text_location'] : null;
        $this->text_location_id = isset($data['text_location_id']) ? (string)$data['text_location_id'] : null;
    }
}
