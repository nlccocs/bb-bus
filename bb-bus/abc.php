<?php
	$conn = new mysqli("localhost", "root", "", "dbname");
	if($conn->connect_error){
		die("Connection failed: " . $conn->connect_error);
	}

	if($_SERVER["REQUEST_METHOD"] == "POST")
	{
		$fname = $_POST['fname'];
		$email = $_POST['email'];
		$phnum = $_POST['phnum'];
		$dept = $_POST['dept'];
		$des = $_POST['des'];
		$traveldate = $_POST['traveldate'];
		$seat = $_POST['seat'];
	}



echo $sql = "INSERT INTO BUS (fname, email, phnum,dept,des,traveldate,seat)
VALUES ('$fname', '$email', '$phnum', '$dept', '$des', '$traveldate', '$seat')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}


?>