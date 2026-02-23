PeekyTomato

Created by Aldrea Sarmiento, Charlene De Chavez, Marc Miranda

# Project Setup Guide

Follow the steps below to set up and run the project successfully.

---

## 1. Install Anaconda / Miniconda

📥 Download and install from: [https://www.anaconda.com/download/success](https://www.anaconda.com/download/success)

---

## 2. Download and Pull Ollama Model `gemma3:1b`

Make sure you have [Ollama](https://ollama.com/) installed on your system.

Open your terminal or command prompt and run:

```
ollama pull gemma3:1b
```

This will download the `gemma3:1b` model locally for use in your project.

---

## 3. Create a Virtual Environment

Open **Anaconda Prompt** and run:

```
conda create -n your_env_name python=3.10 anaconda
```

---

## 4. Activate the Environment

```
conda activate your_env_name
```

---

## 5. Install TensorFlow

Choose one of the following based on your setup:

### 💻 With NVIDIA GPU Support (Recommended)

```
conda install -c conda-forge cudatoolkit=11.2 cudnn=8.1.0
conda install -c nvidia cuda-nvcc
python -m pip install "tensorflow<2.11"
```

### 💻 Without GPU Support

```
conda install -c nvidia cuda-nvcc
python -m pip install "tensorflow<2.11"
```

---

## 6. Install Project Dependencies

Make sure you're in the project directory:

```
pip install -r requirements.txt
```

---

## 7. (Optional) Install Tailwind CSS for Styling

Only necessary if you want to edit styles using Tailwind CSS.

### a. Initialize npm inside the `client` folder

```
npm init
```

### b. Install Tailwind CSS

```
npm install tailwindcss @tailwindcss/cli
```

### c. Enable Watch Mode to See Style Changes

```
npx @tailwindcss/cli -i ./src/input.css -o ./src/output.css --watch
```

---

## 8. Start the Python Server

```
python app.py
```

---

## 9. Start XAMPP Services

1. Open **XAMPP**.
2. Start both **Apache** and **MySQL**.

---

## 10. Import the Database

1. Open **phpMyAdmin** from XAMPP.
2. Create a new database (e.g., `finals`).
3. Import the SQL file:
   Navigate to `client/includes/finale.sql` and import it.

---

## 11. Open the Website

Visit the following URL in your browser:

[http://localhost/Finals/client/landing/index](http://localhost/Finals/client/landing/index)

---


