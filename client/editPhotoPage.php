<?php

session_start();

if (empty($_SESSION["id"])) {
    header("location:forbidden");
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
</head>

<body>
    <?php include("./includes/navbar.php"); ?>

    <main class="p-5 bg-[#ffd6e0] min-h-screen flex flex-col  gap-5 items-center justify-center">
        <form id="form" method="post" class="flex flex-col justify-center items-center gap-4 sm:gap-6 md:gap-8"
            enctype="multipart/form-data" action="change_photo.php">
            <!-- Preview Image -->
            <img id="preview" src="" alt="preview"
                class="w-full h-auto mt-5 mb-1 rounded-xl shadow-2xl object-cover hidden" />

            <!-- File Upload Section -->
            <div class="max-w-md w-full mx-auto rounded-lg overflow-hidden md:max-w-xl mt-5">
                <div class="md:flex">
                    <div class="w-full p-3">
                        <div
                            class="relative h-48 rounded-lg border-2 border-[#EF476F] bg-gray-50 flex justify-center items-center shadow-lg hover:shadow-xl transition-shadow duration-300 ease-in-out">
                            <div class="absolute flex flex-col items-center text-center">
                                <span class="block text-gray-500 font-semibold">
                                    Drag & drop your files here
                                </span>
                                <span class="block text-gray-400 font-normal mt-1">
                                    or click to upload
                                </span>
                            </div>
                            <input id="image-input" name="image" class="h-full w-full opacity-0 cursor-pointer"
                                type="file" accept="image/*" required />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <input id="sub" type="submit" value="Change Picture"
                class=" bg-[#ef476ebe] hover:bg-[#EF476F] text-white w-3/4 sm:w-1/2 py-3 rounded transition cursor-pointer" />
        </form>
    </main>

    <script>
        const imageInput = document.getElementById("image-input");
        const preview = document.getElementById("preview");

        imageInput.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove("hidden");
            }
        });

    </script>

</body>

</html>