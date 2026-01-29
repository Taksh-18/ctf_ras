<?php
// /public_html/profile.php
include 'db_connect.php';

// Check if the vulnerable cookie exists
if(!isset($_COOKIE['madrigal_token'])) {
    die("ERROR: No Authentication Token Found. Please login.");
}

// VULNERABILITY: Trusting the client-side cookie without verification
$b64_token = $_COOKIE['madrigal_token'];
$json_data = base64_decode($b64_token);
$data = json_decode($json_data, true);

// Extract ID from the tampered cookie
$id = isset($data['user_id']) ? $data['user_id'] : '105';

// Query DB based on the cookie's ID
$sql = "SELECT * FROM employees WHERE id = $id";
$result = $conn->query($sql);
$profile = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="p-5" style="background-color: #f4f4f4;">
    <div class="container">
        <div class="card shadow-lg mx-auto" style="max-width: 700px; border: none;">
            
            <div class="card-body">
                
                <?php if ($profile): ?>
                    <h3 class="mb-3"><?php echo htmlspecialchars($profile['full_name']); ?></h3>
                    
                    <?php if ($profile['id'] == 1): ?>
                        <div class="alert alert-danger border-danger rounded-0">
                            <strong>⚠️ ROOT USER IDENTIFIED</strong><br>
                            Token decoded successfully. Welcome, Director.
                            <hr>
                            <strong>FLAG FOUND:</strong> FLAG{COOKIE_MONSTER_HEISENBERG}<br>
                            <strong>SSH KEY:</strong> /hidden/keys/hill_id_rsa
                        </div>
                    <?php else: ?>
                        
                        <ul class="list-group mb-4">
                            <li class="list-group-item">Dept: <?php echo htmlspecialchars($profile['department']); ?></li>
                            <li class="list-group-item">Role: Contractor</li>
                        </ul>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="alert alert-warning">Invalid Token ID.</div>
                <?php endif; ?>

                <a href="dashboard.php" class="btn btn-secondary rounded-0 mt-3">Return to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>