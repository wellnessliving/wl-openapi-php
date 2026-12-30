<?php

namespace WlSdk\Wl\Login\Type;

class LoginTypeOrderPostRequest
{
    /**
     * Keys of all the client types of the kind {@link \WlSdk\Wl\Login\Type\LoginTypeOrder} that take part in the
     * order,
     * in the new order: the first key is shown at the top of the list.
     *
     * @var string[]|null
     */
    public ?array $a_order = null;

    /**
     * Kind of the client types to order: pass holder types or member types.
     *
     * @var int|null
     * @see \WlSdk\Wl\Login\Type\ClientTypeSid
     */
    public ?int $id_client_type = null;

    /**
     * Key of the business of the client types.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_order' => $this->a_order,
            'id_client_type' => $this->id_client_type,
            'k_business' => $this->k_business,
            ],
            static fn ($v) => $v !== null
        );
    }
}
