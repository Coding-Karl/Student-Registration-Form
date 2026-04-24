<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>
<Center>
<h1>Student Registration Form</h1>
</Center>
<?php
$name = $student_id = $email = $course = $age = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Werte holen
    $name = trim($_POST["name"]);
    $student_id = trim($_POST["student_id"]);
    $email = trim($_POST["email"]);
    $course = $_POST["course"];
    $age = $_POST["age"];

    // Validierung
    if (empty($name)) {
        $errors[] = "Name is required";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }

    if (empty($course)) {
        $errors[] = "Course is required";
    }

    if (empty($age) || $age <= 0) {
        $errors[] = "Age must be greater than 0";
    }

    // Ausgabe
    if (!empty($errors)) {
        echo "<h3 style='color:red;'>Errors:</h3>";
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    } else {
        echo "<h3 style='color:green;'>Student Registered Successfully!</h3>";
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>ID:</strong> $student_id</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Course:</strong> $course</p>";
        echo "<p><strong>Age:</strong> $age</p>";
    }
}
?>

<form method="post" action="">
    <label>Student Name:</label><br>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>

    <label>Student ID:</label><br>
    <input type="text" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

    <label>Course:</label><br>
    <select name="course">
        <option value="">-- Select Course --</option>
        <option value="English" <?php if($course=="English") echo "selected"; ?>>English</option>
        <option value="Biologie" <?php if($course=="Biologie") echo "selected"; ?>>Biologie</option>
        <option value="Math" <?php if($course=="Math") echo "selected"; ?>>Math</option>
        <option value="History" <?php if($course=="History") echo "selected"; ?>>History</option>
    </select><br><br>

    <label>Age:</label>
    <input type="number" name="age" value="<?php echo htmlspecialchars($age); ?>"><br><br>

    <input type="submit" class="btn1" name="submit" value="Register Student">
</form>

<style>
body{
    background:#ADD8E6;
}

.btn1{
  background-image: linear-gradient(92.88deg, #455EB5 9.16%, #5643CC 43.89%, #673FD7 64.72%);
  border-radius: 8px;
  border-style: none;
  color: #FFFFFF;
  cursor: pointer;
  font-size: 16px;
  height: 4rem;
  padding: 0 1.6rem;
}

.btn1:hover {
  box-shadow: rgba(80, 63, 205, 0.5) 0 1px 30px;
}

h1{
  font-family:"Courier New";
  Color:#455EB5;
}
</style>

</body>
</html>