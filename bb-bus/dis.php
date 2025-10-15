<?php
$conn = new mysqli("localhost", "root","", "dbname");
	if($conn->connect_error){
		die("Connection failed: " . $conn->connect_error);
	}


$sql = "select * from bus";
$result = $conn->query($sql);
?>
<table border="5">
<tr>
<td>fname</td>
<td>email</td>
<td>phnum</td>
<td>dept</td>
<td>des</td>
<td>traveldate</td>
<td>seat</td>
</tr>
<?php
while ($row = $result->fetch_assoc())
{
?>
<tr>
<td> <?php echo $row['fname'];?> </td>
<td> <?php echo $row['email'];?> </td>
<td> <?php echo $row['phnum'];?> </td>
<td> <?php echo $row['dept'];?> </td>
<td> <?php echo $row['des'];?> </td>
<td> <?php echo $row['traveldate'];?> </td>
<td> <?php echo $row['seat'];?> </td>
</tr>
<?php
}

?>
</table>
