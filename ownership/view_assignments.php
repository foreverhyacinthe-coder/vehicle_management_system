<?php

include("../includes/auth_check.php");
include("../config/database.php");

$keyword = trim(filter_input(INPUT_GET, 'keyword', FILTER_SANITIZE_STRING));
$searchActive = isset($_GET['search']) && $keyword !== null && $keyword !== '';

$limit = 5;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
$offset = ($page - 1) * $limit;

if($searchActive)
{
    $keywordLike = "%{$keyword}%";
    $stmt = $conn->prepare("SELECT vehicle_client.id, clients.names, clients.telephone, vehicles.model_name, vehicles.manufacturer_company, vehicle_client.plate_number FROM vehicle_client JOIN clients ON vehicle_client.client_id = clients.id JOIN vehicles ON vehicle_client.vehicle_id = vehicles.id WHERE plate_number LIKE ? OR clients.names LIKE ? OR vehicles.model_name LIKE ? ORDER BY vehicle_client.id DESC LIMIT ?, ?");
    $stmt->bind_param("sssii", $keywordLike, $keywordLike, $keywordLike, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM vehicle_client JOIN clients ON vehicle_client.client_id = clients.id JOIN vehicles ON vehicle_client.vehicle_id = vehicles.id WHERE plate_number LIKE ? OR clients.names LIKE ? OR vehicles.model_name LIKE ?");
    $countStmt->bind_param("sss", $keywordLike, $keywordLike, $keywordLike);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc();
}
else
{
    $stmt = $conn->prepare("SELECT vehicle_client.id, clients.names, clients.telephone, vehicles.model_name, vehicles.manufacturer_company, vehicle_client.plate_number FROM vehicle_client JOIN clients ON vehicle_client.client_id = clients.id JOIN vehicles ON vehicle_client.vehicle_id = vehicles.id ORDER BY vehicle_client.id DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM vehicle_client");
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total = $countResult->fetch_assoc();
}


$total_pages = ceil($total['total'] / $limit);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Assignments</h2>
<p class="page-subtitle">Vehicle-to-client ownership records</p>

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
<div>
  <a href="assign_vehicle.php" class="btn btn-success btn-with-icon">+ Assign Vehicle</a>
</div>

<form class="d-flex" method="GET" style="max-width: 400px;">
  <input
  class="form-control me-2"
  type="search"
  name="keyword"
  value="<?php echo htmlspecialchars($keyword); ?>"
  placeholder="Search plate, client or vehicle"
  aria-label="Search">
  <input type="hidden" name="search" value="1">
  <button class="btn btn-outline-primary" type="submit">Search</button>
</form>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Client</th>
<th>Telephone</th>
<th>Vehicle</th>
<th>Manufacturer</th>
<th>Plate Number</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row=mysqli_fetch_assoc($result)): ?>
    <tr>
    <td><span class="badge bg-secondary">#<?php echo $row['id']; ?></span></td>
    <td><strong><?php echo htmlspecialchars($row['names']); ?></strong></td>
    <td><?php echo htmlspecialchars($row['telephone']); ?></td>
    <td><?php echo htmlspecialchars($row['model_name']); ?></td>
    <td><?php echo htmlspecialchars($row['manufacturer_company']); ?></td>
    <td><span class="badge bg-primary text-white"><?php echo htmlspecialchars($row['plate_number']); ?></span></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
    <td colspan="6">
        <div class="empty-state">
        <div class="empty-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11H4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1v-7"/><path d="M19 11h-4a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1v-7"/><path d="M9 3v3"/><path d="M15 3v3"/><path d="M9 21h6"/><path d="M12 17v4"/><line x1="8" y1="9" x2="16" y2="9"/></svg>
        </div>
        <p>No assignments found.</p>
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
      if($searchActive){
        $link .= '&search=1&keyword=' . urlencode($keyword);
      }
      echo "<li class='page-item $active'><a class='page-link' href='$link'>$i</a></li>";
    } ?>
  </ul>
</nav>
<?php endif; ?>

<?php include("../includes/footer.php"); ?>
