<?php
include("../include/connect.inc");

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // 1. Lấy tên file ảnh trước khi xóa bản ghi
    $sql_img = "SELECT images FROM tblbooks WHERE id_book = $id";
    $rs_img = mysqli_query($conn, $sql_img);
    $row_img = mysqli_fetch_array($rs_img);
    $filename = $row_img['images'];

    if ($filename != "" && file_exists("../uploads/" . $filename)) {
        unlink("../uploads/" . $filename);
    }

    $sql_del = "DELETE FROM tblbooks WHERE id_book = $id";
    if (mysqli_query($conn, $sql_del)) {
        header("location:list_books.php");
    } else {
        echo "Lỗi khi xóa: " . mysqli_error($conn);
    }
}
?>