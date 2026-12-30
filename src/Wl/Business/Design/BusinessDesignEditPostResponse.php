<?php

namespace WlSdk\Wl\Business\Design;

/**
 * Response from POST
 */
class BusinessDesignEditPostResponse
{
    /**
     * Website domains of the business, for example `example.com`.
     *
     * Each domain becomes an allowed origin over `http` and over `https` of the React applications, for example
     * `https://example.com`. A domain that is removed from the list stays an allowed origin. A leading `*.` is
     * kept
     * (`*.example.com` covers all the subdomains), and a domain that comes twice is saved once. An empty list
     * removes
     * all the domains.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string[]|null
     */
    public ?array $a_website_domains = null;

    /**
     * Whether the clients see only the sessions of today and of the days to come.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $hide_past_days = null;

    /**
     * How the background image is repeated. One of {@link \WlSdk\AImageRepeatSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\AImageRepeatSid
     */
    public ?int $id_background_repeat = null;

    /**
     * Layout of the header. One of {@link \WlSdk\RsPageFrontendHeaderLayoutSid} constants.
     *
     * The logo may be in the center only in the layouts {@link \WlSdk\RsPageFrontendHeaderLayoutSid} and
     * {@link \WlSdk\RsPageFrontendHeaderLayoutSid}, see {@link
     * \WlSdk\Wl\Business\Design\BusinessDesignEditPostResponse::$id_logo_position}.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsPageFrontendHeaderLayoutSid
     */
    public ?int $id_layout = null;

    /**
     * Position of the logo in the header. One of {@link \WlSdk\RsBusinessDesignLogoPositionSid} constants.
     *
     * {@link \WlSdk\RsBusinessDesignLogoPositionSid} is refused with the layouts
     * {@link \WlSdk\RsPageFrontendHeaderLayoutSid} and {@link \WlSdk\RsPageFrontendHeaderLayoutSid} of
     * {@link \WlSdk\Wl\Business\Design\BusinessDesignEditPostResponse::$id_layout}.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessDesignLogoPositionSid
     */
    public ?int $id_logo_position = null;

    /**
     * Style of the logo in the header. One of {@link \WlSdk\RsBusinessDesignLogoStyleSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\RsBusinessDesignLogoStyleSid
     */
    public ?int $id_logo_style = null;

    /**
     * How the duration of a service is shown on the schedule. One of {@link
     * \WlSdk\Wl\Schedule\ScheduleList\ShowDurationSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\ScheduleList\ShowDurationSid
     */
    public ?int $id_show_duration = null;

    /**
     * How the name of a staff member is shown on the schedule. One of {@link
     * \WlSdk\Wl\Schedule\Design\StaffNameSid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\Design\StaffNameSid
     */
    public ?int $id_show_staff_name = null;

    /**
     * The first day of the week of the schedule. One of {@link \WlSdk\Wl\Schedule\Design\WeekDaySid} constants.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var int|null
     * @see \WlSdk\Wl\Schedule\Design\WeekDaySid
     */
    public ?int $id_start_day = null;

    /**
     * Whether the capacity of an appointment and the number of the clients booked for it are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_appointment_capacity = null;

    /**
     * Whether the clients may check in by themselves in the Client Web App and in the Achieve Web App.
     *
     * A setting of the business that this API does not change.
     *
     * @var bool|null
     */
    public ?bool $is_attend_self = null;

    /**
     * Whether the clients may check in through the Attendance Web App.
     *
     * A setting of the business that this API does not change.
     *
     * @var bool|null
     */
    public ?bool $is_attend_self_reception = null;

    /**
     * Whether the background image is shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_background_image = null;

    /**
     * Whether the capacity of a class and the number of the clients booked for it are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_capacity = null;

    /**
     * Whether the quick filter of the classes is shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_quick = null;

    /**
     * Whether only the available spots of a class are shown.
     *
     * `true` to show only the available spots, for example "3 spots left"; `false` to show the available spots and
     * the
     * capacity, for example "3 spots left of 10".
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_class_spot_only = null;

    /**
     * Whether the business has an access token of the Meta Conversions API.
     *
     * The token itself is never returned, see {@link \WlSdk\Wl\Business\Design\BusinessDesignEdit}.
     *
     * @var bool|null
     */
    public ?bool $is_fb_capi_access_token = null;

    /**
     * Whether all the locations are selected on the schedule by default.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_location_all = null;

    /**
     * Whether the clients may check in through the Self Check-In Kiosk.
     *
     * A setting of the business that this API does not change.
     *
     * @var bool|null
     */
    public ?bool $is_self_reception = null;

    /**
     * Whether the clients may share a service on Facebook.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_share_facebook = null;

    /**
     * Whether the clients may share a service on Twitter.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_share_twitter = null;

    /**
     * Whether the lifetime totals of the visits of a client are shown.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_show_lifetime_visit_totals = null;

    /**
     * Whether the name of the business is shown in the header.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $is_show_name = null;

    /**
     * Background color of the page. Six hexadecimal digits without `#`, for example `302b63`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_background = null;

    /**
     * Color of the header. Six hexadecimal digits without `#`, for example `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_header = null;

    /**
     * Color of the border of the menu. Six hexadecimal digits without `#`, for example `02272f`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_border = null;

    /**
     * Color of an item of the menu. Six hexadecimal digits without `#`, for example `a2dbfa`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_element = null;

    /**
     * Color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for example
     * `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_hover = null;

    /**
     * Background color of an item of the menu under the mouse pointer. Six hexadecimal digits without `#`, for
     * example
     * `a2dbfa`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_hover_background = null;

    /**
     * Color of an item of the menu that is pressed. Six hexadecimal digits without `#`, for example `053742`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_menu_press = null;

    /**
     * Color of the name of the business in the header. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_name = null;

    /**
     * Color of the submenu. Six hexadecimal digits without `#`, for example `39a2db`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu = null;

    /**
     * Color of an item of the submenu. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_element = null;

    /**
     * Color of an item of the submenu under the mouse pointer. Six hexadecimal digits without `#`, for example
     * `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_hover = null;

    /**
     * Color of an item of the submenu that is pressed. Six hexadecimal digits without `#`, for example `ffffff`.
     *
     * An empty string or `transparent` makes the color transparent; the result gives `transparent` then.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_color_submenu_press = null;

    /**
     * Test event code of the Meta Conversions API, 255 characters at most. It is used to check the events in the
     * Events Manager of Meta. An empty string if it is not used.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_fb_capi_test_event_code = null;

    /**
     * ID of Meta Pixel: 15 to 20 digits, for example `123456789012345`. An empty string turns the tracking off.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_fb_pixel_id = null;

    /**
     * ID of Google Analytics: a measurement ID, for example `G-AB12CD34EF`, or an old tracking ID, for example
     * `UA-1234567-1`. An empty string turns the tracking off.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_ga_tracking_id = null;

    /**
     * ID of the container of Google Tag Manager, for example `GTM-AB12CD3`. An empty string turns the tracking
     * off.
     *
     * The container must be published: Google Tag Manager is asked for it at every save while the ID is not empty.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var string|null
     */
    public ?string $s_gtm_container_id = null;

    /**
     * Whether the days without services are shown on the schedule.
     *
     * `null` in a request keeps the value that the business has. The result always has a value.
     *
     * @var bool|null
     */
    public ?bool $show_days_no_services = null;

    /**
     * URL of the background image. `null` if the business has no background image.
     *
     * @var string|null
     */
    public ?string $url_background = null;

    /**
     * URL of the logo shown in the header. The main logo of the business if the header has no logo of its own.
     * `null`
     * if the business has no logo at all.
     *
     * @var string|null
     */
    public ?string $url_logo = null;

    public function __construct(array $data)
    {
        $this->a_website_domains = isset($data['a_website_domains']) ? (array)$data['a_website_domains'] : null;
        $this->hide_past_days = isset($data['hide_past_days']) ? (bool)$data['hide_past_days'] : null;
        $this->id_background_repeat = isset($data['id_background_repeat']) ? (int)$data['id_background_repeat'] : null;
        $this->id_layout = isset($data['id_layout']) ? (int)$data['id_layout'] : null;
        $this->id_logo_position = isset($data['id_logo_position']) ? (int)$data['id_logo_position'] : null;
        $this->id_logo_style = isset($data['id_logo_style']) ? (int)$data['id_logo_style'] : null;
        $this->id_show_duration = isset($data['id_show_duration']) ? (int)$data['id_show_duration'] : null;
        $this->id_show_staff_name = isset($data['id_show_staff_name']) ? (int)$data['id_show_staff_name'] : null;
        $this->id_start_day = isset($data['id_start_day']) ? (int)$data['id_start_day'] : null;
        $this->is_appointment_capacity = isset($data['is_appointment_capacity']) ? (bool)$data['is_appointment_capacity'] : null;
        $this->is_attend_self = isset($data['is_attend_self']) ? (bool)$data['is_attend_self'] : null;
        $this->is_attend_self_reception = isset($data['is_attend_self_reception']) ? (bool)$data['is_attend_self_reception'] : null;
        $this->is_background_image = isset($data['is_background_image']) ? (bool)$data['is_background_image'] : null;
        $this->is_class_capacity = isset($data['is_class_capacity']) ? (bool)$data['is_class_capacity'] : null;
        $this->is_class_quick = isset($data['is_class_quick']) ? (bool)$data['is_class_quick'] : null;
        $this->is_class_spot_only = isset($data['is_class_spot_only']) ? (bool)$data['is_class_spot_only'] : null;
        $this->is_fb_capi_access_token = isset($data['is_fb_capi_access_token']) ? (bool)$data['is_fb_capi_access_token'] : null;
        $this->is_location_all = isset($data['is_location_all']) ? (bool)$data['is_location_all'] : null;
        $this->is_self_reception = isset($data['is_self_reception']) ? (bool)$data['is_self_reception'] : null;
        $this->is_share_facebook = isset($data['is_share_facebook']) ? (bool)$data['is_share_facebook'] : null;
        $this->is_share_twitter = isset($data['is_share_twitter']) ? (bool)$data['is_share_twitter'] : null;
        $this->is_show_lifetime_visit_totals = isset($data['is_show_lifetime_visit_totals']) ? (bool)$data['is_show_lifetime_visit_totals'] : null;
        $this->is_show_name = isset($data['is_show_name']) ? (bool)$data['is_show_name'] : null;
        $this->s_color_background = isset($data['s_color_background']) ? (string)$data['s_color_background'] : null;
        $this->s_color_header = isset($data['s_color_header']) ? (string)$data['s_color_header'] : null;
        $this->s_color_menu_border = isset($data['s_color_menu_border']) ? (string)$data['s_color_menu_border'] : null;
        $this->s_color_menu_element = isset($data['s_color_menu_element']) ? (string)$data['s_color_menu_element'] : null;
        $this->s_color_menu_hover = isset($data['s_color_menu_hover']) ? (string)$data['s_color_menu_hover'] : null;
        $this->s_color_menu_hover_background = isset($data['s_color_menu_hover_background']) ? (string)$data['s_color_menu_hover_background'] : null;
        $this->s_color_menu_press = isset($data['s_color_menu_press']) ? (string)$data['s_color_menu_press'] : null;
        $this->s_color_name = isset($data['s_color_name']) ? (string)$data['s_color_name'] : null;
        $this->s_color_submenu = isset($data['s_color_submenu']) ? (string)$data['s_color_submenu'] : null;
        $this->s_color_submenu_element = isset($data['s_color_submenu_element']) ? (string)$data['s_color_submenu_element'] : null;
        $this->s_color_submenu_hover = isset($data['s_color_submenu_hover']) ? (string)$data['s_color_submenu_hover'] : null;
        $this->s_color_submenu_press = isset($data['s_color_submenu_press']) ? (string)$data['s_color_submenu_press'] : null;
        $this->s_fb_capi_test_event_code = isset($data['s_fb_capi_test_event_code']) ? (string)$data['s_fb_capi_test_event_code'] : null;
        $this->s_fb_pixel_id = isset($data['s_fb_pixel_id']) ? (string)$data['s_fb_pixel_id'] : null;
        $this->s_ga_tracking_id = isset($data['s_ga_tracking_id']) ? (string)$data['s_ga_tracking_id'] : null;
        $this->s_gtm_container_id = isset($data['s_gtm_container_id']) ? (string)$data['s_gtm_container_id'] : null;
        $this->show_days_no_services = isset($data['show_days_no_services']) ? (bool)$data['show_days_no_services'] : null;
        $this->url_background = isset($data['url_background']) ? (string)$data['url_background'] : null;
        $this->url_logo = isset($data['url_logo']) ? (string)$data['url_logo'] : null;
    }
}
