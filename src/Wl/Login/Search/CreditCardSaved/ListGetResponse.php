<?php

namespace WlSdk\Wl\Login\Search\CreditCardSaved;

/**
 * Response from GET
 */
class ListGetResponse
{
    /**
     * Clients of the requested page, in the order of their keys.
     *
     * @var ListGetResponseClient[]|null
     */
    public ?array $a_client = null;

    /**
     * Number of the clients that the search finds, the page not applied.
     *
     * A client knows by it how many pages the list has, see `PAGE_SIZE`. `0` if the search finds no
     * client.
     *
     * @var int|null
     */
    public ?int $i_count = null;

    public function __construct(array $data)
    {
        $this->a_client = isset($data['a_client']) ? array_map(static fn ($item) => new ListGetResponseClient((array)$item), (array)$data['a_client']) : null;
        $this->i_count = isset($data['i_count']) ? (int)$data['i_count'] : null;
    }
}
