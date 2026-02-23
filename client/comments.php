<?php
session_start();

$postIDS = $_REQUEST["id"];
include("connections.php");
$id = $_SESSION["id"];


$post = mysqli_query($con, "SELECT 
    users.username, 
    users.profile_pic, 
    posts.post_desc, 
    posts.imagePost, 
    posts.created_time, 
    COUNT(comments.comment) AS 'countComment'
FROM posts
INNER JOIN users ON posts.user_id = users.user_id
LEFT JOIN comments ON posts.post_id = comments.post_id
WHERE posts.post_id = '$postIDS'
GROUP BY 
    users.username, 
    users.profile_pic, 
    posts.post_desc, 
    posts.imagePost, 
    posts.created_time
    ");
$posts = mysqli_fetch_assoc($post);

$comments = mysqli_query(
    $con,
    "SELECT 
    users.username, 
    users.profile_pic,
    comments.comment,
    comments.created_time,
    comments.comment_id,
    comments.post_id
FROM comments
INNER JOIN users ON comments.user_id = users.user_id
WHERE comments.post_id = '$postIDS'
GROUP BY 
    comments.created_time
DESC
    "
);







?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PeekyTomato</title>
    <link rel="stylesheet" href="./src/output.css">
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-down': 'slideDown 0.3s ease-in-out',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                max-height: 0;
                opacity: 0;
            }

            to {
                max-height: 300px;
                opacity: 1;
            }
        }

        .reply-form {
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease-in-out;
            opacity: 0;
        }

        .reply-form.active {
            max-height: 300px;
            opacity: 1;
        }

        @media (max-width: 640px) {
            .reply-form {
                margin-left: -1rem;
                margin-right: -1rem;
                border-radius: 0.75rem;
            }

            /* Ensure text doesn't overflow on very small screens */
            .break-words {
                word-wrap: break-word;
                overflow-wrap: break-word;
                hyphens: auto;
            }

            /* Improve touch targets on mobile */
            button {
                min-height: 44px;
            }

            /* Better spacing for nested replies on mobile */
            .border-l-2 {
                margin-left: 0.5rem;
                padding-left: 0.75rem;
            }
        }

        /* Hide reply forms by default */
        .reply-form {
            display: none;
        }

        .reply-form.show {
            display: block;
        }

        /* Smooth transitions for reply form */
        .reply-form {
            transition: all 0.3s ease-in-out;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
        }

        .reply-form.show {
            opacity: 1;
            max-height: 300px;
        }
        

    </style>
</head>

<body class="bg-[#ffd6e0] min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <a href="post.php" class="p-4 flex justify-start items-center mb-[2rem]"><div class="text-4xl"><</div></a>
        <?php foreach ($post as $row):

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
            } ?>
            <!-- Main Post -->


            <section
                class="bg-white rounded-2xl shadow-xl border border-gray-100 mb-8 overflow-hidden hover:shadow-2xl transition-all duration-300">
                <!-- Post Header -->
                <div class="p-6 md:p-8 border-b border-gray-100">
                    <div class="flex items-center space-x-4 mb-4">
                        <img src="<?php echo $row["profile_pic"]; ?>" alt="Alex Rodriguez"
                            class="w-14 h-14 rounded-full object-cover border-3 border-blue-200 hover:scale-105 transition-transform duration-200">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900"><?php echo $row["username"]; ?></h2>
                            <p class="text-gray-500 text-sm"><?php echo $intervalFormatted; ?></p>
                        </div>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 mt-10">
                        <?php echo $row["post_desc"]; ?>
                    </h3>
                </div>

                <!-- Post Image -->
                <div class="relative h-full">
                    <img src="<?php echo $row["imagePost"]; ?>"
                        alt="Sustainable technology concept with solar panels and wind turbines"
                        class="w-full h-full bg-center bg-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>

                <!-- Post Content -->
                <div class="p-6 md:p-8">

                    <!-- Post Stats -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                        <div class="flex items-center space-x-6 text-sm text-gray-500">
                            <span class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z">
                                    </path>
                                </svg>
                                <span id="commentCount"><?php echo $row["countComment"]; ?> comments</span>
                            </span>
                        </div>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>

        <?php foreach ($comments as $row):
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
            <!-- Comments Section -->
            <!-- Comments Section -->
            <section class="space-y-4 sm:space-y-6" id="commentsContainer">
                <!-- Sample Comment 1 -->
                <article
                    class="mt-5 bg-white rounded-2xl shadow-lg border border-gray-100 p-4 sm:p-6 hover:shadow-xl transition-all duration-300 animate-fade-in">
                    <div class="flex items-start space-x-3 sm:space-x-4">
                        <!-- Profile Picture -->
                        <div class="flex-shrink-0">
                            <img src="<?php echo $row["profile_pic"]; ?>" alt="<?php echo $row["username"]; ?>"
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-gray-200 hover:scale-105 transition-transform duration-200">
                        </div>

                        <!-- Comment Content -->
                        <div class="flex-1 min-w-0">
                            <!-- Header -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-2 mb-2">
                                <h3 class="font-semibold text-gray-900 text-sm sm:text-base truncate">
                                    <?php echo $row["username"]; ?>
                                </h3>
                                <span
                                    class="text-xs sm:text-sm text-gray-500 mt-1 sm:mt-0"><?php echo $intervalFormatted; ?></span>
                            </div>

                            <!-- Comment Text -->
                            <p class="text-gray-700 leading-relaxed mb-4 text-sm sm:text-base break-words">
                                <?php echo $row["comment"]; ?>
                            </p>

                            <!-- Reply Button -->
                            <button
                                class="reply-btn bg-[#FF8282] hover:bg-[#FF6363] text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
                                onclick="toggleReplyForm(this)">
                                Reply
                            </button>

                            <!-- Reply Form -->
                            <div class="reply-form mt-4 p-3 sm:p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <form id="replyForm" class="space-y-3 sm:space-y-4" method="post"
                                    action="replyLogic.php?id=<?php echo $row["post_id"]; ?>&comID=<?php echo $row["comment_id"]; ?>">
                                    <textarea placeholder="Write your reply..." required rows="3"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm resize-none min-h-[80px]"
                                        name="reply"></textarea>
                                    <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                                        <button type="submit"
                                            class="w-full sm:w-auto bg-[#FF8282] hover:bg-[#FF6363] text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                            Post Reply
                                        </button>
                                        <button type="button"
                                            onclick="toggleReplyForm(this.closest('.bg-white').querySelector('.reply-btn'))"
                                            class="w-full sm:w-auto bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-400 transition-colors">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Replies Section -->
                            <?php
                            $commentIDD = $row["comment_id"];
                            $reply = mysqli_query($con, "SELECT 
                    users.username, 
                    users.profile_pic,
                    reply.reply,
                    reply.created_time
                FROM reply
                INNER JOIN users ON reply.user_id = users.user_id
                WHERE reply.comment_id = '$commentIDD'
                GROUP BY 
                    reply.created_time
                    DESC");

                            while ($rows = mysqli_fetch_array($reply)) {
                                $nows = new DateTime();
                                $createdTimes = new DateTime($rows["created_time"]);
                                $intervals = $createdTimes->diff($now);

                                if ($createdTimes > $nows) {
                                    $intervalFormatteds = "just now";
                                } elseif ($intervals->d > 0) {
                                    $intervalFormatteds = $intervals->format('%d day' . ($intervals->d > 1 ? 's' : '') . ' ago');
                                } elseif ($intervals->h > 0) {
                                    $intervalFormatteds = $intervals->format('%h hour' . ($intervals->h > 1 ? 's' : '') . ' ago');
                                } else {
                                    $intervalFormatteds = $intervals->format('%i minute' . ($intervals->i > 1 ? 's' : '') . ' ago');
                                }
                                ?>

                                <!-- Reply Item -->
                                <div class="mt-4 pl-3 sm:pl-6 border-l-2 sm:border-l-3 border-gray-200">
                                    <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-200">
                                        <div class="flex items-start space-x-2 sm:space-x-3">
                                            <!-- Reply Profile Picture -->
                                            <div class="flex-shrink-0">
                                                <img src="<?php echo $rows["profile_pic"]; ?>"
                                                    alt="<?php echo $rows["username"]; ?>"
                                                    class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover border-2 border-gray-200">
                                            </div>

                                            <!-- Reply Content -->
                                            <div class="flex-1 min-w-0">
                                                <!-- Reply Header -->
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:space-x-2 mb-2">
                                                    <h4 class="font-medium text-gray-900 text-xs sm:text-sm truncate">
                                                        <?php echo $rows["username"]; ?>
                                                    </h4>
                                                    <span
                                                        class="text-xs text-gray-500 mt-1 sm:mt-0"><?php echo $intervalFormatteds; ?></span>
                                                </div>

                                                <!-- Reply Text -->
                                                <p class="text-gray-700 text-xs sm:text-sm leading-relaxed break-words">
                                                    <?php echo $rows["reply"]; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </article>
            </section>
        <?php endforeach; ?>


        <!-- New Comment Form -->
        <section
            class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 md:p-8 mb-8 hover:shadow-2xl transition-all duration-300 mt-5">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center">
                <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z">
                    </path>
                </svg>
                Add a Comment
            </h2>
            <form method="post" action="commentLogic.php" id="commentForm" class="space-y-6">
                <div>
                    <label for="commentText" class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                    <textarea id="commentText" name="comment" required rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 hover:shadow-md focus:shadow-lg resize-none"
                        placeholder="Share your thoughts..."></textarea>
                </div>
                <input type="hidden" name="post_id" value="<?php echo $postIDS; ?>">
                <button type="submit"
                    class="bg-[#FF8282] hover:bg-[#FF6363] text-white px-8 py-3 rounded-xl font-medium focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5">
                    Post Comment
                </button>
            </form>
        </section>
    </div>

    <script>
        // Comment submission

        function toggleReplyForm(button) {
            const replyForm = button.nextElementSibling;
            const isVisible = replyForm.classList.contains('show');

            // Hide all other reply forms
            document.querySelectorAll('.reply-form').forEach(form => {
                form.classList.remove('show');
            });

            // Toggle current form
            if (!isVisible) {
                replyForm.classList.add('show');
                // Focus on textarea after animation
                setTimeout(() => {
                    const textarea = replyForm.querySelector('textarea');
                    if (textarea) textarea.focus();
                }, 300);
            }
        }

        // Close reply forms when clicking outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.reply-form') && !e.target.closest('.reply-btn')) {
                document.querySelectorAll('.reply-form').forEach(form => {
                    form.classList.remove('show');
                });
            }
        });


        const replyForm = document.getElementById("replyForm")

        replyForm.addEventListener("submit", function() {
            window.location.reload()
        })


    </script>
</body>

</html>