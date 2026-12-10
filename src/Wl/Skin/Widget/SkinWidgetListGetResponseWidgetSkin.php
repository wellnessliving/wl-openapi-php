<?php

namespace WlSdk\Wl\Skin\Widget;

class SkinWidgetListGetResponseWidgetSkin
{
    /**
     * Skin key.
     *
     * @var string|null
     */
    public ?string $k_skin = null;

    /**
     * ID of the widget in the widget service: the `k_schema` of its shareable link.
     * An empty string for a skin made in `WellnessLiving`, and for a caller who is neither a `WellnessLiving`
     * administrator nor a staff member who may view or edit the widgets of the business.
     *
     * @var string|null
     */
    public ?string $s_foreign_id = null;

    /**
     * Widget name.
     *
     * @var string|null
     */
    public ?string $text_widget_name = null;

    public function __construct(array $data)
    {
        $this->k_skin = isset($data['k_skin']) ? (string)$data['k_skin'] : null;
        $this->s_foreign_id = isset($data['s_foreign_id']) ? (string)$data['s_foreign_id'] : null;
        $this->text_widget_name = isset($data['text_widget_name']) ? (string)$data['text_widget_name'] : null;
    }
}
