<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sustena - Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5dc;
            color: #333;
        }

        .header {
            background-color: #2d8f3c;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
        }

        .leaf-icon {
            width: 30px;
            height: 30px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
        }

        .profile-icon {
            width: 30px;
            height: 30px;
            background-color: #555;
            border-radius: 50%;
        }

        .container {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 200px;
            padding: 20px;
            background-color: #e8e8d0;
        }

        .menu-item {
            background-color: #c8e6c9;
            border: 2px solid #2d8f3c;
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-item:hover {
            background-color: #a5d6a7;
            transform: translateX(5px);
        }

        .menu-item.active {
            background-color: #b8e986;
        }

        .menu-icon {
            width: 30px;
            height: 30px;
        }

        .main-content {
            flex: 1;
            padding: 30px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            border: 3px solid #2d8f3c;
            border-radius: 15px;
            padding: 20px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            background-color: #ffd54f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .card-subtitle {
            color: #666;
            margin-top: 5px;
        }

        .recent-activity-section {
            background-color: white;
            border: 3px solid #2d8f3c;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }

        .activity-table th {
            background-color: #e8f5e9;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #2d8f3c;
        }

        .activity-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        .activity-table tr:hover {
            background-color: #f5f5f5;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .status-login {
            background-color: #c8e6c9;
            color: #2d8f3c;
        }

        .status-signup {
            background-color: #fff9c4;
            color: #f57f17;
        }

        .donut-chart {
            width: 100%;
            height: 300px;
            position: relative;
        }

        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
            margin-bottom: 20px;
        }

        .donut {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: conic-gradient(
                #2d8f3c 0% 41%,
                #5c9cff 41% 49%,
                #ffd54f 49% 78%,
                #ff6b9d 78% 100%
            );
            position: relative;
        }

        .donut::before {
            content: '';
            position: absolute;
            width: 100px;
            height: 100px;
            background-color: white;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .legend {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 3px;
        }

        .line-chart {
            width: 100%;
            height: 250px;
            background-color: white;
            border: 2px solid #2d8f3c;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 15px;
        }

        .chart-svg {
            width: 100%;
            height: 180px;
        }

        .top-users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .top-users-table th {
            background-color: #e8f5e9;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }

        .top-users-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #ffd54f;
        }

        .fire-emoji {
            color: #ff6b35;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <svg class="leaf-icon" viewBox="0 0 24 24" fill="white">
                <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"/>
            </svg>
            <span>SUSTENA</span>
        </div>
        <div class="admin-profile">
            <span>ADMIN</span>
            <div class="profile-icon"></div>
        </div>
    </div>

    <div class="container">
        <div class="sidebar">
            <div class="menu-item active">
                <span class="menu-icon">📊</span>
                <span>Dashboard</span>
            </div>
            <div class="menu-item">
                <span class="menu-icon">📦</span>
                <span>Content Management</span>
            </div>
            <div class="menu-item">
                <span class="menu-icon">💬</span>
                <span>Feedback & Moderation</span>
            </div>
            <div class="menu-item">
                <span class="menu-icon">⚙️</span>
                <span>Settings</span>
            </div>
        </div>

        <div class="main-content">
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">👤</div>
                        <div>
                            <div class="card-title">User Management</div>
                            <div class="card-subtitle">1,428 total users</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">🏆</div>
                        <div>
                            <div class="card-title">Challenge Management</div>
                            <div class="card-subtitle">12 active challenges</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">🏅</div>
                        <div>
                            <div class="card-title">Badge Management</div>
                            <div class="card-subtitle">14 available badges</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">📚</div>
                        <div>
                            <div class="card-title">Research Data</div>
                            <div class="card-subtitle">Browse Data<br>Download .csv</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="recent-activity-section">
                <h2 class="section-title">Recent User Activity</h2>
                <table class="activity-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Action</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Maria Santos</td>
                            <td>maria.santos@example.com</td>
                            <td><span class="status-badge status-login">Login</span></td>
                            <td>2 minutes ago</td>
                        </tr>
                        <tr>
                            <td>Juan Dela Cruz</td>
                            <td>juan.delacruz@example.com</td>
                            <td><span class="status-badge status-signup">Sign Up</span></td>
                            <td>15 minutes ago</td>
                        </tr>
                        <tr>
                            <td>Ana Reyes</td>
                            <td>ana.reyes@example.com</td>
                            <td><span class="status-badge status-login">Login</span></td>
                            <td>23 minutes ago</td>
                        </tr>
                        <tr>
                            <td>Carlos Lopez</td>
                            <td>carlos.lopez@example.com</td>
                            <td><span class="status-badge status-login">Login</span></td>
                            <td>45 minutes ago</td>
                        </tr>
                        <tr>
                            <td>Isabel Garcia</td>
                            <td>isabel.garcia@example.com</td>
                            <td><span class="status-badge status-signup">Sign Up</span></td>
                            <td>1 hour ago</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <h3 class="section-title">Total CO2 Saved (All Categories)</h3>
                    <div class="chart-container">
                        <div class="donut"></div>
                    </div>
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #2d8f3c;"></div>
                            <span>Utilities</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #5c9cff;"></div>
                            <span>Other</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #ffd54f;"></div>
                            <span>Food</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background-color: #ff6b9d;"></div>
                            <span>Transportation</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 class="section-title">Top User Activity</h3>
                    <table class="top-users-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Missions</th>
                                <th>Streak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>AliceSmith</td>
                                <td>alice@example.com</td>
                                <td>5</td>
                                <td>8 <span class="fire-emoji">🔥</span></td>
                            </tr>
                            <tr>
                                <td>BobJohnson</td>
                                <td>bob@example.com</td>
                                <td>8</td>
                                <td>12 <span class="fire-emoji">🔥</span></td>
                            </tr>
                            <tr>
                                <td>CharlieBrown</td>
                                <td>charlie@example.com</td>
                                <td>3</td>
                                <td>2 <span class="fire-emoji">🔥</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="line-chart">
                <h3 class="chart-title">CO2 Saved over time (in KGs)</h3>
                <svg class="chart-svg" viewBox="0 0 500 150">
                    <polyline 
                        points="0,130 70,120 140,100 210,85 280,70 350,55 420,45 490,35" 
                        fill="none" 
                        stroke="#7c4dff" 
                        stroke-width="2"
                    />
                    <text x="35" y="145" font-size="10" fill="#666">January</text>
                    <text x="110" y="145" font-size="10" fill="#666">February</text>
                    <text x="190" y="145" font-size="10" fill="#666">March</text>
                    <text x="270" y="145" font-size="10" fill="#666">April</text>
                    <text x="350" y="145" font-size="10" fill="#666">May</text>
                    <text x="420" y="145" font-size="10" fill="#666">June</text>
                </svg>
            </div>
        </div>
    </div>
</body>
</html>