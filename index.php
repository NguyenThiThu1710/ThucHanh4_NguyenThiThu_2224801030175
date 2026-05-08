<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nhà sách ABC</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div id="container">
    <header>
        <div class="logo-box">
            <img src="Images/LOGO.jpg" class="banner">
        </div>
        <div class="user-menu">
            <div class="menu-item">
                <img src="Images/dangnhap.jpg" class="icon"> 
                <a href="#">Đăng nhập</a>
                <a href="#">Đăng ký</a>
            </div>
            <div class="menu-item">
                <img src="Images/Giohang.gif" class="icon">
                <a href="#">Giỏ hàng (Trống)</a>
            </div>
        </div>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">TRANG CHỦ</a></li>
            <li><a href="#">GIỚI THIỆU</a></li>
            <li><a href="#">LIÊN HỆ</a></li>
        </ul>
        <div class="search-box">
            <form action="search.php" method="GET">
                <input type="text" name="txtSearch" placeholder="Nhập tên sách cần tìm...">
                <input type="submit" value="Tìm sách">
            </form>
        </div>
    </nav>

    <div class="main-banner">
        <img src="Images/Slider.jpg" alt="Banner">
    </div>

    <aside id="left">
        <div class="menu">
            <p>SÁCH THEO CHỦ ĐỀ</p>
            <ul><?php include "include/left.php"; ?></ul>
        </div>
        <div class="menu" style="margin-top: 10px;">
            <p>SÁCH THEO NHÀ XUẤT BẢN</p>
            <ul>
                <?php
                include "include/connect.inc";
                $sql_pub = "SELECT * FROM tblpublisher";
                $rs_pub = mysqli_query($conn, $sql_pub);
                while($row_pub = mysqli_fetch_array($rs_pub)){
                    echo "<li><a href='show_publisher.php?id_publisher=".$row_pub["id_publisher"]."'>".$row_pub["name_publisher"]."</a></li>";
                }
                ?>
            </ul>
        </div>
    </aside>

    <section>
        <p>Sách mới</p>
        <?php
        $sql = "select * from tblbooks order by id_book desc limit 0, 12";
        $rs = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_array($rs)) {
        ?>
            <div class="sach">
                <p class="tensach"><a href="details.php?id_book=<?=$row['id_book']?>"><?=$row["name_book"]?></a></p>
                <img class="hinhsach" src="uploads/<?=$row["images"]?>">
                <p class="dongia">Đơn giá: <span class="gia"><?=number_format($row["price"],0,',','.')?> VNĐ</span></p>
                <a href="#"><img class="nutchonmua" src="Images/nut_chonmua.gif"></a>
            </div>
        <?php } ?>
    </section>

    <aside id="right">
        <div class="menu">
            <p><b>SÁCH BÁN CHẠY</b></p>
            <div class="sach-ban-chay">
                <?php
                $sql_best = "SELECT * FROM tblbooks LIMIT 0, 3";
                $rs_best = mysqli_query($conn, $sql_best);
                while($row_best = mysqli_fetch_array($rs_best)) {
                ?>
                    <div class="item-best">
                        <img src="uploads/<?=$row_best['images']?>" width="50">
                        <a href="details.php?id_book=<?=$row_best['id_book']?>">
                            <?=$row_best['name_book']?>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="menu">
            <p><b>LIÊN KẾT WEBSITE</b></p>
            <div class="thong-ke">
                <select style="width: 100%;" onchange="window.open(this.value)">
                    <option>--------- Tin tức ---------</option>
                    <option value="https://tuoitre.vn">Báo Tuổi Trẻ</option>
                    <option value="https://vnexpress.net">VnExpress</option>
                </select>
            </div>
        </div>

        <div class="menu">
            <p><b>THỐNG KÊ TRUY CẬP</b></p>
            <div class="thong-ke">
                <p>Tổng truy cập: <b>160</b></p>
                <p>Đang online: <b>3</b></p>
            </div>
        </div>
    </aside>

    <footer>
        ©2016 Nhà sách ABC. All Rights Reserved.<br>
        Website được phát triển để sử dụng làm bài tập thực hành môn Thiết kế và Lập trình Web <br>
        Email: abc.thudaumotuniversity@gmail.com
    </footer>
</div>
</body>
</html>