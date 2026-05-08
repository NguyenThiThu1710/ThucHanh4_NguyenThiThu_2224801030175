<?php
include "include/connect.inc";
$id_publisher = $_GET["id_publisher"]; 

$sql = "SELECT * FROM tblbooks WHERE id_publisher = $id_publisher";
$rs = mysqli_query($conn, $sql);
$count = mysqli_num_rows($rs);

if($count > 0) {
    echo "<p>Sách của nhà xuất bản bạn chọn</p>";
    while($row = mysqli_fetch_array($rs)) {
        ?>
        <div class="sach">
            <p class="tensach"><a href="details.php?id_book=<?=$row['id_book']?>"><?=$row["name_book"]?></a></p>
            <img class="hinhsach" src="uploads/<?=$row["images"]?>">
            <p class="dongia">Đơn giá: <span class="gia"><?=number_format($row["price"], 0, ',', '.')?> VNĐ</span></p>
            <a href="#"><img class="nutchonmua" src="Images/Images/nut_chonmua.gif"></a>
        </div>
        <?php 
    }
} else {
    echo "<center><h1 style='color:red; margin-top:50px'>Hiện tại không có sách thuộc nhà xuất bản này!</h1></center>";
}
?>