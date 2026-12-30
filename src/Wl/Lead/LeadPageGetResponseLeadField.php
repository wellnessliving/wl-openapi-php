<?php

namespace WlSdk\Wl\Lead;

class LeadPageGetResponseLeadField
{
    /**
     * Title of the field. Set in the answer of the GET; the POST ignores it.
     *
     * @var string|null
     */
    public ?string $html_title = null;

    /**
     * Field position on the lead page.
     *
     * @var int|null
     */
    public ?int $i_sort = null;

    /**
     * `true` if the field is active and should be displayed on the lead form, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the field is required, `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_require = null;

    /**
     * Field key.
     *
     * @var string|null
     */
    public ?string $k_field = null;

    public function __construct(array $data)
    {
        $this->html_title = isset($data['html_title']) ? (string)$data['html_title'] : null;
        $this->i_sort = isset($data['i_sort']) ? (int)$data['i_sort'] : null;
        $this->is_active = isset($data['is_active']) ? (bool)$data['is_active'] : null;
        $this->is_require = isset($data['is_require']) ? (bool)$data['is_require'] : null;
        $this->k_field = isset($data['k_field']) ? (string)$data['k_field'] : null;
    }
}
