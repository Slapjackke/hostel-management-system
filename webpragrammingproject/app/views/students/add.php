<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student | Hostel System</title>

    <!-- Google fonts for modern UI -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <!-- Styling -->
    <style>
        body {
            margin: 0;
            background: lightgrey;
            font-family: 'Poppins', sans-serif;
        }

        .container {
            width: 450px;
            margin: 60px auto;
            background: grey;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 15px;
            background: #fafafa;
            outline: none;
        }

        input:focus, select:focus {
            border-color: #007bff;
            background: #fff;
            box-shadow: 0 0 4px rgba(0,123,255,0.4);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            border: none;
            background: linear-gradient(45deg, #007bff, #0056c4);
            text-transform: uppercase;
            font-weight: bold;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(45deg, #0056c4, #003f91);
        }

        .success, .error {
            padding: 10px;
            border-radius: 6px;
            margin-top: 5px;
            margin-bottom: 10px;
            text-align: center;
            font-size: 14px;
        }

        .success {
            background: #d4f9d4;
            border: 1px solid #0a0;
        }

        .error {
            background: #ffd4d4;
            border: 1px solid #a00;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            font-weight: 500;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Add New Student</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Student Name</label>
        <input type="text" name="student_name" placeholder="Enter full name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="example@mail.com" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
        </select>

        <label>Phone Number</label>
        <input type="text" name="phone_number" placeholder="e.g. 0781234567" required>

        <button type="submit">Add Student</button>
    </form>

    <a href="/webpragrammingproject/public/?url=StudentsController/index" class="back-link">
        ← Back to Students
