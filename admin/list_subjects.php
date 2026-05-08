<?php
include("../include/connect.inc");
$sql = "SELECT * FROM tblsubject";
$rs = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="padding: 20px; background-color: #fff;">
    <h1 class="page-header">Danh sách chủ đề</h1>
    <a href="insert_subject.php" class="btn btn-success" style="margin-bottom: 20px;">Thêm chủ đề</a>
    
    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên chủ đề</th>
                <th>Sửa</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i = 1;
            while($row = mysqli_fetch_array($rs)) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['name_subject']; ?></td>
                <td><a href="edit_subject.php?id=<?php echo $row['id_subject']; ?>" class="btn btn-xs btn-primary">Sửa</a></td>
                <td><a href="del_subject.php?id=<?php echo $row['id_subject']; ?>" class="btn btn-xs btn-danger" onclick="return confirm('Xóa?')">Xóa</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>