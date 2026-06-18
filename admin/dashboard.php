<?php

include("../includes/auth_check.php");
include("../config/database.php");

$stmt = $conn->prepare("SELECT COUNT(*) total FROM clients");
$stmt->execute();
$clients = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) total FROM vehicles");
$stmt->execute();
$vehicles = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) total FROM vehicle_client");
$stmt->execute();
$assigned = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT COUNT(*) total FROM vehicles WHERE id NOT IN (SELECT vehicle_id FROM vehicle_client)");
$stmt->execute();
$unassigned = $stmt->get_result()->fetch_assoc();

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Welcome, <?php echo $_SESSION['admin_name']; ?></h2>
<p class="page-subtitle">Here is an overview of the vehicle tracking system.</p>

<div class="row g-4">

<div class="col-md-6 col-xl-3">
<div class="card stat-card text-white" style="background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);">
<div class="card-body d-flex align-items-center gap-3">
<div class="stat-icon" style="background: rgba(255,255,255,0.15);">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
</div>
<div>
<div class="stat-number"><?php echo $clients['total']; ?></div>
<div class="stat-label">Total Clients</div>
</div>
</div>
<span class="stat-bg-icon">
<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
</span>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card stat-card text-white" style="background: linear-gradient(135deg, #276749 0%, #38a169 100%);">
<div class="card-body d-flex align-items-center gap-3">
<div class="stat-icon" style="background: rgba(255,255,255,0.15);">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
</div>
<div>
<div class="stat-number"><?php echo $vehicles['total']; ?></div>
<div class="stat-label">Total Vehicles</div>
</div>
</div>
<span class="stat-bg-icon">
<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
</span>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card stat-card text-white" style="background: linear-gradient(135deg, #c05621 0%, #dd6b20 100%);">
<div class="card-body d-flex align-items-center gap-3">
<div class="stat-icon" style="background: rgba(255,255,255,0.15);">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-7"/><path d="M19 11h-4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-7"/><path d="M9 3v3"/><path d="M15 3v3"/><path d="M9 21h6"/><path d="M12 17v4"/></svg>
</div>
<div>
<div class="stat-number"><?php echo $assigned['total']; ?></div>
<div class="stat-label">Assigned</div>
</div>
</div>
<span class="stat-bg-icon">
<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-7"/><path d="M19 11h-4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-7"/><path d="M9 3v3"/><path d="M15 3v3"/><path d="M9 21h6"/><path d="M12 17v4"/></svg>
</span>
</div>
</div>

<div class="col-md-6 col-xl-3">
<div class="card stat-card text-dark" style="background: linear-gradient(135deg, #ecc94b 0%, #f6e05e 100%);">
<div class="card-body d-flex align-items-center gap-3">
<div class="stat-icon" style="background: rgba(0,0,0,0.08);">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
</div>
<div>
<div class="stat-number"><?php echo $unassigned['total']; ?></div>
<div class="stat-label">Unassigned</div>
</div>
</div>
<span class="stat-bg-icon">
<svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
</span>
</div>
</div>

</div>

