<?php
include "include/connect.inc";

$id_book = $_GET["id_book"];
$sql = "select * from tblbooks where id_book = $id_book";
$rs = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($rs);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Chi tiết sách - <?=$row["name_book"]?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="container">
        <aside id="left">
            <div class="menu">
                <p><b> SÁCH THEO CHỦ ĐỀ </b></p>
                <ul type="square">
                    <?php include "include/left.php"; ?>
                </ul>
            </div>
        </aside>

        <section>
            <p>Chi tiết sản phẩm</p>
            <div class="chi-tiet-sach">
                <div class="hinh-anh-lon">
                    <img src="uploads/<?=$row["images"]?>" width="250">
                </div>
                
                <div class="thong-tin-sach">
                    <h1><?=$row["name_book"]?></h1>
                    <p class="gia-chi-tiet">Giá bán: <span><?=number_format($row["price"], 0, ',', '.')?> VNĐ</span></p>
                    
                    <div class="mo-ta">
                        <h3>Mô tả sách:</h3>
                        <p><?=$row["description"]?></p>
                    </div>

                    <div class="dat-mua">
                        <a href="cart.php?id_book=<?=$row["id_book"]?>">
                            <img src="Images/Images/nut_chonmua.gif">
                        </a>
                    </div>
                </div>
            </div>
            
            <div style="clear:both;"></div>
            <p><a href="index.php"> << Quay lại trang chủ</a></p>
        </section>
    </div>
</body>
</html>