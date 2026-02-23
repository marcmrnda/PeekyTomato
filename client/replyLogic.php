<?php
session_start();
include("connections.php");

$userIDD = $_SESSION["id"];
$commentID = $_REQUEST["comID"];
$postIDD = $_REQUEST["id"];

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $reply = $_POST["reply"];

    if($reply) { 
        mysqli_query($con, "INSERT INTO reply(comment_id,user_id,reply) VALUES('$commentID','$userIDD','$reply')");
        header("location:comments?id=$postIDD");
    } else {
        echo "error";
    }

    

}



?>