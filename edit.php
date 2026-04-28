<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <?php
include('connect.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $age = $_POST['age'];
    $semester = htmlspecialchars($_POST['semester']);

    $sql = "UPDATE students SET name='$name', age='$age', semester='$semester' WHERE id=$id";
    if(mysqli_query($conn, $sql)){
        header("Location: display.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <input type="number" name="age" value="<?php echo $row['age']; ?>" required>
        <input type="text" name="semester" value="<?php echo $row['semester']; ?>" required>
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>