<div class="vertical-menu">

    <div data-simplebar class="h-100">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title" data-key="t-menu">Menu</li>

                <li>
                    <a href="index.html">
                        <i data-feather="home"></i>
                        <span data-key="t-dashboard">Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="grid"></i><span data-key="t-apps">Master</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('branch.view') }}"><span data-key="t-calendar">Branch</span></a></li>
                        <li><a href="{{ route('dept.view') }}"><span data-key="t-calendar">Departement</span></a></li>
                        <li><a href="{{ route('employee.view') }}"><span data-key="t-calendar">Employee</span></a></li>
                        <li><a href="{{ route('holiday.view') }}"><span data-key="t-calendar">Holiday</span></a></li>
                        <li><a href="{{ route('periode.view') }}"><span data-key="t-calendar">Periode</span></a></li>
                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="briefcase"></i><span data-key="t-components">Transactions</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">                        
                        <li><a href="{{ route('trLeave.view') }}"><span data-key="t-alerts">Leave Request</span></a></li>
                        <li><a href="{{ route('trLateEarly.view') }}"><span data-key="t-alerts">LateIn/EarlyOut Request</span></a></li>
                        <li><a href=""><span data-key="t-alerts">Shift By Employee</span></a></li>
                        <li><a href=""><span data-key="t-alerts">Add Attendance</span></a></li>          
                        <li><a href="{{ route('process.att') }}"><span data-key="t-alerts">Process Attendance</span></a></li>                        

                    </ul>
                </li>

                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i data-feather="gift"></i>
                        <span data-key="t-ui-elements">Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="extended-lightbox.html" data-key="t-lightbox">Lightbox</a></li>
                        <li><a href="extended-rangeslider.html" data-key="t-range-slider">Range Slider</a></li>
                        <li><a href="extended-sweet-alert.html" data-key="t-sweet-alert">SweetAlert 2</a></li>
                        <li><a href="extended-session-timeout.html" data-key="t-session-timeout">Session Timeout</a></li>
                        <li><a href="extended-rating.html" data-key="t-rating">Rating</a></li>
                        <li><a href="extended-notifications.html" data-key="t-notifications">Notifications</a></li>
                    </ul>
                </li>
            </ul>

        </div>
        <!-- Sidebar -->
    </div>
</div>