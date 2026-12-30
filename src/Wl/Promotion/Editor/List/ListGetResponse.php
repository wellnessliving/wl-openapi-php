<?php

namespace WlSdk\Wl\Promotion\Editor\List;

/**
 * Response from GET
 */
class ListGetResponse
{
    /**
     * The types of the Purchase Options that the toolbar can create, in the order of the old page: the session
     * pass, the
     * membership, the package and the guest pass.
     *
     * It does not depend on the filters of the request. The dialog of the creation  chooses the type and then the
     * service category, so every type has its categories; a type that has none is a link to its editor.
     *
     * @var ListGetResponseCreate[]|null
     */
    public ?array $a_create = null;

    /**
     * The locations of the business that the list can be filtered by, in alphabetical order.
     *
     * It does not depend on the filters of the request, so a page that shows no Purchase Option still has the
     * options of
     * its filters. The locations that were removed are not in it.
     *
     * @var ListGetResponseFilterLocation[]|null
     */
    public ?array $a_filter_location = null;

    /**
     * The service categories that the list can be filtered by: the categories that are enabled for the business.
     *
     * @var ListGetResponseFilterProgramCategory[]|null
     */
    public ?array $a_filter_program_category = null;

    /**
     * The store categories that the list can be filtered by, in the order of the store. The system category of the
     * Purchase Options that are in no store category is not in it, see {@link
     * \WlSdk\Wl\Promotion\Editor\List\ListEndpoint}.
     *
     * @var ListGetResponseFilterShopCategory[]|null
     */
    public ?array $a_filter_shop_category = null;

    /**
     * The Purchase Options of the requested page, in the requested order.
     * The fields marked "with a column" are in a row only when the column is asked in {@link
     * \WlSdk\Wl\Promotion\Editor\List\ListEndpoint}.
     *
     * @var ListGetResponsePromotion[]|null
     */
    public ?array $a_promotion = null;

    /**
     * The number of the Purchase Options in the whole list, not only on the requested page.
     *
     * @var int|null
     */
    public ?int $i_total = null;

    /**
     * Whether the user may change the status of the Purchase Options (Make active, Make inactive): the privilege
     * of the
     * admin of WellnessLiving, and the setting of the business that may not let its staff do it. The page hides
     * the
     * actions of the status when it is `false`, `post()` refuses them.
     *
     * @var bool|null
     */
    public ?bool $is_status_edit = null;

    /**
     * The link to the page that imports Purchase Options from a CSV file. An empty string if the user may not
     * import:
     * only an admin of WellnessLiving may.
     *
     * @var string|null
     */
    public ?string $url_import = null;

    public function __construct(array $data)
    {
        $this->a_create = isset($data['a_create']) ? array_map(static fn ($item) => new ListGetResponseCreate((array)$item), (array)$data['a_create']) : null;
        $this->a_filter_location = isset($data['a_filter_location']) ? array_map(static fn ($item) => new ListGetResponseFilterLocation((array)$item), (array)$data['a_filter_location']) : null;
        $this->a_filter_program_category = isset($data['a_filter_program_category']) ? array_map(static fn ($item) => new ListGetResponseFilterProgramCategory((array)$item), (array)$data['a_filter_program_category']) : null;
        $this->a_filter_shop_category = isset($data['a_filter_shop_category']) ? array_map(static fn ($item) => new ListGetResponseFilterShopCategory((array)$item), (array)$data['a_filter_shop_category']) : null;
        $this->a_promotion = isset($data['a_promotion']) ? array_map(static fn ($item) => new ListGetResponsePromotion((array)$item), (array)$data['a_promotion']) : null;
        $this->i_total = isset($data['i_total']) ? (int)$data['i_total'] : null;
        $this->is_status_edit = isset($data['is_status_edit']) ? (bool)$data['is_status_edit'] : null;
        $this->url_import = isset($data['url_import']) ? (string)$data['url_import'] : null;
    }
}
