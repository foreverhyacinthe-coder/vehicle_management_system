<?php

session_start();
include("../config/database.php");

$message="";

if(isset($_POST['register']))
{
    $names = trim($_POST['names']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $password_raw = $_POST['password'];

    if(empty($names) || empty($email) || empty($phone) || empty($national_id) || empty($password_raw))
    {
        $message = "All fields are required.";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $message = "Invalid email format.";
    }
    else
    {
        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        $checkEmail = $conn->prepare("SELECT id FROM admins WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        if($checkEmail->num_rows > 0)
        {
            $message = "An admin with this email already exists.";
        }
        else
        {
            $checkPhone = $conn->prepare("SELECT id FROM admins WHERE phone = ?");
            $checkPhone->bind_param("s", $phone);
            $checkPhone->execute();
            $checkPhone->store_result();

            if($checkPhone->num_rows > 0)
            {
                $message = "An admin with this phone number already exists.";
            }
            else
            {
                $checkNat = $conn->prepare("SELECT id FROM admins WHERE national_id = ?");
                $checkNat->bind_param("s", $national_id);
                $checkNat->execute();
                $checkNat->store_result();

                if($checkNat->num_rows > 0)
                {
                    $message = "An admin with this National ID already exists.";
                }
                else
                {
                    $stmt = $conn->prepare("INSERT INTO admins (names, email, phone, national_id, password) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssss", $names, $email, $phone, $national_id, $password);

                    if($stmt->execute())
                    {
                        $_SESSION['message'] = "Admin registered successfully. Please login.";
                        header("Location: login.php");
                        exit();
                    }
                    else
                    {
                        $message = "Error: " . $stmt->error;
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - MAGERWA VTS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-page">
<div class="auth-brand">
    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
    <span>MAGERWA VTS</span>
</div>
<div class="card auth-card">
<div class="card-header">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
    <div class="mt-2">Create admin account</div>
</div>
<div class="card-body">

<?php if($message!=""){ ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($message); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<form method="POST" class="auth-form">

<div class="mb-3">
<label class="form-label">Full Name</label>
<input type="text"
name="names"
class="form-control"
placeholder="John Doe"
required>
</div>

<div class="mb-3">
<label class="form-label">Email Address</label>
<input type="email"
name="email"
class="form-control"
placeholder="admin@magerwa.rw"
required>
</div>

<div class="mb-3">
<label class="form-label">Phone Number</label>
<input type="text"
name="phone"
class="form-control"
placeholder="+250 788 000 000"
required>
</div>

<div class="mb-3">
<label class="form-label">National ID</label>
<input type="text"
name="national_id"
class="form-control"
placeholder="e.g. 1199080012345678"
required>
</div>

<div class="mb-3">
<label class="form-label">Password</label>
<input type="password"
name="password"
class="form-control"
placeholder="Create a strong password"
required>
</div>

<button
name="register"
class="btn btn-primary w-100 mt-2">
Create Account
</button>
</form>

<div class="auth-links">
Already have an account? <a href="login.php">Login</a>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
