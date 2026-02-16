<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="/webpragrammingproject/public/assets/css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 45%;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 12px rgba(0,0,0,.15);
            animation: appear .4s ease-in-out;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            text-align: center;
            color: #0048b9;
            margin-bottom: 15px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 98%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 6px;
        }

        button {
            margin-top: 18px;
            width: 100%;
            padding: 12px;
            background: #0048b9;
            border: none;
            font-size: 17px;
            color: white;
            border-radius: 6px;
            transition: .2s ease;
            cursor: pointer;
        }

        button:hover {
            background: #003586;
        }

        .msg-success {
            background: #d4ffd4;
            color: #106910;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 10px;
            border: 1px solid green;
        }

        .msg-error {
            background: #ffdada;
            color: #b70303;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 10px;
            border: 1px solid red;
        }

        a.back-btn {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #555;
        }

    </style>
</head>
<body>

<div class="container">
    
    <h2>Edit Student Details</h2>

    <?php if (!empty($error)): ?>
        <div class="msg-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="msg-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>User ID</label>
        <input type="number" name="user_id" value="<?= $student['user_id'] ?>" required>

        <label>Name</label>
        <input type="text" name="student_name" value="<?= $student['student_name'] ?>" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Choose gender</option>
            <option value="Male" <?= $student["gender"] == "Male" ? "selected" : "" ?>>Male</option>
            <option value="Female" <?= $student["gender"] == "Female" ? "selected" : "" ?>>Female</option>
        </select>

        <label>Email</label>
        <input type="email" name="email" value="<?= $student['email'] ?>" required>

        <label>Phone Number</label>
        <input type="text" name="phone_number" value="<?= $student['phone_number'] ?>" required>

        <button type="submit">✔ Update Student</button>

    </form>

    <a class="back-btn" href="/webpragrammingproject/public/?url=StudentsController/index">
        ← Back to Student List
    </a>

</div>

</body>
</html>
