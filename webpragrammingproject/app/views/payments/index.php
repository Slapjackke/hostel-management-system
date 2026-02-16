<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Payments</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
        }

        header {
            background: #003366;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            font-size: 22px;
        }

        .btn-logout {
            background: #ff3b3b;
            padding: 10px 14px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .content-wrapper {
            padding: 25px;
        }

        .top-buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .btn {
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-add {
            background: #008000;
            color: white;
        }

        .btn-back {
            background: #0066cc;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        th {
            background: #003366;
            color: white;
            padding: 12px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #eef5ff;
        }

        a.action-btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
        }

        .delete-btn {
            background: #ff3b3b;
            color: white;
        }

    </style>
</head>

<body>

<header>
    <h2><i class="fa-solid fa-money-bill-wave"></i> Manage Payments</h2>

    <a href="/webpragrammingproject/public/?url=AuthController/logout"
       class="btn-logout">
        Logout <i class="fa-solid fa-right-from-bracket"></i>
    </a>
</header>

<div class="content-wrapper">

    <div class="top-buttons">

        <a href="/webpragrammingproject/public/?url=PaymentsController/add"
           class="btn btn-add">
            <i class="fa-solid fa-plus"></i> Add New Payment
        </a>

        <a href="/webpragrammingproject/public/?url=AdminController/dashboard"
           class="btn btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>

    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Paid Time</th>
            <th style="text-align:center;">Actions</th>
        </tr>

        <?php foreach ($payments as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['student_name'] ?? $p['student_id'] ?></td>
                <td>$<?= $p['amount'] ?></td>
                <td><?= ucfirst($p['status']) ?></td>
                <td><?= $p['paid_time'] ?></td>

                <td style="text-align:center;">
                    <a href="/webpragrammingproject/public/?url=PaymentsController/delete/<?= $p['id'] ?>"
                       onclick="return confirm('Are you sure you want to delete this payment?')"
                       class="action-btn delete-btn">
                        <i class="fa-solid fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
