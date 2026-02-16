<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Payments</title>
</head>
<body>

<h2>My Payment History</h2>

<a href="/webpragrammingproject/public/?url=StudentController/dashboard">Back</a>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Paid Time</th>
    </tr>

    <?php foreach($payments as $pay): ?>
        <tr>
            <td><?php echo $pay['id']; ?></td>
            <td><?php echo $pay['amount']; ?></td>
            <td><?php echo $pay['status']; ?></td>
            <td><?php echo $pay['paid_time']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
