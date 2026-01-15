<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Add Student - Ibrahim Abukar</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f3; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 400px; border-top: 5px solid #27ae60; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; }
        .footer-note { text-align: center; margin-top: 15px; font-size: 12px; color: #888; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>Add New Student</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="course" placeholder="Course Name" required>
        <button type="submit" name="submit">Save Student</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];
        $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green; text-align:center;'>Student added successfully!</p>";
        }
    }
    ?>
    <div class="footer-note">Prepared by: Ibrahim Abukar Osman (C1221206)</div>
    <p style="text-align:center;"><a href="index.php" style="color: #7f8c8d; text-decoration:none;">Back to List</a></p>
</div>

</body>
</html>