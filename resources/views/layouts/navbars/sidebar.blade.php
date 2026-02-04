<div class="sidebar">
    <div class="sidebar-wrapper">
        <div class="logo">
            <a href="#" class="simple-text logo-mini">{{ __('Computer') }}</a>
            <a href="#" class="simple-text logo-normal">{{ __('Management System') }}</a>
        </div>
        <ul class="nav">
            <li class="active" >
                <a href="{{ route('home') }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <p>{{ __('Dashboard') }}</p>
                </a>
            </li>
            <li class="active" >
                <a href="{{ url('/ad/mi/n') }}">
                    <i class="fa-solid fa-user-tie"></i>
                    <p>{{ __('Admin Management') }}</p>
                </a>
            </li>
            <li class="">
                <a href="{{ url('/inve/in/dex') }}">
                    <i class="fa-solid fa-warehouse"></i>
                    <p>{{ __('Inventory') }}</p>
                </a>
            </li>
            {{-- <li class="active ">
                <a href="">
                    <i class="tim-icons icon-bell-55"></i>
                    <p>{{ __('Purchases') }}</p>
                </a>
            </li> --}}
            {{-- <li class="active " >
                <a href="">
                    <i class="tim-icons icon-puzzle-10"></i>
                    <p>{{ __('Staff') }}</p>
                </a>
            </li> --}}
            <li class="active ">
                <a href="{{ url('/prod/life/in/dex') }}">
                    <i class="fa-solid fa-toolbox"></i>
                    <p>{{ __('Product Lifecycle') }}</p>
                </a>
            </li>
            <li class="active ">
                <a href="{{ url('/rep/or/in/dex') }}">
                    <i class="fa-solid fa-chart-simple"></i>
                    <p>{{ __('Reports') }}</p>
                </a>
            </li>
            <li class="active">
                <a href="{{ url('/set/in/dex') }}">
                    <i class="fa-solid fa-gear"></i>
                    <p>{{ __('Settings') }}</p>
                </a>
            </li>
            <li class="active">
                <a href="{{ route('logout') }}" onclick="event.preventDefault();  document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <p>{{ __('Log Out') }}</p>
                </a>
            </li>
        </ul>
    </div>
</div>
