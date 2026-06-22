<?php
namespace victusBo ;

class Logger
{


    public function generateLoginForm(string $action='/', $username=null, $message=null): void{?>
        <form method="post" action="<?php $action ?>" class="victus" id="login-form">
            <div class="error-message" id="error-conn">
                <?php echo $message ?>
            </div>
            <h1 class="title-form">Please Login</h1>
            <div class="form-group">
                <input type="text" name="username" placeholder="username" value="<?php echo $username ?>" autofocus>
                <input type="password" name="password" placeholder="password">
            </div>
            <button type="submit" class="btn-form">LOGIN</button>
        </form>
    <?php
    }

    public function log(string $username, string $password) :array{

        $user = "LouBouWil";
        $pwd = "0000";

        $error = null;
        $nick = null;
        $granted = false;
        if(empty($username)){
            $error = "username is empty";
        }elseif (empty($password)){
            $error = "password is empty";
        }elseif ($user == $username and $pwd == $password){
            $granted = true;
            $nick = htmlspecialchars($user);
        }else{
            $error = "Authentification Failed" ;
        }

        return array(
            'granted' => $granted,
            'nick' => $nick,
            'error' => $error
        );
    }
}
?>