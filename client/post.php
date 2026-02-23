<?php
session_start();
include("connections.php");

if (empty($_SESSION["id"])) {
    header("location:forbidden");
}

$post = mysqli_query($con, "SELECT 
    users.username, 
    users.profile_pic, 
    posts.post_desc, 
    posts.imagePost, 
    posts.created_time, 
    COUNT(comments.comment) AS 'countComment',
    posts.post_id
FROM posts
INNER JOIN users ON posts.user_id = users.user_id
LEFT JOIN comments ON posts.post_id = comments.post_id
GROUP BY  
    posts.created_time
DESC");
$posts = mysqli_fetch_assoc($post);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeekyTomato</title>
    <link rel="stylesheet" href="./src/output.css">
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url(./uploads/wall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
        }

        /* Custom scrollbar styles for horizontal scroll on desktop */
        .post-card-container::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }

        .post-card-container::-webkit-scrollbar-thumb {
            background-color: #FF6363;
            border-radius: 10px;
        }

        .post-card-container::-webkit-scrollbar-track {
            background: grey;
            border-radius: 10px;
        }

        /* Mobile: Vertical layout */
        @media (max-width: 768px) {
            .post-card-container {
                display: flex;
                flex-direction: column;
                gap: 20px;
                padding: 10px;
                overflow-y: auto;
                overflow-x: hidden;
                margin-top: -15px;
            }

            .post-card {
                width: 100%;
                max-width: none;
                border-radius: 8px;
                flex: none;
            }
        }

        /* Tablet and Desktop: Horizontal layout */
        @media (min-width: 769px) {
            .post-card-container {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                gap: 20px;
                padding: 10px;
                overflow-y: hidden;
                margin-top: -15px;
            }

            .post-card {
                scroll-snap-align: start;
                flex: 0 0 auto;
                border-radius: 8px;
            }
        }

        /* Tablet sizing */
        @media (min-width: 769px) and (max-width: 1024px) {
            .post-card {
                width: 350px;
            }
        }

        /* Desktop sizing */
        @media (min-width: 1025px) {
            .post-card {
                width: 400px;
            }
        }

        /* Large desktop sizing */
        @media (min-width: 1440px) {
            .post-card {
                width: 450px;
            }
        }

        #modal {
            background-color: rgba(0, 0, 0, 0.75);
        }

        /* Responsive modal sizing */
        @media (max-width: 640px) {
            .modal-content {
                margin: 1rem;
                max-width: calc(100% - 2rem);
            }
        }

        /* Responsive button positioning */
        @media (max-width: 640px) {
            .fixed-button {
                bottom: 1rem;
                right: 1rem;
                width: 3rem;
                height: 3rem;
            }
        }

        @media (min-width: 641px) {
            .fixed-button {
                bottom: 1.5rem;
                right: 1.5rem;
                width: 3.5rem;
                height: 3.5rem;
            }
        }
    </style>
</head>

<body class="bg-[#ffd6e0]">
    <!-- Navbar (kept from original) -->
    <?php include("./includes/navbar.php"); ?>

    <div class="con">
        <main class="container mx-auto px-2 sm:px-5 py-4 sm:py-7 relative">
            <div class="post-card-container">
                <?php foreach ($post as $row): ?>
                    <?php
                    $now = new DateTime();
                    $createdTime = new DateTime($row["created_time"]);
                    $interval = $createdTime->diff($now);

                    if ($createdTime > $now) {
                        $intervalFormatted = "just now";
                    } elseif ($interval->d > 0) {
                        $intervalFormatted = $interval->format('%d day' . ($interval->d > 1 ? 's' : '') . ' ago');
                    } elseif ($interval->h > 0) {
                        $intervalFormatted = $interval->format('%h hour' . ($interval->h > 1 ? 's' : '') . ' ago');
                    } else {
                        $intervalFormatted = $interval->format('%i minute' . ($interval->i > 1 ? 's' : '') . ' ago');
                    }
                    ?>
                    <!-- Post Card -->
                    <div class="bg-white rounded-xl shadow-2xl p-4 sm:p-5 flex flex-col transform transition-all duration-300 hover:scale-105 post-card">
                        <!-- User Info with Three-Dot Menu -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <img src="<?php echo $row["profile_pic"]; ?>" alt="User Avatar"
                                    class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
                                <div>
                                    <p class="text-gray-800 font-semibold text-sm sm:text-base"><?php echo $row["username"]; ?></p>
                                    <p class="text-gray-500 text-xs sm:text-sm">Posted <span><?php echo $intervalFormatted; ?></span></p>
                                </div>
                            </div>
                            <div class="text-gray-500 cursor-pointer">
                                <button class="hover:bg-gray-50 rounded-full p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor">
                                        <circle cx="12" cy="7" r="1" />
                                        <circle cx="12" cy="12" r="1" />
                                        <circle cx="12" cy="17" r="1" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Post Content -->
                        <div class="space-y-4">
                            <!-- Message -->
                            <p class="text-gray-800 text-sm sm:text-base">
                                <?php echo $row["post_desc"]; ?>
                            </p>

                            <!-- Image -->
                            <div class="h-48 sm:h-64 md:h-80 lg:h-96 w-full overflow-hidden rounded-md cursor-pointer">
                                <img src="<?php echo $row["imagePost"]; ?>" alt="Post Image"
                                    class="w-full h-full object-cover transition-transform duration-300 hover:scale-110" 
                                    onclick='showModal("<?php echo $row['imagePost']; ?>")'>
                            </div>

                            <!-- Interactions -->
                            <div class="flex flex-col sm:flex-row items-center justify-between text-gray-500 gap-3 sm:gap-0">
                                <a href="comments.php?id=<?php echo $row["post_id"] ?>?"
                                    class="flex items-center space-x-2 hover:bg-gray-100 p-2 rounded-full w-full sm:w-auto justify-center sm:justify-start">
                                    <svg class="w-5 h-5 text-[#FF8282] hover:text-[#FF6363]" viewBox="0 0 24 24"
                                        fill="currentColor">
                                        <path
                                            d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22Z" />
                                    </svg>
                                    <span class="text-sm"><?php echo $row["countComment"]; ?> Comments</span>
                                </a>
                                <button data-post-id="<?php echo $row['post_id']; ?>"
                                    class="openCommentModal bg-[#FF8282] hover:bg-[#FF6363] text-white text-sm px-4 py-2 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
                                    Write Comment
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Fixed Plus Button -->
            <button id="openModalBtn"
                class="fixed fixed-button bg-[#FF8282] hover:bg-[#FF6363] text-white rounded-full flex items-center justify-center shadow-lg cursor-pointer transition-all z-40">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6 md:h-8 md:w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
            </button>

            <!-- New Post Modal -->
            <div id="newPostModal"
                class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
                <div class="bg-white rounded-lg w-full max-w-sm sm:max-w-md p-4 sm:p-6 relative modal-content">
                    <!-- Close Button -->
                    <button id="closeModalBtn"
                        class="absolute top-3 right-3 sm:top-4 sm:right-4 text-gray-500 hover:text-gray-800 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <h2 class="text-lg sm:text-xl font-bold mb-4 text-center">Create New Post</h2>
                    <form method="POST" enctype="multipart/form-data" id="newPost">
                        <div class="space-y-4">
                            <input
                                class="w-full h-20 sm:h-30 p-3 text-sm border border-gray-300 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Write your post description here..." type="text" name="post" required>

                            <img id="preview" src="" alt="preview"
                                class="w-full h-auto mt-1 mb-2 rounded-xl shadow-2xl object-cover hidden" />
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                <input type="file" id="imageUpload" accept="image/*" class="hidden" required
                                    name="imagePost">
                                <label for="imageUpload" class="cursor-pointer flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-xs sm:text-sm text-gray-500">Click to upload image</span>
                                </label>
                            </div>

                            <!-- Post Button -->
                            <input type="submit" value="Post"
                                class="w-full bg-[#FF8282] hover:bg-[#FF6363] text-white py-2 rounded-lg transition-colors text-center cursor-pointer">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Comment Modal -->
            <div id="commentModal"
                class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
                <div class="bg-white rounded-lg w-full max-w-sm sm:max-w-md p-4 sm:p-6 relative modal-content">
                    <!-- Close Button -->
                    <button id="closeCommentModalBtn"
                        class="absolute top-3 right-3 sm:top-4 sm:right-4 text-gray-500 hover:text-gray-800 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <h2 class="text-lg sm:text-xl font-bold mb-4 text-center">Write a Comment</h2>
                    <form method="POST" id="commentForm">
                        <div class="space-y-4">
                            <textarea name="comment" rows="4"
                                class="w-full p-3 text-sm border border-gray-300 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Type your comment here..." required></textarea>

                            <!-- Hidden input for post ID -->
                            <input type="hidden" name="post_id" id="commentPostId">

                            <!-- Submit Button -->
                            <input type="submit" value="Submit Comment"
                                class="w-full bg-[#FF8282] hover:bg-[#FF6363] text-white py-2 rounded-lg transition-colors cursor-pointer">
                        </div>
                    </form>
                </div>
            </div>

        </main>

        <div id="modal" class="hidden fixed inset-0 items-center justify-center z-50">
            <button onclick="closeModal()"
                class="absolute top-4 right-4 text-white hover:text-gray-300 cursor-pointer z-60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-8 sm:w-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <img id="modalImg" alt="Modal Image" class="max-w-[90vw] max-h-[90vh] object-contain" />
        </div>
    </div>

    <script>
        // Modal Toggle Functionality
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const newPostModal = document.getElementById('newPostModal');

        openModalBtn.addEventListener('click', () => {
            newPostModal.classList.remove('hidden');
            newPostModal.classList.add('flex');
        });

        closeModalBtn.addEventListener('click', () => {
            newPostModal.classList.add('hidden');
            newPostModal.classList.remove('flex');
        });

        // Close modal if clicking outside the modal content
        newPostModal.addEventListener('click', (e) => {
            if (e.target === newPostModal) {
                newPostModal.classList.add('hidden');
                newPostModal.classList.remove('flex');
            }
        });

        const newPost = document.getElementById('newPost')

        newPost.addEventListener('submit', async (e) => {
            e.preventDefault()
            newPostModal.classList.add('hidden');
            newPostModal.classList.remove('flex');
            const formData = new FormData(newPost)

            try {
                const response = await fetch("http://localhost/Finals/client/postLogic.php",
                    {
                        method: "POST",
                        body: formData,
                    })

                const result = await response.text();
                console.log(result);

            } catch (error) {
                console.log(error)
            }
            window.location.reload()
        });

        const commentModal = document.getElementById('commentModal');
        const closeCommentModalBtn = document.getElementById('closeCommentModalBtn');
        const commentForm = document.getElementById('commentForm');
        const commentPostId = document.getElementById('commentPostId');
        const imageUpload = document.getElementById("imageUpload")

        document.querySelectorAll('.openCommentModal').forEach(button => {
            button.addEventListener('click', () => {
                const postId = button.getAttribute('data-post-id');
                commentPostId.value = postId;
                commentModal.classList.remove('hidden');
                commentModal.classList.add('flex');
            });
        });

        closeCommentModalBtn.addEventListener('click', () => {
            commentModal.classList.add('hidden');
            commentModal.classList.remove('flex');
        });

        commentModal.addEventListener('click', (e) => {
            if (e.target === commentModal) {
                commentModal.classList.add('hidden');
                commentModal.classList.remove('flex');
            }
        });

        commentForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            commentModal.classList.add('hidden');
            commentModal.classList.remove('flex');

            const formData = new FormData(commentForm);

            try {
                const response = await fetch("http://localhost/Finals/client/commentLogic.php", {
                    method: "POST",
                    body: formData,
                });

                const result = await response.text();
                console.log(result);

                // Optionally refresh or alert user
            } catch (error) {
                console.error(error);
            }

            window.location.reload()
        });

        imageUpload.addEventListener("change", function () {
            const file = this.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove("hidden");
            }
        });

        // Get the modal by id
        var modal = document.getElementById("modal");

        // Get the modal image tag
        var modalImg = document.getElementById("modalImg");

        function showModal(src) {
            modal.classList.remove('hidden');
            modal.classList.add('flex')
            modalImg.src = src
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex')
        }
    </script>
</body>

</html>