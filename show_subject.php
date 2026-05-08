<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div id="container">
    <nav>
        <ul>
            <li><a href="index.php">TRANG CHỦ</a></li>
            <li><a href="#">GIỚI THIỆU</a></li>
            <li><a href="#">LIÊN HỆ</a></li>
        </ul>
    </nav>

    <aside id="left">
        <div class="menu">
            <p>SÁCH THEO CHỦ ĐỀ</p>
            <ul><?php include "include/left.php"; ?></ul>
        </div>
    </aside>

    <section>
        <?php
        include "include/connect.inc";
        $id_subject = $_GET["id_subject"];
        $sql = "select * from tblbooks where id_subject=$id_subject";
        $rs = mysqli_query($conn, $sql);
        
        if(mysqli_num_rows($rs) > 0) {
            echo "<p>Kết quả lọc theo chủ đề</p>";
            while($row = mysqli_fetch_array($rs)) {
            ?>
                <div class="sach">
                    <p class="tensach"><a href="details.php?id_book=<?=$row['id_book']?>"><?=$row["name_book"]?></a></p>
                    <img class="hinhsach" src="uploads/<?=$row["images"]?>">
                    <p class="dongia">Đơn giá: <span class="gia"><?=number_format($row["price"],0,',','.')?> VNĐ</span></p>
                    <a href="#"><img class="nutchonmua" src="Images/Chonmua.png"></a>
                </div>
            <?php 
            }
        } else {
            echo "<center><h1 style='color:red; margin-top:50px'>Hiện tại không có sách trong chủ đề này!</h1></center>";
        }
        ?>
    </section>
</div>
</body>
</html>