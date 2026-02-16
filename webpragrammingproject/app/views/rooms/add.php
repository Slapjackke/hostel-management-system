<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Room | Hostel System</title>

    <!-- Google fonts for modern UI -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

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

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 15px;
            background: #fafafa;
            outline: none;
        }

        input:focus {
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
    <h2>Add New Room</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Room Number</label>
        <input type="text" name="room_number" placeholder="Enter room no." required>

        <label>Capacity</label>
        <input type="number" name="capacity" placeholder="Enter capacity" required>

        <button type="submit">Add Room</button>
    </form>

    <a href="/webpragrammingproject/public/?url=RoomsController/index" class="back-link">
        ← Back to Rooms
    </a>

</div>

</body>
</html>
