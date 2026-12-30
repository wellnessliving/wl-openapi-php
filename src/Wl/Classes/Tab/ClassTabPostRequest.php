<?php

namespace WlSdk\Wl\Classes\Tab;

class ClassTabPostRequest
{
    /**
     * Class tab key.
     * `null` to create new class tab.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    /**
     * ID of class tab object. One of {@link \WlSdk\Wl\Classes\Tab\TabSid} constants.
     * `null` to hide class tab.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\Tab\TabSid
     */
    public ?int $id_class_tab_object = null;

    /**
     * Id of class tab type if this class tab is system default. One of {@link \WlSdk\Wl\Classes\Tab\TabSid}
     * constants.
     * `null` to hide class tab or if class tab is not system default.
     *
     * @var int|null
     * @see \WlSdk\Wl\Classes\Tab\TabSid
     */
    public ?int $id_class_tab_system = null;

    /**
     * Business key.
     * `null` to hide class tab.
     *
     * Required for DELETE: the business to which the class tab must belong.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of the asset category that the tab shows.
     * May be set only for tabs with {@link \WlSdk\Wl\Classes\Tab\ClassTab} {@link \WlSdk\Wl\Classes\Tab\TabSid}.
     *
     * `null` if not sent: the stored category is kept (no category for a new tab).
     * Empty string to remove the category, so that the tab shows all asset categories.
     *
     * @var string|null
     */
    public ?string $k_resource_type = null;

    /**
     * Key of the appointment category that the tab shows.
     * May be set only for tabs with {@link \WlSdk\Wl\Classes\Tab\ClassTab} {@link \WlSdk\Wl\Classes\Tab\TabSid}.
     *
     * `null` if not sent: the stored category is kept (no category for a new tab).
     * Empty string to remove the category, so that the tab shows all appointment categories.
     *
     * @var string|null
     */
    public ?string $k_service_category = null;

    /**
     * Class tab title.
     * `null` to hide class tab.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_class_tab' => $this->k_class_tab,
            'id_class_tab_object' => $this->id_class_tab_object,
            'id_class_tab_system' => $this->id_class_tab_system,
            'k_business' => $this->k_business,
            'k_resource_type' => $this->k_resource_type,
            'k_service_category' => $this->k_service_category,
            'text_title' => $this->text_title,
            ],
            static fn ($v) => $v !== null
        );
    }
}
