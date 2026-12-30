<?php

namespace WlSdk\Wl\Resource\Edit;

/**
 * Response from DELETE
 */
class ResourceEditDeleteResponse
{
    /**
     * Count of the records of the removed asset that were removed with it.
     *
     * Each count is the count of the records found in the transaction of the removal. The counts of
     * `i_discount_code`,
     * `i_promotion`, `i_shop_product` and `i_work_period` are exactly the records that were removed; the other
     * counts
     * are the records found at the time of the removal, so a record added at the same moment may not be counted:
     *
     * @var ResourceEditDeleteResponseDelete|null
     */
    public ?ResourceEditDeleteResponseDelete $a_delete = null;

    public function __construct(array $data)
    {
        $this->a_delete = isset($data['a_delete']) ? new ResourceEditDeleteResponseDelete((array)$data['a_delete']) : null;
    }
}
