<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Allocate Room | Hostel System</title>

    <!-- Google font -->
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
            color: #fff;
        }

        label {
            font-weight: 500;
            display: block;
            margin-bottom: 6px;
            margin-top: 15px;
            color:white;
        }

        select, input {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            background: #fafafa;
            font-size: 15px;
            outline: none;
        }

        select:focus, input:focus {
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
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(45deg, #0056c4, #003f91);
        }

        .success, .error {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            text-align: center;
        }

        .success {
            background: #d4f9d4;
            border: 1px solid #090;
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
            color: white;
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="container">

    <h2>Allocate Room</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Select Student</label>
        <select name="student_id" required>
            <?php foreach ($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['student_name'] ?></option>
            <?php endforeach; ?>
        </select>

        <label>Select Room</label>
        <select name="room_id" required>
            <?php foreach ($rooms as $r): ?>
                <option value="<?= $r['id'] ?>">
                    <?= $r['room_number'] ?> (Capacity: <?= $r['capacity'] ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Assign Room</button>

    </form>

    <a href="/webpragrammingproject/public/?url=AllocationsController/index" class="back-link">
        ← Back to Allocations
    </a>

</div>

</body>
</html>
