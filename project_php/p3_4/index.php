<?php include "connect.php"; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    // Handle gender checkbox
    if (isset($_POST['gender'])) {
        $gender = implode(", ", $_POST['gender']);
    } else {
        $gender = "None";
    }

    $sql = "INSERT INTO persons 
    (fname, mname, lname, age, gender, address, email, contact)
    VALUES 
    ('$fname','$mname','$lname','$age','$gender','$address','$email','$contact')";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Personal Info</title>
</head>
<body>

<h1>Personal Information Form</h1>

<form method="POST">
<table>
<tr><td>First Name</td><td><input type="text" name="fname" required></td></tr>
<tr><td>Middle Name</td><td><input type="text" name="mname"></td></tr>
<tr><td>Last Name</td><td><input type="text" name="lname" required></td></tr>
<tr><td>Age</td><td><input type="text" name="age" required></td></tr>

<tr>
<td>Gender</td>
<td>
<input type="checkbox" name="gender[]" value="Male"> Male
<input type="checkbox" name="gender[]" value="Female"> Female
</td>
</tr>

<tr><td>Address</td><td><input type="text" name="address" required></td></tr>
<tr><td>Email</td><td><input type="email" name="email" required></td></tr>
<tr><td>Contact</td><td><input type="text" name="contact" required></td></tr>

<tr>
<td></td>
<td>
<input type="submit" value="Submit">
</td>
</tr>
</table>
</form>

<hr>

<h2>List of Registered Persons</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Address</th>
    <th>Email</th>
    <th>Contact</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM persons");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['fname']} {$row['mname']} {$row['lname']}</td>
        <td>{$row['age']}</td>
        <td>{$row['gender']}</td>
        <td>{$row['address']}</td>
        <td>{$row['email']}</td>
        <td>{$row['contact']}</td>
    </tr>";
}
?>

</table>

</body>
</html>