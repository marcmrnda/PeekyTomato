<?php
session_start();
include('connections.php');


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $file = $_FILES["image"];
    $fileName = $_FILES["image"]['name'];
    $filetmpName = $_FILES["image"]['tmp_name'];
    $fileError = $_FILES["image"]['error'];
    $fileSize = $_FILES['image']['size'];

    $allowedFormat = [".jpeg", ".jpg", ".webp", ".png"];
    $fileFormatArray = explode(".", $fileName);
    $fileFormat = strtolower("." . end($fileFormatArray));

    if ($fileError === 0) {
        if (in_array($fileFormat, $allowedFormat)) {
                $fileUniqueName = uniqid('', true) . $fileFormat;
                $fileDestination = "uploads/" . $fileUniqueName;
                $user_id = $_SESSION["id"];
                $prediction = $_POST["prediction"];
                $confidence = $_POST["confidence"];
                $loss = json_decode($_POST["loss"],true);
                
                if ($user_id && $prediction && $confidence && $loss) {
                    $arr = [];
                    foreach ($loss as $meow):
                    $loser= "{$meow['class']}: {$meow['confidence']}";
                    $arr.array_push($arr, $loser);
                    endforeach;
                    $losses = implode(",", $arr);
                    mysqli_query($con, "INSERT INTO prediction(user_id,image,prediction,confidence,loss) VALUES('$user_id','$fileDestination','$prediction','$confidence','$losses')");
                    move_uploaded_file($filetmpName, $fileDestination);
                    header("location:index");
                    echo json_encode(array('success'=> true,'error'=> false));
                    
                    
                } else {
                    echo json_encode(array('success'=> false,'error'=> true));
                }
                
        } else {
            echo json_encode(array('success'=> true,'error'=> "The file format isn't supported!"));
        }
    } else {
        echo json_encode(array('success'=> true,'error'=> "File had an error on uploading!"));

    }

}
?>