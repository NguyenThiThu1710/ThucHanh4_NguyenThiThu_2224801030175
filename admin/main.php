<?php
session_start();
if(!isset($_SESSION["username"])) { header("location:index.php"); exit(); }
$username = $_SESSION["username"];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hệ thống quản lý sách</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <style>
        body { margin: 0; padding: 0; overflow: hidden; font-family: sans-serif; }
        .navbar { margin-bottom: 0; border-radius: 0; min-height: 51px; }
        .sidebar {
            width: 250px;
            position: fixed;
            top: 51px;
            bottom: 0;
            left: 0;
            background-color: #f8f8f8;
            border-right: 1px solid #eee;
            overflow-y: auto;
            z-index: 1000;
        }
        #main-content {
            position: absolute;
            left: 250px;
            top: 51px;
            right: 0;
            bottom: 0;
            width: calc(100% - 250px);
            height: calc(100% - 51px);
            border: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-inverse navbar-fixed-top">
        <div class="navbar-header">
            <a class="navbar-brand" href="main.php">Admin</a>
        </div>
        <ul class="nav navbar-right navbar-top-links">
            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="#" style="color: #9d9d9d; padding: 15px 20px;">
                    <i class="fa fa-user fa-fw"></i> <?php echo $username; ?> <b class="caret"></b>
                </a>
                <ul class="dropdown-menu dropdown-user">
                    <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div class="sidebar">
        <?php include("../include/left_admin.php"); ?>
    </div>

    <iframe name="mainFrame" id="main-content" src="welcome.php"></iframe>
</body>
</html>