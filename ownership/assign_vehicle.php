<?php

include("../includes/auth_check.php");
include("../config/database.php");

$message = "";

$clientStmt = $conn->prepare("SELECT id, names FROM clients ORDER BY names ASC");
$clientStmt->execute();
$clients = $clientStmt->get_result();

$vehicleStmt = $conn->prepare("SELECT id, chassis_number, manufacturer_company, model_name FROM vehicles ORDER BY model_name ASC");
$vehicleStmt->execute();
$vehicles = $vehicleStmt->get_result();

if(isset($_POST['assign']))
{
    $client_id = filter_input(INPUT_POST, 'client_id', FILTER_VALIDATE_INT);
    $vehicle_id = filter_input(INPUT_POST, 'vehicle_id', FILTER_VALIDATE_INT);
    $plate_number = strtoupper(trim($_POST['plate_number']));

    if(!$client_id || !$vehicle_id || empty($plate_number))
    {
        $message = "All fields are required.";
    }
    else
    {
        $checkV = $conn->prepare("SELECT id FROM vehicle_client WHERE vehicle_id = ?");
        $checkV->bind_param("i", $vehicle_id);
        $checkV->execute();
        $checkV->store_result();

        if($checkV->num_rows > 0)
        {
            $message = "This vehicle is already assigned to another client.";
        }
        else
        {
            $check = $conn->prepare("SELECT id FROM vehicle_client WHERE plate_number = ?");
            $check->bind_param("s", $plate_number);
            $check->execute();
            $check->store_result();

            if($check->num_rows > 0)
            {
                $message = "Plate number already exists.";
            }
            else
            {
                $stmt = $conn->prepare("INSERT INTO vehicle_client (client_id, vehicle_id, plate_number) VALUES (?, ?, ?)");
                $stmt->bind_param("iis", $client_id, $vehicle_id, $plate_number);

                if($stmt->execute())
                {
                    $message = "Vehicle assigned successfully.";
                }
                else
                {
                    $message = $stmt->error;
                }
            }
        }
    }
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Assign Vehicle</h2>
<p class="page-subtitle">Link a vehicle to a client</p>

<div class="card" style="max-width: 700px;">
<div class="card-body">

<?php if($message!=""){ ?>
<div class="alert <?php echo (strpos($message,'already') !== false) ? 'alert-warning' : 'alert-success'; ?> alert-dismissible fade show" role="alert">
<?php echo htmlspecialchars($message); ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Client</label>
<select
name="client_id"
class="form-select"
required>

<option value="">
Select Client
</option>

<?php while($c=mysqli_fetch_assoc($clients)){ ?>

<option value="<?php echo $c['id']; ?>">
<?php echo htmlspecialchars($c['names']); ?>
</option>

<?php } ?>

</select>
</div>

<div class="mb-3">
<label class="form-label">Vehicle</label>
<select
name="vehicle_id"
class="form-select"
required>

<option value="">
Select Vehicle
</option>

<?php while($v=mysqli_fetch_assoc($vehicles)){ ?>

<option value="<?php echo $v['id']; ?>">

<?php
echo htmlspecialchars($v['chassis_number'])
." - ".
htmlspecialchars($v['model_name'])
." - ".
htmlspecialchars($v['manufacturer_company']);
?>

</option>

<?php } ?>

</select>
</div>

<div class="mb-3">
<label class="form-label">Plate Number</label>
<input
type="text"
name="plate_number"
class="form-control"
placeholder="RAA123A"
required>
</div>

<div class="d-flex gap-2">
<button
name="assign"
class="btn btn-primary">
Assign Vehicle
</button>

<a href="view_assignments.php"
class="btn btn-secondary">
View Assignments
</a>
</div>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>
