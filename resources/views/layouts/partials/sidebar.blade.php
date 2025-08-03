<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="/admin" class="b-brand text-primary">
                <img src="{{ asset('images/malindo.png') }}" style="height: 40px;" class="img-fluid logo-lg" alt="logo">
                <span style="color: #000;
                    font-weight: 900;
                    margin-left: 5px;
                    font-size: larger;">
                    Malindo Care</span>
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li class="pc-item">
                    <a href="/admin" class="pc-link">
                        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-news"></i></span><span class="pc-mtext">News</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="/news/categories">Category</a></li>
                        <li class="pc-item"><a class="pc-link" href="/news">List News</a></li>
                    </ul>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-photo"></i></span><span class="pc-mtext">Gallery</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="/gallery/categories">Category</a></li>
                        <li class="pc-item"><a class="pc-link" href="/gallery/sliders">List Sliders</a></li>
                        <li class="pc-item"><a class="pc-link" href="/gallery">List Gallery</a></li>
                    </ul>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"><i class="ti ti-user"></i></span><span class="pc-mtext">Team</span><span class="pc-arrow"><i data-feather="chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="/team/groups">Group</a></li>
                        <li class="pc-item"><a class="pc-link" href="/team">List Team</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
