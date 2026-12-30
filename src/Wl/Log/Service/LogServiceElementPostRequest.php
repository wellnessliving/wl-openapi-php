<?php

namespace WlSdk\Wl\Log\Service;

class LogServiceElementPostRequest
{
    /**
     * The fields that the entry uses.
     *
     * A field is described once for the log class: a name that is new is added after the existing ones, and for a
     * name
     * that exists the title and the translations are overwritten. The type of a field never changes. A field is
     * one
     * structure:
     *
     * @var array[]|null
     */
    public ?array $a_field = null;

    /**
     * Translations of the title of the entry.
     *
     * The key is the sid of a language, the two letters of its code in lower case, for example `ru`; the value is
     * the
     * title in that language. A reader sees the title in the language of their account where it is given, and in
     * English otherwise.
     *
     * @var array|null
     */
    public ?array $a_title_translation = null;

    /**
     * The new values of the fields after the change: the key is the name of a field, the value fits the type of
     * the
     * field. A field that has no value is left out. Empty for a deleted entity.
     *
     * @var array|null
     */
    public ?array $a_value_new = null;

    /**
     * The old values of the fields before the change: the key is the name of a field, the value fits the type of
     * the
     * field. A field that had no value is left out. Empty for a created entity.
     *
     * @var array|null
     */
    public ?array $a_value_old = null;

    /**
     * CID of the log class of the entity. It is the CID of a subclass of {@link
     * \WlSdk\Wl\Log\Service\LogServiceAbstract}.
     *
     * @var int|null
     * @see \WlSdk\Wl\Log\Service\LogServiceAbstract
     */
    public ?int $cid_log = null;

    /**
     * The source of the change. One of {@link \WlSdk\Wl\Mode\ModeSid} constants: the Source column of Edit Log
     * shows it.
     *
     * `0` (the default): {@link \WlSdk\Wl\Mode\ModeSid} for a change of a user, {@link \WlSdk\Wl\Mode\ModeSid} for
     * a change without an
     * actor.
     *
     * @var int|null
     * @see \WlSdk\Wl\Mode\ModeSid
     */
    public ?int $id_mode = null;

    /**
     * The IP address, IPv4 or IPv6, of the person who made the change: the IP column of Edit Log shows it.
     *
     * Empty (the default): the address of the server that sends the request.
     *
     * @var string|null
     */
    public ?string $ip_actor = null;

    /**
     * Key of the business whose entity has changed.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Title of the entry in English.
     *
     * @var string|null
     */
    public ?string $text_title = null;

    /**
     * Key of the user who made the change: a staff member, a client or anybody else. Empty for a change that the
     * system made.
     *
     * @var string|null
     */
    public ?string $uid_actor = null;

    public function params(): array
    {
        return array_filter(
            [
            'a_field' => $this->a_field,
            'a_title_translation' => $this->a_title_translation,
            'a_value_new' => $this->a_value_new,
            'a_value_old' => $this->a_value_old,
            'cid_log' => $this->cid_log,
            'id_mode' => $this->id_mode,
            'ip_actor' => $this->ip_actor,
            'k_business' => $this->k_business,
            'text_title' => $this->text_title,
            'uid_actor' => $this->uid_actor,
            ],
            static fn ($v) => $v !== null
        );
    }
}
