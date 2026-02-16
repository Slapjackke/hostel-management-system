<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 85%;
            margin: 50px auto;
        }

        h2 {
            text-align: center;
            color: #333;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #0d6efd;
            color: white;
            padding: 14px;
            font-size: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #555;
        }

        tr:hover {
            background: #eaf2ff;
        }

        .status-paid {
            background: #28a745;
            padding: 6px 10px;
            border-radius: 8px;
            color: white;
            font-size: 13px;
        }

        .status-pending {
            background: #ffc107;
            padding: 6px 10px;
            border-radius: 8px;
            color: white;
            font-size: 13px;
        }

        .status-rejected {
            background: #dc3545;
            padding: 6px 10px;
            border-radius: 8px;
            color: white;
            font-size: 13px;
        }

        .btn-back {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
            background: #0d6efd;
            padding: 10px 25px;
            border-radius: 8px;
            color: white;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #0b5ed7;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: red;
            background: #ffe5e5;
            border-radius: 10px;
            font-size: 18px;
        }

    </style>
</head>

<body>

<div class="container">
    <h2>My Payments</h2>

    <div class="card">

        <?php if (!empty($payments)): ?>
            <table>
                <tr>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Paid Time</th>
                </tr>

                <?php foreach ($payments as $p): ?>
                <tr>
                    <td>$<?= number_format($p['amount'], 2) ?></td>

                    <td>
                        <?php if ($p['status'] == "Paid"): ?>
                            <span class="status-paid">Paid</span>
                        <?php elseif ($p['status'] == "Pending"): ?>
                            <span class="status-pending">Pending</span>
                        <?php else: ?>
                            <span class="status-rejected">Rejected</span>
                        <?php endif; ?>
                    </td>

                    <td><?= htmlspecialchars($p['paid_time']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

        <?php else: ?>
            <div class="no-data">No payments made yet.</div>
        <?php endif; ?>

        <a href="/webpragrammingproject/public/?url=StudentsController/dashboard" class="btn-back">
            ← Back to dashboard
        </a>

    </div>

</div>

</body>
</html>
