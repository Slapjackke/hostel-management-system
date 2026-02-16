<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Room</title>
    <style>

        body {
            font-family: "Segoe UI", sans-serif;
            margin: 0;
            background: #f3f5f7;
        }

        .navbar {
            background: #34495e;
            padding: 15px 25px;
            color: white;
            display: flex;
            justify-content: space-between;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .container {
            max-width: 850px;
            margin: 40px auto;
            text-align: center;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .room-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.07);
            width: 65%;
            margin: auto;
            animation: fadeIn 0.6s ease-in-out;
        }

        .room-card p {
            text-align: left;
            font-size: 18px;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }

        strong {
            color: #34495e;
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 22px;
            background: #3498db;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #2176b5;
        }

        .empty-msg {
            padding: 25px;
            background: #ffe6e6;
            border-left: 4px solid #ff6961;
            border-radius: 8px;
            color: #c0392b;
            font-size: 17px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5%); }
            to { opacity: 1; transform: translateY(0); }
        }

    </style>
</head>
<body>

<div class="navbar">
    <span>Student Portal</span>
    <a href="/webpragrammingproject/public/?url=AuthController/logout">Logout</a>
</div>

<div class="container">

    <h2>My Allocated Room</h2>

    <?php if (!empty($room)): ?>

        <div class="room-card">
            <p><strong>Room Number:</strong> <?= htmlspecialchars($room['room_number']) ?></p>
            <p><strong>Capacity:</strong> <?= htmlspecialchars($room['capacity']) ?></p>
            <p><strong>Allocated On:</strong> <?= htmlspecialchars($room['allocation_time']) ?></p>
        </div>

    <?php else: ?>

        <div class="empty-msg">
            No room allocated yet. Please contact administration.
        </div>

    <?php endif; ?>

        <a class="btn-back" href="/webpragrammingproject/public/?url=StudentsController/dashboard">
            ⬅ Back To Dashboard
        </a>

</div>

</body>
</html>
