<?php

session_start();

if (empty($_SESSION["id"])) {
    header("location:forbidden");
}

if (isset($_SESSION["login_status"])) {
    echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "success",
                title: "Login Successfully",
                text: "Welcome to PeekyTomato, Classify your tomato leaf to avoid and solutionize their disesases",
                confirmButtonText: "OK",
                confirmButtonColor: "green",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "#EF476F",
                iconColor: "green"
            });
        });</script>';
    unset($_SESSION['login_status']);
}

if (isset($_SESSION["noRecords"])) {
    echo '<script>document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: "error",
                title: "No Records Found",
                text: "No Records yet to see",
                confirmButtonText: "OK",
                confirmButtonColor: "green",
                confirmButtonTextColor: "black",
                background: "#ffd6e0",
                color: "#EF476F",
                iconColor: "red"
            });
        });</script>';
    unset($_SESSION["noRecords"]);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>PeekyTomato</title>
    <link rel="stylesheet" href="./src/output.css">
    <link rel="shortcut icon" href="./uploads/Favicon.svg" type="image/*">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">

    <!-- JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>




    <style>
        #contain {
            background-image: url(./uploads/wall.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            height: 87vh;
        }

        @media (max-width: 768px) {
            #contain {
                background-attachment: scroll;
                height: 100vh;
            }
        }

        /* GradCAM Heatmap Overlay Styling */
        .gradcam-overlay {
            position: relative;
            display: flex;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(239, 71, 111, 0.2);
            border: 2px solid rgba(239, 71, 111, 0.3);
        }

        .gradcam-heatmap {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.6;
            mix-blend-mode: multiply;
            border-radius: 10px;
        }

        .gradcam-original {
            display: block;
            border-radius: 10px;
        }

        /* Cropped Image Preview Styling */
        .crop-preview-container {
            position: relative;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .crop-preview-container:hover {
            border-color: #EF476F;
            transform: scale(1.02);
        }

        .crop-indicator {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(239, 71, 111, 0.9);
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .normal-indicator {
            position: absolute;
            top: 8px;
            right: 0;
            background: rgba(239, 71, 111, 0.9);
            color: white;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Enhanced Image Analysis Cards */
        .analysis-card {
            background: white;
            margin-top: 2rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(239, 71, 111, 0.2);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(239, 71, 111, 0.1);
            transition: all 0.3s ease;
        }

        .analysis-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(239, 71, 111, 0.15);
        }

        /* GradCAM Toggle Button */
        .gradcam-toggle {
            background: linear-gradient(135deg, #ef476ebe, #EF476F);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .gradcam-toggle:hover {
            background: linear-gradient(135deg, #EF476F, #d63384);
            transform: scale(1.05);
        }

        .gradcam-toggle.active {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        /* Image Comparison Slider */
        .image-comparison {
            position: relative;
            display: inline-block;
            border-radius: 12px;
            overflow: hidden;
        }

        .comparison-slider {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 4px;
            background: rgba(239, 71, 111, 0.3);
            border-radius: 2px;
            cursor: pointer;
        }

        .slider-handle {
            position: absolute;
            top: -6px;
            width: 16px;
            height: 16px;
            background: #EF476F;
            border-radius: 50%;
            cursor: grab;
            box-shadow: 0 2px 8px rgba(239, 71, 111, 0.4);
        }

        .slider-handle:active {
            cursor: grabbing;
        }

        #results::-webkit-scrollbar {
            width: 8px;
            background: transparent;
        }

        #fileUploadss{
            background: white;
        }


    
    </style>

</head>

<body class="min-h-screen bg-gray-100">
    <?php include("./includes/navbar.php") ?>

    <div id="contain" class="border-2 border-[brown] p-2 sm:p-4 lg:p-20 h-full">
        <main
            class="p-2 sm:p-3 lg:p-5 bg-[#ffd6e0] h-[calc(100vh-2rem)] sm:h-[calc(100vh-4rem)] lg:h-[calc(100vh-8rem)] flex flex-col lg:flex-row gap-2 lg:gap-4 items-stretch justify-center border-2 border-[brown] lg:mt-[-4rem] rounded-xl overflow-hidden">

            <!-- Left side: Form -->
            <div class="w-full lg:w-1/2 flex justify-center items-center order-2 lg:order-1 h-full">
                <form id="form" method="post"
                    class="flex flex-col justify-center items-center gap-2 sm:gap-4 w-full max-w-sm lg:max-w-md h-full py-2 "
                    enctype="multipart/form-data">

                    <!-- File Upload Section with Crop Preview -->
                    <div id="fileUploadss" class="w-full mx-auto rounded-lg overflow-hidden flex-1 flex-col justify-center items-center ">

                        <div id="preview-container"
                            class="crop-preview-container w-full max-w-xs sm:max-w-sm lg:max-w-md xl:max-w-lg h-32 sm:h-40 lg:h-48 xl:h-56 rounded-lg hidden justify-center items-center">
                            <img id="preview" src="" alt="preview" class="w-full h-full rounded-lg object-cover" />
                        </div>



                        <div class="w-full p-2 sm:p-4">
                            <div id="container-lala"
                                class="relative h-32 sm:h-40 lg:h-48 xl:h-56 rounded-lg mt-30 flex flex-col justify-center items-center transition-shadow duration-300 ease-in-out hover:shadow-md">

                                <div class="flex items-center text-center p-2">
                                    <!-- Cropped Preview (will be populated via JavaScript) -->
                                    <div id="cropped-preview-container"
                                        class="crop-preview-container w-24 h-24 sm:w-36 sm:h-36 lg:w-50 lg:h-50 rounded-lg hidden mt-2">
                                        <img id="cropped-preview" src="" alt="cropped preview"
                                            class="w-full h-full rounded-lg object-cover" />
                                        <div class="crop-indicator">Cropped</div>
                                    </div>
                                    <span id="upload-text"
                                        class="text-gray-500 font-semibold text-xs sm:text-sm lg:text-base flex flex-col">
                                        Drag & drop your files here
                                        <span id="upload-subtext" class="block text-gray-400 font-normal mt-1 text-xs">
                                            or click to upload
                                        </span>
                                    </span>

                                </div>
                                <input id="image-input" name="image"
                                    class="absolute inset-0 h-100 w-100 object-fill opacity-0 cursor-pointer"
                                    type="file" accept="image/*" required />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 w-full justify-center px-2 sm:px-4 ">
                        <input id="sub" type="submit" value="Predict"
                            class="bg-[#ef476ebe] hover:bg-[#EF476F] text-white w-full sm:w-32 lg:w-40 py-2 sm:py-3 rounded transition cursor-pointer font-semibold text-xs sm:text-sm lg:text-base" />
                        <button id="crop-btn" type="button"
                            class="hidden bg-[#EF476F] hover:bg-[#ef476ebe] text-white w-full sm:w-32 lg:w-40 py-2 sm:py-3 rounded transition cursor-pointer font-semibold text-xs sm:text-sm lg:text-base">
                            Crop
                        </button>
                        <button id="reset-btn" type="button"
                            class="bg-gray-500 hover:bg-gray-600 text-white w-full sm:w-32 lg:w-40 py-2 sm:py-3 rounded transition cursor-pointer font-semibold text-xs sm:text-sm lg:text-base">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right side: Results with GradCAM -->
            <div class="w-full lg:w-1/2 flex justify-center items-center order-1 lg:order-2 h-full overflow-hidden">
                <div id="result-container"
                    class="w-full h-full flex justify-center items-center p-2 sm:p-4 overflow-auto">
                    <div id="results"
                        class="w-full flex flex-col justify-center items-center gap-3 sm:gap-5 max-h-full overflow-auto">
                        <!-- Typewriter Trivia will be displayed here -->
                        <div class="text-center max-w-full">
                            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#EF476F] mb-2 sm:mb-4">🍅 Tomato
                                and Tomato
                                Leaf Facts</h3>
                            <div id="trivia-container" class="bg-white/50 rounded-lg p-3 sm:p-4 lg:p-6 shadow-lg">
                                <p id="trivia-text"
                                    class="text-gray-700 text-xs sm:text-sm lg:text-base font-medium min-h-[2rem] sm:min-h-[3rem] flex items-center justify-center text-center leading-relaxed">
                                    <!-- Typewriter text will appear here -->
                                </p>
                            </div>
                            <div class="flex justify-center mt-2 sm:mt-4 gap-2">
                                <div id="dot-1" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30">
                                </div>
                                <div id="dot-2" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30">
                                </div>
                                <div id="dot-3" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const triviaData = [
            "Tomato plants are native to western South America and were domesticated in Mexico.",
            "Tomatoes are technically fruits, but they are commonly used as vegetables in culinary contexts.",
            "There are over 10,000 varieties of tomatoes grown worldwide, including cherry, beefsteak, and heirloom types.",
            "Tomato leaves are compound and typically have 7 to 9 leaflets with serrated edges.",
            "The leaves of tomato plants contain compounds like tomatine, which help deter pests.",
            "Tomato plants thrive in warm climates and require full sun to produce healthy fruit.",
            "Yellowing of tomato leaves can indicate nutrient deficiencies, especially nitrogen or magnesium.",
            "Tomato leaf curl can be caused by environmental stress or viral infections like Tomato Yellow Leaf Curl Virus (TYLCV).",
            "Early blight causes dark spots with concentric rings on older tomato leaves and can lead to defoliation.",
            "Tomato plants should be pruned regularly to remove diseased leaves and promote better air circulation.",
            "Powdery mildew on tomato leaves appears as a white coating and can hinder photosynthesis.",
            "Aphids and whiteflies are common pests that feed on tomato leaves and spread viral diseases.",
            "Tomato plants have tiny hairs called trichomes on their leaves that provide protection and reduce water loss.",
            "Fungal diseases like Septoria leaf spot cause small, circular spots with gray centers on tomato leaves.",
            "Tomato leaves are sensitive to herbicide drift, showing distorted or curled growth if exposed.",
            "Blossom end rot in tomatoes is not a leaf issue but often follows after poor leaf calcium uptake.",
            "Tomato plants use their leaves to perform photosynthesis and generate energy for fruit development.",
            "Proper spacing between tomato plants helps reduce leaf diseases caused by excess moisture.",
            "Tomato leaf mold thrives in high humidity and presents as yellow spots on upper leaf surfaces.",
            "Healthy tomato leaves are vibrant green, free from spots, holes, or unusual curling."
        ];


        const form = document.getElementById('form');
        const imageInput = document.getElementById('image-input');
        const preview = document.getElementById('preview');
        const previewContainer = document.getElementById('preview-container');
        const croppedPreview = document.getElementById('cropped-preview');
        const croppedPreviewContainer = document.getElementById('cropped-preview-container');
        const result = document.getElementById('results');
        const resultContainer = document.getElementById('result-container');
        const triviaText = document.getElementById('trivia-text');
        const croppedBtn = document.getElementById('crop-btn');
        const uploadText = document.getElementById('upload-text');
        const uploadSubtext = document.getElementById('upload-subtext');
        const containerLala = document.getElementById('container-lala');
        const HF_TOKEN = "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";

        let currentTriviaIndex = 0;
        let typewriterInterval;
        let triviaRotationInterval;
        let cropperInstance = null;
        let croppedImageFile = null; // Store the cropped file globally

        // Typewriter effect function
        function typeWriter(text, element, speed = 50) {
            element.textContent = '';
            let i = 0;

            return new Promise((resolve) => {
                typewriterInterval = setInterval(() => {
                    if (i < text.length) {
                        element.textContent += text.charAt(i);
                        i++;
                    } else {
                        clearInterval(typewriterInterval);
                        resolve();
                    }
                }, speed);
            });
        }

        // Update dots indicator
        function updateDots(activeIndex) {
            for (let i = 1; i <= 3; i++) {
                const dot = document.getElementById(`dot-${i}`);
                if (i === activeIndex + 1) {
                    dot.classList.remove('opacity-30');
                    dot.classList.add('opacity-100');
                } else {
                    dot.classList.remove('opacity-100');
                    dot.classList.add('opacity-30');
                }
            }
        }

        // Start trivia rotation
        function startTriviaRotation() {
            // Show first trivia immediately
            typeWriter(triviaData[currentTriviaIndex], triviaText, 30);
            updateDots(currentTriviaIndex % 3);

            triviaRotationInterval = setInterval(async () => {
                currentTriviaIndex = (currentTriviaIndex + 1) % triviaData.length;

                // Fade out
                triviaText.style.opacity = '0';
                await new Promise(resolve => setTimeout(resolve, 300));

                // Type new text
                await typeWriter(triviaData[currentTriviaIndex], triviaText, 30);
                updateDots(currentTriviaIndex % 3);

                // Fade in
                triviaText.style.opacity = '1';
            }, 4000); // Change trivia every 4 seconds
        }

        // Stop trivia rotation
        function stopTriviaRotation() {
            if (typewriterInterval) clearInterval(typewriterInterval);
            if (triviaRotationInterval) clearInterval(triviaRotationInterval);
        }


        // Start trivia when page loads
        document.addEventListener('DOMContentLoaded', () => {
            triviaText.style.transition = 'opacity 0.3s ease-in-out';
            startTriviaRotation();
        });

        // Reset functionality
        const resetBtn = document.getElementById('reset-btn');
        resetBtn.addEventListener('click', function () {
            // Destroy cropper instance if it exists
            if (cropperInstance) {
                cropperInstance.destroy();
                cropperInstance = null;
            }

            // Reset cropped file
            croppedImageFile = null;

            // Reset form
            form.reset();

            // Hide preview images
            previewContainer.classList.add('hidden');
            previewContainer.classList.remove('flex');
            croppedPreviewContainer.classList.add('hidden');
            preview.src = '';
            croppedPreview.src = '';
            imageInput.disabled = false;
            containerLala.classList.add('mt-30')
            croppedBtn.classList.add('hidden')

            // Reset results area and restart trivia
            result.className = "w-full flex flex-col justify-center items-center gap-3 sm:gap-5 max-h-full overflow-auto";
            resultContainer.className = "w-full h-full flex justify-center items-center p-2 sm:p-4 overflow-auto";
            result.innerHTML = `
        <div class="text-center max-w-full">
            <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#EF476F] mb-2 sm:mb-4">🍅 Tomato
                                and Tomato
                                Leaf Facts</h3>
            <div id="trivia-container" class="bg-white/50 rounded-lg p-3 sm:p-4 lg:p-6 shadow-lg">
                <p id="trivia-text" class="text-gray-700 text-xs sm:text-sm lg:text-base font-medium min-h-[2rem] sm:min-h-[3rem] flex items-center justify-center text-center leading-relaxed">
                    <!-- Typewriter text will appear here -->
                </p>
            </div>
            <div class="flex justify-center mt-2 sm:mt-4 gap-2">
                <div id="dot-1" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30"></div>
                <div id="dot-2" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30"></div>
                <div id="dot-3" class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-[#EF476F] rounded-full opacity-30"></div>
            </div>
        </div>
    `;

            // Show upload text when images are hidden
            uploadText.classList.remove('hidden');
            uploadSubtext.classList.remove('hidden');

            // Restart trivia
            setTimeout(() => {
                const newTriviaText = document.getElementById('trivia-text');
                newTriviaText.style.transition = 'opacity 0.3s ease-in-out';
                currentTriviaIndex = 0;
                startTriviaRotation();
            }, 100);
        });

        // Preview functionality with cropped image
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];

            if (file) {
                // Destroy existing cropper if it exists
                if (cropperInstance) {
                    cropperInstance.destroy();
                    cropperInstance = null;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    previewContainer.classList.add('flex');
                    previewContainer.classList.add('mt-30');
                    containerLala.classList.remove('mt-30');
                    containerLala.classList.add('hidden');
                    croppedBtn.classList.remove('hidden');

                    // Initialize cropper
                    cropperInstance = new Cropper(preview, {
                        aspectRatio: 1,
                        viewMode: 0,
                        autoCropArea: 0.8,
                        responsive: true,
                        background: false,
                        modal: false,
                        guides: true,
                        highlight: false,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false
                    });
                };
                reader.readAsDataURL(file);
            }
        });



        // Crop button functionality with canvas-based background removal
        croppedBtn.addEventListener('click', async function () {
            if (!cropperInstance) {
                console.error('Cropper instance not found');
                return;
            }

            try {

                // Get cropped canvas
                const canvas = cropperInstance.getCroppedCanvas({
                    width: 256,
                    height: 256,
                    imageSmoothingQuality: 'high'
                });


                // Convert canvas to file
                croppedImageFile = await canvasToFile(canvas, 'cropped-leaf-no-bg.png', 0.9);

                // Display processed image
                const croppedImageURL = canvas.toDataURL('image/png', 0.9);
                croppedPreview.src = croppedImageURL;

                // Update UI
                croppedPreviewContainer.classList.remove('hidden');
                previewContainer.classList.add('hidden');
                previewContainer.classList.remove('flex');
                uploadText.classList.add('hidden');
                uploadSubtext.classList.add('hidden');
                croppedBtn.classList.add('hidden');
                containerLala.classList.add('mt-30');
                containerLala.classList.remove('hidden');
                previewContainer.classList.remove('mt-30');
                imageInput.disabled = true;

                console.log('Processed file created:', croppedImageFile);

            } catch (error) {
                console.error('Error processing image:', error);
                alert('Error processing image. Please try again.');

                // Reset button state
                croppedBtn.textContent = 'Crop Image';
                croppedBtn.disabled = false;
            }
        });

        // Helper function to convert canvas to file
        async function canvasToFile(canvas, fileName, quality = 0.9) {
            return new Promise((resolve) => {
                canvas.toBlob((blob) => {
                    const file = new File([blob], fileName, {
                        type: blob.type,
                        lastModified: Date.now()
                    });
                    resolve(file);
                }, 'image/png', quality);
            });
        }

        async function getExplanation(prediction) {
            const systemMessage =
                "You are an expert agricultural assistant specialized in tomato leaf disease diagnosis and treatment. When given the name of an tomato leaf disease, suggest concise, effective treatment or prevention methods. Keep the advice practical and easy to understand for farmers and growers. Do not include unnecessary details or disclaimers. Make your answer in a form of a markdown";

            const userMessage = `${prediction} on tomato leaf — treatment and prevention?`;

            try {
                const response = await fetch(
                    "http://localhost:11434/api/generate", // <--- CHANGE THIS URL
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            // No Authorization header needed for local Ollama by default
                        },
                        body: JSON.stringify({
                            model: "gemma3:1b", // <--- Use your downloaded model name here
                            prompt: `${systemMessage}\n\n${userMessage}`, // Combine system and user message as prompt
                            stream: false, // Set to true if you want streaming responses
                            options: { // Add parameters in 'options'
                                temperature: 0.7,
                                top_p: 0.95,
                                // max_new_tokens: 500, // Ollama uses 'num_predict' for max tokens, often defaults to a good value
                            }
                        }),
                    }
                );

                if (!response.ok) {
                    const errorDetails = await response.text();
                    throw new Error(`API Error: ${response.status} - ${errorDetails}`);
                }

                const result = await response.json();
                // Ollama's /api/generate returns a JSON object with 'response' field
                let explanation = result.response;

                // Remove everything before and including '</think>' if present
                let index = explanation.search('</think>');
                if (index !== -1) {
                    explanation = explanation.substring(index + 8); // 8 = length of '</think>'
                }

                // Remove HTML tags
                explanation = explanation.replace(/<[^>]*>/g, '');

                // Remove special characters except basic punctuation and spaces
                explanation = explanation.replace(/[^\w\s.,;:()%-]/g, '');

                // Trim whitespace
                explanation = explanation.trim();

                return explanation; // <--- Extract the actual response
            } catch (error) {
                console.error('Error getting explanation:', error);
                return "Unable to generate treatment recommendations at this time. Please consult with a local agricultural expert for proper diagnosis and treatment options.";
            }
        }

        // GradCAM Toggle Functionality
        function toggleGradCAM(button, imageContainer, overlay_img, default_img) {
            const isActive = button.classList.contains('active');
            const overlay = imageContainer.querySelector('#overlay_img');

            if (isActive) {
                button.classList.remove('active');
                button.textContent = 'Show GradCAM';
                // Hide heatmap overlay
                overlay.src = default_img;
            } else {
                button.classList.add('active');
                button.textContent = 'Hide GradCAM';
                // Show heatmap overlay
                overlay.src = overlay_img;
            }
        }

        // Form submission with enhanced results display including GradCAM
        form.addEventListener("submit", async (e) => {
            e.preventDefault();

            // Stop trivia rotation during analysis
            stopTriviaRotation();

            // Updated classes for proper scrolling
            result.className = "w-full flex flex-col gap-3 sm:gap-5";
            resultContainer.className = "w-full h-full flex flex-col p-2 sm:p-4 overflow-hidden";

            // Show loading animation
            result.innerHTML = `
        <div class="flex flex-col justify-center items-center gap-3 sm:gap-4 text-center min-h-full mt-[8rem]">
            <div class="animate-spin rounded-full h-8 w-8 sm:h-12 sm:w-12 border-4 border-[#EF476F] border-t-transparent"></div>
            <h2 class="text-[#EF476F] text-sm sm:text-lg font-semibold">Analyzing image...</h2>
            <p class="text-gray-600 text-center text-xs sm:text-sm px-2 sm:px-4">Please wait while we process your tomato leaf image</p>
        </div>
    `;

            // Create FormData with the appropriate file
            const formData = new FormData();

            // Use cropped file if available, otherwise use original file
            const fileToUpload = croppedImageFile || imageInput.files[0];

            if (!fileToUpload) {
                alert('Please select an image first.');
                return;
            }

            // Append the file with the expected field name
            formData.append('image', fileToUpload, fileToUpload.name);

            // Debug log
            console.log('Uploading file:', fileToUpload);
            console.log('File size:', fileToUpload.size);
            console.log('File type:', fileToUpload.type);

            try {
                const response = await fetch("http://localhost/Finals/client/predict.php", {
                    method: "POST",
                    body: formData,
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                console.log('API Response:', data);

                const prediction = data.predicted_class;
                const image_path = `../server/${data.image}`;
                const heatmap_path = `../server/${data.heatmap}`;
                const overlay_path = `../server/${data.overlayed}`;
                const confidence = `${(data.confidence).toFixed(2)} %`;
                const loss = [...data.class_confidences];
                const greatLoss = loss.map(prev => ({
                    ...prev,
                    confidence: `${(prev.confidence).toFixed(2)} %`
                }));

                // Get AI explanation
                const explanation = await getExplanation(prediction);

                result.className = "w-full flex flex-col gap-3 sm:gap-5 overflow-y-auto";
                const prompt = `
            <div class="flex flex-col gap-3 sm:gap-4 w-full max-w-full pb-4">
                
                <!-- Enhanced Result Header -->
                <div class="analysis-card p-3 sm:p-4 w-full text-center">
                    <h2 class="font-quick italic text-sm sm:text-base lg:text-lg">
                        <span class="font-pop font-bold text-green-600 text-base sm:text-lg lg:text-xl">${prediction}</span>
                    </h2>
                    <h2 class="font-quick italic text-sm sm:text-base lg:text-lg mt-1">
                        Confidence: <span class="font-pop font-bold text-green-600">${confidence}</span>
                    </h2>
                </div>

                <!-- GradCAM Visualization -->
                <div class="analysis-card p-3 sm:p-4 w-full">
                    <div class="flex flex-col items-center gap-2 sm:gap-3">
                        <h3 class="font-bold text-[#EF476F] text-sm sm:text-base">Visual Analysis</h3>
                        
                        <!-- Image with GradCAM Overlay -->
                        <div class="gradcam-overlay flex gap-2">
                                <img id="overlay_img" class="gradcam-original w-32 h-32 sm:w-40 sm:h-40 lg:w-48 lg:h-48" 
                                 src="${image_path}" alt="Analyzed leaf" />
                        </div>
                        
                        <!-- GradCAM Toggle Button -->
                        <button class="gradcam-toggle" onclick="toggleGradCAM(this, this.parentElement,'${overlay_path}','${image_path}')">
                            Show GradCAM
                        </button>
                    </div>
                </div>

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
                    <input type="checkbox" id="conf1" class="confidence-input" checked>
                    <div class="confidence-header">
                        <span class="confidence-title">Confidence Distribution</span>
                        <label for="conf1" class="confidence-label"></label>
                    </div>
                    <ul class="confidence-list">
                        ${greatLoss.map(prev => {
                            const prevs = parseInt(prev.confidence.replace("%", ""));
                            const cls = prev.class.trimStart().replace(/^,/, '');
                            return `<li style="--per: ${prevs}">
                                <span data-percent="${prevs}">${cls}</span>
                            </li>`;
                        }).join('')}
                    </ul>
                </div>
            </div>
        </div>





            <!-- AI Remarks -->
        <div class="analysis-card p-3 sm:p-4 w-full">
            <h3 class="font-bold text-[#EF476F] text-sm sm:text-base mb-2 text-center">AI Recommendations</h3>
            <div class="font-quick italic text-xs sm:text-sm text-justify leading-relaxed" id="ai-markdown">
                <!-- Markdown will be rendered here -->
            </div>
        </div>
    </div>
        `;

                result.innerHTML = prompt;
                // Render the markdown explanation as HTML
                document.getElementById('ai-markdown').innerHTML = marked.parse(explanation);

                // Store prediction data
                formData.append("prediction", prediction);
                formData.append("confidence", confidence);
                formData.append("loss", JSON.stringify(greatLoss));

                // Send prediction data to server
                fetch("http://localhost/Finals/client/put_prediction.php", {
                    method: "POST",
                    body: formData,
                }).catch(error => {
                    console.error('Error saving prediction:', error);
                });

            } catch (error) {
                console.error('Error during prediction:', error);
                const prompt = `
            <div class="flex flex-col justify-center items-center gap-3 sm:gap-4 text-center min-h-full mt-[8rem]">
                <h2 class="text-red-600 text-base sm:text-lg lg:text-xl text-center">ANALYSIS FAILED</h2>
                <p class="text-gray-600 text-xs sm:text-sm">Unable to process the image. Please try again with a different image.</p>
            </div>
        `;
                result.innerHTML = prompt;
            }
        });


    </script>
</body>

</html>