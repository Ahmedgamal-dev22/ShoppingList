<?php

namespace App;

class Authenticate
{
    public function signUp(): void
    {
        if (isset($_POST['signUpBtn'])) {
            
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            if ($password != $confirmPassword) {
                Alert::printMessage("Passwords do not match", "danger");
                return;
            }
            $myDB = new DB();
            $insertQuery = "INSERT INTO `user` VALUES (NULL,?,?,?);";
            $stmtObj = $myDB->connection->prepare($insertQuery);
            $stmtObj->bind_param('sss', $username, $email, $hashedPassword);
            $checkQuery = $stmtObj->execute();
            if ($checkQuery) {
                Alert::printMessage("Sign up successful", "success");
            } else {
                Alert::printMessage("Sign up failed", "danger");
            }
        }
    }

    public function signIn()
    {
        if (!isset($_POST['signInBtn'])) {
            return;
        }
        $email = $_POST['email'];
        $password = $_POST['password'];
        $myDB = new DB();
        $selectQuery = "SELECT * FROM `user` WHERE email = ?;";
        $stmtObj = $myDB->connection->prepare($selectQuery);
        $stmtObj->bind_param('s', $email);
        $check = $stmtObj->execute();
        if (!$check) {
            Alert::printMessage("Sign in failed please try again", "danger");
        }
        $resObj = $stmtObj->get_result();
        if ($resObj->num_rows == 0) {
            Alert::printMessage("email is incorrect", "danger");
            return;
        }
        $myRecord = $resObj->fetch_assoc();
        if (!password_verify($password, $myRecord['password'])) {
            Alert::printMessage("Password is incorrect", "danger");
            return;
        }
        $_SESSION['User_ID'] = $myRecord['id'];
        $_SESSION['username'] = $myRecord['name'];
        header('location: index.php');
    }

    public function logOut()
    {
        if (isset($_GET['logOut'])) {
            session_destroy();
            header('location: SignIn.php');
        }
    }

    public function checkAuth()
    {
        return isset($_SESSION['User_ID']);
    }

    public function redirectIfAuth()
    {
        if ($this->checkAuth()) {
            header('location: index.php');
        }
    }

    public function redirectIfNotAuth()
    {
        if (!$this->checkAuth()) {
            header('location: signIn.php');
        }
    }
}
