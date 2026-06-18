<?php

include("../includes/auth_check.php");
include("../config/database.php");

$message="";

if(isset($_POST['save']))
{
    $names = trim($_POST['names']);
    $national_id = trim($_POST['national_id']);
    $telephone = trim($_POST['telephone']);
    $address = trim($_POST['address']);

    if(empty($names) || empty($national_id) || empty($telephone) || empty($address))
    {
        $message = "All fields are required.";
    }
    else
    {
        $check = $conn->prepare("SELECT id FROM clients WHERE national_id = ?");
        $check->bind_param("s", $national_id);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0)
        {
            $message = "A client with this National ID already exists.";
        }
        else
        {
            $stmt = $conn->prepare("INSERT INTO clients (names, national_id, telephone, address) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $names, $national_id, $telephone, $address);

            if($stmt->execute())
            {
                $_SESSION['message'] = "Client registered successfully.";
                header("Location: view_clients.php");
                exit();
            }
            else
            {
                $message = $stmt->error;
            }
        }
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Add Client</h2>
<p class="page-subtitle">Register a new client to the system</p>

<div class="card" style="max-width: 700px;">
<div class="card-body">

<?php if($message!=""){ ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($message); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Names</label>
<input type="text"
name="names"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">National ID</label>
<input type="text"
name="national_id"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Telephone</label>
<input type="text"
name="telephone"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Address</label>
<textarea
name="address"
class="form-control"
rows="3"
required></textarea>
</div>

<div class="d-flex gap-2">
<button
name="save"
class="btn btn-primary">
Save Client
</button>

<a href="view_clients.php"
class="btn btn-secondary">
View Clients
</a>
</div>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>
