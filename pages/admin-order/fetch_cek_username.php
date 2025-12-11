<?php


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $username = $_GET['username'];
    // $username_primary = $_SESSION['user']['username'];
    // $username_user = $username_primary . '-' . $username;
    $stmt = $conn->prepare("SELECT COUNT(*) FROM tb_accounts WHERE (del_status != 'deleted' OR del_status IS NULL) AND BINARY  username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();

    if ($count > 0) {
        echo 'exists';
    } else {
        echo 'available';
    }
    $stmt->close();
    // $conn->close();
}
