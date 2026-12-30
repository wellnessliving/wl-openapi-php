<?php

namespace WlSdk\Wl\Skin\Application;

class SkinPostRequest
{
    /**
     * Whether customization billing is confirmed.
     *
     * `true` to finish the reset or the save even if customization fee will be billed.
     * `false` if customization fee should be required for confirmation.
     *
     * @var bool|null
     */
    public ?bool $is_billing_confirm = null;

    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Values of the skin elements to save.
     *
     * A key is the name of a skin value and the name of its element, separated by `/`:
     * `general-header-background/color`. A value is the new value of that element, a string. The elements that are
     * not given keep their values.
     *
     * Images are not accepted here: they are uploaded by their own APIs. The values of the sign-in screen
     * (`login-*`)
     * and the URLs of the application in the stores (`published-achieve-*`) may be changed by a `WellnessLiving`
     * administrator only.
     *
     * @var array|null
     */
    public ?array $a_field = null;

    public function params(): array
    {
        return array_filter(
            [
            'is_billing_confirm' => $this->is_billing_confirm,
            'k_business' => $this->k_business,
            'a_field' => $this->a_field,
            ],
            static fn ($v) => $v !== null
        );
    }
}
