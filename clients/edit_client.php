<?php

include("../includes/auth_check.php");
include("../config/database.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if(!$id)
{
    header("Location: view_clients.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row)
{
    header("Location: view_clients.php");
    exit();
}

if(isset($_POST['update']))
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
        $check = $conn->prepare("SELECT id FROM clients WHERE national_id = ? AND id != ?");
        $check->bind_param("si", $national_id, $id);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0)
        {
            $message = "Another client with this National ID already exists.";
        }
        else
        {
            $stmt = $conn->prepare("UPDATE clients SET names = ?, national_id = ?, telephone = ?, address = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $names, $national_id, $telephone, $address, $id);
            $stmt->execute();

            header("Location: view_clients.php");
            exit();
        }
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Edit Client</h2>
<p class="page-subtitle">Update client information</p>

<div class="card" style="max-width: 700px;">
<div class="card-body">

<?php if(!empty($message)){ ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($message); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Names</label>
<input
type="text"
name="names"
value="<?php echo $row['names']; ?>"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">National ID</label>
<input
type="text"
name="national_id"
value="<?php echo $row['national_id']; ?>"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Telephone</label>
<input
type="text"
name="telephone"
value="<?php echo $row['telephone']; ?>"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Address</label>
<textarea
name="address"
class="form-control"
rows="3"
required><?php echo $row['address']; ?></textarea>
</div>

<div class="d-flex gap-2">
<button
name="update"
class="btn btn-warning">
Update Client
</button>

<a href="view_clients.php"
class="btn btn-secondary">
Cancel
</a>
</div>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>

