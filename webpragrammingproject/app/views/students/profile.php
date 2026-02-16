<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <style>
        body {
            font-family: Poppins, sans-serif;
            background: #eef2f7;
            margin: 0;
        }

        .container {
            margin: 60px auto;
            width: 500px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        h2 {
            color: #2a5699;
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-item {
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .profile-item label {
            font-weight: bold;
            color: #333;
        }

        a.btn {
            display: block;
            margin-top: 25px;
            text-align: center;
            background: #2a5699;
            padding: 12px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.2s ease;
        }

        a.btn:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>My Profile</h2>

    <?php if (!empty($student)): ?>
        <div class="profile-item">
            <label>Name:</label> <?= $student["student_name"] ?>
        </div>
        <div class="profile-item">
            <label>Email:</label> <?= $student["email"] ?>
        </div>
        <div class="profile-item">
            <label>Gender:</label> <?= $student["gender"] ?>
        </div>
        <div class="profile-item">
            <label>Phone:</label> <?= $student["phone_number"] ?>
        </div>
    <?php else: ?>
        <p>No profile found.</p>
    <?php endif; ?>

    <a href="/webpragrammingproject/public/?url=StudentsController/dashboard" class="btn">
        ← Back to Dashboard
    </a>
</div>

</body>
</html>
