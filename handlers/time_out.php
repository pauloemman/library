<?php
include('../classes/client.php');
$clients = new Users();

if (isset($_POST['time_out'])) {

    $id_number = $_POST['id_number'];
    $password = $_POST['password'];

    if ($id_number == '' && $password == '') {
        $response = array(
            'error' => "All fields are empty!"
        );
    } else if ($id_number == '') {
        $response = array(
            'error' => "ID number is empty!"
        );
    } else if ($password == '') {
        $response = array(
            'error' => "Password is empty!"
        );
    } else {

        $result = $clients->timeOut($id_number, $password);

        if ($result === 1) {
            $response = array(
                'success' => "Time-out successful!"
            );
        } else if ($result === 3) {
            $response = array(
                'error' => "ID not found!"
            );
        } else if ($result === 4) {
            $response = array(
                'error' => "Wrong password!"
            );
        } else if ($result === 5) {
            $response = array(
                'error' => "No active time-in today!"
            );
        } else {
            $response = array(
                'error' => "Database error."
            );
        }
    }

    echo json_encode($response);
    exit;
}
?>