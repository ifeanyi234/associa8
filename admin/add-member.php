<?php
require_once "inc/auth.php";
require_once "../inc/db.php";
require_once "../inc/db-query.php";
require_once __DIR__ . '/inc/scope.php';
$scopeContext = admin_scope_context($conn);
if (empty($scopeContext['valid'])) {
  admin_render_access_denied('Your account does not have a valid zone or sub-zone assignment.');
}
$orgId = isset($_SESSION['org_id']) && $_SESSION['org_id'] !== null ? (int) $_SESSION['org_id'] : null;
if ($orgId === null || $orgId < 1) {
  header('Location: member-directory.php?status=error&msg=' . urlencode('Your admin account is not linked to an organization.'));
  exit;
}

$scopeZoneId = $scopeContext['zone_id'] !== null ? (int) $scopeContext['zone_id'] : null;
$scopeSubzoneId = $scopeContext['subzone_id'] !== null ? (int) $scopeContext['subzone_id'] : null;
$titlesResult = db_query($conn, "SELECT id, title, scope, level FROM titles WHERE org_id = ? ORDER BY scope, level, title", [$orgId]);
$zoneFilter = $scopeZoneId !== null ? ' AND id = ?' : '';
$zonesResult = db_query($conn, "SELECT id, name FROM zones WHERE org_id = ?$zoneFilter ORDER BY name", array_values(array_filter([$orgId, $scopeZoneId], static fn ($v) => $v !== null)));
$zones = [];
if ($zonesResult) {
  while ($zone = mysqli_fetch_assoc($zonesResult)) {
    $zones[] = $zone;
  }
}
$assignedZoneName = 'Assigned zone';
foreach ($zones as $zone) {
  if ((int) $zone['id'] === (int) ($scopeContext['zone_id'] ?? 0)) {
    $assignedZoneName = (string) $zone['name'];
    break;
  }
}
$subzonesByZone = [];
$subzoneFilter = $scopeSubzoneId !== null ? ' AND sz.id = ?' : '';
$subzoneZoneFilter = $scopeZoneId !== null ? ' AND z.id = ?' : '';
$subzonesResult = db_query($conn, "SELECT sz.id, sz.zone_id, sz.name FROM subzones sz INNER JOIN zones z ON z.id = sz.zone_id WHERE z.org_id = ?$subzoneZoneFilter$subzoneFilter ORDER BY sz.name", array_values(array_filter([$orgId, $scopeZoneId, $scopeSubzoneId], static fn ($v) => $v !== null)));
if (!$titlesResult || !$zonesResult || !$subzonesResult) {
  error_log('Member assignment options query failed: ' . mysqli_error($conn));
  http_response_code(500);
  exit('Member assignment options are temporarily unavailable.');
}
if ($subzonesResult) {
  while ($subzone = mysqli_fetch_assoc($subzonesResult)) {
    $zoneId = (int) $subzone['zone_id'];
    $subzonesByZone[$zoneId][] = [
      'id' => (int) $subzone['id'],
      'name' => $subzone['name'],
    ];
  }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Member - Associa8</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="shortcut icon" href="../images/fav-logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="../css/preloader.css" />
<link rel="stylesheet" href="../css/dashboard.css?v=20261016-responsive-tables-1" />
<link rel="stylesheet" href="../css/theme.css?v=20261130-1" />
  </head>
  <body class="admin-body">
    <?php include('inc/preloader.php'); ?>
    <div class="admin-layout">
      <?php include('inc/sidebar.php'); ?>
<div class="sidebar-overlay" id="sidebarOverlay">
</div>
      <main class="admin-main">
        <header class="admin-header">
<div class="header-left">
<button class="header-toggle-btn" id="sidebarToggle" type="button" aria-label="Open navigation">
<i class="fa-solid fa-bars">
</i>
</button>
<h1 class="page-title">Add Member</h1>
</div>
<div class="header-right">
<div class="header-search">
<i class="fa-solid fa-magnifying-glass header-search-icon">
</i>
<input type="text" placeholder="Search this page…" aria-label="Search this page" />
</div>
<button class="notification-btn" type="button" aria-label="Notifications">
<i class="fa-solid fa-bell">
</i>
<span class="notification-badge">
</span>
</button>
<div class="admin-user-profile">
<div class="avatar-badge">SA</div>
<div class="user-info">
<span class="user-name">Super Admin</span>
<span class="user-role">Full Access</span>
</div>
</div>
</div>
</header>
        <div class="dashboard-content">
          <div class="page-action-header mb-4">
<div>
<h2 class="page-title-main">Create Member</h2>
<p class="page-subtitle">Add a member and assign a title and zone.</p>
</div>
<a href="member-directory.php" class="btn-outline-primary">
<i class="fa-solid fa-arrow-left">
</i>
<span>Back to directory</span>
</a>
</div>
          <section class="dashboard-card structure-form-card">
<div class="structure-form-heading">
<div class="structure-form-icon">
<i class="fa-solid fa-user-plus">
</i>
</div>
<div>
<h3>Member information</h3>
<p>Member information <?php admin_info_tip('Create titles and zones before adding a member. Their title sets their place in the membership hierarchy; zone and sub-zone assign their location.', 'Member assignment help'); ?></p>
</div>
</div>
            <form action="proc-add-member.php" method="POST" class="structure-form">
              <div class="form-row-2col">
<div class="form-group">
<label for="firstName" class="form-label">First name</label>
<input class="form-control" id="firstName" name="first_name" required />
</div>
<div class="form-group">
<label for="lastName" class="form-label">Last name</label>
<input class="form-control" id="lastName" name="last_name" required />
</div>
</div>
              <div class="form-row-2col">
<div class="form-group">
<label class="form-label">Member code</label>
<div class="form-hint">Generated automatically in the format ASC-001.</div>
</div>
<div class="form-group">
<label for="email" class="form-label">Email</label>
<input class="form-control" type="email" id="email" name="email" required />
</div>
</div>
              <div class="form-row-2col">
<div class="form-group">
<label for="phone" class="form-label">Phone</label>
<input class="form-control" id="phone" name="phone" />
</div>
<div class="form-group">
<label for="joinedDate" class="form-label">Joined date</label>
<input class="form-control" type="date" id="joinedDate" name="joined_date" value="<?php echo date('Y-m-d'); ?>" required />
</div>
</div>
              <div class="form-row-2col">
<div class="form-group">
<label for="titleId" class="form-label">Membership title</label>
<select class="form-select" id="titleId" name="title_id" required>
<option value="" selected disabled>Select title</option>
<?php if ($titlesResult): ?>
<?php while ($title = mysqli_fetch_assoc($titlesResult)): ?>
<option value="<?php echo (int) $title['id']; ?>" data-scope="<?php echo htmlspecialchars($title['scope'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo strtoupper($title['scope']); ?> · L<?php echo (int) $title['level']; ?> - <?php echo htmlspecialchars($title['title']); ?>
</option>
<?php endwhile; ?>
<?php endif; ?>
</select>
</div>
<div class="form-group">
<label for="zoneId" class="form-label">Zone</label>
<select class="form-select" id="zoneId" name="zone_id">
<?php if (in_array($scopeContext['role'], ['zonal_admin', 'subzonal_admin'], true)): ?>
<option value="<?php echo (int) $scopeContext['zone_id']; ?>" selected><?php echo htmlspecialchars($assignedZoneName, ENT_QUOTES, 'UTF-8'); ?></option>
<?php else: ?>
<option value="0" selected>Unassigned</option>
<?php endif; ?>
<?php foreach ($zones as $zone): ?>
<?php if ((int) $zone['id'] !== (int) ($scopeContext['zone_id'] ?? 0) || !in_array($scopeContext['role'], ['zonal_admin', 'subzonal_admin'], true)): ?>
<option value="<?php echo (int) $zone['id']; ?>">
<?php echo htmlspecialchars($zone['name']); ?>
</option>
<?php endif; ?>
<?php endforeach; ?>
</select>
</div>
</div>
              <div class="form-row-2col">
<div class="form-group">
<label for="subzoneId" class="form-label">Sub-zone</label>
<select class="form-select" id="subzoneId" name="subzone_id" disabled>
<option value="" selected disabled>Select sub-zone</option>
<?php if ($scopeContext['subzone_id'] !== null && isset($subzonesByZone[(int) $scopeContext['zone_id']])): ?>
<?php foreach ($subzonesByZone[(int) $scopeContext['zone_id']] as $subzone): ?>
<option value="<?php echo (int) $subzone['id']; ?>" selected><?php echo htmlspecialchars($subzone['name'], ENT_QUOTES, 'UTF-8'); ?></option>
<?php endforeach; ?>
<?php endif; ?>
</select>
</div>
<div class="form-group">
  <label class="form-label" for="subzoneHint">Assignment</label>
  <div class="form-hint" id="subzoneHint">Choose a zone first to load available sub-zones.</div>
</div>
</div>
              <div class="structure-form-actions">
<a href="member-directory.php" class="btn-action-dark-outline">Cancel</a>
<button type="submit" class="btn-navy-filled">
<i class="fa-solid fa-check">
</i> Save member</button>
</div>
            </form>
          </section>
        </div>
        <?php include('inc/footer.php'); ?>
      </main>
    </div>
    <script src="../js/admin-sidebar.js?v=20261124-1">
</script>
    <script>
      const memberSubzones = <?php echo json_encode($subzonesByZone, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
      const fixedSubzoneId = <?php echo (int) ($scopeContext['subzone_id'] ?? 0); ?>;

      function populateSubzones(zoneId) {
        const subzoneSelect = document.getElementById("subzoneId");
        const hint = document.getElementById("subzoneHint");
        const options = memberSubzones[Number(zoneId)] || [];

        subzoneSelect.innerHTML = '<option value="0">' + (options.length ? 'Unassigned sub-zone' : 'No sub-zone available') + '</option>';
        subzoneSelect.disabled = options.length === 0 && fixedSubzoneId === 0;

        if (options.length === 0) {
          hint.textContent = 'This zone does not have any sub-zones yet. You can still save the member under the zone.';
        } else {
          hint.textContent = 'Pick the sub-zone for this member inside the selected zone.';
        }

        options.forEach((subzone) => {
          const option = document.createElement("option");
          option.value = subzone.id;
          option.textContent = subzone.name;
          if (fixedSubzoneId > 0 && Number(subzone.id) === fixedSubzoneId) option.selected = true;
          subzoneSelect.appendChild(option);
        });
      }

      function filterTitles() {
        const zoneSelected = Number(document.getElementById("zoneId").value) > 0;
        const subzoneSelected = Number(document.getElementById("subzoneId").value) > 0;
        const titleSelect = document.getElementById("titleId");
        const selectedOption = titleSelect.options[titleSelect.selectedIndex];
        Array.from(titleSelect.options).forEach((option) => {
          if (!option.dataset.scope) return;
          const available = option.dataset.scope === "hq"
            || (option.dataset.scope === "zone" && zoneSelected)
            || (option.dataset.scope === "subzone" && subzoneSelected);
          option.hidden = !available;
          option.disabled = !available;
        });
        if (selectedOption && selectedOption.disabled) titleSelect.value = "";
      }

      window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        const status = params.get("status");
        const zoneSelect = document.getElementById("zoneId");
        const subzoneSelect = document.getElementById("subzoneId");

        zoneSelect.addEventListener("change", (event) => {
          populateSubzones(event.target.value);
          filterTitles();
        });
        subzoneSelect.addEventListener("change", filterTitles);

        if (zoneSelect.value && Number(zoneSelect.value) > 0) {
          populateSubzones(zoneSelect.value);
        } else {
          subzoneSelect.innerHTML = '<option value="" selected disabled>Select sub-zone</option>';
          subzoneSelect.disabled = true;
          document.getElementById("subzoneHint").textContent = 'Choose a zone first to load available sub-zones.';
        }
        filterTitles();

        if (!status || !window.AppModal) return;
        const success = status === "success";
        window.AppModal.open({
          type: success ? "success" : "error",
          heading: success ? "Member added successfully" : "Member could not be added",
          body: params.get("msg") || (success ? "The member is now in the directory." : "Please review the member details and try again."),
          detail: success ? "The selected title, zone, and sub-zone are linked to this member." : "No member record was created.",
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    </script>
    <script src="../js/preloader.js?v=20261124-1">
</script>
  </body>
</html>
