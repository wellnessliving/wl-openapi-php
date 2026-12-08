<?php

namespace WlSdk\Wl\Classes\ClassView;

class ElementGetResponseClassListResourceType
{
    /**
     * `true` if the client selects the asset when booking the class.
     * `false` if the asset is selected automatically.
     *
     * @var bool|null
     */
    public ?bool $is_client = null;

    /**
     * `true` if one asset is used for the whole session.
     * `false` if one asset is used for each client.
     *
     * @var bool|null
     */
    public ?bool $is_share = null;

    /**
     * The asset category key.
     *
     * @var string|null
     */
    public ?string $k_resource_type = null;

    /**
     * The title of the asset category.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->is_client = isset($data['is_client']) ? (bool)$data['is_client'] : null;
        $this->is_share = isset($data['is_share']) ? (bool)$data['is_share'] : null;
        $this->k_resource_type = isset($data['k_resource_type']) ? (string)$data['k_resource_type'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
