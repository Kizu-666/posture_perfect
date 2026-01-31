<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Posture Perfect</title>
        <link rel="stylesheet" href="../../css/style.css">
    </head>
    <body>
        <nav class="navbar">
            <div class="logo">Posture Perfect</div>
            <div class="nav-links">
                <button id="loginBtn" class="nav-btn login">Login</button>
                <button id="signupBtn" class="nav-btn signup">Sign Up</button>
            </div>
        </nav>

        <section class="hero">
            <h1>Check Your Posture Easily</h1>
            <p>Posture Perfect analyzes your posture from a single photo, giving instant insights and tips to maintain a healthy stance. No clutter, just clear feedback.</p>
            <a href="#photo-steps" class="cta-btn">Get Started</a>
            <img src="../../images/posture-hero.png" alt="Posture Illustration">
        </section>

        <section id="photo-steps" class="photo-steps">
            <h2>How to Take Your Photo</h2>
            <div class="steps-cards">
                <div class="step-card">
                    <img src="../../images/fully_body.png" alt="Full Body">
                    <h3>Full Body Photo</h3>
                    <p>Ensure your entire body is visible for accurate analysis.</p>
                </div>
                <div class="step-card">
                    <img src="../../images/stand_straight.png" alt="Stand Straight">
                    <h3>Stand Straight</h3>
                    <p>Keep shoulders relaxed and arms at your sides.</p>
                </div>
                <div class="step-card">
                    <img src="../../images/side_view.png" alt="Side View">
                    <h3>Side View</h3>
                    <p>Capture posture from the side for spinal alignment assessment.</p>
                </div>
                <div class="step-card">
                    <img src="../../images/feet_and_clothing.png" alt="Feet & Clothing">
                    <h3>Feet & Clothing</h3>
                    <p>Feet flat, neutral clothing, plain background.</p>
                </div>
            </div>
        </section>

        <div id="authModal" class="modal">
            <div class="modal-content">
                <span id="closeModal" class="close">&times;</span>
                <h2 id="modalTitle">Welcome</h2>

                <!-- Login Form -->
                <form id="loginForm" class="auth-form">
                    <input type="email" placeholder="Email" pattern="" required>
                    <input type="password" placeholder="Password" required>
                    <button type="submit" class="modal-btn">Login</button>
                    <button type="button" id="guestBtn" class="modal-btn guest">Continue as Guest</button>
                </form>

                <!-- Sign Up Form -->
                <form id="signupForm" class="auth-form" style="display:none;">
                    <input type="text" name="username" placeholder="Username" required maxlength="50">
                    <input type="email" name="email" placeholder="Email" required maxlength="100">
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="number" name="height_cm" placeholder="Height (cm)" min="50" max="250" step="0.1">
                    
                    <select name="gender" required>
                        <option value="" disabled selected>Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>

                    <button type="submit" class="modal-btn">Sign Up</button>
                </form>
            </div>
        </div>
        <script src="../../js/modal.js"></script>
    </body>
</html>