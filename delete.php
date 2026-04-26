<?php
    include 'db.php';
    $id = $_GET['id'];
    $sql = "delete from demo_table where id=$id";
    $result = $conn->query($sql);
    header("location: index.php");
?>