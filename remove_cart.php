<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

if(isset($_GET['id'])){

$id = $_GET['id'];

$sql = "DELETE FROM cart WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);

if($stmt->execute()){
header("Location: cart.php");
exit();
}else{
echo "Error removing item";
}

}
?>