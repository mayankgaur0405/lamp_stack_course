<?php

setcookie("fruit","apple",time()+(86400));
if(isset($_COOKIE['fruit'])){
    echo "current fruit cookies is ".($_COOKIE['fruit']);
}else{
    echo "cookie fruit not set !!";
}

echo "<br>";

setcookie("phone","iphone",time()+(86400));
if(isset($_COOKIE['phone'])){
    echo "current phone cookie is ".($_COOKIE['phone']);
}else{
    echo "current phone cookie not set";
}

?>

<br>

<?php

setcookie("sector69","sudhanshu",time()+(86400));
if(isset($_COOKIE['sector69'])){
    echo "current sector69 cookie is ".($_COOKIE['sector69']);
}else{
    echo "current sector69 cookie not set";
}
?>

<br>

<?php

print_r($_COOKIE['fruit']);

?>