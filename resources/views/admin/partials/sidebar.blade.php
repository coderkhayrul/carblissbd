<aside id="layout-menu" class="layout-menu menu-vertical menu">
    <div class="app-brand demo">
        <a href="#" class="app-brand-link">
            <span class="app-brand-logo demo">
                <span class="text-primary">
                    <!-- SVG icon code -->
                    <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink">
                        <defs>
                            <path
                                d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z"
                                id="path-1"></path>
                            <path
                                d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z"
                                id="path-3"></path>
                            <path
                                d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z"
                                id="path-4"></path>
                            <path
                                d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z"
                                id="path-5"></path>
                        </defs>
                        <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                                <g id="Icon" transform="translate(27.000000, 15.000000)">
                                    <g id="Mask" transform="translate(0.000000, 8.000000)">
                                        <mask id="mask-2" fill="white">
                                            <use xlink:href="#path-1"></use>
                                        </mask>
                                        <use fill="currentColor" xlink:href="#path-1"></use>
                                        <g id="Path-3" mask="url(#mask-2)">
                                            <use fill="currentColor" xlink:href="#path-3"></use>
                                            <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3">
                                            </use>
                                        </g>
                                        <g id="Path-4" mask="url(#mask-2)">
                                            <use fill="currentColor" xlink:href="#path-4"></use>
                                            <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4">
                                            </use>
                                        </g>
                                    </g>
                                    <g id="Triangle"
                                        transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                                        <use fill="currentColor" xlink:href="#path-5"></use>
                                        <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                                    </g>
                                </g>
                            </g>
                        </g>
                    </svg>
                </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2">CarBlissBD</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base bx bx-chevron-left"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-home-smile"></i>
                <div data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        <!-- Reports -->
        <li
            class="menu-item {{ request()->routeIs('admin.reports.sales*', 'admin.reports.products*', 'admin.reports.customers*') ? 'open active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-list-ul"></i>
                <div data-i18n="Reports">Reports</div>
            </a>

            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.reports.sales*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.sales') }}" class="menu-link">
                        <div data-i18n="Sales Report">Sales Report</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.reports.products*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.products') }}" class="menu-link">
                        <div data-i18n="Product Report">Product Report</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.reports.customers*') ? 'active' : '' }}">
                    <a href="{{ route('admin.reports.customers') }}" class="menu-link">
                        <div data-i18n="Customer Report">Customer Report</div>
                    </a>
                </li>
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Customer Report">Profit Loss</div>
                    </a>
                </li> --}}

            </ul>
        </li>
        <!-- Products -->
        <li
            class="menu-item {{ request()->routeIs('admin.brands.*', 'admin.categories.*', 'admin.attribute-types.*', 'admin.attributes.*', 'admin.tags.*', 'admin.seasons.*', 'admin.menus.*', 'admin.products.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-box"></i>
                <div data-i18n="Products">Products</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                    <a href="{{ route('admin.products.create') }}" class="menu-link">
                        <div data-i18n="Add Product">Add Product</div>
                    </a>
                </li>
                <li
                    class="menu-item {{ request()->routeIs('admin.products.index', 'admin.products.edit') ? 'active' : '' }}">
                    <a href="{{ route('admin.products.index') }}" class="menu-link">
                        <div data-i18n="Product">Product</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.categories.index') }}" class="menu-link">
                        <div data-i18n="Category">Category</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.attribute-types.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.attribute-types.index') }}" class="menu-link">
                        <div data-i18n="Attribute Type">Attribute Type</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.attributes.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.attributes.index') }}" class="menu-link">
                        <div data-i18n="Attribute">Attribute</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.brands.index') }}" class="menu-link">
                        <div data-i18n="Brand">Brand</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.tags.index') }}" class="menu-link">
                        <div data-i18n="Tags">Tags</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.seasons.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.seasons.index') }}" class="menu-link">
                        <div data-i18n="Seasons">Seasons</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.menus.index') }}" class="menu-link">
                        <div data-i18n="Menus">Menus</div>
                    </a>
                </li>
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Customer Report">Profit Loss</div>
                    </a>
                </li> --}}

            </ul>
        </li>
        <!-- Sales -->
        <li class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-basket"></i>
                <div data-i18n="Sales">Sales</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ request()->routeIs('admin.orders.create', 'admin.orders.store') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders.create') }}" class="menu-link">
                        <div data-i18n="New Sale">New Sale</div>
                    </a>
                </li>
                <li
                    class="menu-item {{ request()->routeIs('admin.orders.*') && !request()->routeIs('admin.orders.create', 'admin.orders.store') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders.index') }}" class="menu-link">
                        <div data-i18n="All Order List">All Order List</div>
                    </a>
                </li>
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Product Replacement">Product Replacement</div>
                    </a>
                </li> --}}
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Attribute Type">Sale/Order Return</div>
                    </a>
                </li> --}}
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Attribute">Order Request</div>
                    </a>
                </li> --}}

            </ul>
        </li>
        <!-- Customer -->
        <li class="menu-item {{ request()->routeIs('admin.customers.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-user"></i>
                <div data-i18n="Customers">Customers</div>
            </a>
            <ul class="menu-sub">
                <li
                    class="menu-item {{ request()->routeIs('admin.customers.*') && !request()->routeIs('admin.customers.bulk-sms*') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.index') }}" class="menu-link">
                        <div data-i18n="Customers">Customers</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.customers.bulk-sms*') ? 'active' : '' }}">
                    <a href="{{ route('admin.customers.bulk-sms') }}" class="menu-link">
                        <div data-i18n="Send SMS">Send SMS</div>
                    </a>
                </li>

            </ul>
        </li>
        <!-- Promotions -->
        <li class="menu-item {{ request()->routeIs('admin.free-delivery.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx  bx-gift"></i>
                <div data-i18n="Promotions">Promotions</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.free-delivery.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.free-delivery.index') }}" class="menu-link">
                        <div data-i18n="Free Delivery">Free Delivery</div>
                    </a>
                </li>

            </ul>
        </li>
        <!-- Website CMS -->
        <li
            class="menu-item {{ request()->routeIs('admin.sliders.*') || request()->routeIs('admin.pages.*') || request()->routeIs('admin.social-links.*') || request()->routeIs('admin.popup-ads.*') || request()->routeIs('admin.promo-ads.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-globe-alt"></i>
                <div data-i18n="Website CMS">Website CMS</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.sliders.index') }}" class="menu-link">
                        <div data-i18n="Slider">Slider</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.pages.index') }}" class="menu-link">
                        <div data-i18n="Page">Page</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.social-links.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.social-links.index') }}" class="menu-link">
                        <div data-i18n="Social Link">Social Link</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.popup-ads.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.popup-ads.edit') }}" class="menu-link">
                        <div data-i18n="PopUp Ads">PopUp Ads</div>
                    </a>
                </li>
                <li class="menu-item {{ request()->routeIs('admin.promo-ads.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.promo-ads.index') }}" class="menu-link">
                        <div data-i18n="Promo Ads">Promo Ads</div>
                    </a>
                </li>
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Contact Message">Contact Message</div>
                    </a>
                </li> --}}
                {{-- <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Subscribers">Subscribers</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Subscriber Content">Subscriber Content</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Article Type">Article Type</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <div data-i18n="Article">Article</div>
                    </a>
                </li> --}}

            </ul>
        </li>
        <!-- Users -->
        <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'open active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-key"></i>
                <div data-i18n="User & Access">User & Access</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.users.index') }}" class="menu-link">
                        <div data-i18n="User List">User List</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Configuration -->
        <li
            class="menu-item {{ request()->routeIs('admin.shipping-charge-settings.*', 'admin.statuses.*', 'admin.return-reasons.*', 'admin.coupons.*', 'admin.steadfast.*', 'admin.pathao.*') ? 'open active' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base bx bx-cube"></i>
                <div data-i18n="Configuration">Configuration</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('admin.shipping-charge-settings.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.shipping-charge-settings.index') }}" class="menu-link">
                        <div data-i18n="Shipping Charge">Shipping Charge</div>
                    </a>
                </li>

                <li
                    class="menu-item {{ request()->routeIs('admin.steadfast.*', 'admin.pathao.*') ? 'open active' : '' }}">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                        <div>Courier Configuration</div>
                    </a>
                    <ul class="menu-sub">
                        <li class="menu-item {{ request()->routeIs('admin.steadfast.*') ? 'active' : '' }}"><a
                                href="{{ route('admin.steadfast.settings') }}" class="menu-link">
                                <div>Steadfast</div>
                            </a></li>
                        <li class="menu-item {{ request()->routeIs('admin.pathao.*') ? 'active' : '' }}"><a
                                href="{{ route('admin.pathao.settings') }}" class="menu-link">
                                <div>Pathao</div>
                            </a></li>
                    </ul>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.statuses.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.statuses.index') }}" class="menu-link">
                        <div data-i18n="Status">Status</div>
                    </a>
                </li>

                <li class="menu-item {{ request()->routeIs('admin.return-reasons.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.return-reasons.index') }}" class="menu-link">
                        <div data-i18n="Return Reasons">Return Reasons</div>
                    </a>
                </li>
                {{-- <li class="menu-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.coupons.index') }}" class="menu-link">
                        <div data-i18n="Coupons">Coupons</div>
                    </a>
                </li> --}}
            </ul>
        </li>
        <!-- Settings -->
        <li
            class="menu-item {{ request()->routeIs('admin.company.settings') || request()->routeIs('admin.payment.settings') || request()->routeIs('admin.email.settings') || request()->routeIs('admin.sms.api.settings') ? 'active' : '' }}">
            <a href="{{ route('admin.company.settings') }}" class="menu-link">
                <i class="menu-icon icon-base bx bx-cog"></i>
                <div data-i18n="Settings">Settings</div>
            </a>
        </li>
    </ul>
</aside>
