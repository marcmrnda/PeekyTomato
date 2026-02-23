<?php
session_start();
include("connections.php");

$error = "";
$pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $email = $_POST["email"];
    $password2 = $_POST["Cpassword"];



    $query = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($query) == 1) {
        while ($row = mysqli_fetch_assoc($query)) {
            $db_user = $row["username"];
            $db_email = $row["email"];
            if ($db_user == $username) {
                echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Username Taken Already",
                text: "In our data, your username is already taken please create an unique one!",
                confirmButtonText: "OK",
                confirmButtonColor: "red",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "red",
                iconColor: "red"
            });
        });</script>';

            } 
            
            if ($db_email == $email) {
                echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Email Taken Already",
                text: "In our data, your email is already taken please create an unique one!",
                confirmButtonText: "OK",
                confirmButtonColor: "red",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "red",
                iconColor: "red"
            });
        });</script>';
            }
        }
    } else if ($password2 != $password) {
        echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "Password is different from the Confirm Password!",
                text: "Confirm Password is not the same as Password! Please try again!",
                confirmButtonText: "OK",
                confirmButtonColor: "red",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "red",
                iconColor: "red"
            });
        });</script>';
    } else if (!preg_match_all($pattern, $password2)) {
        $error = "Password Minimum Length should be 8.
                            at least one uppercase letter,
                            at least one lowercase letter,
                            and one digit.";
    } else {
        $passwordInsert = password_hash($password2, PASSWORD_BCRYPT);
        $query = mysqli_query($con, "INSERT INTO `users`(`username`, `email`, `password`) VALUES ('$username','$email','$passwordInsert')");

        $_SESSION["register_status"] = true;
        header("location:login");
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
        <span class="mb-5 mt-2 text-red-600 font-bold"><?php if ($error != "") {
            echo $error;
        } ?></span>
        <article class="shadow-xl h-[680px] w-[400px] bg-[#ef476ebe]  rounded-2xl mt-[-2rem]">
            <div class="flex items-center space-x-5 justify-center mt-[-5rem] mb-12">
                <img class="w-[80%] h-[80%] object-cover" src="./uploads/Logo.svg" alt="pineapple" />
            </div>

            <form class="p-5 flex flex-col gap-3.5 mt-[-10em]" method="post" action="register.php">
                <label for="username" class="font-pop text-[.9rem] text-white">Username:</label>
                <input type="text" name="username" id="username"
                    class="border-2 border-white px-2.5 py-2 w-[100%] rounded-lg outline-white caret-white text-white"
                    required />

                <label for="email" class="font-pop text-[.9rem] text-white">Email Address:</label>
                <input type="email" name="email" id="email"
                    class="border-2 border-white px-2.5 py-2 w-[100%] caret-white outline-white rounded-lg text-white"
                    required />

                <label for="password" class="font-pop text-[.9rem] text-white">Password:</label>
                <input type="password" name="password" id="password"
                    class="border-2 border-white px-2.5 py-2 w-[100%] rounded-lg outline-white caret-white text-white"
                    required />

                <label for="Cpassword" class="font-pop text-[.9rem] text-white">Confirm Password:</label>
                <input type="password" name="Cpassword" id="Cpassword"
                    class="border-2 border-white px-2.5 py-2 w-[100%] rounded-lg outline-white caret-white text-white"
                    required />

                <input type="submit" value="Sign Up"
                    class="mt-5 px-2.5 py-3 w-[100%] bg-green-600 hover:bg-[#ffd6e0] hover:text-green-600 text-white font-pop font-medium rounded-md cursor-pointer" />
            </form>

            <div class="flex items-center justify-center gap-10 mt-4">
                <span class="w-1/5 border-b border-white md:w-1/4"></span>
                <a href="login.php" class="text-xs text-white uppercase hover:font-bold hover:text-green-600">
                    or you login
                </a>
                <span class="w-1/5 border-b border-white md:w-1/4"></span>
            </div>
        </article>


    </main>
</body>
</body>

</html>