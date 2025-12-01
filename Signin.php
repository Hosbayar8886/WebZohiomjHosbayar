<?php
// Define the correct username and password
    $correct_email = "Admin";
    $correct_password = "Password";

// Initialize error message
    $error_message = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the username and password from the form
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate the credentials
    if ($email === $correct_email && $password === $correct_password) {
       // Successful login
       echo '<script> alert("ТА АМЖИЛТТАЙ НЭВТЭРЛЭЭ!")</script>';
       // You can redirect to another page here if needed
        header("Location: index.php");
    } else {
       // Invalid credentials
       echo '<script> alert("ТАНЫ НЭВТРЭХ НЭР ЭСВЭЛ НУУЦ ҮГ БУРУУ БАЙНА!!!")</script>';
        }
    }   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Нэвтрэх</title>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@400;700&family=Handle&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            font-family: 'Times New Roman', Times, serif;
            background: linear-gradient(to right, #e6f0fa, #cce0f5, #99c2e6, #66a3d9, #3385cc, #1a66b3);
            background-size: 500% 500%;
            transition: background 2s ease;
        }

        .container {
            max-width: 450px;
            position: relative;
        }

        .card {
            position: fixed;
            width: 25%;
            padding: 1rem;
            text-align: center;
            border-radius: 20px;
            background-color: white;
            transition: all 0.3s;
            transform: translate(-50%, -50%) rotateX(95deg);
            top: 50%;
            left: 50%;
            opacity: 0;
        }

        .card.is-show {
            opacity: 1;
            transform: translate(-50%, -50%);
        }

        .card-body h2 {
            font-size: 1.8rem;
            color: #188DDE;
        }

        .btn {
            display: block;
            margin: 1rem auto;
            padding: 0.8rem 2rem;
            color: oldlace;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-register {
            background-color: #188DDE;
        }

        .btn-login {
            background-color: #188DDE;
        }

        .btn-back {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #188DDE;
            color: #188DDE;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            margin: 1rem 0;
        }

        .icon {
            margin: 0 0.5rem;
            font-size: 1.5rem;
            color: #188DDE;
        }

        body.is-register {
            background-position: 100% 50%;
        }

        body.is-login {
            background-position: 100% 50%;
        }
        header {
            background-color: #188DDE;
            }
        footer {
            background-color: #188DDE;
            color: oldlace;
        }
        .btn-home {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #188DDE;
            font-size: 24px;
            text-decoration: none;
        }
        .btn-home:hover {
            color: black;
        }
        input[type="text"], input[type="password"], input[type="name"] {
            width: 50%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .custom-img {
        width: 400px;
        height: auto; 
        }

    </style>

</head>
<body>
    
    <main>
    <div class="container">
        <div class="card-wrap">

            <div class="card card--welcome is-show" id="welcome">
                <div class="card-body">
                <a href="index.php" class="btn-home">
                    <i class="fas fa-home"></i>
                </a>
                    <h2>ZozuMed</h2>
                    <div class="btn-wrap">
                      <a class="btn btn-login js-btn" data-target="login">НЭВТРЭХ</a>
                      <a class="btn btn-register js-btn" data-target="register">БҮРТГҮҮЛЭХ</a>
                    </div>
                </div>
            </div>
            
            <div class="card card--login" id="login">
              <div class="card-body">
              <a href="index.php" class="btn-home">
                    <i class="fas fa-home"></i>
              </a>
                <h2>ZozuMed</h2>
                <form method="post" action="login.php">
                <input type="text" placeholder="И-мэйл хаяг" name="email" required><br>
                <input type="password" placeholder="Нууц үг" name="password" required><br>
                <button type="submit" class="btn btn-login">НЭВТРЭХ</button>
        </form>
                  <button class="btn-back js-btn" data-target="welcome">
                    <i class="fas fa-arrow-left"></i>
                  </button>
              </div>
          </div>
      </div>
  </div>

  <div class="card card--register" id="register">
    <div class="card-body">
        <a href="index.php" class="btn-home">
            <i class="fas fa-home"></i>
        </a>
        <h2>ZozuMed</h2>
        <form>
            <input type="name" placeholder="Нэр" name="Name" required> 
            <input type="text" placeholder="Нас" name="Age" required><br>
            <input type="text" placeholder="Утас" name="Phone" required><br>
            <input type="text" placeholder="Хаяг" name="Address" required><br>
            <input type="text" placeholder="И-мэйл" name="Email" required><br>
            <input type="password" placeholder="Шинэ нууц үг" name="Password" required><br>
            <input type="password" placeholder="Нууц үг давтах" name="Password_Check" required>
            <button class="btn btn-register" type="submit" value= "submit">БҮРТГҮҮЛЭХ</button>
        </form>
        <button class="btn-back js-btn" data-target="welcome">
            <i class="fas fa-arrow-left"></i>
        </button>
    </div>
</div>

    </main>
    <script>
        const cards = document.querySelectorAll('.card');
        const btns = document.querySelectorAll('.js-btn');

        btns.forEach(btn => {
            btn.addEventListener('click', handleClick);
        });

        function handleClick(event) {
            const targetID = event.currentTarget.getAttribute('data-target');
            const targetCard = document.getElementById(targetID);

            if (targetCard) {
                changeBackground(targetID);
                showCard(targetCard);
            }
        }

        function changeBackground(target) {
            document.body.className = '';
            document.body.classList.add(`is-${target}`);
        }

        function showCard(targetCard) {
            cards.forEach(card => card.classList.remove('is-show'));
            targetCard.classList.add('is-show');
        }
    </script>
</body>
</html>
