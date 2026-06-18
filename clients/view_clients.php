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
    $stmt = $conn->prepare("SELECT * FROM clients WHERE names LIKE ? OR national_id LIKE ? OR telephone LIKE ? OR address LIKE ? ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("ssssii", $searchValue, $searchValue, $searchValue, $searchValue, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM clients WHERE names LIKE ? OR national_id LIKE ? OR telephone LIKE ? OR address LIKE ?");
    $countStmt->bind_param("ssss", $searchValue, $searchValue, $searchValue, $searchValue);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total_row = $countResult->fetch_assoc();
}
else
{
    $stmt = $conn->prepare("SELECT * FROM clients ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) total FROM clients");
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $total_row = $countResult->fetch_assoc();
}

$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

include("../includes/header.php");
include("../includes/navbar.php");
?>

<h2 class="page-title">Clients</h2>
<p class="page-subtitle">Manage registered clients</p>

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
<div class="d-flex gap-2">
  <a href="add_client.php" class="btn btn-primary btn-with-icon">+ Add Client</a>
</div>
  <form class="d-flex" method="GET" style="max-width: 400px;">
    <input class="form-control me-2" type="search" name="q" value="<?php echo htmlspecialchars($q ?? ''); ?>" placeholder="Search clients..." aria-label="Search">
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </form>
</div>

<div class="table-responsive">
<table class="table table-hover align-middle">

<thead>
<tr>
<th>ID</th>
<th>Names</th>
<th>National ID</th>
<th>Telephone</th>
<th>Address</th>
<th>Actions</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0): ?>
    <?php while($row=mysqli_fetch_assoc($result)): ?>
    <tr>
    <td><span class="badge bg-secondary">#<?php echo $row['id']; ?></span></td>
    <td><strong><?php echo htmlspecialchars($row['names']); ?></strong></td>
    <td><?php echo htmlspecialchars($row['national_id']); ?></td>
    <td><?php echo htmlspecialchars($row['telephone']); ?></td>
    <td><?php echo htmlspecialchars($row['address']); ?></td>
    <td>
        <div class="d-flex gap-1">
        <a href="edit_client.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="delete_client.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this client?')">Delete</a>
        </div>
    </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
    <td colspan="6">
        <div class="empty-state">
        <div class="empty-icon">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        </div>
        <p>No clients found.</p>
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
