<?php

namespace WlSdk\Wl\Quiz;

class QuizElement72PutRequest
{
    /**
     * Business key within which quiz is managed.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Quiz key.
     *
     * @var string|null
     */
    public ?string $k_quiz = null;

    /**
     * Quiz login key.
     *
     * @var string|null
     */
    public ?string $k_quiz_login = null;

    /**
     * Quiz active status.
     *
     * `true` if quiz is active.
     * `false` if quiz is not active.
     * `null` if it is not sent in a POST or a PUT request. A POST request then keeps the stored status on an edit
     * of a
     * quiz (`k_quiz` is given) and makes a new quiz active; a PUT request makes the quiz active.
     * A GET request always returns `true` or `false`.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_quiz' => $this->k_quiz,
            'k_quiz_login' => $this->k_quiz_login,
            'is_active' => $this->is_active,
            ],
            static fn ($v) => $v !== null
        );
    }
}
