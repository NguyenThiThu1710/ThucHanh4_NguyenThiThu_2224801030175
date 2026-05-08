<style>
    .sidebar-nav { background: #f8f8f8; }
    .nav li a { color: #337ab7; padding: 12px 15px; border-bottom: 1px solid #eee; display: block; text-decoration: none; }
    .nav li a:hover { background: #eee; }
    .nav-second-level li a { padding-left: 35px; background: #fff; font-size: 13px; }
    .sidebar-search { padding: 15px; }
    .fa-fw { margin-right: 8px; }
    .arrow { float: right; margin-top: 4px; }
</style>

<div class="sidebar-nav navbar-collapse">
    <ul class="nav" id="side-menu">
        <li class="sidebar-search">
            <div class="input-group custom-search-form">
                <input type="text" class="form-control" placeholder="Search...">
                <span class="input-group-btn">
                    <button class="btn btn-primary" type="button">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
            </div>
        </li>

        <li>
            <a href="#"><i class="fa fa-bar-chart-o fa-fw"></i> Quản lý sách <span class="fa arrow"></span></a>
            <ul class="nav nav-second-level">
                <li>
                    <a href="list_subjects.php" target="mainFrame">Danh mục chủ đề sách</a>
                </li>
                <li>
                    <a href="list_books.php" target="mainFrame">Danh mục sách</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="#"><i class="fa fa-table fa-fw"></i> Danh mục nhà xuất bản</a>
        </li>

        <li>
            <a href="#"><i class="fa fa-files-o fa-fw"></i> Quản lý tài khoản <span class="fa arrow"></span></a>
            <ul class="nav nav-second-level">
                <li>
                    <a href="#" target="mainFrame">Tài khoản người dùng</a>
                </li>
                <li>
                    <a href="#" target="mainFrame">Tài khoản admin</a>
                </li>
            </ul>
        </li>

        <li>
            <a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Đăng xuất</a>
        </li>
    </ul>
</div>