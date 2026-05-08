<?php
include "connect.inc";
$sql = "select * from tblsubject";
$rs = mysqli_query($conn, $sql);
while($row = mysqli_fetch_array($rs)){
    echo "<li><i><a href=\"show_subject.php?id_subject=".$row["id_subject"]."\">".$row["name_subject"]."</a></i></li>";
}
?><div class="menu">
    <p><b> SÁCH THEO NHÀ XUẤT BẢN </b></p>
    <ul type="square">
        <?php
        $sql_pub = "SELECT * FROM tblpublisher";
        $rs_pub = mysqli_query($conn, $sql_pub);
        while($row_pub = mysqli_fetch_array($rs_pub)){
            echo "<li><i><a href='show_publisher.php?id_publisher=".$row_pub["id_publisher"]."'>".$row_pub["name_publisher"]."</a></i></li>";
        }
        ?>
    </ul>
</div>