<?php

namespace WlSdk\Wl\Book\Process\Purchase;

class Purchase56GetResponseProgramPass
{
    /**
     * The program of the pass. One of {@link \WlSdk\Wl\Visit\PassProspectSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Visit\PassProspectSid
     */
    public ?int $id_pass_prospect = null;

    /**
     * The purchase of the Discovery Pass of the client.
     *
     * @var string|null
     */
    public ?string $k_login_promotion = null;

    public function __construct(array $data)
    {
        $this->id_pass_prospect = isset($data['id_pass_prospect']) ? (int)$data['id_pass_prospect'] : null;
        $this->k_login_promotion = isset($data['k_login_promotion']) ? (string)$data['k_login_promotion'] : null;
    }
}
