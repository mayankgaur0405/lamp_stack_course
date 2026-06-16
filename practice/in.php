<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<?php

$conn = mysqli_connect("localhost" , "root" , "", "ems2");
$sql = "select * from employees";
$query = mysqli_query($conn, $sql);
?>

<input type = "text" name = "" id = "search" placeholder = "🔍 enter the employee you want to search">
<br>
<br>


<div id="result">
    <table border = 1>
    <th>name</th>
    <th>email</th>
    <th>designation</th>
    <th colspan = 3>actions</th>
    <?php
    while($row = mysqli_fetch_assoc($query)){
         ?>
         <tr>
            <td><?php echo $row['name']?></td>
            <td><?php echo $row['email']?></td>
            <td><?php echo $row['designation']?></td>
            <td><a href = "delete.php?id=<?php echo $row['id']?>">delete</a></td>
            <td>
                <form action="" method = "POST">
                    <button name = 'delete' value = '<?php echo $row['id']?>'>
                    delete
                    </button>
                </form>
            </td>
            <td><a href = "edit.php?id=<?php echo $row['id']?>">edit</a></td>
         </tr> 
         <?php
    }
    ?>
</table>
</div>

<?php

if(isset($_POST['delete'])){

    $id = $_POST['delete'];

    $sql = "DELETE FROM employees WHERE id = $id";

    mysqli_query($conn,$sql);
}

?>


<script>

$document.ready(function(){
    //document jab first time open hoga tb kn kn se function chalenge 
    $('#search').keyup(function(){
          
    let searchText = $(this).value();

    $.ajax({

    //url next file jo search kregi 

    //type

    //data dena search ke liye next file ko

    //success function inner html mein data push

    })

    })
})

</script>