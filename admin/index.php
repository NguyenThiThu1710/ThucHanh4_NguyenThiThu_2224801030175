<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Đăng nhập trang quản trị</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function checkLogin() {
            if (document.frmlogin.txtusername.value == "") {
                alert("Xin vui lòng nhập tài khoản");
                document.frmlogin.txtusername.focus();
                return;
            }
            if (document.frmlogin.txtpassword.value == "") {
                alert("Xin vui lòng nhập mật khẩu");
                document.frmlogin.txtpassword.focus();
                return;
            }
            document.frmlogin.submit();
        }
    </script>
</head>
<body>
    <div class="container">
        <center>
            <form name="frmlogin" method="post" action="">
                <div class="panel panel-primary" style="width: 400px; margin-top: 100px;">
                    <div class="panel-heading">Đăng nhập</div>
                    <div class="panel-body">
                        <table class="table table-hover">
                            <tr>
                                <td>Tài khoản</td>
                                <td><input type="text" class="form-control" name="txtusername"></td>
                            </tr>
                            <tr>
                                <td>Mật khẩu</td>
                                <td><input type="password" class="form-control" name="txtpassword"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>
                                    <button type="button" class="btn btn-primary" onClick="checkLogin()">Đăng nhập</button>
                                    <button type="reset" class="btn btn-warning">Làm lại</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </form>
        </center>
    </div>

    <?php
    if (isset($_POST["txtusername"])) {
        include("../include/connect.inc");
        $username = $_POST["txtusername"];
        $password = md5($_POST["txtpassword"]);
        $sql = "SELECT username, pass FROM tblusers WHERE username='$username' AND pass='$password'";
        $rs = mysqli_query($conn, $sql);
        if (mysqli_num_rows($rs) > 0) {
            $_SESSION["username"] = $username;
            header("location:main.php");
        } else {
            echo "<script>alert('Tài khoản hoặc mật khẩu không tồn tại!');</script>";
        }
    }
    ?>
</body>
</html>