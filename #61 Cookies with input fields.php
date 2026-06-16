<form action=""  method = "POST">
    <input type="text" name = "cookie_val">
    <br>
    <br>
    <button name = "button" value = "set">set cookie</button>
    <br>
    <br>
    <button name = "button" value = "display">display cookie</button>
    <br>
    <br>
    <button name = "button" value = "delete">delete cookie</button>
</form>


<?php

if(isset($_POST['button'])){
    if($_POST['button'] == "set"){
    $val = $_POST['cookie_val'];
    setcookie("user",$val);
    echo "cookie succsfully set";
    }

    if($_POST['button'] == "display"){
        if(isset($_COOKIE['user']))
        echo $_COOKIE['user']." is the value of cookie";
    }

    if($_POST['button'] == "delete"){
        if(isset($_COOKIE['user']))
        setcookie("user",null,-1);
    }
}

?>