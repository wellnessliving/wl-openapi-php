<?php

namespace WlSdk\Wl\Business\Skin;

class BusinessSkinEditPostRequest
{
    /**
     * Key of the business.
     *
     * @var string|null
     */
    public ?string $k_business = null;

    /**
     * Style of the advanced search. One of {@link \WlSdk\RsBusinessPanelSid} constants.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessPanelSid
     */
    public ?int $id_advanced_search = null;

    /**
     * Style of the left panel on the schedule. One of {@link \WlSdk\RsBusinessPanelSid} constants.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessPanelSid
     */
    public ?int $id_business_panel = null;

    /**
     * Size of the icons of the buttons of the top navigation bar. One of {@link
     * \WlSdk\Wl\Page\Backend\Header\ButtonSizeSid} constants.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Page\Backend\Header\ButtonSizeSid
     */
    public ?int $id_header_button_size = null;

    /**
     * Placement of the labels of the buttons of the top navigation bar. One of {@link
     * \WlSdk\Wl\Page\Backend\Header\ButtonTypeSid} constants.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Page\Backend\Header\ButtonTypeSid
     */
    public ?int $id_header_button_type = null;

    /**
     * Theme of the left panel. One of {@link \WlSdk\Wl\Page\Backend\LeftPanelThemeSid} constants.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Page\Backend\LeftPanelThemeSid
     */
    public ?int $id_left_theme = null;

    /**
     * Theme of the top navigation bar and of the application drawer. One of {@link
     * \WlSdk\Wl\Page\Backend\NavMenuThemeSid} constants.
     *
     * The colors {@link \WlSdk\Wl\Business\Skin\BusinessSkinEditGetResponse::$s_navmenu_backgroundcolor_one} and
     * {@link \WlSdk\Wl\Business\Skin\BusinessSkinEditGetResponse::$s_navmenu_backgroundcolor_two} are used with
     * the custom theme.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Page\Backend\NavMenuThemeSid
     */
    public ?int $id_navmenu_theme = null;

    /**
     * Whether the name of the business is shown in the header of the staff back office.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_business_name = null;

    /**
     * Whether the daily tracker of the dashboard shows the upcoming services only.
     *
     * `true` to show the upcoming services only, `false` to show all the services of the day.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_daily_tracker_upcoming = null;

    /**
     * The first background color of the top navigation bar, used with the custom theme of
     * {@link \WlSdk\Wl\Business\Skin\BusinessSkinEditGetResponse::$id_navmenu_theme}. A `#` and six hexadecimal
     * digits, for example `#282828`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_navmenu_backgroundcolor_one = null;

    /**
     * The second background color of the top navigation bar, used with the custom theme of
     * {@link \WlSdk\Wl\Business\Skin\BusinessSkinEditGetResponse::$id_navmenu_theme}. A `#` and six hexadecimal
     * digits, for example `#282828`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_navmenu_backgroundcolor_two = null;

    /**
     * Color of the icons and of the text of the top navigation bar. A `#` and six hexadecimal digits, for example
     * `#ffffff`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_navmenu_icontext_color = null;

    /**
     * Color of the icons and of the text of the left panel. A `#` and six hexadecimal digits, for example
     * `#ffffff`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_page_map_color = null;

    /**
     * Background color of an item of the left panel under the mouse pointer. A `#` and six hexadecimal digits, for
     * example `#282828`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_page_map_colorbackground = null;

    /**
     * Color of the icon and of the text of an item of the left panel under the mouse pointer. A `#` and six
     * hexadecimal digits, for example `#ffffff`.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $s_page_map_hover = null;

    /**
     * Name of the business shown in the header of the staff back office, 256 characters at most. An empty string
     * means that the title of the business is shown.
     *
     * The header uses this name only for a business with one location.
     *
     * `null` in a request of `post()` keeps the value that the business has. The result
     * always has a value.
     *
     * @var string|null
     */
    public ?string $text_business_name = null;

    public function params(): array
    {
        return array_filter(
            [
            'k_business' => $this->k_business,
            'id_advanced_search' => $this->id_advanced_search,
            'id_business_panel' => $this->id_business_panel,
            'id_header_button_size' => $this->id_header_button_size,
            'id_header_button_type' => $this->id_header_button_type,
            'id_left_theme' => $this->id_left_theme,
            'id_navmenu_theme' => $this->id_navmenu_theme,
            'is_business_name' => $this->is_business_name,
            'is_daily_tracker_upcoming' => $this->is_daily_tracker_upcoming,
            's_navmenu_backgroundcolor_one' => $this->s_navmenu_backgroundcolor_one,
            's_navmenu_backgroundcolor_two' => $this->s_navmenu_backgroundcolor_two,
            's_navmenu_icontext_color' => $this->s_navmenu_icontext_color,
            's_page_map_color' => $this->s_page_map_color,
            's_page_map_colorbackground' => $this->s_page_map_colorbackground,
            's_page_map_hover' => $this->s_page_map_hover,
            'text_business_name' => $this->text_business_name,
            ],
            static fn ($v) => $v !== null
        );
    }
}
