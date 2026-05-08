<?php
include("../include/connect.inc");

if(isset($_POST["txtsubject"])){
    $subjectname = $_POST["txtsubject"];
    $sql = "INSERT INTO tblsubject(name_subject) VALUES('$subjectname')";
    if(mysqli_query($conn, $sql)) {
        echo "<script>window.location.href='list_subjects.php'</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; padding: 20px; }
        .page-header { margin-top: 0; font-size: 24px; font-weight: bold; }
        .table-form { width: 60%; }
        .btn-custom { padding: 6px 20px; }
    </style>
</head>
<body>

    <h1 class="page-header">Thêm chủ đề sách</h1>

    <form method="post">
        <table class="table table-bordered table-striped table-hover table-form">
            <tr>
                <td style="width: 30%; vertical-align: middle;">Tên chủ đề(*):</td>
                <td>
                    <input type="text" class="form-control" name="txtsubject" required placeholder="Nhập tên chủ đề...">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary btn-custom">Thêm</button>
                    <button type="reset" class="btn btn-warning btn-custom" style="margin-left: 10px;">Làm lại</button>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>