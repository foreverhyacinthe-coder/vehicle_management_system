<?php

include("../includes/auth_check.php");
include("../config/database.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if($id)
{
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: view_vehicles.php");