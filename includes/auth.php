<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Hàm kiểm tra quyền truy cập
 * @param array $allowed_roles 
 */
function checkRole($allowed_roles) {
    
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit();
    }

    
    $user_role = $_SESSION['user']['role']; 
    
   
    if (!in_array($user_role, $allowed_roles)) {
        echo "<script>
                alert('Bạn không có quyền truy cập vào chức năng này!');
                window.location.href = '../index.php';
              </script>";
        exit();
    }
}
?>