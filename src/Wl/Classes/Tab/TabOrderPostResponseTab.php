<?php

namespace WlSdk\Wl\Classes\Tab;

class TabOrderPostResponseTab
{
    /**
     * The system tab. One of {@link \WlSdk\Wl\Classes\Tab\TabSid} constants.
     * `null` for a custom tab: the value is not read when `k_class_tab` is not empty.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\Tab\TabSid
     */
    public ?int $id_class_tab = null;

    /**
     * The key of the custom tab. `null` for a system tab.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    public function __construct(array $data)
    {
        $this->id_class_tab = isset($data['id_class_tab']) ? (int)$data['id_class_tab'] : null;
        $this->k_class_tab = isset($data['k_class_tab']) ? (string)$data['k_class_tab'] : null;
    }
}
