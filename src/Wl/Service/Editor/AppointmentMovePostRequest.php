<?php

namespace WlSdk\Wl\Service\Editor;

class AppointmentMovePostRequest
{
    /**
     * The key of the business of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The key of the appointment type to move, or whose category is sorted.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * The keys of the appointment types in their new order.
     *
     * Every key is of an appointment type of the current category of the moved appointment type, or of the
     * category
     * {@link \WlSdk\Wl\Service\Editor\AppointmentMove}, and no key is repeated. The given appointment types take
     * the
     * positions that they hold now, in the order of this list, and the other appointment types keep theirs. A list
     * of
     * one key changes nothing.
     *
     * `null` keeps the order.
     *
     * @var string[]|null
     */
    public ?array $a_sort = null;

    /**
     * The key of the category of the business to move the appointment type to.
     *
     *
     * An active appointment type cannot be moved into an inactive category. An inactive one can be moved into any
     * category of the business.
     *
     * `null` keeps the category of the appointment type.
     *
     * @var string|null
     */
    public ?string $k_service_category = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_service' => $this->k_service,
            'a_sort' => $this->a_sort,
            'k_service_category' => $this->k_service_category,
            ],
            static fn ($v) => $v !== null
        );
    }
}
