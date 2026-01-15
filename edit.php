<?php 
include 'db.php'; 

// 1. Soo qaado xogta ardayga la rabo in la edit-gareeyo
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $row = $result->fetch_assoc();
}

// 2. Update-garee xogta marka badanka la riixo
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Khalad: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Arday | Update Student</title>
    <style>
        /* Guud ahaan muuqaalka bogga */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); /* Midab isku dhafan oo khafiif ah */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Weelka foomka (Form Container) */
        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            border-top: 5px solid #007bff; /* Xariiq buluug ah oo kore */
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 26px;
            font-weight: 600;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        /* Qaybaha wax laga qoro (Inputs) */
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 2px solid #eee;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #007bff;
            outline: none;
            background-color: #f0f7ff;
        }

        /* Badanka (Button) */
        button {
            width: 100%;
            padding: 14px;
            background-color: #007bff; /* Buluug xooggan */
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 123, 255, 0.2);
        }

        button:hover {
            background-color: #0056b3;
            transform: translateY(-2px); /* In yar oo kor u kac ah */
            box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3);
        }

        /* Link-ga dib loogu laabanayo */
        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #e74c3c; /* Casaan digniin ah */
            font-size: 15px;
            font-weight: 500;
        }

        .cancel-link:hover {
            color: #c0392b;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Update Student Info</h2>
        
        <form method="POST">
            <label>Student Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" placeholder="Gali magaca" required>

            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" placeholder="Gali email-ka" required>

            <label>Course Name</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" placeholder="Gali koorsada" required>

            <button type="submit" name="update">Save Changes</button>
        </form>

        <a href="index.php" class="cancel-link">Cancel & Go Back</a>
    </div>

</body>
</html>