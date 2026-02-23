<?php
session_start();

include("connections.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $post = $_POST["post"];
    $file = $_FILES["imagePost"];
    $fileName = $_FILES["imagePost"]['name'];
    $filetmpName = $_FILES["imagePost"]['tmp_name'];
    $fileError = $_FILES["imagePost"]['error'];
    $fileSize = $_FILES['imagePost']['size'];

    $allowedFormat = [".jpeg" ,".jpg", ".webp",".png"];
    $fileFormatArray = explode(".",$fileName);
    $fileFormat = strtolower(".".end($fileFormatArray));

    if($fileError === 0){
        if(in_array($fileFormat,$allowedFormat)){
                $fileUniqueName = uniqid('', true).$fileFormat;
                $fileDestination = "uploads/".$fileUniqueName;
                $user_id = $_SESSION["id"];
                mysqli_query($con,"INSERT INTO posts(user_id,imagePost,post_desc) VALUES ('$user_id','$fileDestination','$post')");
                move_uploaded_file($filetmpName,$fileDestination);
                header("location:post");
                
        }
        else{
            echo "The file format isn't supported!";
        }
    }
    
    else{
        echo "File had an error on uploading!";

    }
    
}

?>