<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Room | Hostel System</title>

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
    <h2>Edit Room</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="/webpragrammingproject/public/?url=RoomsController/edit/<?= (int)$room['id'] ?>">

        <label>Room Number</label>
        <input type="text" name="room_number" value="<?= $room['room_number'] ?>" required>

        <label>Capacity</label>
        <input type="number" name="capacity" value="<?= $room['capacity'] ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="available" <?= $room['status'] === 'available' ? 'selected' : '' ?>>Available</option>
            <option value="occupied" <?= $room['status'] === 'occupied' ? 'selected' : '' ?>>Occupied</option>
            <option value="maintenance" <?= $room['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
        </select>

        <button type="submit">Save Changes</button>
    </form>

    <a href="/webpragrammingproject/public/?url=RoomsController/index" class="back-link">← Back to Rooms</a>

</div>

</body>
</html>
