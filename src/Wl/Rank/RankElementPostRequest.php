<?php

namespace WlSdk\Wl\Rank;

class RankElementPostRequest
{
    /**
     * Business key.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The belt key.
     *
     * The belt to edit, or `''` to create a belt; the key of the saved belt is returned.
     *
     * @var string|null
     */
    public ?string $k_rank = null;

    /**
     * The key of the category of the belt.
     *
     * Required to create a belt. The category of a belt does not change: an edit may send the category of the belt
     * or
     * `''`.
     *
     * @var string|null
     */
    public ?string $k_rank_category = null;

    /**
     * The visit conditions of the belt: the belt requires the visits of these conditions when `is_class_attend` is
     * `true`. Each element is an array with the following information:
     *
     *
     *
     * The stored conditions that the list does not hold are deleted. `null` if the request does not send this
     * field:
     * an edit keeps the stored conditions, and a create saves no conditions.
     *
     * @var array[]|null
     */
    public ?array $a_condition = null;

    /**
     * The number of the periods that a client must hold the previous belt to get this belt. Used when
     * `is_duration` is
     * `true`. A whole positive number, not more than 2147483647, whatever `is_duration` is.
     *
     * `null` if the request does not send this field: an edit keeps the stored number, and a create saves `1`.
     *
     * @var int|null
     */
    public ?int $i_duration = null;

    /**
     * The period of `i_duration`.
     *
     * `null` if the request does not send this field: an edit keeps the stored period, and a create saves days.
     *
     * @var int|null
     * @see \WlSdk\ADurationSid
     */
    public ?int $id_duration = null;

    /**
     * `true` if the belt is active, `false` otherwise.
     *
     * `null` if the request does not send this field: an edit keeps the stored value, and a create makes an active
     * belt.
     *
     * @var bool|null
     */
    public ?bool $is_active = null;

    /**
     * `true` if the belt requires the visits of `a_condition`, `false` otherwise.
     *
     * `null` if the request does not send this field: an edit keeps the stored value, and a create saves `false`.
     *
     * @var bool|null
     */
    public ?bool $is_class_attend = null;

    /**
     * `true` if the belt requires the time of `i_duration` and `id_duration`, `false` otherwise.
     *
     * `null` if the request does not send this field: an edit keeps the stored value, and a create saves `false`.
     *
     * @var bool|null
     */
    public ?bool $is_duration = null;

    /**
     * Command for the image of the belt.
     *
     * `delete` removes the image. `upload` with the parameters of the crop saves the image that was uploaded
     * before by
     * {@link \WlSdk\Core\Drive\ImageUpload\ImageUploadTemporary}, with `s_class`=`RsRankLogo` and `k_id` equal to
     * the key of the belt, or `new`
     * for a new belt, in the same session. The parameters are the left offset, the top offset, the width, the
     * height
     * and the angle of the rotation, separated by spaces, for example `upload 0 0 300 300 0`.
     *
     * `''` keeps the image that the belt has. At most 255 bytes.
     *
     * @var string|null
     */
    public ?string $s_command = null;

    /**
     * The description of the belt, at most 10240 characters. `''` removes the description.
     *
     * `null` if the request does not send this field: an edit keeps the stored description, and a create saves no
     * description.
     *
     * @var string|null
     */
    public ?string $text_description = null;

    /**
     * The name of the belt, at most 255 bytes.
     *
     * Required to create a belt. `null` if the request does not send this field: an edit keeps the stored name.
     *
     * @var string|null
     */
    public ?string $text_rank = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'k_rank' => $this->k_rank,
            'k_rank_category' => $this->k_rank_category,
            'a_condition' => $this->a_condition,
            'i_duration' => $this->i_duration,
            'id_duration' => $this->id_duration,
            'is_active' => $this->is_active,
            'is_class_attend' => $this->is_class_attend,
            'is_duration' => $this->is_duration,
            's_command' => $this->s_command,
            'text_description' => $this->text_description,
            'text_rank' => $this->text_rank,
            ],
            static fn ($v) => $v !== null
        );
    }
}
