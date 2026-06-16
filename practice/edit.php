<?php

$id = $_GET['id'];

$conn = mysqli_connect("localhost" , "root" , "", "ems2");
$sql = "select * from employees where id = $id";
$query = mysqli_query($conn, $sql);

?>

<form action = "" method = "POST">
    <?php
    while($row = mysqli_fetch_assoc($query)){
         ?>
         
            <input type = "text" name = "name" value = "<?php echo $row['name']?>">
            <br>
            <br>
            <input type = "text" name = "email" value = "<?php echo $row['email']?>">
            <br>
            <br>
            <input type = "text" name = "designation" value = "<?php echo $row['designation']?>">
            <br>
            <br>
            <input type = "submit" value = "submit">
         <?php
    }
    ?>
</form>

<?php
if(isset($_POST['name'])){
$setname = $_POST['name'];
$setemail = $_POST['email'];
$setdesignation = $_POST['designation'];
$sql = "update employees set name = '$setname' , email = '$setemail' , designation = '$setdesignation'  where id = $id";
$query = mysqli_query($conn, $sql);
header("Location: index.php");
}
?>
