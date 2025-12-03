<?php
require_once('connection.php');


class Users extends Dbh
{

    //Singup
    public function signup($id_number, $name, $hashed_password, $course)
    {

        $search = $this->connect()->prepare('SELECT id_number FROM student_tb WHERE id_number = ?');

        $search->bind_param('s', $id_number);
        $search->execute();
        $search->store_result();
        if ($search->num_rows > 0) {
            return 3; //true
        }

        $stmt = $this->connect()->prepare('INSERT INTO student_tb (id_number, name, password, course, s_date_created) VALUES (?,?,?,?, NOW())');

        $stmt->bind_param('ssss', $id_number, $name, $hashed_password, $course);
        $result = $stmt->execute();

        if ($result) {
            return 1; //true
        } else {
            return 2; //error
        }

        return $result;
    }

    //Login
    public function login($id_num, $password)
    {
        session_start();

        $stmt = $this->connect()->prepare("SELECT s_id, id_number, password FROM student_tb WHERE id_number = ?");
        $stmt->bind_param('s', $id_num);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $hashed_password = $row['password'];

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['s_id'] = $row['s_id'];
                    $_SESSION['id_number'] = $row['id_number'];

                    $redirect = '../public/user/home.php';

                    return $redirect;
                } else {
                    return 9;
                }
            }
        } else {
            return 8;
        }
    }

    //Tme_in
    public function timeIn($id_number, $password)
    {
        session_start();

        $search = $this->connect()->prepare("SELECT s_id, password FROM student_tb WHERE id_number = ?");
        $search->bind_param("s", $id_number);
        $search->execute();
        $search->store_result();

        if ($search->num_rows == 0) {
            return 3;
        }

        $search->bind_result($s_id, $hashed_pass);
        $search->fetch();

        if (password_verify($password, $hashed_pass)) {
            $_SESSION['s_id'] = $s_id;
            $_SESSION['id_number'] = $id_number;

            $stmt = $this->connect()->prepare("INSERT INTO logbook (s_id, time_in, date) VALUES (?, NOW(), CURDATE())");
            $stmt->bind_param("i", $s_id);
            $result = $stmt->execute();

            if ($result) {
                return 1;
            } else {
                return 2;
            }
        } else {
            return 4;
        }
    }


    //Time_out
    public function timeOut($id_number, $password)
    {
        session_start();

        $search = $this->connect()->prepare("SELECT s_id, password FROM student_tb WHERE id_number = ?");
        $search->bind_param("s", $id_number);
        $search->execute();
        $search->store_result();

        if ($search->num_rows == 0) {
            return 3;
        }

        $search->bind_result($s_id, $hashed_pass);
        $search->fetch();

        if (password_verify($password, $hashed_pass)) {
            $_SESSION['s_id'] = $s_id;
            $_SESSION['id_number'] = $id_number;

            $stmt = $this->connect()->prepare("UPDATE logbook SET time_out = NOW() WHERE s_id = ? AND date = CURDATE() AND time_out IS NULL
        ");
            $stmt->bind_param("i", $s_id);
            $result = $stmt->execute();

            if ($result) {
                return 1;
            } else {
                return 2;
            }
        } else {
            return 4;
        }
    }

    //
    public function userLogs($id)
    {
        $conn = $this->connect();
        if (!$conn) {
            die("Database connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM student_tb u INNER JOIN logbook o ON o.s_id = u.s_id WHERE u.s_id = ?;";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            die("Query preparation failed: " . $conn->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : null;
    }


}
?>