    <?php

    use ColorlibHQ\AdminLte\Menu\Filters\ActiveFilter;
    use ColorlibHQ\AdminLte\Menu\Filters\GateFilter;
    use ColorlibHQ\AdminLte\Menu\Filters\HrefFilter;
    use ColorlibHQ\AdminLte\Menu\Filters\SearchFilter;

    return [

        /*
        |--------------------------------------------------------------------------
        | Title
        |--------------------------------------------------------------------------
        |
        | The default page title, and an optional prefix/postfix applied to every
        | page title set with @section('title', ...).
        |
        */

        'title' => 'SIPADU',
        'title_prefix' => '',
        'title_postfix' => '',

        /*
        |--------------------------------------------------------------------------
        | Favicon
        |--------------------------------------------------------------------------
        */

        'use_ico_only' => false,
        'use_full_favicon' => false,

        /*
        |--------------------------------------------------------------------------
        | Google Fonts
        |--------------------------------------------------------------------------
        |
        | AdminLTE 4 uses Source Sans 3. Set to false to self-host or skip.
        |
        */

        'google_fonts' => [
            'allowed' => true,
        ],

        /*
        |--------------------------------------------------------------------------
        | Logo
        |--------------------------------------------------------------------------
        |
        | The brand logo shown in the sidebar. `logo` accepts HTML and is
        | rendered UNESCAPED ({!! !!}) — only ever put trusted, hardcoded
        | markup here, never user-supplied or database-driven content.
        |
        */

    'logo' => '<b>SIPA</b>DU',
    'logo_img' => 'images/S.png',
    'logo_img_class' => 'brand-image',
    'logo_img_alt' => 'SIPADU',
    'logo_img_width' => '38',

        /*
        |--------------------------------------------------------------------------
        | Authentication logo Replace All
        |--------------------------------------------------------------------------
        */

        'auth_logo' => [
            'enabled' => false,
            'img' => [
                'path' => 'vendor/adminlte/img/AdminLTELogo.png',
                'alt' => 'Auth Logo',
                'class' => '',
                'width' => 50,
                'height' => 50,
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | User menu (topbar dropdown)
        |--------------------------------------------------------------------------
        |
        | `usermenu_profile_url` is passed through `url()`, so set it to a path or
        | an absolute URL — not a route name. `adminlte:scaffold` prefixes its
        | routes with `admin`, so use 'admin/profile' once the profile section is
        | scaffolded. `false` hides the "Profile" button and lets "Sign out" fill
        | the footer.
        |
        */

 Replace All
    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'text-bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => true,
    'usermenu_profile_url' => false,


        /*
        |--------------------------------------------------------------------------
        | Layout
        |--------------------------------------------------------------------------
        |
        | Body-level layout switches. These map directly to AdminLTE 4 body classes.
        |
        */

        'layout_topnav' => null,
        'layout_boxed' => null,
        'layout_fixed_sidebar' => true,   // .layout-fixed
        'layout_fixed_navbar' => true,    // .fixed-header
        'layout_fixed_footer' => null,    // .fixed-footer
        'layout_dark_mode' => false,       // null = respect system / user toggle
        'layout_rtl' => false,            // Enable right-to-left layout

        /*
        |--------------------------------------------------------------------------
        | Footer & Preloader
        |--------------------------------------------------------------------------
        |
        | `footer_left` / `footer_right` accept HTML and are rendered UNESCAPED
        | ({!! !!}) — only ever put trusted, hardcoded markup here, never
        | user-supplied or database-driven content.
        |
        */

 Replace All
    'footer_left' => 'Copyright &copy; '.date('Y').' <strong>SIPADU</strong> &ndash; Sistem Pengarsipan Dokumen Perencanaan.',
    'footer_right' => 'Bagian Perencanaan &middot; Disdukcapil Kab. Subang',

        'preloader' => false,
        'control_sidebar' => false,
        'control_sidebar_theme' => 'dark',

        // Documentation URL used by the navbar "Documentation" link and the sidebar
        // "View documentation" CTA (false to hide the CTA). Defaults to the in-app
        // docs viewer served at /docs (see the `docs` keys below).
        'sidebar_docs_url' => false,

        // Bundled demo/showcase pages (Dashboard v2/v3, Widgets, UI, Forms, Tables,
        // Layout Options, Theme Generate, auth variants, error pages). Set false to
        // skip registering their routes in production.
        'demo' => false,
        'demo_middleware' => ['web', 'auth'],

        // In-app documentation viewer: renders this package's docs/*.md files at
        // /docs and /docs/{page}. Set 'docs' => false to disable the route.
        'docs' => false,
        'docs_middleware' => ['web'],

        // Activity log (`adminlte:scaffold activity-log`). ActivityLogger never stores
        // property keys that look like credentials (password, *token*, *secret*,
        // api_key, private_key, recovery_codes) or that are in the subject model's
        // $hidden list. Add any other keys that must never be logged here.
        'activity_log' => [
            'redact' => [],
        ],

        'sidebar_breakpoint' => 'lg',     // sidebar-expand-{breakpoint}
        'sidebar_mini' => true,           // .sidebar-mini
        'sidebar_collapse' => false,      // start collapsed
        'sidebar_collapse_auto_size' => false,
        'sidebar_scrollbar_theme' => 'os-theme-light',
        'sidebar_scrollbar_auto_hide' => 'leave',

        /*
        |--------------------------------------------------------------------------
        | Color theme
        |--------------------------------------------------------------------------
        |
        | The sidebar uses data-bs-theme="dark" by default (dark sidebar on a
        | light page, matching the AdminLTE 4 demos). Set to 'light' for a light
        | sidebar.
        |
        | The four *_color keys repaint the chrome without touching SCSS: each one
        | is injected into the layout <head> as a CSS custom-property override
        | (see ColorlibHQ\AdminLte\Support\ThemeColors). Leave a key null to keep
        | the stock AdminLTE colour. `primary_color` also recolours links and the
        | primary button variants. Values must be hex — '#rgb' or '#rrggbb';
        | anything else is ignored. The /demo/theme-generator page previews these
        | live and writes the snippet for you.
        |
        */

        'sidebar_theme' => 'dark',

    'primary_color' => '#0f2942',
    'sidebar_color' => '#0b1e33',
    'navbar_color' => '#ffffff',
    'footer_color' => '#ffffff',

        /*
        |--------------------------------------------------------------------------
        | Custom body / element classes
        |--------------------------------------------------------------------------
        */

        'classes_body' => 'sipadu-app',
        'classes_brand' => '',
        'classes_brand_text' => 'fw-semibold',
        'classes_content_wrapper' => '',
        'classes_content_header' => '',
        'classes_content' => '',
        'classes_sidebar' => 'shadow-sm',
        'classes_sidebar_nav' => '',
        'classes_topnav' => 'navbar-expand bg-white border-bottom',
        'classes_topnav_nav' => 'navbar',
        'classes_topnav_container' => 'container-fluid',

        /*
        |--------------------------------------------------------------------------
        | Color mode toggle
        |--------------------------------------------------------------------------
        |
        | Shows the Light/Dark/Auto dropdown in the topbar (AdminLTE 4 feature).
        |
        */

        'color_mode_toggle' => false,

        /*
        |--------------------------------------------------------------------------
        | Menu
        |--------------------------------------------------------------------------
        |
        | The sidebar (and optional top-nav) menu. Each item is an array. Supported
        | keys:
        |
        |   'header'      => 'SECTION LABEL'            // a section header
        |   'text'        => 'Dashboard'               // link label (required for links)
        |   'route'       => 'dashboard'               // named route  -> url
        |   'url'         => 'admin/users'             // raw url (relative or absolute)
        |   'icon'        => 'bi bi-speedometer'       // Bootstrap Icons class
        |   'icon_color'  => 'primary'                 // optional text-{color}
        |   'label'       => 5                         // badge value
        |   'label_color' => 'primary'                 // badge color
        |   'active'      => ['admin/users*']          // url patterns that mark active
        |   'target'      => '_blank'                  // anchor target
        |   'can'         => 'view-users'              // gate/permission to show item
        |   'submenu'     => [ ...child items... ]     // nested items (treeview)
        |
        */

        'menu' => [
        [
            'header' => 'MENU UTAMA',
        ],
        [
            'text' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'bi bi-house',
        ],
        [
            'header' => 'PENGELOLAAN ARSIP',
        ],
        [
            'text' => 'Data Dokumen',
            'route' => 'documents.index',
            'icon' => 'bi bi-file-earmark-text',
        ],
        [
            'text' => 'Kategori Dokumen',
            'route' => 'categories.index',
            'icon' => 'bi bi-folder',
        ],
        [
            'header' => 'LAPORAN',
        ],
        [
            'text' => 'Laporan Dokumen',
            'route' => 'reports.index',
            'icon' => 'bi bi-file-earmark-bar-graph',
        ],
        [
        'text' => 'Riwayat Aktivitas',
        'route' => 'activity-logs.index',
        'icon' => 'bi bi-clock-history',
    ],
        ],

        /*
        |--------------------------------------------------------------------------
        | Menu filters
        |--------------------------------------------------------------------------
        |
        | Filters transform each menu item before rendering. Add your own classes
        | here (must implement ColorlibHQ\AdminLte\Menu\Filters\FilterInterface).
        | The defaults handle gates, active state, hrefs, and search items.
        |
        */

        'filters' => [
            GateFilter::class,
            HrefFilter::class,
            ActiveFilter::class,
            SearchFilter::class,
        ],

        /*
        |--------------------------------------------------------------------------
        | Plugins
        |--------------------------------------------------------------------------
        |
        | Optional JavaScript libraries integrated with AdminLTE 4. Disable plugins
        | you don't use to avoid loading unnecessary assets.
        |
        */

    'plugins' => [
            'flatpickr' => [
                'enabled' => false,
                'css' => 'vendor/flatpickr/flatpickr.min.css',
                'js' => 'vendor/flatpickr/flatpickr.min.js',
            ],
            'tom_select' => [
                'enabled' => false,
                'css' => 'vendor/tom-select/tom-select.bootstrap5.min.css',
                'js' => 'vendor/tom-select/tom-select.complete.min.js',
            ],
            'tabulator' => [
                'enabled' => false,
                'css' => 'vendor/tabulator-tables/tabulator.min.css',
                'js' => 'vendor/tabulator-tables/tabulator.min.js',
            ],
            'quill' => [
                'enabled' => false,
                'css' => 'vendor/quill/quill.snow.css',
                'js' => 'vendor/quill/quill.min.js',
            ],
            'chartjs' => [
                'enabled' => false,
                // Chart.js (MIT), then the AdminLTE preset: theme, dark mode,
                // <x-adminlte-chart> rendering and the AdminLteCharts helpers.
                'js' => [
                    'vendor/chartjs/chart.umd.min.js',
                    'vendor/adminlte/js/charts.js',
                ],
            ],
            'jsvectormap' => [
                'enabled' => false,
                'css' => 'vendor/jsvectormap/jsvectormap.min.css',
                // The library first, then the world map data (registers the 'world' map).
                'js' => [
                    'vendor/jsvectormap/jsvectormap.min.js',
                    'vendor/jsvectormap/maps/world.js',
                ],
            ],
            'fullcalendar' => [
                'enabled' => false,
                'css' => 'vendor/fullcalendar/index.global.min.css',
                'js' => 'vendor/fullcalendar/index.global.min.js',
            ],
            'sortablejs' => [
                'enabled' => false,
                'js' => 'vendor/sortablejs/sortablejs.min.js',
            ],
        ],

    ];
