<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $imagePath = $_FILES['image']['tmp_name'];
        $imageData = curl_file_create($imagePath, $_FILES['image']['type'], $_FILES['image']['name']);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:5000/upload');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, ['image' => $imageData]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        if ($response === false) {
            echo 'Error: ' . curl_error($ch);
        } else {
            echo $response;

        }
        curl_close($ch);
    }
    ?>