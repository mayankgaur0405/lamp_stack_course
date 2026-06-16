<?php

include "./config.php";

$search = $_POST['search'];

$sql = "SELECT * FROM employees
        WHERE name LIKE '%$search%'
        OR email LIKE '%$search%'
        OR designation LIKE '%$search%'";

$query = mysqli_query($conn,$sql);
?>
<table border="1">
    <tr>
        <th>name</th>
        <th>email</th>
        <th>designation</th>
        <th colspan="3">actions</th>
    </tr>

<?php
while($row = mysqli_fetch_assoc($query)){
?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['designation']; ?></td>
        <td><a href="delete.php?id=<?php echo $row['id']?>">delete</a></td>
        <td><a href="edit.php?id=<?php echo $row['id']?>">edit</a></td>
    </tr>
<?php
}
?>

</table>

