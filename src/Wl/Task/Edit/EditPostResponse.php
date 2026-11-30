<?php

namespace WlSdk\Wl\Task\Edit;

/**
 * Response from POST
 */
class EditPostResponse
{
    /**
     * Keys of the tasks saved by the request.
     *
     * When a task is added, the task of every staff member of {@link
     * \WlSdk\Wl\Task\Edit\EditGetResponse::$a_uid_staff}, in that order; the
     * first of them is also returned in {@link \WlSdk\Wl\Task\Edit\EditPostResponse::$k_task}. When a task is
     * edited, the edited task alone.
     *
     * @var string[]|null
     */
    public ?array $a_k_task = null;

    /**
     * Whether the task repeats. The other properties of the repeat are read only if it is `true`.
     * On a save, `null` leaves the repeat of the task as it is, and `false` turns it off.
     *
     * After a save it is the repeat of the saved task as `get()` would show it: `true` if the task or
     * its series has a rule, `false` otherwise. For a post that adds the task for several staff members, it is the
     * repeat of the first task, the one of {@link \WlSdk\Wl\Task\Edit\EditPostResponse::$k_task}.
     *
     * @var bool|null
     */
    public ?bool $is_repeat = null;

    /**
     * Task key.
     *
     * `null` means not set.
     *
     * @var string|null
     */
    public ?string $k_task = null;

    /**
     * Key of the next task of the repeat, made because this request completed a task that repeats "when this one
     * is
     * completed".
     *
     * `null` if the request completed no task, the task does not repeat that way, or no next task was made (the
     * series
     * has ended, or the occurrence was skipped). Set by `post()` and `put()`; for a post
     * that adds the task for several staff members, it is the next task of the first of them, the one of
     * {@link \WlSdk\Wl\Task\Edit\EditPostResponse::$k_task}.
     *
     * @var string|null
     */
    public ?string $k_task_next = null;

    public function __construct(array $data)
    {
        $this->a_k_task = isset($data['a_k_task']) ? (array)$data['a_k_task'] : null;
        $this->is_repeat = isset($data['is_repeat']) ? (bool)$data['is_repeat'] : null;
        $this->k_task = isset($data['k_task']) ? (string)$data['k_task'] : null;
        $this->k_task_next = isset($data['k_task_next']) ? (string)$data['k_task_next'] : null;
    }
}
