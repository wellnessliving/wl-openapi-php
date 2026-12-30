<?php

namespace WlSdk\Wl\Resource\Edit;

/**
 * Response from GET
 */
class ResourceEditGetResponse
{
    /**
     * Settings of the asset.
     *
     * `get()` returns every setting. For an asset of an off-site venue category
     *  it returns only `i_quantity`, `is_active`, `k_city`,
     * `k_location`, `s_description`, `s_title`, `text_address`, `text_guide` and `text_postal`; the keys in
     * brackets
     * are absent then.
     *
     * `post()` takes any part of the settings: a key that is not sent keeps its saved value,
     * or the value of a new asset. A `null` value takes the default value of the setting, except for
     * `k_promotion_default` that is not active. An asset of an off-site
     * venue category takes only its own settings.
     *
     * While the booking is off (`is_book` is `false`), the prices, the purchase rule, the deposit, the taxes and
     * the
     * booking interval are kept as they are; the other settings of the booking are cleared, as on the page.
     *
     * The settings:
     *
     * @var ResourceEditGetResponseResource|null
     */
    public ?ResourceEditGetResponseResource $a_resource = null;

    public function __construct(array $data)
    {
        $this->a_resource = isset($data['a_resource']) ? new ResourceEditGetResponseResource((array)$data['a_resource']) : null;
    }
}
