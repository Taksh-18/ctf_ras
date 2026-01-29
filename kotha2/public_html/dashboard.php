<?php
// /public_html/dashboard.php
session_start();
include 'db_connect.php';
// Add this to dashboard.php AFTER session_start()
if (!isset($_COOKIE['madrigal_token']) && isset($_SESSION['id'])) {
    // Re-create the token if it's missing but user is logged in
    $token_data = json_encode(["user_id" => $_SESSION['id'], "role" => "contractor"]);
    $b64_token = base64_encode($token_data);
    setcookie("madrigal_token", $b64_token, time() + 3600, "/");
    
    // Refresh to ensure cookie is readable
    header("Refresh:0"); 
}

// --- NEW AUTHENTICATION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Check credentials against DB
    $sql = "SELECT * FROM employees WHERE username = '$user' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // VULNERABILITY: We create a client-side cookie with permissions
        // Data: {"user_id": 105, "role": "contractor"}
        $token_data = json_encode(["user_id" => $row['id'], "role" => "contractor"]);
        $b64_token = base64_encode($token_data);
        
        // Set cookie for 1 hour
        setcookie("madrigal_token", $b64_token, time() + 3600, "/");
        
        $_SESSION['user'] = $row['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.php?error=1");
        exit();
    }
}

// Check if user is logged in
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blume | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-4 border-bottom border-info">
        <span class="navbar-brand text-info">BLUME <span class="text-white small">| INTRA-NET</span></span>
        <span class="text-white">User: <?php echo htmlspecialchars($_SESSION['user']); ?></span>
        <div class="d-flex text-white">
    <span class="me-3">User: <?php echo htmlspecialchars($_SESSION['user']); ?></span>
    <a href="logout.php" class="text-info text-decoration-none fw-bold">
        [X] DISCONNECT
    </a>
</div>
    </nav>
    

    <div class="container mt-5">
        <div class="alert alert-secondary border-info rounded-0">
            <strong>System Notification:</strong> Session active via Madrigal Legacy Token.
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm rounded-0">
                    <div class="card-header bg-light fw-bold">My Profile</div>
                    <div class="card-body">
                        <p>Welcome to the node. Your access level is determined by your <code>madrigal_token</code>.</p>
                        <hr>
                        <a href="profile.php" class="btn btn-outline-info rounded-0">View My Verified Profile</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card shadow-sm rounded-0">
                    <div class="card-header bg-warning text-dark fw-bold">Feedback</div>
                    <div class="card-body">
                        <form method="GET">
                            <textarea name="feedback" class="form-control rounded-0 mb-2"></textarea>
                            <button class="btn btn-dark btn-sm w-100 rounded-0">Send</button>
                        </form>
                    </div>
                </div>
                <!--FLAG{GATHER_THE_INGREDIENTS}-->
            </div>
        </div>
    </div>
</body>
</html>