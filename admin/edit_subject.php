<?php
include("../include/connect.inc");

if(isset($_POST["txtsubject"])){
    $id = $_POST["txtid"];
    $subjectname = $_POST["txtsubject"];
    $sql = "UPDATE tblsubject SET name_subject='$subjectname' WHERE id_subject=$id";
    if(mysqli_query($conn, $sql)) {
        echo "<script>window.location.href='list_subjects.php'</script>";
    }
} else {
    $id = $_GET["id"];
    $sql = "SELECT * FROM tblsubject WHERE id_subject=$id";
    $rs = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($rs);
    $subjectname = $row["name_subject"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; padding: 20px; font-family: sans-serif; }
        .page-header { margin-top: 0; font-size: 24px; font-weight: bold; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .table-form { width: 60%; margin: 0; }
        .btn-custom { padding: 6px 20px; }
    </style>
</head>
<body>

    <h1 class="page-header">Sửa chủ đề sách</h1>

    <form method="post">
        <input type="hidden" name="txtid" value="<?php echo $id; ?>">
        
        <table class="table table-bordered table-striped table-hover table-form">
            <tr>
                <td style="width: 30%; vertical-align: middle; font-weight: bold;">Tên chủ đề(*):</td>
                <td>
                    <input type="text" class="form-control" name="txtsubject" value="<?php echo $subjectname; ?>" required>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary btn-custom">Cập nhật</button>
                    <button type="reset" class="btn btn-warning btn-custom" style="margin-left: 10px;">Làm lại</button>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>