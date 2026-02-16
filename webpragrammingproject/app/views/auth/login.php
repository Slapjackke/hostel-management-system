<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Hostel System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            background: linear-gradient(120deg, #001f54, #007bff, #0056c4);
            background-size: 400% 400%;
            animation: bgAnimation 10s infinite alternate;
        }

        @keyframes bgAnimation {
            0% {background-position: left}
            100% {background-position: right}
        }

        .center-box {
            width: 370px;
            padding: 35px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(14px);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.3);
            margin: 120px auto;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }

        .center-box h2 {
            color: white;
            font-weight: 600;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        label {
            display: block;
            text-align: left;
            font-size: 14px;
            margin-bottom: 6px;
            margin-top: 16px;
            color: white;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 8px;
            border: none;
            background: rgba(255,255,255,0.85);
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            background: white;
            box-shadow: 0 0 8px rgba(255,255,255,0.8);
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            border: none;
            color: white;
            letter-spacing: 1px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            background: linear-gradient(45deg,#00bcd4,#0044ff);
            transition: .3s;
        }

        button:hover {
            background: linear-gradient(45deg,#0044ff,#00bcd4);
        }

        .error {
            padding: 10px;
            background: rgba(255,80,80,0.8);
            border-radius: 6px;
            color: white;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: white;
            font-size: 13px;
        }

    </style>

</head>

<body>

<div class="center-box">

    <h2><i class="fa-solid fa-building-user"></i> Hostel Login</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <label><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit"><i class="fa-solid fa-arrow-right-to-bracket"></i> Login</button>

    </form>

</div>

<div class="footer">© <?= date("Y") ?> Hostel System • All Rights Reserved</div>

</body>
</html>
