<?php
// /public_html/index.php
session_start();
include 'db_connect.php'; // Connect to DB

if(isset($_SESSION['user'])) { header("Location: dashboard.php"); exit(); }

// Login Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // VULNERABILITY NOTE: This is vulnerable to SQL Injection (Authentication Bypass).
    // Participants can login as admin using: ' OR 1=1 -- 
    // OR they can use the credentials found in the CSV.
    $sql = "SELECT * FROM employees WHERE username = '$user' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user'] = $row['username'];
        $_SESSION['id'] = $row['id'];
        $_SESSION['role'] = $row['department']; // e.g. 'Production'
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid Credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blume Corp | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="blume-bg">
    <div class="container d-flex align-items-center justify-content-center" style="height: 100vh;">
        <div class="card shadow-lg p-4" style="width: 400px; border-top: 4px solid #0dcaf0;">
            <div class="text-center mb-4"> 
                <h2 class="text-info fw-bold">BLUME</h2>
                <h6 class="text-muted">ctOS 3.0 ACCESS</h6> 
            </div>
           
            <?php if(isset($error)): ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php endif; ?> 

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">USERNAME</label>
                    <input type="text" name="user" class="form-control rounded-0">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">PASSWORD</label>
                    <input type="password" name="pass" class="form-control rounded-0"><!-- Use the hint found in the HTML source code of the login page: "Password policy was 'blue_ice' + last 2 digits of current year. -->
                </div>
                <button type="submit" class="btn btn-info w-100 rounded-0 fw-bold">LOGIN</button>
            </form>
            
            <div class="mt-3 text-center">
                <small class="text-muted" style="font-size: 0.7em;">Legacy Madrigal Node</small>
            </div>
        </div>
    </div>

</body>
</html>