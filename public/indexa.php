<?php

session_start();
$app_name = 'sewa-teropong';

if (isset($_SESSION['user']) && isset($_SESSION['app']) && $_SESSION['app'] === $app_name) {
  header("Location: app");
  exit();
}

// Cek dan set token CSRF
if (!isset($_SESSION['token'])) {
  $_SESSION['token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['token'];
$error = false;

include '../conn.php';

// Get IP address
if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
  $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
  $ip_address = $_SERVER['REMOTE_ADDR'];
}

$date = date("Y-m-d");
$time = date("H:i");




if ($_SERVER["REQUEST_METHOD"] === "POST") {
  include '../conn.php';
  $username = htmlspecialchars(addslashes($_POST['username']));
  $password = htmlspecialchars(addslashes($_POST['password']));
  $token = $_POST['csrf_token'] ?? '';

  // Cek token CSRF
  if ($token !== $csrf_token) {
    $error = true; // Token tidak valid
  } else {
    // Lakukan query untuk mencari user berdasarkan username
    $query = "SELECT * FROM tb_accounts WHERE BINARY username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
      $error = true;
    } else {
      $user = $result->fetch_assoc();

      // Periksa apakah password cocok
      if (!password_verify($password, $user['password'])) {
        $error = true;
      } else {
        $_SESSION['app'] = $app_name;
        $_SESSION['browser'] = md5($_SERVER['HTTP_USER_AGENT']);
        $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['user'] = array(
          'nama_user' => $user['nama_user'],
          'username' => $user['username'],
          'role' => $user['role'],
        );
        header("Location: app?data=dashboard");
        exit;
      }
    }


    $stmt->close();
    $conn->close();
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>LOGIN</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
  <link href="assets/images/brand-logos/sak-jagat.ico" rel="icon">
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <!-- <link href="assets/css/style.css" rel="stylesheet"> -->
  <style>
    /* body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f6f9ff;
        } */

    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background-image: url("assets/images/login/mountain.jpg");
      background-size: cover;
      background-repeat: no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      max-width: 400px;
      width: 90%;
      margin: auto;
      padding: 40px;
      background-color: rgba(255, 255, 255, 0.9);
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
      border-radius: 8px;
    }


    .card-body {
      padding: 0;
    }

    .form-group {
      padding: 0 20px;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      margin-top: 6px;
    }

    button {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 4px;
      background-color: #007bff;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background-color: #0056b3;
    }

    @keyframes shake {
      0% {
        transform: translateX(0);
      }

      25% {
        transform: translateX(15px);
      }

      50% {
        transform: translateX(-15px);
      }

      75% {
        transform: translateX(15px);
      }

      100% {
        transform: translateX(0);
      }
    }


    .shake {
      animation: shake 2s;
    }

    .alert-custom {
      font-size: 14px;
      padding: 3px;

    }
  </style>
</head>

<body>

  <div class="login-box">
    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
      </div>
      <!-- <br> -->
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" maxlength="15" placeholder="Enter password" required>
      </div>
      <br>
      <div id="alert">
        <?php if (isset($error) && $error === true) { ?>
          <div class="alert alert-danger alert-custom d-flex align-items-center" role="alert">
            <svg class="bi flex-shrink-0 me-2" width="10" height="20" role="img" aria-label="Danger:">
              <use xlink:href="#exclamation-triangle-fill" />
            </svg>
            <div>
              <i class="fas fa-warning" style="font-size: 18px;"></i>
              &nbsp;username atau password salah
            </div>
          </div>
        <?php } ?>
      </div>
      <center>
        <button type="submit" class="btn btn-primary text-center" style="width: 15em;">LOGIN</button>
      </center>

    </form>
    <!-- <i>UNDER MAINTENANCE</i> -->

  </div>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


</body>

</html>

<script>
  <?php if (isset($error) && $error === true) { ?>
    document.getElementById('alert').classList.add('shake'); // Tambahkan kelas shake untuk animasi
  <?php } ?>
</script>