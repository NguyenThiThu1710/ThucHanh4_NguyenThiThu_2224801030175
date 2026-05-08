<?php
session_start();
if(!isset($_SESSION["username"])) header("location:index.php");
include("../include/connect.inc");
$id = $_GET["id"];

$sqlDelBooks = "delete from tblbooks where id_subject=$id";
mysqli_query($conn, $sqlDelBooks);

$sqlDelSub = "delete from tblsubject where id_subject=$id";
$rs = mysqli_query($conn, $sqlDelSub);

if($rs) {
    header("location:list_subjects.php");
}
?>