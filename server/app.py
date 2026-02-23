from flask import Flask, request, jsonify
from flask_cors import CORS
import os
import numpy as np
from tensorflow.keras.models import load_model
from tensorflow.keras.preprocessing import image
from tensorflow.keras.applications.mobilenet_v3 import preprocess_input
import tensorflow as tf
import cv2
from rembg import remove, new_session



app = Flask(__name__)
CORS(app, resources={r"/*": {"origins": "*"}}, supports_credentials=True)

UPLOAD_FOLDER = 'uploads'
os.makedirs(UPLOAD_FOLDER, exist_ok=True)  # Ensure the folder exists

# Load the model
mobilenet_model = load_model('C:\\xampp\\htdocs\\Finals\\server\\model\\tomatoLeaf.h5')

# Class labels (must match your training order)
class_names = ['Bacterial Spot', 
                           'Healthy', 
                           'Leaf Mold', 
                           'Septoria Leaf Spot', 
                           'Yellow Leaf Curl Virus']


# Define the Grad-CAM function
def grad_cam(input_model, image, layer_name):
    grad_model = tf.keras.models.Model(
        inputs=[input_model.input],
        outputs=[input_model.get_layer(layer_name).output, input_model.output]
    )
    
    with tf.GradientTape() as tape:
        inputs = tf.cast(image, tf.float32)
        conv_output, predictions = grad_model(inputs)
        predicted_class = tf.argmax(predictions[0])
        loss = tf.gather(predictions[0], predicted_class)

    grads = tape.gradient(loss, conv_output)
    pooled_grads = tf.reduce_mean(grads, axis=(0, 1, 2))
    conv_output = conv_output[0]
    heatmap = tf.reduce_sum(conv_output * pooled_grads, axis=-1)
    heatmap = tf.maximum(heatmap, 0)
    heatmap /= tf.reduce_max(heatmap + tf.keras.backend.epsilon())

    return heatmap.numpy()

def overlay_heatmap(image, heatmap, alpha=0.4):
    heatmap_resized = cv2.resize(heatmap, (image.shape[1], image.shape[0]))
    heatmap_resized = np.uint8(255 * heatmap_resized)
    heatmap_colored = cv2.applyColorMap(heatmap_resized, cv2.COLORMAP_JET)

    # Ensure the image is uint8 for OpenCV blending
    if image.dtype != np.uint8:
        image = image.astype(np.uint8)

    # Invert the image (optional, or remove if not needed)
    image_inverted = cv2.bitwise_not(image)

    # Ensure dimensions match (sometimes channel mismatch happens)
    if image_inverted.shape != heatmap_colored.shape:
        raise ValueError(f"Image and heatmap shape mismatch: {image_inverted.shape} vs {heatmap_colored.shape}")

    overlayed_image = cv2.addWeighted(image_inverted, 1 - alpha, heatmap_colored, alpha, 0)
    return overlayed_image


@app.route("/upload", methods=['POST'])
def upload():
    if 'image' not in request.files:
        return jsonify({"error": "No image uploaded"}), 400

    file = request.files['image']
    filename = file.filename
    filepath = f'{UPLOAD_FOLDER}/{filename}'
    file.save(filepath)

    try:
         # Create rembg session with u2net model
        session = new_session('u2net')
        
        # Load and remove background
        with open(filepath, 'rb') as input_file:
            input_data = input_file.read()
        
        # Remove background using u2net
        output_data = remove(input_data, session=session)
        
        # Save the background-removed image
        output_filename = f"no_bg_{filename.split('.')[0]}.png"
        output_filepath = f'{UPLOAD_FOLDER}/{output_filename}'
        
        with open(output_filepath, 'wb') as output_file:
            output_file.write(output_data)
        
        # Load the background-removed image for further processing
        img = image.load_img(output_filepath, target_size=(256,256))
        img_array = image.img_to_array(img)
        img_array = np.expand_dims(img_array, axis=0)  # Add batch dimension
        img_array = preprocess_input(img_array)
        original_image = np.array(img.resize((256, 256)), dtype=np.uint8)
        
        # Store for visualization
        image_for_gradcam = img_array
        
        # Assuming your model is loaded
        MobileNetV3Small_model = mobilenet_model.get_layer("MobilenetV3small")
        layer_name = "Conv_1"

        # Predict
        predictions = mobilenet_model.predict(img_array)
        
        # Generate the Grad-CAM heatmap
        heatmap = grad_cam(MobileNetV3Small_model, image_for_gradcam, layer_name)
        overlayed_image = overlay_heatmap(original_image, heatmap)

        # FIXED: Get predictions for the first (and only) batch element
        batch_predictions = predictions[0]  # Shape: (5,) - probabilities for each class
        
        # Best prediction
        predicted_class_idx = np.argmax(batch_predictions)
        predicted_confidence = batch_predictions[predicted_class_idx]
        
        cv2.imwrite('./uploads/heatmap.jpg', np.uint8(255 * heatmap))
        cv2.imwrite('./uploads/overlayed.jpg', overlayed_image)
        
        heatMapFile = '/uploads/heatmap.jpg'
        overlayedFile = '/uploads/overlayed.jpg'

        
        if predicted_confidence < 0.5:
            final_label = "Unclassified"
            return jsonify(final_label)
        else:
            confidence_data = {
                "class_confidences": [
                    {"class": class_names[i], "confidence": prob * 100}
                    for i, prob in enumerate(batch_predictions)
                ],
                "predicted_class": class_names[predicted_class_idx],
                "confidence": predicted_confidence * 100,
                "image": output_filepath,
                "heatmap": heatMapFile,
                "overlayed": overlayedFile
            }
            return jsonify(confidence_data)

    except Exception as e:
        return jsonify({"error": str(e)})



if __name__ == '__main__':
    app.run(debug=True, port=5000)