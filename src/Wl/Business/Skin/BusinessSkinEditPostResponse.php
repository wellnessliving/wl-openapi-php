<?php

namespace WlSdk\Wl\Business\Skin;

/**
 * Response from POST
 */
class BusinessSkinEditPostResponse
{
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

    public function __construct(array $data)
    {
        $this->id_advanced_search = isset($data['id_advanced_search']) ? (int)$data['id_advanced_search'] : null;
        $this->id_business_panel = isset($data['id_business_panel']) ? (int)$data['id_business_panel'] : null;
        $this->id_header_button_size = isset($data['id_header_button_size']) ? (int)$data['id_header_button_size'] : null;
        $this->id_header_button_type = isset($data['id_header_button_type']) ? (int)$data['id_header_button_type'] : null;
        $this->id_left_theme = isset($data['id_left_theme']) ? (int)$data['id_left_theme'] : null;
        $this->id_navmenu_theme = isset($data['id_navmenu_theme']) ? (int)$data['id_navmenu_theme'] : null;
        $this->is_business_name = isset($data['is_business_name']) ? (bool)$data['is_business_name'] : null;
        $this->is_daily_tracker_upcoming = isset($data['is_daily_tracker_upcoming']) ? (bool)$data['is_daily_tracker_upcoming'] : null;
        $this->s_navmenu_backgroundcolor_one = isset($data['s_navmenu_backgroundcolor_one']) ? (string)$data['s_navmenu_backgroundcolor_one'] : null;
        $this->s_navmenu_backgroundcolor_two = isset($data['s_navmenu_backgroundcolor_two']) ? (string)$data['s_navmenu_backgroundcolor_two'] : null;
        $this->s_navmenu_icontext_color = isset($data['s_navmenu_icontext_color']) ? (string)$data['s_navmenu_icontext_color'] : null;
        $this->s_page_map_color = isset($data['s_page_map_color']) ? (string)$data['s_page_map_color'] : null;
        $this->s_page_map_colorbackground = isset($data['s_page_map_colorbackground']) ? (string)$data['s_page_map_colorbackground'] : null;
        $this->s_page_map_hover = isset($data['s_page_map_hover']) ? (string)$data['s_page_map_hover'] : null;
        $this->text_business_name = isset($data['text_business_name']) ? (string)$data['text_business_name'] : null;
    }
}
