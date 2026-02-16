<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #001f3f;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            padding-top: 15px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 22px;
            color: #FFD700;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 17px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar a:hover {
            background: #074f9b;
            cursor: pointer;
        }

        .main-content {
            margin-left: 230px;
            padding: 20px;
        }

        .top-bar {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.15);
            margin-bottom: 20px;
        }

        .top-bar h1 {
            margin: 0;
            font-size: 26px;
        }

        /* Dashboard Widgets */
        .cards {
            display: flex;
            gap: 20px;
        }

        .card {
            background: white;
            flex: 1;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 3px 8px rgba(100,100,100,0.15);
            text-align: center;
        }

        .card h3 {
            color: #555;
            margin-bottom: 10px;
        }

        .card span {
            font-size: 32px;
            font-weight: bold;
            color: #074f9b;
        }

        .logout-btn {
            background: darkred;
            padding: 10px;
            display: block;
            text-align: center;
            margin: 20px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: red;
        }

    </style>

</head>

<body>

    <div class="sidebar">
        <h2>ADMIN PANEL</h2>

        <a href="/webpragrammingproject/public/?url=AdminController/dashboard">🏠 Dashboard</a>
        <a href="/webpragrammingproject/public/?url=StudentsController/index">👨‍🎓 Manage Students</a>
        <a href="/webpragrammingproject/public/?url=RoomsController/index">🏨 Manage Rooms</a>
        <a href="/webpragrammingproject/public/?url=AllocationsController/index">🛏 Room Allocations</a>
         <a href="/webpragrammingproject/public/?url=PaymentsController/index">manage payments</a>

        <a href="/webpragrammingproject/public/?url=AuthController/logout" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">

        <div class="top-bar">
            <h1>Welcome Admin 👋</h1>
            <p>Here is your system overview</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Students</h3>
                <span>52</span>
            </div>

            <div class="card">
                <h3>Total Rooms</h3>
                <span>15</span>
            </div>

            <div class="card">
                <h3>Allocated</h3>
                <span>6</span>
            </div>
        </div>

    </div>

</body>
</html>
