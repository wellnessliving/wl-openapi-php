<?php

namespace WlSdk\Wl\Classes\Period\Edit;

class PeriodEditDeleteRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Key of a class or of an event instance of the business.
     *
     * On POST the schedules are added to it, or, with {@link \WlSdk\Wl\Classes\Period\Edit\PeriodEdit}, it is the
     * instance that
     * the new instance copies. On DELETE it is the instance to remove: an instance of an event whose block has
     * another
     * active instance.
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
