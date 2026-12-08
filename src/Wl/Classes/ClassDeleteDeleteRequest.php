<?php

namespace WlSdk\Wl\Classes;

class ClassDeleteDeleteRequest
{
    /**
     * The key of the business of the class or the event.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the class or the event to delete.
     *
     * @var string|null
     */
    public ?string $k_class = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_class' => $this->k_class,
            ],
            static fn ($v) => $v !== null
        );
    }
}
