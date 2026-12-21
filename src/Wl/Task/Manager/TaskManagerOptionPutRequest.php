<?php

namespace WlSdk\Wl\Task\Manager;

class TaskManagerOptionPutRequest
{
    /**
     * Key of the business whose Task Manager the settings belong to.
     *
     * @var string|null
     */
    public ?string $k_business = null;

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

    /**
     * Whether `put` sets the columns and their order back to the default. `a_column` is not given then.
     *
     * @var bool|null
     */
    public ?bool $is_reset = null;

    /**
     * Whether `put` takes every width of the columns away, so each column takes the width of its content.
     * {@link \WlSdk\Wl\Task\Manager\TaskManagerOptionGetResponse::$a_width} is not given then. `false` or `null`
     * to leave the widths as
     * {@link \WlSdk\Wl\Task\Manager\TaskManagerOptionGetResponse::$a_width} sets them, or as they are.
     *
     * @var bool|null
     */
    public ?bool $is_width_clear = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'a_column' => $this->a_column,
            'a_width' => $this->a_width,
            'i_page_size' => $this->i_page_size,
            'is_reset' => $this->is_reset,
            'is_width_clear' => $this->is_width_clear,
            ],
            static fn ($v) => $v !== null
        );
    }
}
