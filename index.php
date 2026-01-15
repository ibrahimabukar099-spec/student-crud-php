<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Student CRUD - Ibrahim Abukar</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .header-info { background: #2c3e50; color: white; padding: 20px; text-align: center; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; color: #555; }
        .btn-add { background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; float: right; }
        .btn-edit { color: #2980b9; text-decoration: none; font-weight: bold; }
        .btn-delete { color: #c0392b; text-decoration: none; font-weight: bold; margin-left: 10px; }
    </style>
</head>
<body>

<div class="header-info">
    <h2 style="color: white; margin: 0;">Student Management System</h2>
    <p style="margin: 10px 0 0 0;"><strong>Student Name:</strong> Ibrahim Abukar Osman | <strong>ID:</strong> C1221206</p>
</div>

<div class="container">
    <a href="add.php" class="btn-add">+ Add New Student</a>
    <h3>Registered Students List</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM students ORDER BY id DESC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['id']."</td>
                            <td>".$row['name']."</td>
                            <td>".$row['email']."</td>
                            <td>".$row['course']."</td>
                            <td>
                                <a href='edit.php?id=".$row['id']."' class='btn-edit'>Edit</a>
                                <a href='delete.php?id=".$row['id']."' class='btn-delete' onclick='return confirm(\"Ma hubtaa?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No records found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>