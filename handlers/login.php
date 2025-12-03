<?php
include('../Classes/Client.php');
$clients = new Users();

if (isset($_POST['login'])) {
    $id_num = $_POST['login_id'];
    $login_password = $_POST['login_password'];

    //Validations
    if ($login_password == '' && $id_num == '') {
        $response = array(
            'error' => "Email and Password is empty!",
        );
    } else if ($id_num == '') {
        $response = array(
            'error' => "Email is empty!",
        );
    } else if ($login_password == '') {
        $response = array(
            'error' => "Password is empty!",
        );
    } else if (strlen($login_password) < 8 || !preg_match('/[A-Z]/', $login_password) || !preg_match('/[0-9]/', $login_password)) {
        $response = array(
            'error' => "Password must be at least 8 characters long, include at least one uppercase letter and one number.",
        );
    } else {
        $login = $clients->login($id_num, $login_password);

        if ($login == 9) {
            $response = array(
                'error' => "Database error!",
            );
        } else if ($login === 8) {
            $response = array(
                'error' => "User not found",
            );
        } else {
            $response = array(
                'redirect' => $login
            );
        }
    }

    echo json_encode($response);
    exit;
}

?>
