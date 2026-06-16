


<?php

include "./config.php";

$sql = "SELECT * FROM employees";
$query = mysqli_query($conn, $sql);

echo "<select name='employee'>";

echo "<option value=''>Select Option</option>";

while($row = mysqli_fetch_assoc($query))
{
    echo "<option value='" . $row['id'] . "'>"
        . $row['name'] .
        "</option>";
}

echo "</select>";

?>