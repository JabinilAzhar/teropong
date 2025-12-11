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
        $query = "SELECT * FROM tb_accounts WHERE  (del_status != 'deleted' OR del_status IS NULL) AND BINARY username = ?";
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
                    'id_user' => $user['id_user'],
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
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-toggled="close">

<head>

    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=no'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title> Login</title>
    <meta name="keywords" content="admin,admin dashboard,admin panel,admin template,bootstrap,clean,dashboard,flat,jquery,modern,responsive,premium admin templates,responsive admin,ui,ui kit.">

    <!-- Favicon -->
    <link rel="icon" href="assets/images/brand-logos/teropong.ico" type="image/x-icon">


    <!-- Authentication-main Js -->
    <script src="assets/js/authentication-main.js"></script>

    <!-- Bootstrap Css -->
    <link id="style" href="assets/libs/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Style Css -->
    <link href="assets/css/styles.min.css" rel="stylesheet">

    <!-- Icons Css -->
    <link href="assets/css/icons.css" rel="stylesheet">

    <script>
        if (localStorage.spruhalandingdarktheme) {
            document.querySelector("html").setAttribute("data-theme-mode", "dark")
        }
        if (localStorage.spruhalandingrtl) {
            document.querySelector("html").setAttribute("dir", "rtl")
            document.querySelector("#style")?.setAttribute("href", "assets/libs/bootstrap/css/bootstrap.rtl.min.css");
        }
    </script>

</head>

<body class="error-1">



    <div class="page main-signin-wrapper">

        <!-- Start::row-1 -->
        <div class="row signpages text-center">
            <div class="col-md-12">
                <div class="card mb-0">
                    <div class="row row-sm">
                        <div class="col-lg-6 col-xl-5 d-none d-lg-block text-center bg-primary details">
                            <div class="mt-5 pt-4 p-2 position-absolute">

                                <div class="clearfix"></div>
                                <img src="assets/images/brand-logos/teropong.png" class="ht-200 mb-0" alt="user">
                                <h5 class="mt-4">SkyLens</h5>
                                <span class="text-white-6 fs-13 mb-5 mt-xl-0">Catch the Light of the Cosmos and Dream Beyond</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xl-7 col-xs-12 col-sm-12 login_form ">
                            <div class="main-container container-fluid">
                                <div class="row row-sm">
                                    <div class="card-body mt-2 mb-2">
                                        <div class="clearfix"></div>
                                        <form method="POST" action="">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

                                            <h5 class="text-start mb-2">Signin to Your Account</h5>
                                            <div class="form-group text-start">
                                                <label class="form-label">Username</label>
                                                <input class="form-control" placeholder="Enter Username" id="username" name="username" type="text">
                                            </div>
                                            <div class="form-group text-start">
                                                <label class="form-label">Password</label>
                                                <input class="form-control" placeholder="Enter Password" id="password" name="password" type="password">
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
                                            <br>
                                            <div class="d-grid">
                                                <button type="submit" class="btn btn-primary">Sign In</button>
                                            </div>
                                        </form>
                                        <div class="text-start mt-5 ms-0">
                                            <div class="mb-1"><a href="forgot.html"></a></div>
                                            <div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End::row-1 -->

    </div>


    <!-- Bootstrap JS -->
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>


</body>

</html>