<?php

include("../includes/auth_check.php");
include("../config/database.php");

$message="";

if(isset($_POST['save']))
{
    $chassis_number = trim($_POST['chassis_number']);
    $manufacturer_company = trim($_POST['manufacturer_company']);
    $manufacture_year = trim($_POST['manufacture_year']);
    $price = trim($_POST['price']);
    $model_name = trim($_POST['model_name']);

    if(empty($chassis_number) || empty($manufacturer_company) || empty($manufacture_year) || empty($price) || empty($model_name))
    {
        $message = "All fields are required.";
    }
    elseif(!is_numeric($manufacture_year) || $manufacture_year < 1900 || $manufacture_year > intval(date('Y')))
    {
        $message = "Enter a valid manufacture year.";
    }
    elseif(!is_numeric($price) || $price < 0)
    {
        $message = "Enter a valid price.";
    }
    else
    {
        $check = $conn->prepare("SELECT id FROM vehicles WHERE chassis_number = ?");
        $check->bind_param("s", $chassis_number);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0)
        {
            $message = "A vehicle with this chassis number already exists.";
        }
        else
        {
            $stmt = $conn->prepare("INSERT INTO vehicles (chassis_number, manufacturer_company, manufacture_year, price, model_name) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssids", $chassis_number, $manufacturer_company, $manufacture_year, $price, $model_name);

            if($stmt->execute())
            {
                $_SESSION['message'] = "Vehicle added successfully.";
                header("Location: view_vehicles.php");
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

<h2 class="page-title">Add Vehicle</h2>
<p class="page-subtitle">Register a new vehicle to the system</p>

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
<label class="form-label">Chassis Number</label>
<input
type="text"
name="chassis_number"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Manufacturer Company</label>
<input
type="text"
name="manufacturer_company"
class="form-control"
required>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Manufacture Year</label>
<input
type="number"
name="manufacture_year"
class="form-control"
required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Price ($)</label>
<input
type="number"
step="0.01"
name="price"
class="form-control"
required>
</div>
</div>

<div class="mb-3">
<label class="form-label">Model Name</label>
<input
type="text"
name="model_name"
class="form-control"
required>
</div>

<div class="d-flex gap-2">
<button
name="save"
class="btn btn-success">
Save Vehicle
</button>

<a href="view_vehicles.php"
class="btn btn-secondary">
View Vehicles
</a>
</div>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>
