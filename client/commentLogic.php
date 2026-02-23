<?php

session_start();
include("connections.php");

$idses = $_SESSION["id"];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    

    if(isset($_POST['post_id']) && isset($_POST['comment'])) {
        $postID = $_POST['post_id'];
        $comment = $_POST['comment'];

        try {
            mysqli_query($con,"INSERT INTO comments(post_id,user_id,comment) VALUES('$postID','$idses','$comment')");
            header("location:comments?id=$postID") ;
        } catch (\Throwable $th) {
            echo $th->getMessage() ;
        }
    }
}



?>