<?php

include("../includes/auth_check.php");
include("../config/database.php");

$limit = 5;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($page - 1) * $limit;
$q = trim(filter_input(INPUT_GET, 'q', FILTER_SANITIZE_STRING));
$searchActive = $q !== null && $q !== '';

if($searchActive)
{
    $searchValue = "%{$q}%";
    $stmt = $conn->prepare("SELECT * FROM vehicles WHERE chassis_number LIKE ? OR model_name LIKE ? OR manufacturer_company LIKE ? ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("sssii", $searchValue, $searchValue, $searchValue, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM vehicles WHERE chassis_number LIKE ? OR model_name LIKE ? OR manufacturer_company LIKE ?");
    $countStmt->bind_param("sss", $searchValue, $searchValue, $searchValue);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc();
}
else
{
    $stmt = $conn->prepare("SELECT * FROM vehicles ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM vehicles");
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc();
}

$total_pages = ceil($total['total'] / $limit);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Vehicles</h2>
<p class="page-subtitle">Manage registered vehicles</p>

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
<div class="d-flex gap-2">
  <a href="add_vehicle.php" class="btn btn-success btn-with-icon">+ Add Vehicle</a>
</div>
  <form class="d-flex" method="GET" style="max-width: 400px;">
    <input class="form-control me-2" type="search" name="q" value="<?php echo htmlspecialchars($q ?? ''); ?>" placeholder="Search chassis, model, manufacturer..." aria-label="Search">
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </form>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Chassis Number</th>
<th>Manufacturer</th>
<th>Year</th>
<th>Price</th>
<th>Model</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row=mysqli_fetch_assoc($result)): ?>
    <tr>
    <td><span class="badge bg-secondary">#<?php echo $row['id']; ?></span></td>
    <td><code><?php echo htmlspecialchars($row['chassis_number']); ?></code></td>
    <td><?php echo htmlspecialchars($row['manufacturer_company']); ?></td>
    <td><?php echo htmlspecialchars($row['manufacture_year']); ?></td>
    <td>$<?php echo number_format($row['price'], 2); ?></td>
    <td><?php echo htmlspecialchars($row['model_name']); ?></td>
    <td>
        <div class="d-flex gap-1">
        <a href="edit_vehicle.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete_vehicle.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this vehicle?')">Delete</a>
        </div>
    </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
    <td colspan="7">
        <div class="empty-state">
        <div class="empty-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><circle cx="17" cy="17" r="2"/><line x1="19" y1="8" x2="19" y2="14"/></svg>
        </div>
        <p>No vehicles found.</p>
        </div>
    </td>
    </tr>
<?php endif; ?>

</tbody>

</table>
</div>

<?php if($total_pages > 1): ?>
<nav aria-label="Page navigation" class="mt-3">
  <ul class="pagination">
    <?php for($i=1;$i<=$total_pages;$i++){
      $active = ($i==$page)? 'active' : '';
      $link = '?page=' . $i;
      if(!empty($q)){
        $link .= '&q=' . urlencode($q);
      }
      echo "<li class='page-item $active'><a class='page-link' href='$link'>$i</a></li>";
    } ?>
  </ul>
</nav>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>
