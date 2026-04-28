<?php
include('connect.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
}

header("Location: display.php");
exit;
?>