<?php

namespace WlSdk\Thoth\WlPay\Method\Edit;

/**
 * Response from GET
 */
class MethodEditGetResponse
{
    /**
     * The options of the payment from the account balance.
     *
     * The structure:
     *
     * @var MethodEditGetResponseAccount|null
     */
    public ?MethodEditGetResponseAccount $a_account = null;

    /**
     * The custom payment methods of the business, in the order of their creation.
     *
     * Each element:
     *
     * @var MethodEditGetResponseMethod[]|null
     */
    public ?array $a_method = null;

    public function __construct(array $data)
    {
        $this->a_account = isset($data['a_account']) ? new MethodEditGetResponseAccount((array)$data['a_account']) : null;
        $this->a_method = isset($data['a_method']) ? array_map(static fn ($item) => new MethodEditGetResponseMethod((array)$item), (array)$data['a_method']) : null;
    }
}
