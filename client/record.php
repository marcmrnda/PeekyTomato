<?php
session_start();
include("connections.php");
$id = $_SESSION["id"];

$records = mysqli_query($con, "SELECT * FROM prediction WHERE user_id='$id'");

if (mysqli_num_rows($records) == 0) {
    $_SESSION["noRecords"] = true;
    header("location:index.php");
}



if (isset($_SESSION["delete_status"])) {
    echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "success",
                title: "Deleted Successfully",
                text: "Prediction Deleted Successfully",
                confirmButtonText: "OK",
                confirmButtonColor: "green",
                background: "#ffd6e0",
                color: "#EF476F",
                iconColor: "green"
            });
        });</script>';
    unset($_SESSION['delete_status']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PeekyTomato</title>
    <link rel="stylesheet" href="./src/output.css" />
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        body {
            background-image: url(./uploads/wall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-color: #ffd6e0;
            height: 30vh;
        }

        /* Custom scrollbar */
        .scrollbar-thin::-webkit-scrollbar {
            width: 8px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 10px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        /* Animation for modal */
        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        #modal {
            background-color: rgba(0, 0, 0, 0.50);
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        #deleteForm::-webkit-scrollbar{
            width: 8px;
            background: transparent;
        }
    </style>
</head>

<body class="bg-pink-200 min-h-screen">
    <?php include("./includes/navbar.php"); ?>

    <!-- Main Container -->
    <div class="flex justify-center items-center p-20 sm:p-6 lg:p-10 mt-[-1rem]">
        <!-- Gallery Container -->
        <div class="w-full max-w-7xl bg-gray-300 border-4 border-[#EF476F] rounded-xl shadow-2xl overflow-hidden">

            <!-- Header Section -->
            <div class="hidden md:flex bg-[#EF476F] px-6 py-8 shadow-2xl justify-center items-center">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white font-quick text-center">
                    Prediction Gallery
                </h1>
            </div>


            <!-- Image Grid Container -->
            <div class="p-4 sm:p-6 h-98 sm:h-[500px] lg:h-[450px] overflow-y-auto scrollbar-thin">
                <div
                    class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4 place-items-center">
                    <?php foreach ($records as $row): ?>
                        <img src="<?php echo $row['image']; ?>"
                            onclick="showModal('<?php echo $row['image']; ?>', '<?php echo $row['prediction']; ?>', '<?php echo $row['confidence']; ?>', '<?php echo $row['loss']; ?>', '<?php echo $row['prediction_id']; ?>')"
                            class="w-24 h-24 sm:w-36 sm:h-36 md:w-40 md:h-40 lg:w-50 lg:h-50 object-cover rounded-xl shadow-lg cursor-pointer transition-all duration-200 hover:scale-105 hover:shadow-xl"
                            alt="Prediction Image" />
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <!-- Close Button -->
        <button id="closeModalBtn" onclick="closeModal()"
            class="absolute top-4 right-4 text-white hover:text-gray-300 transition-colors z-10 cursor-pointer ">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" class="w-6 h-6 sm:w-8 sm:h-8">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Modal Content -->
        <form method="post" id="deleteForm" class="w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <input type="hidden" name="deleteID" id="deleteID">

            <div class="bg-[#ffd6e0] rounded-xl shadow-2xl overflow-hidden modal-enter">
                <!-- Mobile Layout (Stack Vertically) -->
                <div class="block lg:hidden">
                    <!-- Image Section -->
                    <div class="p-4 flex justify-center">
                        <div class="border-2 border-[#EF476F] rounded-lg overflow-hidden shadow-lg">
                            <img id="modalImg" alt="Modal Image" class="w-full max-w-sm h-64 sm:h-80 object-cover" />
                            <button type="submit" name="deleteBtn"
                            class="cursor-pointer w-full max-w-xs bg-[#ef476ebe] hover:bg-[#EF476F] text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                            Delete
                        </button>
                        </div>
                    </div>

                    <!-- Info Section -->
                    <div class="p-4 text-center space-y-4">
                        <p class="text-2xl sm:text-3xl font-bold text-green-600" id="prediction"></p>
                        <p class="text-sm sm:text-base">
                            <strong>Confidence:</strong>
                            <span id="confidence" class="text-green-600 font-semibold"></span>
                        </p>

                        <!-- Probabilities -->
                        <div id="loss" class="space-y-3">
                            <strong class="block text-sm sm:text-base">Probabilities:</strong>
                        </div>

                        
                    </div>
                </div>

                <!-- Desktop Layout (Side by Side) -->
                <div class="hidden lg:flex">
                    <!-- Image Section -->
                    <div class="flex-shrink-0 p-6 flex flex-col gap-2 items-center justify-center">
                         <div class="flex-1 p-6 flex flex-col justify-center space-y-6">
                        <p class="text-4xl font-bold text-green-600 text-center" id="predictionDesktop"></p>
                        <p class="text-lg text-center">
                            <strong>Confidence:</strong>
                            <span id="confidenceDesktop" class="text-green-600 font-semibold"></span>
                        </p>
                        </div>
                        <div class="border-2 border-[#EF476F] rounded-lg overflow-hidden shadow-lg">
                            <img id="modalImgDesktop" alt="Modal Image" class="w-96 h-96 object-cover" />
                            
                        </div>
                        <!-- Delete Button -->
                        <button type="submit" name="deleteBtn"
                            class="cursor-pointer w-full max-w-md mx-auto bg-[#ef476ebe] hover:bg-[#EF476F] text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200">
                            Delete
                        </button>
                    </div>

                    <!-- Info Section -->
                    <div class="flex-1 p-6 flex flex-col justify-center space-y-6">
                        <!-- Probabilities -->
                        <div id="lossDesktop" class="space-y-3">
                            <strong class="block text-lg">Probabilities:</strong>
                        </div>

                        
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Get modal elements
        const modal = document.getElementById("modal");
        const modalImg = document.getElementById("modalImg");
        const modalImgDesktop = document.getElementById("modalImgDesktop");
        const pred = document.getElementById("prediction");
        const predDesktop = document.getElementById("predictionDesktop");
        const conf = document.getElementById("confidence");
        const confDesktop = document.getElementById("confidenceDesktop");
        const loss = document.getElementById("loss");
        const lossDesktop = document.getElementById("lossDesktop");
        const deleteID = document.getElementById("deleteID");
        const deleteForm = document.getElementById("deleteForm");

        function showModal(src, p, c, l, id) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // Set images for both mobile and desktop
            modalImg.src = src;
            modalImgDesktop.src = src;

            // Set prediction text for both layouts
            pred.innerText = p;
            predDesktop.innerText = p;

            // Set confidence for both layouts
            conf.innerText = c;
            confDesktop.innerText = c;

            // Process probabilities
            const losses = l.match(/\d+\.\d+/g) || [];
            const lossesName = l.replace(/[^a-zA-Z]/g, '');
            const lossesNameFilter = [
                lossesName.slice(0, 13),
                lossesName.slice(13, 20),
                lossesName.slice(20, 28),
                lossesName.slice(28, 50),
                lossesName.slice(50, 65)
            ];

            const floatLoss = losses.map(loss => parseFloat(loss));

            let progressBarsHTML = `
    <div class="analysis-card p-3 sm:p-4 w-full">
        <style>
            .confidence-skills {
                position: relative;
                width: 100%;
            }

            .confidence-skills > div {
                width: 100%;
                border-radius: 2px;
                position: relative;
            }

            .confidence-header {
                position: absolute;
                top: -82.5px;
                left: 50%;
                transform: translateX(-50%);
                background: #fff;
                padding: 10px 30px;
                z-index: 2;
                display: flex;
                align-items: center;
                justify-content: space-between;
                color: #EF476F;
                font-weight: 600;
                font-size: 18px;
                text-transform: uppercase;
                border-radius: 4px;
                height: 80px;
                width: 100%;
                max-width: 1100px;
                box-shadow: 0 2px 8px #00000020;
            }

            .confidence-title {
                flex-shrink: 1;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            ul.confidence-list {
                width: 100%;
                position: relative;
                padding: 25px 50px;
                background: linear-gradient(0deg, #EF476F 0 10px, #fff 0 calc(100% - 10px), #EF476F 0 100%);
                list-style: none;
                margin-top: 5rem;
                border-radius: 6px;
            }

            ul.confidence-list:after {
                content: "";
                position: absolute;
                border: 40px solid transparent;
                border-top-color: #fff;
                top: -30px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 0;
                transition: all 0.5s ease;
                filter: drop-shadow(0 11px 0.1px #fff);
            }

            ul.confidence-list:hover:after,
            .confidence-input:checked + .confidence-header + ul.confidence-list:after {
                top: -20px;
                border-top-color: #EF476F;
            }

            ul.confidence-list li {
                margin: 0 0 15px 0;
                padding: 20px 0;
                position: relative;
                font-size: 14px;
                color: #333;
            }

            ul.confidence-list li:before {
                content: "";
                position: absolute;
                background: #eee;
                height: 16px;
                width: 100%;
                left: 0;
                bottom: 0;
                border-radius: 2px;
                border: 1px solid #ccc;
                background: linear-gradient(
                    90deg,
                    #EF476F40 calc(var(--per) * 1% + 4px),
                    #eee calc(var(--per) * 1% + 4px)
                );
            }

            ul.confidence-list li:after {
                content: "";
                height: 11px;
                margin: 0 0 2px 0;
                background: #EF476F;
                position: absolute;
                box-shadow: 0px 0px 10px 1px #EF476F66;
                left: 3px;
                width: 0%;
                bottom: 0;
                transition: all 1.5s ease;
            }

            ul.confidence-list:hover li:after,
            .confidence-input:checked + .confidence-header + ul.confidence-list li:after {
                width: calc(var(--per) * 1% - 2px);
            }

            ul.confidence-list li span {
                font-weight: 500;
                display: block;
                margin-bottom: 5px;
                color: #EF476F;
                position: relative;
            }

            ul.confidence-list li span::after {
                content: attr(data-percent) '%';
                position: absolute;
                right: 0;
                top: 0;
                font-size: 13px;
                font-weight: bold;
                background: #EF476F;
                color: #fff;
                padding: 2px 6px;
                border-radius: 4px;
                min-width: 40px;
                text-align: center;
                animation: bubbleFadeIn 0.6s ease-out;
            }

            @keyframes bubbleFadeIn {
                0% {
                    transform: translateY(10px);
                    opacity: 0;
                }
                100% {
                    transform: translateY(0px);
                    opacity: 1;
                }
            }

            .confidence-input {
                display: none;
            }

            .confidence-label {
                background: #fff;
                position: relative;
                z-index: 2;
                width: 55px;
                height: 55px;
                border-radius: 100%;
                cursor: pointer;
                transition: all 0.5s ease;
                box-shadow: 0 0 0 0 #EF476F;
            }

            .confidence-label:before {
                content: "";
                background: transparent;
                position: absolute;
                top: 12px;
                left: 11px;
                z-index: 2;
                border: 9px solid #EF476F;
                border-top-width: 0;
                border-right-width: 0;
                transform: rotate(-45deg);
                width: 33px;
                height: 22px;
                border-radius: 2px;
                transition: all 0.5s ease;
            }

            .confidence-label:hover {
                box-shadow: 0 0 0 3px #EF476F;
            }

            .confidence-input:checked + .confidence-header .confidence-label {
                box-shadow: 0 0 0 6px #EF476F;
            }

            @media only screen and (max-width: 768px) {
                .confidence-header {
                    font-size: 14px;
                    padding: 6px 12px;
                    flex-direction: column;
                    height: auto;
                    gap: 10px;
                    text-align: center;
                }

                ul.confidence-list {
                    padding: 20px;
                }

                ul.confidence-list li {
                    font-size: 12px;
                    padding: 12px 0;
                }

                ul.confidence-list li span::after {
                    top: -5px;
                    right: -10px;
                    font-size: 11px;
                    padding: 1px 5px;
                }
            }
        </style>

        <div class="confidence-skills">
            <div>
                <input type="checkbox" id="conf-toggle" class="confidence-input" checked>
                <div class="confidence-header">
                    <span class="confidence-title">Confidence Distribution</span>
                    <label for="conf-toggle" class="confidence-label"></label>
                </div>
                <ul class="confidence-list">
`;

            for (let i = 0; i < Math.min(floatLoss.length, lossesNameFilter.length); i++) {
                const percentage = floatLoss[i];
                const label = lossesNameFilter[i];

                progressBarsHTML += `
        <li style="--per: ${percentage}">
            <span data-percent="${percentage}">${label}</span>
        </li>
    `;
            }

            progressBarsHTML += `
                </ul>
            </div>
        </div>
    </div>
`;

            loss.innerHTML = progressBarsHTML;
            lossDesktop.innerHTML = progressBarsHTML;
            deleteID.value = id;
        }

        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Delete form handler
        deleteForm.addEventListener('submit', (e) => {
            e.preventDefault();
            Swal.fire({
                icon: "warning",
                title: "Delete Confirmation",
                text: "Are you sure you want to delete this?",
                confirmButtonText: "Delete",
                confirmButtonColor: "red",
                cancelButtonText: "Cancel",
                cancelButtonColor: "gray",
                background: "#EF476F",
                color: "white",
                iconColor: "orange",
                showCancelButton: true,
                preConfirm: () => {
                    window.location.href = `delete.php?id=${deleteID.value}`;
                }
            });
        });

        // Close modal when clicking outside
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    </script>
</body>

</html>