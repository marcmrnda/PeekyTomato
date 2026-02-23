<?php
session_start();
include("connections.php");

if(isset($_SESSION["register_status"])) {
     echo'<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "success",
                title: "Registered Successfully",
                text: "Welcome to PeekyTomato, Please login to experience the inevitable!",
                confirmButtonText: "OK",
                confirmButtonColor: "green",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "#EF476F",
                iconColor: "green"
            });
        });</script>';
    unset($_SESSION['register_status']);
}

if(isset($_SESSION["id"])) {
  header("location: index");
}

$error = "";


if($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($con,"SELECT * FROM users WHERE username='$username'");

    while($row = mysqli_fetch_array($query)) {
        $user_id = $row["user_id"];
        $user_name = $row["username"];
        $user_pass = $row["password"];

        if($username == $user_name && password_verify( $password, $user_pass )) {
            $_SESSION["id"] = $user_id;
            $_SESSION["username"] = $user_name;
        
              $_SESSION["login_status"] = true;
              header("location: index");


    } else {
        $error = "Wrong username or password! Please try again!";
    }
}

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeekyTomato</title>
    <link rel="stylesheet" href="./src/output.css">
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
      <script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js
"></script>
    <link href="
https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css
" rel="stylesheet">
</head>
<body>
    <main class="h-screen w-screen bg-[#ffd6e0] flex flex-col justify-center items-center">
      <span class="text-red-600 mb-5"><?php echo $error; ?></span>
    <article class="shadow-xl h-[490px] w-[400px] bg-[#ef476ebe] rounded-2xl">
      <div class="flex items-center space-x-5 justify-center mt-[-5rem] mb-3">
        <img class="w-[80%] h-[80%] object-cover" src="./uploads/Logo.svg" alt="pineapple" />
      </div>

      <form class="p-7 flex flex-col gap-3.5 mt-[-8rem]" method="post" action="login.php">
        <label for="username" class="font-pop text-[.9rem] text-white">Username:</label>
        <input
          type="text"
          name="username"
          id="username"
          class="border-2 border-white px-2.5 py-2 w-[100%] rounded-lg outline-white caret-white text-white"
          required
        />

        <label for="password" class="font-pop text-[.9rem] text-white">Password:</label>
        <input
          type="password"
          name="password"
          id="password"
          class="border-2 border-white px-2.5 py-2 w-[100%] rounded-lg outline-white caret-white text-white"
          required
        />

        <input
          type="submit"
          value="Log In"
          class="mt-5 px-2.5 py-3 w-[100%] bg-green-600 hover:bg-[#ffd6e0] hover:text-black text-white font-pop font-medium rounded-md cursor-pointer"
        />
      </form>

      <div class="flex items-center justify-center gap-10 mt-0.5">
        <span class="w-1/5 border-b border-white md:w-1/4"></span>
        <a href="register.php" class="text-xs text-white uppercase hover:font-bold hover:text-green-600">
          or sign up
        </a>
        <span class="w-1/5 border-b border-white md:w-1/4"></span>
      </div>
    </article>
  </main>
  
</body>
</html>