<div class="sidebar__menu-group">
    <ul class="sidebar_nav">
        <!-- Dashboard -->
        <li>
            <a href="{{ route('dashboard.demo_two',app()->getLocale()) }}" class="{{ Request::is(app()->getLocale().'/dashboards') || Request::is(app()->getLocale().'/dashboards/demo-two') ? 'active':'' }}">
                <span class="nav-icon uil uil-create-dashboard"></span>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>
        
        <!-- Messages -->
        <li class="has-child {{ Request::is(app()->getLocale().'/messages/*') ? 'open':'' }}">
            <a href="#" class="{{ Request::is(app()->getLocale().'/messages/*') ? 'active':'' }}">
                <span class="nav-icon uil uil-message"></span>
                <span class="menu-text">Messages</span>
                <span class="toggle-icon"></span>
            </a>
            <ul>
                <li><a href="#" class="">Send Message</a></li>
                <li><a href="#" class="">Message History</a></li>
                <li><a href="#" class="">Delivery Reports</a></li>
                <li><a href="#" class="">Templates</a></li>
            </ul>
        </li>
        
        <!-- API Management -->
        <li class="has-child {{ Request::is(app()->getLocale().'/api/*') ? 'open':'' }}">
            <a href="#" class="{{ Request::is(app()->getLocale().'/api/*') ? 'active':'' }}">
                <span class="nav-icon uil uil-key-skeleton-alt"></span>
                <span class="menu-text">API Management</span>
                <span class="toggle-icon"></span>
            </a>
            <ul>
                <li><a href="#" class="">API Keys</a></li>
                <li><a href="#" class="">Documentation</a></li>
                <li><a href="#" class="">Webhooks</a></li>
                <li><a href="#" class="">Rate Limits</a></li>
            </ul>
        </li>
        
        <!-- Account & Billing -->
        <li class="has-child {{ Request::is(app()->getLocale().'/account/*') ? 'open':'' }}">
            <a href="#" class="{{ Request::is(app()->getLocale().'/account/*') ? 'active':'' }}">
                <span class="nav-icon uil uil-bill"></span>
                <span class="menu-text">Account & Billing</span>
                <span class="toggle-icon"></span>
            </a>
            <ul>
                <li><a href="#" class="">Credits & Balance</a></li>
                <li><a href="#" class="">Usage Statistics</a></li>
                <li><a href="#" class="">Billing History</a></li>
                <li><a href="#" class="">Purchase Credits</a></li>
            </ul>
        </li>
        
        <!-- Analytics & Reports -->
        <li class="has-child {{ Request::is(app()->getLocale().'/analytics/*') ? 'open':'' }}">
            <a href="#" class="{{ Request::is(app()->getLocale().'/analytics/*') ? 'active':'' }}">
                <span class="nav-icon uil uil-chart"></span>
                <span class="menu-text">Analytics & Reports</span>
                <span class="toggle-icon"></span>
            </a>
            <ul>
                <li><a href="#" class="">Delivery Analytics</a></li>
                <li><a href="#" class="">Usage Reports</a></li>
                <li><a href="#" class="">Performance Metrics</a></li>
            </ul>
        </li>
        
        <!-- Settings -->
        <li class="has-child {{ Request::is(app()->getLocale().'/settings/*') ? 'open':'' }}">
            <a href="#" class="{{ Request::is(app()->getLocale().'/settings/*') ? 'active':'' }}">
                <span class="nav-icon uil uil-setting"></span>
                <span class="menu-text">Settings</span>
                <span class="toggle-icon"></span>
            </a>
            <ul>
                <li><a href="#" class="">Profile</a></li>
                <li><a href="#" class="">Notifications</a></li>
                <li><a href="#" class="">Integrations</a></li>
                <li><a href="#" class="">Security</a></li>
                <li class="l_sidebar"><a href="#" data-layout="light">Light Mode</a></li>
                <li class="l_sidebar"><a href="#" data-layout="dark">Dark Mode</a></li>
            </ul>
        </li>
        
        <!-- Support & Help -->
        <li class="menu-title mt-30">
            <span>Support</span>
        </li>
        <li>
            <a href="#" class="">
                <span class="nav-icon uil uil-headphones"></span>
                <span class="menu-text">Help & Support</span>
            </a>
        </li>
    </ul>
</div>
