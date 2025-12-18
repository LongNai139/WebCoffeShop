<?php
namespace App\Controller;

use App\Model\AccountModel;
use App\Model\PlaylistModel;
class loginController{
    public function __construct()
    {
        
    }

    public function Login(){
        
            $username = $_POST['username'];
            $password = $_POST['password'];
            session_start();
            $account = (new AccountModel())->getAccountByUsername($username);
            if($account && strcmp($password, $account['password'])==0){
                $playlist = (new PlaylistModel())->getAllPlaylistByAccount($account['idAccount']);
                $_SESSION['user'] = $account;
                $_SESSION['playlists'] = $playlist;
                $_SESSION['flash_message'] = "Login was successful";
                header("Location: /song");
                exit();
            } else {
                $_SESSION['flash_message'] = "Login has failed";
                header("Location: /song");
                exit();
            }
        
    }

    public function Logout(){
        session_start();
        session_unset();
        header("Location: /song");
        exit();
    }

    public function Signin(){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        (new AccountModel())->createNewAccount($username, $password, $email);
        echo "Signin successful";
        sleep(3);
        header("Location: /song");
        exit();
    }
}
?>