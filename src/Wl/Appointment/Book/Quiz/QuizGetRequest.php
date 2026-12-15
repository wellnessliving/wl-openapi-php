<?php

namespace WlSdk\Wl\Appointment\Book\Quiz;

class QuizGetRequest
{
    /**
     * Purchase item ID.
     *
     * @var int|null
     * @see \WlSdk\RsPurchaseItemSid
     */
    public ?int $id_purchase_item = null;

    /**
     * `true` to return both optional and required forms; `false` to return only required forms.
     *
     * @var bool|null
     */
    public ?bool $is_all = null;

    /**
     * List of add-ons keys.
     *
     * @var string|null
     */
    public ?string $json_shop_product_option = '[]';

    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Promotion key or appointment key. Depends on {@link \WlSdk\Wl\Appointment\Book\Quiz\Quiz}.
     *
     * @var string|null
     */
    public ?string $k_id = null;

    /**
     * Resource key.
     *
     * @var string|null
     */
    public ?string $k_resource = null;

    /**
     * Service key.
     *
     * @var string|null
     */
    public ?string $k_service = null;

    /**
     * Key of the service bundle the service is booked in. `null` if the service is booked on its own.
     *
     * A bundle that asks its own forms (Bundle::formBundleIs()) gives them in place of the forms of the
     * service, and marks them as a repeat for every service of the bundle but the first (`is_repeat` of
     * {@link \WlSdk\Wl\Appointment\Book\Quiz\QuizGetResponse::$a_quiz}).
     *
     * @var string|null
     */
    public ?string $k_service_bundle = null;

    /**
     * User key.
     * Empty if guest.
     *
     * @var string|null
     */
    public ?string $uid = null;

    public function params(): array
    {
        return array_filter(
            [
            'id_purchase_item' => $this->id_purchase_item,
            'is_all' => $this->is_all,
            'json_shop_product_option' => $this->json_shop_product_option,
            'k_business' => $this->k_business,
            'k_id' => $this->k_id,
            'k_resource' => $this->k_resource,
            'k_service' => $this->k_service,
            'k_service_bundle' => $this->k_service_bundle,
            'uid' => $this->uid,
            ],
            static fn ($v) => $v !== null
        );
    }
}
