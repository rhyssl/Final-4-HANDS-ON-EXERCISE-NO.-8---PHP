<?php
include "config/database.php";
include "models/Faculty.php";

$model = new Faculty($conn);

// CREATE
if (isset($_POST['submit'])) {

    if (
        empty($_POST['fname']) ||
        empty($_POST['lname']) ||
        empty($_POST['age']) ||
        empty($_POST['salary'])
    ) {
        echo "Please fill all required fields!";
    } else {

        $data = [
            "fname" => $_POST['fname'],
            "mname" => $_POST['mname'],
            "lname" => $_POST['lname'],
            "age" => $_POST['age'],
            "gender" => $_POST['gender'],
            "address" => $_POST['address'],
            "position" => $_POST['position'],
            "salary" => $_POST['salary']
        ];

        $model->create($data);
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $model->delete($_GET['delete']);
}

// READ
$result = $model->getAll();
?>