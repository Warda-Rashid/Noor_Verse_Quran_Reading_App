<?php
include 'config.php';
session_start();

if (isset($_SESSION['username']) && isset($_POST['topic_type']) && isset($_POST['item_id'])) {
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $topic_type = mysqli_real_escape_string($conn, $_POST['topic_type']);
    $item_id = mysqli_real_escape_string($conn, $_POST['item_id']);

    // Check duplicate
    $check = mysqli_query($conn, "SELECT id FROM save_learning_progress WHERE username='$username' AND topic_type='$topic_type' AND item_id='$item_id'");
    
    if (mysqli_num_rows($check) == 0) {
        $insert = mysqli_query($conn, "INSERT INTO save_learning_progress (username, topic_type, item_id) VALUES ('$username', '$topic_type', '$item_id')");
        if ($insert) {
            echo "SUCCESS_SAVED";
        } else {
            echo "ERROR";
        }
    } else {
        echo "ALREADY_SAVED";
    }
} else {
    echo "INVALID";
}
?>