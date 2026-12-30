<?php

namespace WlSdk\Wl\Member\Group\Edit;

class EditPutRequest
{
    /**
     * The business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Member group key.
     *
     * @var string|null
     */
    public ?string $k_member_group = null;

    /**
     * Key of existing template.
     *
     * Can be empty if template needs to be created.
     *
     * @var string|null
     */
    public ?string $k_search_template = null;

    /**
     * Unique string identifying the name of the search group.
     *
     * @var string|null
     */
    public ?string $s_search_group = null;

    /**
     * User key.
     *
     * @var string|null
     */
    public ?string $uid = null;

    /**
     * Entity in array format.
     *
     * @var array[]|null
     */
    public ?array $a_criteria = null;

    /**
     * Logic connection between criteria.
     * See `a_criteria_logic` for details.
     *
     * @var string[][][][]|null
     */
    public ?array $a_logic = null;

    /**
     * Search entity CID list.
     * Constants from {@link \WlSdk\Wl\Search\SearchEntityAbstract} subclasses.
     *
     * @var int[]|null
     */
    public ?array $a_search_entity = null;

    /**
     * Selected staff roles of the search template.
     *
     * @var array[]|null
     */
    public ?array $a_staff_role_selected = null;

    /**
     * Shape of icon. One of {@link \WlSdk\Wl\Member\Group\ShapeSid} constants.
     *
     * `null` in a request if the value is not sent: an edited group keeps the stored shape, and a new group gets
     * `0`.
     *
     * @var int|null
     * @see \WlSdk\Wl\Member\Group\ShapeSid
     */
    public ?int $id_member_group_shape = null;

    /**
     * Type of share option.
     * One of {@link \WlSdk\Wl\Share\ShareSid} constants.
     *
     * @var int|null
     * @see \WlSdk\Wl\Share\ShareSid
     */
    public ?int $id_share = null;

    /**
     * `true` to enable group icon. `false` to disable.
     *
     * `null` in a request if the value is not sent: an edited group keeps the stored icon, and a new group gets no
     * icon.
     *
     * @var bool|null
     */
    public ?bool $is_icon = null;

    /**
     * Entity in array format.
     * Alternative of `a_criteria` to transfer data via HTTP as one variable.
     *
     * @var string|null
     */
    public ?string $json_criteria = '[]';

    /**
     * Hexadecimal color of icon background.
     *
     * `null` in a request if the value is not sent: an edited group keeps the stored color, and a new group gets
     * an
     * empty string.
     *
     * @var string|null
     */
    public ?string $s_color_background = null;

    /**
     * Hexadecimal color of icon foreground.
     *
     * `null` in a request if the value is not sent: an edited group keeps the stored color, and a new group gets
     * an
     * empty string.
     *
     * @var string|null
     */
    public ?string $s_color_foreground = null;

    /**
     * Characters on icon.
     *
     * `null` in a request if the value is not sent: an edited group keeps the stored characters, and a new group
     * gets
     * an empty string.
     *
     * @var string|null
     */
    public ?string $s_icon = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_member_group' => $this->k_member_group,
            'k_search_template' => $this->k_search_template,
            's_search_group' => $this->s_search_group,
            'uid' => $this->uid,
            'a_criteria' => $this->a_criteria,
            'a_logic' => $this->a_logic,
            'a_search_entity' => $this->a_search_entity,
            'a_staff_role_selected' => $this->a_staff_role_selected,
            'id_member_group_shape' => $this->id_member_group_shape,
            'id_share' => $this->id_share,
            'is_icon' => $this->is_icon,
            'json_criteria' => $this->json_criteria,
            's_color_background' => $this->s_color_background,
            's_color_foreground' => $this->s_color_foreground,
            's_icon' => $this->s_icon,
            ],
            static fn ($v) => $v !== null
        );
    }
}
