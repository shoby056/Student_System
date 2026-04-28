<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* background: linear-gradient(135deg, #4facfe, #00f2fe); */
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px;
            color: #333;
        }

        .top-link {
            text-align: center;
            margin-bottom: 20px;
        }

        .top-link a {
            text-decoration: none;
            /* background: #5a8cb8; */
            color: #171515;
            padding: 8px 15px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .top-link a:hover {
           text-decoration:underline
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th {
            background: #4facfe;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .action a {
            margin: 0 5px;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .edit {
            background: #28a745;
        }

        .edit:hover {
            background: #218838;
        }

        .delete {
            background: #dc3545;
        }

        .delete:hover {
            background: #c82333;
        }

    </style>

</head>
<body>

<div class="container">
    <h2>All Students</h2>

    <div class="top-link">
        <a href="add.php">+ Add New Student</a>
    </div>

    <?php
    include('connect.php');
    $result = mysqli_query($conn,"SELECT * FROM students");

    echo "<table>
    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Semester</th>
    <th>Action</th>
    </tr>";

    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['name']."</td>
        <td>".$row['age']."</td>
        <td>".$row['semester']."</td>
        <td class='action'>
        <a class='edit' href='edit.php?id=".$row['id']."'>Edit</a>
        <a class='delete' href='delete.php?id=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>Delete</a>
        </td>
        </tr>";
    }

    echo "</table>";
    ?>
</div>

</body>
</html>