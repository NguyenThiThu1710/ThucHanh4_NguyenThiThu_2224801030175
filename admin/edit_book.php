<?php
include("../include/connect.inc");

if (isset($_POST["btnUpdate"])) {
    $id_book = $_POST["txtidbook"];
    $id_subject = $_POST["sel_subject"];
    $name_book = $_POST["txtname"];
    $price = $_POST["txtprice"];
    $des = $_POST["txtdescription"];
    $old_image = $_POST["txtoldimage"];
    
    $new_image = $_FILES["fileimg"]["name"];
    $img_tmp = $_FILES["fileimg"]["tmp_name"];

    if ($new_image != "") {
        $image_to_save = $new_image;
        if ($old_image != "" && file_exists("../uploads/" . $old_image)) {
            unlink("../uploads/" . $old_image);
        }
        move_uploaded_file($img_tmp, "../uploads/" . $new_image);
    } else {
        $image_to_save = $old_image;
    }

    $sql = "UPDATE tblbooks SET 
            name_book = '$name_book', 
            price = '$price', 
            images = '$image_to_save', 
            des = '$des', 
            id_subject = '$id_subject' 
            WHERE id_book = $id_book";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='list_books.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
} else {
    $id = $_GET["id"];
    $sql = "SELECT * FROM tblbooks WHERE id_book = $id";
    $rs = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($rs);
    
    $name_book = $row["name_book"];
    $price = $row["price"];
    $description = $row["des"];
    $image = $row["images"];
    $current_id_sub = $row["id_subject"];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
    <style>
        body { background-color: #fff; padding: 20px; }
        .page-header { margin-top: 0; font-size: 24px; font-weight: bold; }
        .label-cell { width: 150px; font-weight: bold; vertical-align: middle !important; }
    </style>
</head>
<body>

    <h1 class="page-header">Sửa thông tin sách</h1>

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="txtidbook" value="<?php echo $id; ?>">
        <input type="hidden" name="txtoldimage" value="<?php echo $image; ?>">
        
        <table class="table table-bordered table-striped">
            <tr>
                <td class="label-cell">Tên sách:</td>
                <td><input type="text" name="txtname" class="form-control" value="<?php echo $name_book; ?>" required></td>
            </tr>
            <tr>
                <td class="label-cell">Giá bán:</td>
                <td><input type="number" name="txtprice" class="form-control" value="<?php echo $price; ?>" required></td>
            </tr>
            <tr>
                <td class="label-cell">Chủ đề:</td>
                <td>
                    <select name="sel_subject" class="form-control">
                        <?php
                        $rs_sub = mysqli_query($conn, "SELECT * FROM tblsubject");
                        while ($row_sub = mysqli_fetch_array($rs_sub)) {
                            $selected = ($row_sub["id_subject"] == $current_id_sub) ? "selected" : "";
                            echo "<option value='".$row_sub["id_subject"]."' $selected>".$row_sub["name_subject"]."</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="label-cell">Hình ảnh:</td>
                <td>
                    <input type="file" name="fileimg" class="form-control">
                    <p style="margin-top: 10px;">Ảnh hiện tại: <strong><?php echo $image; ?></strong></p>
                </td>
            </tr>
            <tr>
                <td class="label-cell">Mô tả:</td>
                <td>
                    <textarea name="txtdescription" id="txtdescription"><?php echo $description; ?></textarea>
                    <script>CKEDITOR.replace('txtdescription');</script>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="btnUpdate" class="btn btn-primary">Cập nhật</button>
                    <button type="reset" class="btn btn-warning">Làm lại</button>
                </td>
            </tr>
        </table>
    </form>

</body>
</html>