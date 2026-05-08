<?php
include("../include/connect.inc");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; padding: 20px; }
        .page-header { margin-top: 0; font-size: 24px; font-weight: bold; }
        .btn-add { margin-bottom: 20px; }
        .pagination-container { text-align: center; margin-top: 20px; }
        .img-book { width: 100px; height: 100px; object-fit: cover; border: 1px solid #ddd; }
    </style>
    <script>
        function del_confirm(strlink) {
            if (confirm("Bạn có muốn xóa không?")) {
                window.location.href = strlink;
            }
        }
    </script>
</head>
<body>

    <h1 class="page-header">Danh mục sách</h1>
    
    <button type="button" class="btn btn-success btn-add" onClick="window.location.href='insert_book.php'">Thêm sách</button>

    <div class="table-responsive table-bordered">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên sách</th>
                    <th>Giá</th>
                    <th>Hình</th>
                    <th>Sửa</th>
                    <th>Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $pageSize = 5;
                $pos = (!isset($_GET["page"])) ? 0 : ($_GET["page"] - 1) * $pageSize;

                $sqlCount = "SELECT * FROM tblbooks";
                $rsCount = mysqli_query($conn, $sqlCount);
                $totalRows = mysqli_num_rows($rsCount);

                $sql = "SELECT * FROM tblbooks LIMIT $pos, $pageSize";
                $rs = mysqli_query($conn, $sql);
                $i = $pos + 1;

                while($row = mysqli_fetch_array($rs)) {
                    echo "<tr>";
                    echo "<td>$i</td>";
                    echo "<td>".$row["name_book"]."</td>";
                    echo "<td>".number_format($row["price"])." VNĐ</td>";
                    echo "<td><img src='../uploads/".$row["images"]."' class='img-book'></td>";
                    echo "<td><a href='edit_book.php?id=".$row["id_book"]."&id_subject=".$row["id_subject"]."' class='btn btn-xs btn-primary'>Sửa</a></td>";
                    echo "<td><a href='javascript:del_confirm(\"del_book.php?id=".$row["id_book"]."\")' class='btn btn-xs btn-danger'>Xóa</a></td>";
                    echo "</tr>";
                    $i++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        <?php
        $totalPages = ceil($totalRows / $pageSize);
        for($p = 1; $p <= $totalPages; $p++) {
            $activeClass = ($pos / $pageSize + 1 == $p) ? 'btn-primary' : 'btn-default';
            echo "<a href='list_books.php?page=$p' class='btn btn-sm $activeClass' style='margin: 0 2px;'>$p</a>";
        }
        ?>
    </div>

</body>
</html>