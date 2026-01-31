<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard - Posture Perfect</title>
        <link rel="stylesheet" href="../../css/home_style.css">
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar">
            <div class="logo">Posture Perfect</div>
            <div class="nav-links">
                <a href="#dashboard">Result</a>
                <a href="#profile">Profile</a>
            </div>
        </nav>
        <!-- DASHBOARD WRAPPER -->
        <main class="dashboard">

            <!-- WELCOME SECTION -->
            <section class="welcome">
                <div class="welcome-text">
                    <h1>Welcome back, James 👋</h1>
                    <p>Your posture health at a glance. Last check was <strong>3 days ago</strong>.</p>
                </div>

                <button class="primary-btn">Check Posture Now</button>
            </section>

            <!-- DASHBOARD CARDS -->
            <section class="dashboard-cards">

                <!-- RESULTS CARD -->
                <div class="dashboard-card">
                    <h3>Latest Results</h3>
                    <ul class="card-list">
                        <li>Forward Head Posture</li>
                        <li>Rounded Shoulders</li>
                    </ul>
                </div>

                <!-- RECOMMENDATION CARD -->
                <div class="dashboard-card">
                    <h3>Recommended Exercises</h3>
                    <ul class="card-list">
                        <li>Chin Tucks</li>
                        <li>Wall Angels</li>
                    </ul>
                </div>

                <!-- HISTORY CARD -->
                <div class="dashboard-card">
                    <h3>Posture History</h3>
                    <ul class="card-list">
                        <li>Jan 31, 2026 – Rounded Shoulders</li>
                        <li>Jan 28, 2026 – Forward Head</li>
                    </ul>
                </div>

            </section>

        </main>

        </section>
        <script src="../../js/dashboard.js"></script>
    </body>
</html>
