<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Admin Login - School Chronicle</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    :root {
      --primary: #FF6F61;
      --secondary: #FFD700;
      --accent: #4CAF50;
      --light: #FFF8E1;
      --dark: #333333;
    }

    body {
      font-family: "Quicksand", sans-serif;
      background: linear-gradient(135deg, #FF9A8B 0%, #FF6A88 50%, #FF99AC 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .login-container {
      background-color: var(--light);
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      max-width: 1000px;
      width: 100%;
    }

    .login-left {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }

    .login-left::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://www.transparenttextures.com/patterns/bright-squares.png');
      opacity: 0.1;
    }

    .login-right {
      padding: 40px;
    }

    .school-logo {
      text-align: center;
      margin-bottom: 30px;
    }

    .school-logo i {
      font-size: 4rem;
      color: var(--primary);
      background-color: rgba(255, 111, 97, 0.1);
      padding: 20px;
      border-radius: 50%;
    }

    .welcome-title {
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 10px;
      font-size: 2.5rem;
      text-align: center;
    }

    .welcome-subtitle {
      color: #6c757d;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 25px;
      position: relative;
    }

    .form-group label {
      font-weight: 600;
      margin-bottom: 8px;
      color: #495057;
      display: flex;
      align-items: center;
    }

    .form-group label i {
      margin-right: 10px;
      color: var(--primary);
    }

    .form-control {
      padding: 15px 15px 15px 45px;
      border-radius: 12px;
      border: 2px solid #e1e5eb;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(255, 111, 97, 0.25);
    }

    .input-icon {
      position: absolute;
      left: 15px;
      top: 42px;
      color: #6c757d;
    }

    .btn-login {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      border: none;
      padding: 15px 30px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 1.1rem;
      width: 100%;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(255, 111, 97, 0.4);
    }

    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(255, 111, 97, 0.5);
    }

    .alert-box {
      padding: 15px;
      border-radius: 12px;
      margin-bottom: 25px;
      font-weight: 600;
      display: flex;
      align-items: center;
    }

    .alert-success {
      background-color: rgba(76, 175, 80, 0.2);
      color: #4caf50;
      border: 2px solid #4caf50;
    }

    .alert-error {
      background-color: rgba(244, 67, 54, 0.2);
      color: #f44336;
      border: 2px solid #f44336;
    }

    .alert-box i {
      margin-right: 10px;
      font-size: 1.2rem;
    }

    .mascot {
      text-align: center;
      margin-top: 20px;
    }

    .mascot img {
      max-width: 150px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-10px);
      }
    }

    .feature-list {
      list-style-type: none;
      padding: 0;
      margin-top: 30px;
    }

    .feature-list li {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .feature-list i {
      background-color: rgba(255, 255, 255, 0.2);
      padding: 10px;
      border-radius: 50%;
      margin-right: 15px;
      font-size: 1.2rem;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-links {
      text-align: center;
      margin-top: 20px;
    }

    @media (max-width: 768px) {
      .login-left {
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="row no-gutters">
      <!-- Left side with information -->
      <div class="col-md-5 login-left">
        <h2 class="font-weight-bold">Welcome Back, Administrator!</h2>
        <p>Access your dashboard to manage the school newspaper and guide our young writers.</p>

        <ul class="feature-list">
          <li><i class="fas fa-tachometer-alt"></i> Manage content and publications</li>
          <li><i class="fas fa-users"></i> Oversee student writers</li>
          <li><i class="fas fa-chart-line"></i> Track engagement metrics</li>
          <li><i class="fas fa-cog"></i> Configure system settings</li>
        </ul>

        <div class="mascot">
          <img src="https://i.imgur.com/9sBk9cy.png" alt="Scribble the Owl" class="img-fluid">
        </div>
      </div>

      <!-- Right side with form -->
      <div class="col-md-7 login-right">
        <div class="school-logo">
          <i class="fas fa-user-shield"></i>
        </div>

        <h1 class="welcome-title">Admin Login</h1>
        <p class="welcome-subtitle">Sign in to your administrator account</p>

        <!-- Message Display -->
        <?php
        if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          if ($_SESSION['status'] == "200") {
            echo '<div class="alert-box alert-success">';
            echo '<i class="fas fa-check-circle"></i> ' . $_SESSION['message'];
            echo '</div>';
          } else {
            echo '<div class="alert-box alert-error">';
            echo '<i class="fas fa-exclamation-circle"></i> ' . $_SESSION['message'];
            echo '</div>';
          }
          unset($_SESSION['message']);
          unset($_SESSION['status']);
        }
        ?>

        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
            <div class="position-relative">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
            </div>
          </div>

          <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Password</label>
            <div class="position-relative">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
            </div>
          </div>

          <button type="submit" class="btn btn-login" name="loginUserBtn">
            <i class="fas fa-sign-in-alt mr-2"></i> Login
          </button>

          <div class="login-links">
            <p class="mt-3">Don't have an account? <a href="register.php" class="text-primary font-weight-bold">Register as Admin</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>

</html>