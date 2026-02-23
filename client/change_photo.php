<?php
session_start();

include("connections.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $file = $_FILES["image"];
    $fileName = $_FILES["image"]['name'];
    $filetmpName = $_FILES["image"]['tmp_name'];
    $fileError = $_FILES["image"]['error'];
    $fileSize = $_FILES['image']['size'];

    $allowedFormat = [".jpeg" ,".jpg", ".webp",".png"];
    $fileFormatArray = explode(".",$fileName);
    $fileFormat = strtolower(".".end($fileFormatArray));

    if($fileError === 0){
        if(in_array($fileFormat,$allowedFormat)){
                $fileUniqueName = uniqid('', true).$fileFormat;
                $fileDestination = "uploads/".$fileUniqueName;
                $user_id = $_SESSION["id"];
                mysqli_query($con,"UPDATE users SET profile_pic='$fileDestination' WHERE user_id='$user_id'");
                move_uploaded_file($filetmpName,$fileDestination);
                header("location:index");
                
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