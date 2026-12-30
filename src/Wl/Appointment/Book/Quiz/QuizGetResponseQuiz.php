<?php

namespace WlSdk\Wl\Appointment\Book\Quiz;

class QuizGetResponseQuiz
{
    /**
     * `true` if the service is booked in a bundle that asks its own forms, and is not the first service of the
     * bundle: the person fills in the form of the bundle once, with the first service, the form is not asked
     * again, its response is linked to this visit too, and `is_require` is `false`. `false` otherwise.
     *
     * @var bool|null
     */
    public ?bool $is_repeat = null;

    /**
     * Whether the quiz is required.
     *
     * @var bool|null
     */
    public ?bool $is_require = null;

    /**
     * Quiz key.
     *
     * @var string|null
     */
    public ?string $k_quiz = null;

    /**
     * Quiz title.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    public function __construct(array $data)
    {
        $this->is_repeat = isset($data['is_repeat']) ? (bool)$data['is_repeat'] : null;
        $this->is_require = isset($data['is_require']) ? (bool)$data['is_require'] : null;
        $this->k_quiz = isset($data['k_quiz']) ? (string)$data['k_quiz'] : null;
        $this->text_title = isset($data['text_title']) ? (string)$data['text_title'] : null;
    }
}
