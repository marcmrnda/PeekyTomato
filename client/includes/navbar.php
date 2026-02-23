<?php
include("connections.php");
$userID = $_SESSION["id"];

$pfp = mysqli_query($con, "SELECT profile_pic FROM users WHERE user_id='$userID'");
$pfps = mysqli_fetch_array($pfp);


?>
        <nav class="bg-[#EF476F] p-2 border-b-3 border-[brown]">
            <main class="flex justify-between items-center max-w-screen-xl mx-auto">

                <!-- Logo and Nav -->
                <div class="flex items-center gap-5">
                    <button id="hamburger" class="md:hidden flex items-center text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                    <img src="./uploads/Logo.svg" alt="Logo" class="w-35 h-20 object-cover relative">
                    <div class="hidden md:flex gap-2">
                        <ul class="flex gap-2">
                            <li><a href="index" id="nav-item"
                                    class="text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31] font-quick">Classify</a>
                            </li>
                            <li><a href="record" id="nav-item"
                                    class="nav-item text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31] font-quick">Records</a>
                            </li>
                            <li><a href="post" id="nav-item"
                                    class="nav-item text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31] font-quick">Posts</a>
                            </li>
                            <li><a href="support" id="nav-item"
                                    class="nav-item text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31] font-quick">Support</a>
                            </li>
                             <li><a href="./landing/index" id="nav-item"
                                    class="nav-item text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31] font-quick">About</a>
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Avatar Section -->
                <div class="relative mr-4">
                    <button id="avatarButton" class="focus:outline-none">
                        <img src="<?php echo $pfps["profile_pic"]; ?>" alt="User Avatar"
                            class="h-10 w-10 rounded-full object-cover border border-gray-300" />
                    </button>

                    <!-- Popover -->
                    <div id="popoverMenu" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20">
                        <ul class="py-1 text-gray-700">
                            <li><a href="./editPhotoPage" class="block px-4 py-2 hover:bg-gray-100">Change Profile
                                    Pic</a></li>
                            <li>
                                <hr class="my-1 border-gray-200">
                            </li>
                            <li><a href="./logout" class="block px-4 py-2 hover:bg-gray-100">Sign Out</a></li>
                        </ul>
                    </div>
                </div>
            </main>
        </nav>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden bg-[#FF6363] absolute z-10 top-20 left-0 w-full hidden">
            <ul class="flex flex-col items-center gap-2 p-4">
                <li><a href="index" class="nav-item text-white font-semibold px-4 py-2 rounded-md">Classify</a></li>
                <li><a href="record" id="nav-item"
                        class="nav-item text-gray-300 hover:text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31]">Records</a>
                </li>
                <li><a href="post" id="nav-item"
                        class="nav-item text-gray-300 hover:text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31]">Posts</a>
                </li>
                <li><a href="support" id="nav-item"
                        class="nav-item text-gray-300 hover:text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31]">Support</a>
                </li>
                <li><a href="./landing/index" id="nav-item"
                        class="nav-item text-gray-300 hover:text-white font-semibold px-4 py-2 rounded-md hover:bg-[#ededed31]">About</a>
                </li>
            </ul>
        </div>


    <!-- JavaScript -->
    <script>
        // Toggle Mobile Menu
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        hamburger.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Avatar Button Popover Logic
        const avatarButton = document.getElementById('avatarButton');
        const popoverMenu = document.getElementById('popoverMenu');

        avatarButton.addEventListener('click', (event) => {
            event.stopPropagation(); // Prevent immediate closing
            popoverMenu.classList.toggle('hidden');
        });

        document.addEventListener('click', (event) => {
            if (!avatarButton.contains(event.target) && !popoverMenu.contains(event.target)) {
                popoverMenu.classList.add('hidden');
            }
        });

        // Highlight active nav items
        document.addEventListener('DOMContentLoaded', () => {
            const navItems = document.querySelectorAll('#nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', function () {
                    navItems.forEach(nav => {
                        nav.classList.remove('text-white bg-[#FF6363]');
                        nav.classList.add('text-gray-300');
                    });
                    this.classList.add('text-white bg-[#FF6363]');
                    this.classList.remove('text-gray-300');
                });
            });
        });
    </script>
