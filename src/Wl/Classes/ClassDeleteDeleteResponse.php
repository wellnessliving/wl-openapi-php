<?php

namespace WlSdk\Wl\Classes;

/**
 * Response from DELETE
 */
class ClassDeleteDeleteResponse
{
    /**
     * The keys of the schedules of the class or the event that this call removed, an empty list if it had none. A
     * schedule that was removed before the call is not in the list.
     *
     * @var string[]|null
     */
    public ?array $a_class_period = null;

    /**
     * The claimed prizes of the clients whose points are returned, because the reward prize that they claimed is
     * removed. An empty list if there are none. Each element has the following structure:
     *
     * @var ClassDeleteDeleteResponsePointRefund[]|null
     */
    public ?array $a_point_refund = null;

    /**
     * The reward prizes that give the class or the event for free and are removed with it, an empty list if there
     * are none. Each element has the following structure:
     *
     * @var ClassDeleteDeleteResponseRewardPrize[]|null
     */
    public ?array $a_reward_prize = null;

    /**
     * The number of the deleted staff notes: the default note of the class, the notes of its schedules and the
     * notes
     * of its sessions.
     *
     * @var int|null
     */
    public ?int $i_staff_note = null;

    /**
     * `true` if the deleted item is an event, `false` if it is a class.
     *
     * @var bool|null
     */
    public ?bool $is_event = null;

    public function __construct(array $data)
    {
        $this->a_class_period = isset($data['a_class_period']) ? (array)$data['a_class_period'] : null;
        $this->a_point_refund = isset($data['a_point_refund']) ? array_map(static fn ($item) => new ClassDeleteDeleteResponsePointRefund((array)$item), (array)$data['a_point_refund']) : null;
        $this->a_reward_prize = isset($data['a_reward_prize']) ? array_map(static fn ($item) => new ClassDeleteDeleteResponseRewardPrize((array)$item), (array)$data['a_reward_prize']) : null;
        $this->i_staff_note = isset($data['i_staff_note']) ? (int)$data['i_staff_note'] : null;
        $this->is_event = isset($data['is_event']) ? (bool)$data['is_event'] : null;
    }
}
