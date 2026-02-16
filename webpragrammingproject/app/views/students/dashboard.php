<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>

    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: "Poppins", sans-serif;
            background: #f4f6fa;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #1c1c6e;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
        }

        .logo {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
            margin: 10px 0;
            font-size: 15px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #5757d1;
        }

        .sidebar .logout {
            margin-top: 30px;
            background: #ff4040;
        }

        /* Content */
        .content {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 30px;
        }

        .welcome-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.08);
        }

        .welcome-card h2 {
            font-weight: 600;
        }

        .cards {
            margin-top: 30px;
            display: flex;
            gap: 20px;
        }

        .card {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.05);
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card i {
            font-size: 35px;
            margin-bottom: 15px;
            color: #1c1c6e;
        }

        .card span {
            display: block;
            font-size: 17px;
            font-weight: 500;
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">Student Portal</div>

        <a href="/webpragrammingproject/public/?url=StudentsController/dashboard">
            <i class="fa fa-home"></i> Dashboard
        </a>

        <a href="/webpragrammingproject/public/?url=StudentsController/profile">
            <i class="fa fa-user"></i> Profile
        </a>

        <a href="/webpragrammingproject/public/?url=StudentsController/myPayments">
            <i class="fa fa-wallet"></i> My Payments
        </a>

        <a href="/webpragrammingproject/public/?url=StudentsController/myRoom">
            <i class="fa fa-bed"></i> My Room
        </a>

        <a href="/webpragrammingproject/public/?url=AuthController/logout" class="logout">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">

        <div class="welcome-card">
            <h2>Welcome <?= htmlspecialchars($username) ?>👋</h2>
            <p>Your personalized dashboard shows your details, payments, and room allocation.</p>
        </div>


        <div class="cards">
            <div class="card" onclick="window.location.href='/webpragrammingproject/public/?url=StudentsController/profile'">
                <i class="fa fa-user"></i>
                <span>View Profile</span>
            </div>

            <div class="card" onclick="window.location.href='/webpragrammingproject/public/?url=StudentsController/myPayments'">
                <i class="fa fa-wallet"></i>
                <span>Payments</span>
            </div>

            <div class="card" onclick="window.location.href='/webpragrammingproject/public/?url=StudentsController/myRoom'">
                <i class="fa fa-bed"></i>
                <span>Room Allocation</span>
            </div>
        </div>
        
    </div>

</body>
</html>
