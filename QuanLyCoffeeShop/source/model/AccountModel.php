<?php

namespace App\Model;

class AccountModel{
    private $mysqli;

    public function __construct()
    {
        $host = DB_HOST;
        $username = DB_USER;
        $password = DB_PASSWORD;
        $database = DB_NAME;

        $this->mysqli = new \mysqli($host, $username, $password, $database);

        // Check connection
        if ($this->mysqli->connect_error) {
            die("Connection failed: " . $this->mysqli->connect_error);
        }
    }

    public function getAccountByUsername($username){
        $result = $this->mysqli->query("SELECT * FROM mp3app.account where UserName = '$username'");
        return $result->fetch_assoc();
    }

    public function createNewAccount($username, $password, $email, $birthdate, $phoneNumber){
        $username = $this->mysqli->real_escape_string($username);
        $password = $this->mysqli->real_escape_string($password);
        $email = $this->mysqli->real_escape_string($email);
        $birthdate = $this->mysqli->real_escape_string($birthdate);
        $phoneNumber = $this->mysqli->real_escape_string($phoneNumber);
        
        return $this->mysqli->query("INSERT INTO account (username, password, email, birthdate, phonenumber) VALUES ('$username', '$password', '$email', '$birthdate', '$phoneNumber')");
    }
}
?>