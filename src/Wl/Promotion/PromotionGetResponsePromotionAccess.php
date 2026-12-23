<?php

namespace WlSdk\Wl\Promotion;

class PromotionGetResponsePromotionAccess
{
    /**
     * A list of available classes.
     * For a package (`id_program` is {@link \WlSdk\RsProgramSid}), the POST method saves only events that
     * are not removed. A removed event is refused with the error `class-remove`, a class that is not an event
     * with the error `class-event-wrong`, and a class that does not exist with the error `class-nx`.
     * An edit replaces the whole list of the events of the package: an empty list removes all of them.
     * An old package may still store a class that is not an event. Such a class is never sold with the package,
     * and any edit of the package removes it.
     *
     * @var PromotionGetResponsePromotionAccessClass|null
     */
    public ?PromotionGetResponsePromotionAccessClass $a_class = null;

    /**
     * A list of available events.
     *
     * @var PromotionGetResponsePromotionAccessEvent|null
     */
    public ?PromotionGetResponsePromotionAccessEvent $a_event = null;

    /**
     * A list of available assets.
     *
     * @var PromotionGetResponsePromotionAccessResource|null
     */
    public ?PromotionGetResponsePromotionAccessResource $a_resource = null;

    /**
     * A list of available appointment types.
     *
     * @var PromotionGetResponsePromotionAccessService|null
     */
    public ?PromotionGetResponsePromotionAccessService $a_service = null;

    /**
     * Class access flag, one of {@link \WlSdk\AFlagSid} constants.
     * {@link \WlSdk\AFlagSid} if any class in the business can be visited with this Purchase Option,
     * including classes created later.
     * {@link \WlSdk\AFlagSid} if only selected classes can be visited with this Purchase Option.
     * Selected classes can be found in the list of available classes and events.
     *
     * @var int|null
     * @see \WlSdk\AFlagSid
     */
    public ?int $id_class_access = null;

    /**
     * This will be `true` if any class in the business can be visited with this Purchase Option.
     * Otherwise, this will be `false` if only selected classes can be visited with this Purchase Option.
     * Selected classes can be found in the list of available classes and events.
     * Equivalent to `id_class_access` being {@link \WlSdk\AFlagSid}.
     *
     * @var bool|null
     */
    public ?bool $is_class_all = null;

    /**
     * This will be `true` if any event in the business can be visited with this Purchase Option.
     * Otherwise, this will be `false` if only selected events can be visited with this Purchase Option.
     * Selected events can be found in the list of available classes and events.
     *
     * @var bool|null
     */
    public ?bool $is_event_all = null;

    public function __construct(array $data)
    {
        $this->a_class = isset($data['a_class']) ? new PromotionGetResponsePromotionAccessClass((array)$data['a_class']) : null;
        $this->a_event = isset($data['a_event']) ? new PromotionGetResponsePromotionAccessEvent((array)$data['a_event']) : null;
        $this->a_resource = isset($data['a_resource']) ? new PromotionGetResponsePromotionAccessResource((array)$data['a_resource']) : null;
        $this->a_service = isset($data['a_service']) ? new PromotionGetResponsePromotionAccessService((array)$data['a_service']) : null;
        $this->id_class_access = isset($data['id_class_access']) ? (int)$data['id_class_access'] : null;
        $this->is_class_all = isset($data['is_class_all']) ? (bool)$data['is_class_all'] : null;
        $this->is_event_all = isset($data['is_event_all']) ? (bool)$data['is_event_all'] : null;
    }
}
