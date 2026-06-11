<?php
require_once 'config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $name = $conn->real_escape_string($_POST['name']);
 $course = $conn->real_escape_string($_POST['course']);
 $year = (int)$_POST['year'];
 $email = $conn->real_escape_string($_POST['email']);
 $phone = $conn->real_escape_string($_POST['phone']);
 $address = $conn->real_escape_string($_POST['address']);

 if (empty($name) || empty($course) || empty($year) || empty($email) || empty($phone) || empty($address)) {
 $message = '<p style="color:red;">All fields are required.</p>';
 } else {
 $sql = "INSERT INTO students (name, course, year, email, phone, address) VALUES ('$name',
'$course', $year, '$email', '$phone', '$address')";

if ($conn->query($sql)) {
 echo '<p style="color:#007bff; font-size:1.2em;">Student added!</p>';
 header('Refresh: 2; URL=index.php');
 exit;

 } else {
 $message = '<p style="color:red;">Error: ' . $conn->error .
'</p>';
 }
 }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
 
</head>
<body>
 <div class="container">
    <h1>Add New Student</h1>

     <?= $message ?>

    <form method="POST">
    <label>Full Name</label>

    <input type="text" name="name" required placeholder="Angelo fabricate">

 <label>Course</label>
    <select name="course" required>
    <option value="">-- Select Course --</option>
    <option value="BSIT">BSIT</option>
    <option value="BSCS">BSCS</option>
 </select>

 <label>Year Level</label>
    <input type="number" name="year" min="1" max="5" required
placeholder="1-5">
    <label>Email</label>
    <input type="email" name="email" required placeholder="angelofabricante202400636@gmail.com">
    <label>Phone</label>
    <input type="number" name="phone" required placeholder="093654247">
    <label>Address</label>
    <input type="text" name="address" required placeholder="Kabacsanan, Iligan City">

 <button type="submit">Add Student</button>
     <a href="index.php" class="cancel">Cancel</a>
 </form>
 </div>
</body>
</html>
