<?php
include('../classes/client.php');
$clients = new Users();

if (isset($_POST['signup'])) {
    $id_number = $_POST['id_number'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    $course = $_POST['course'];

    //Validations

    if ($id_number == '' && $name == '' && $password == '' && $course == '') {
        $response = array(
            'error' => "All fields are empty empty!",
        );
    } else if ($id_number == '') {
        $response = array(
            'error' => "ID number is empty!",
        );
    } else if ($name == '') {
        $response = array(
            'error' => "Name is empty!",
        );
    } else if ($password == '') {
        $response = array(
            'error' => "Password is empty!",
        );
    } else if ($course == '') {
        $response = array(
            'error' => "Course is empty!",
        );
    } else if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $response = array(
            'error' => "Password must be at least 8 characters long, include at least one uppercase letter and one number.",
        );
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert = $clients->signup($id_number, $name, $hashed_password, $course);
        if ($insert === 1) {
            $response = array(
                'success' => "Data has been inserted successfully!",
            );
        } else if ($insert === 3) {
            $response = array(
                'error' => "ID number already exist",
            );
        } else {
            $response = array(
                'error' => "Database error",
            );
        }
    }

    echo json_encode($response);
    exit;
}

?>