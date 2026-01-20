<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('home') }}">POS BAHRI</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="{{ route('home') }}">PB</a>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-header">Dashboard</li>

            {{-- Dashboard --}}
            <li class="nav-item dropdown {{ Request::routeIs('home') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-fire"></i>
                    <span>Dashboard</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::routeIs('home') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Users --}}
            <li class="nav-item dropdown {{ Request::is('user*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('user*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('user.index') }}">
                            Dashboard
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Products --}}
            <li class="nav-item dropdown {{ Request::is('product*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('product*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('product.index') }}">
                            All Products
                        </a>
                    </li>
                </ul>
            </li>

            {{-- Orders --}}
            <li class="nav-item dropdown {{ Request::is('order*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('order*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('order.index') }}">
                            All Orders
                        </a>
                    </li>
                </ul>
            </li>

        </ul>
    </aside>
</div>
