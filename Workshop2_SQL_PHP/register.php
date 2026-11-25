<?php // register.php
include "dbconnect.php";
if (isset($_POST['submit'])) {
	if (
		empty($_POST['username']) || empty($_POST['password'])
		|| empty($_POST['password2'])
	) {
		echo "All records to be filled in";
		echo "<br />" . "<a href='register.html'>Back to registration</a>";
		exit;
	}
}
$username = $_POST['username'];
$password = $_POST['password'];
$password2 = $_POST['password2'];
$query = 'select * from authorized_users '
	. "where name='$username' ";

$result = $dbcnx->query($query);
if ($result->num_rows > 0) {
	// if they are in the database, register the username
	echo "You are already registered. Please login.";
	echo "<br />" . "<a href='login.html'>Go to login</a>";
	echo "<br />" . "<a href='register.html'>Back to registration</a>";
	exit;
}
// echo ("$username" . "<br />". "$password2" . "<br />");
if ($password != $password2) {
	echo "Sorry, your passwords do not match";
	echo "<br />" . "<a href='register.html'>Back to registration</a>";
	exit;
}
$password = md5($password);
// echo $password;
$sql = "INSERT INTO authorized_users (name, password) 
		VALUES ('$username', '$password')";
//	echo "<br>". $sql. "<br>";
$result = $dbcnx->query($sql);

if (!$result)
	echo "Your query failed.";
else
	echo "Welcome, " . $username . ". You are now registered.";
echo "<br />" . "<a href='login.html'>Login</a>";

?>