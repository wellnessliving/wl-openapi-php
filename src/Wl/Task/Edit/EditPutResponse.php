<?php

namespace WlSdk\Wl\Task\Edit;

/**
 * Response from PUT
 */
class EditPutResponse
{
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
        $this->k_task_next = isset($data['k_task_next']) ? (string)$data['k_task_next'] : null;
    }
}
