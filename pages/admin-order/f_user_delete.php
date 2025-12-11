<?php

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $sql = "UPDATE tb_accounts SET del_status = 'deleted' WHERE id_user = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    // $conn->close();
}
