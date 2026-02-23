<?php
session_start();
include("connections.php");

$deleteid = $_REQUEST["id"];
$userIDD = $_SESSION["id"];

echo $deleteid;


if($deleteid) {

    mysqli_query($con,"DELETE FROM prediction WHERE prediction_id='$deleteid' AND user_id='$userIDD'");
    $postsss = mysqli_query($con,"SELECT * FROM prediction WHERE prediction_id='$deleteid'");
    $posp = mysqli_fetch_array($postsss);
    echo $posp["prediction"];
    $_SESSION["delete_status"] = true;
    header("location:record");
}