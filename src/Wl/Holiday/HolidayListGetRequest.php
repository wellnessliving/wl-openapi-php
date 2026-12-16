<?php

namespace WlSdk\Wl\Holiday;

class HolidayListGetRequest
{
    /**
     * The number of the page to read, the first page is 1. A page after the last one is empty.
     *
     * @var int|null
     */
    public ?int $i_page = 1;

    /**
     * The number of the closed days on a page.
     *
     * @var int|null
     */
    public ?int $i_page_size = 25;

    /**
     * The quick filter of the list. One of the {@link \WlSdk\Wl\Holiday\HolidayListFilterEnum} cases.
     *
     * @var int|null
     * @see \WlSdk\Wl\Holiday\HolidayListFilterEnum
     */
    public ?int $id_filter = 1;

    /**
     * The sort of the list. One of the {@link \WlSdk\Wl\Holiday\HolidayListSortEnum} cases.
     *
     * `null` sorts by the first date: the nearest first for the upcoming closed days, the newest first for the
     * past
     * ones and for all of them. {@link \WlSdk\Wl\Holiday\HolidayList} is not taken into account then. The closed
     * days
     * of equal values go in the order of their keys.
     *
     * @var int|null
     * @see \WlSdk\Wl\Holiday\HolidayListSortEnum
     */
    public ?int $id_sort = null;

    /**
     * Whether the list is sorted from the last to the first. Taken into account only when
     * {@link \WlSdk\Wl\Holiday\HolidayList} is sent.
     *
     * @var bool|null
     */
    public ?bool $is_sort_desc = null;

    /**
     * The key of the business whose closed days are listed.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * The text to search in the messages of the closed days and in the names of their locations, the case of the
     * letters ignored. A closed day of all the locations matches the name of any location of the business. `null`
     * or
     * an empty string to list every closed day.
     *
     * @var string|null
     */
    public ?string $text_search = null;

    public function params(): array
    {
        return array_filter(
            [
            'i_page' => $this->i_page,
            'i_page_size' => $this->i_page_size,
            'id_filter' => $this->id_filter,
            'id_sort' => $this->id_sort,
            'is_sort_desc' => $this->is_sort_desc,
            'k_business' => $this->k_business,
            'text_search' => $this->text_search,
            ],
            static fn ($v) => $v !== null
        );
    }
}
