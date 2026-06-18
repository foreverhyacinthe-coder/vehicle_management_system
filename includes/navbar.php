<?php
if(session_status() !== PHP_SESSION_ACTIVE) session_start();
$current = basename($_SERVER['PHP_SELF']);
?>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <a class="sidebar-brand" href="../admin/dashboard.php">
        <span class="brand-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/></svg>
        </span>
        MAGERWA VTS
    </a>
    <div class="sidebar-nav">
        <div class="nav-section">Main Menu</div>
        <a class="nav-link <?php echo ($current=='dashboard.php')? 'active' : ''; ?>" href="../admin/dashboard.php">
            <span class="nav-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </span> Dashboard
        </a>
        <div class="nav-section">Management</div>
        <a class="nav-link <?php echo ($current=='view_clients.php' || $current=='add_client.php' || $current=='edit_client.php')? 'active' : ''; ?>" href="../clients/view_clients.php">
            <span class="nav-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span> Clients
        </a>
        <a class="nav-link <?php echo ($current=='view_vehicles.php' || $current=='add_vehicle.php' || $current=='edit_vehicle.php')? 'active' : ''; ?>" href="../vehicles/view_vehicles.php">
            <span class="nav-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 16H9m10 0h3v-3.15a1 1 0 0 0-.84-.99L16 11l-2.7-3.6a1 1 0 0 0-.8-.4H5.24a2 2 0 0 0-1.8 1.1l-.8 1.63A6 6 0 0 0 2 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>
            </span> Vehicles
        </a>
        <a class="nav-link <?php echo ($current=='view_assignments.php' || $current=='assign_vehicle.php')? 'active' : ''; ?>" href="../ownership/view_assignments.php">
            <span class="nav-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-7"/><path d="M19 11h-4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-7"/><path d="M9 3v3"/><path d="M15 3v3"/><path d="M9 21h6"/><path d="M12 17v4"/></svg>
            </span> Assignments
        </a>
        <a class="nav-link logout-link" href="../admin/logout.php">
            <span class="nav-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </span> Logout
        </a>
    </div>
</nav>

<!-- SIDEBAR TOGGLE (mobile) -->
<button class="sidebar-toggle d-lg-none" id="sidebarToggle" aria-label="Toggle menu">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
</button>

<!-- SIDEBAR OVERLAY (mobile) -->
<div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

<!-- MAIN CONTENT -->
<div class="page-wrapper">

<?php
if(!empty($_SESSION['message'])){
    echo '<div class="alert alert-info alert-dismissible fade show mb-4" role="alert">';
    echo htmlspecialchars($_SESSION['message']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
    echo '</div>';
    unset($_SESSION['message']);
}
?>
