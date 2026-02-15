
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Validation Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
        .success {
            color: green;
            padding: 10px;
            background-color: #d4edda;
            border-radius: 4px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h2>Validation Form</h2>

    <?php
    $errors = [];
    $success = false;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Validate Name
        if (empty($_POST["name"])) {
            $errors["name"] = "Name is required";
        } elseif (strlen($_POST["name"]) < 3) {
            $errors["name"] = "Name must be at least 3 characters";
        }

        // Validate Email
        if (empty($_POST["email"])) {
            $errors["email"] = "Email is required";
        } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }

        // Validate Phone
        if (empty($_POST["phone"])) {
            $errors["phone"] = "Phone is required";
        } elseif (!preg_match("/^[0-9]{10}$/", $_POST["phone"])) {
            $errors["phone"] = "Phone must be 10 digits";
        }

        // Validate Message
        if (empty($_POST["message"])) {
            $errors["message"] = "Message is required";
        } elseif (strlen($_POST["message"]) < 10) {
            $errors["message"] = "Message must be at least 10 characters";
        }

        // If no errors, form is valid
        if (empty($errors)) {
            $success = true;
        }
    }

    if ($success) {
        echo "<div class='success'>Form submitted successfully!</div>";
    }
    ?>

    <form method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $_POST["name"] ?? ""; ?>">
            <?php if (isset($errors["name"])): ?>
                <div class="error"><?php echo $errors["name"]; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $_POST["email"] ?? ""; ?>">
            <?php if (isset($errors["email"])): ?>
                <div class="error"><?php echo $errors["email"]; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?php echo $_POST["phone"] ?? ""; ?>">
            <?php if (isset($errors["phone"])): ?>
                <div class="error"><?php echo $errors["phone"]; ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="4"><?php echo $_POST["message"] ?? ""; ?></textarea>
            <?php if (isset($errors["message"])): ?>
                <div class="error"><?php echo $errors["message"]; ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Submit</button>
    </form>
</body>
</html>