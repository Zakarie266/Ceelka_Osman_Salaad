
<?php 

$conn = mysqli_connect(
	"localhost",
	"u682984824_va8Qg",
	'Cw!7vQ#2mL9@xR4$kN8pT6zH',
	"u682984824_WMBVe");

if (!$conn) {
	die("Connection Error ".mysqli_connect_error());
}

$conn->query("SET time_zone = '+03:00'");
$conn->query("SET sql_mode = ''");

?>