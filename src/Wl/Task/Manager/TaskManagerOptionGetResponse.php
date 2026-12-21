<?php

namespace WlSdk\Wl\Task\Manager;

/**
 * Response from GET
 */
class TaskManagerOptionGetResponse
{
    /**
     * The shown columns in their order. One of {@link \WlSdk\Wl\Task\Manager\TaskManagerColumnEnum} cases each, as
     * IDs.
     *
     * The answer of `get` always holds the column Task. For `put`: `null` to keep the columns as they are; the
     * column
     * Task is added first when the list does not have it, because it is always shown.
     *
     * @var int[]|null
     */
    public ?array $a_column = null;

    /**
     * The widths that the staff member gave the columns by the resize of the table, in pixels, keyed by the IDs of
     * {@link \WlSdk\Wl\Task\Manager\TaskManagerColumnEnum}; a column that is not in it takes the width of its
     * content.
     *
     * The answer of `get` always holds it, empty when no column was resized. For `put`: `null` to keep the widths
     * as they
     * are; to take every width away use {@link \WlSdk\Wl\Task\Manager\TaskManagerOption}, because a browser does
     * not send
     * an empty list.
     *
     * @var array|null
     */
    public ?array $a_width = null;

    /**
     * How many tasks a page of the table has: 25, 50 or 100.
     *
     * The answer of `get` always holds it. For `put`: `null` to keep the size as it is.
     *
     * @var int|null
     */
    public ?int $i_page_size = null;

    public function __construct(array $data)
    {
        $this->a_column = isset($data['a_column']) ? (array)$data['a_column'] : null;
        $this->a_width = isset($data['a_width']) ? (array)$data['a_width'] : null;
        $this->i_page_size = isset($data['i_page_size']) ? (int)$data['i_page_size'] : null;
    }
}
