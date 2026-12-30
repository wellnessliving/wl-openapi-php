<?php

namespace WlSdk\Wl\Catalog\CatalogList;

class ListPostResponseProductDuplicateData
{
    /**
     * Local date of the end of the event in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_end = null;

    /**
     * Local date of the start of the event in MySQL format.
     *
     * @var string|null
     */
    public ?string $dt_start = null;

    public function __construct(array $data)
    {
        $this->dt_end = isset($data['dt_end']) ? (string)$data['dt_end'] : null;
        $this->dt_start = isset($data['dt_start']) ? (string)$data['dt_start'] : null;
    }
}
