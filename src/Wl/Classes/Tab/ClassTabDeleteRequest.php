<?php

namespace WlSdk\Wl\Classes\Tab;

class ClassTabDeleteRequest
{
    /**
     * Class tab key.
     * `null` to create new class tab.
     *
     * @var string|null
     */
    public ?string $k_class_tab = null;

    /**
     * Business key.
     * `null` to hide class tab.
     *
     * Required for DELETE: the business to which the class tab must belong.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_class_tab' => $this->k_class_tab,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
