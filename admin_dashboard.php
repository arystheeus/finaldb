<?php
include 'db.php';
include 'actions/aggregate.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="dashboard.css" />
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <h1>Dashboard<br>Admin</h1>
    <span>Donation Management</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-label">Navigation</div>
    <a class="nav-item active" onclick="showPage('overview')">Overview</a>
    <a class="nav-item" onclick="showPage('monetary')">Monetary Table</a>
    <a class="nav-item" onclick="showPage('items')">Items Table</a>
  </nav>
</aside>

<!-- Main Area -->
<div class="main">

  <div class="page-header">
    <h2 id="pageHeaderTitle">Overview</h2>
  </div>

  <!-- ══════════ OVERVIEW PAGE ══════════ -->
  <div class="page active" id="page-overview">
    <h1 class="page-title">Overview</h1>

    <div class="overview-top">
      <div class="overview-left">
        <div class="stat-card large">
          <div class="stat-card-label">Total Donations</div>
          <div class="stat-card-value">₱<?php echo number_format($money['total_money'] ?? 0, 2); ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-card-label">Highest Donation</div>
          <div class="stat-card-value">₱<?php echo number_format($money['highest_donation'] ?? 0, 2); ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-card-label">Average Donation</div>
          <div class="stat-card-value">₱<?php echo number_format($money['average_donation'] ?? 0, 2); ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-card-label">Top Donor</div>
          <div class="stat-card-value"><?php echo !empty($topDonor) ? htmlspecialchars($topDonor['first_name'] . ' ' . $topDonor['last_name']) : 'N/A'; ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-card-label">Most Donated Category</div>
          <div class="stat-card-value"><?php echo htmlspecialchars($topCategory['category']); ?></div>
        </div>
      </div>

      <div class="overview-right">
        <div class="drives-row">
          <?php foreach ($drives as $drive): ?>
          <div class="drive-card">
            <div class="drive-card-title">
              <?php 
                if($drive === 'feed') echo 'Feed the Poor';
                elseif($drive === 'disaster') echo 'Disaster Response';
                else echo ucfirst($drive);
              ?>
            </div>
            <div class="drive-stat-row">
              <span class="drive-stat-label">Item Donations</span>
              <span class="drive-stat-value"><?php echo $driveStats[$drive]['item_count']; ?></span>
            </div>
            <div class="drive-stat-row">
              <span class="drive-stat-label">Monetary Donations</span>
              <span class="drive-stat-value"><?php echo $driveStats[$drive]['money_count']; ?></span>
            </div>
            <div class="drive-stat-row drive-total">
              <span class="drive-stat-label">Total Combined Activity</span>
              <span class="drive-stat-value"><?php echo $driveStats[$drive]['item_count'] + $driveStats[$drive]['money_count']; ?></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="overview-nav-row">
      <button class="nav-btn" onclick="showPage('monetary')">Go to Monetary Table ▶</button>
      <button class="nav-btn" onclick="showPage('items')">Go to Items Table ▶</button>
    </div>

    <div class="table-section">
      <div class="table-section-title">All Combined Donators</div>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email / Context</th>
            <th>Drive Target</th>
            <th>Donation Type</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("
            SELECT id, first_name, last_name, email, drive, 'Monetary' AS donation_type FROM monetary_donations
            UNION ALL
            SELECT id, first_name, last_name, 'Item Logged' AS email, drive, 'Items' AS donation_type FROM item_donations
            ORDER BY first_name ASC
          ");
          if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
              $type = $row['donation_type'];
              $badgeClass = $type === 'Monetary' ? 'badge-monetary' : 'badge-items';
              $updatePage = $type === 'Monetary' ? 'money_update.php' : 'item_update.php';
              $deletePage = $type === 'Monetary' ? 'delete_money.php' : 'delete_item.php';
          ?>
          <tr>
            <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
              <?php 
                $dLabel = strtolower(trim($row['drive']));
                if(strpos($dLabel, 'feed') !== false) echo 'Feed the Poor';
                elseif(strpos($dLabel, 'disaster') !== false) echo 'Disaster Response';
                else echo ucfirst($dLabel);
              ?>
            </td>
            <td><span class="badge <?php echo $badgeClass; ?>"><?php echo $type; ?></span></td>
            <td>
              <a class="edit-btn" href="actions/<?php echo $updatePage; ?>?id=<?php echo $row['id']; ?>">Update</a>
              <a class="edit-btn delete" href="actions/<?php echo $deletePage; ?>?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to remove this log?');">Delete</a>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="5" style="text-align:center; color:#aaa;">No records found in database.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ══════════ MONETARY TABLE PAGE ══════════ -->
  <div class="page" id="page-monetary">
    <h1 class="page-title">Monetary Table</h1>
    <div class="nav-buttons">
      <button class="nav-btn" onclick="showPage('items')">Go to Items Table ▶</button>
      <button class="nav-btn" onclick="showPage('overview')">Back to Overview ▶</button>
    </div>

    <div class="stats-row">
      <div class="stat-card stat-card--narrow">
        <div class="stat-card-label">Total Donators</div>
        <div class="stat-card-value">
          <?php
          $monCount = $conn->query("SELECT COUNT(*) AS cnt FROM monetary_donations");
          echo $monCount ? $monCount->fetch_assoc()['cnt'] : 0;
          ?>
        </div>
      </div>
      <div class="stat-card stat-card--narrow">
        <div class="stat-card-label">Total Amount</div>
        <div class="stat-card-value">₱<?php echo number_format($money['total_money'] ?? 0, 2); ?></div>
      </div>
      
      <div class="drives-row">
        <?php foreach ($drives as $drive): ?>
        <div class="drive-card">
          <div class="drive-card-title">
            <?php 
              if($drive === 'feed') echo 'Feed the Poor';
              elseif($drive === 'disaster') echo 'Disaster Response';
              else echo ucfirst($drive);
            ?>
          </div>
          <div class="drive-stat-row">
            <span class="drive-stat-label">Donor Count</span>
            <span class="drive-stat-value"><?php echo $driveStats[$drive]['money_count']; ?></span>
          </div>
          <div class="drive-stat-row">
            <span class="drive-stat-label">Average Donation</span>
            <span class="drive-stat-value">₱<?php echo number_format($driveStats[$drive]['money_avg'], 2); ?></span>
          </div>
          <div class="drive-stat-row drive-total">
            <span class="drive-stat-label">Total Amount</span>
            <span class="drive-stat-value">₱<?php echo number_format($driveStats[$drive]['money_total'], 2); ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="table-section">
      <div class="table-section-title">Monetary Log Details</div>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Donor Name</th>
            <th>Email</th>
            <th>Drive Target</th>
            <th>Amount Given</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM monetary_donations ORDER BY id DESC");
          if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
              <?php 
                $dLabel = strtolower(trim($row['drive']));
                if(strpos($dLabel, 'feed') !== false) echo 'Feed the Poor';
                elseif(strpos($dLabel, 'disaster') !== false) echo 'Disaster Response';
                else echo ucfirst($dLabel);
              ?>
            </td>
            <td>₱<?php echo number_format($row['amount'], 2); ?></td>
            <td>
              <a class="edit-btn" href="actions/money_update.php?id=<?php echo $row['id']; ?>">Update</a>
              <a class="edit-btn delete" href="actions/delete_money.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this cash receipt record?');">Delete</a>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" style="text-align:center; color:#aaa;">No cash logs recorded.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ══════════ ITEMS TABLE PAGE ══════════ -->
  <div class="page" id="page-items">
    <h1 class="page-title">Item Table</h1>
    <div class="nav-buttons">
      <button class="nav-btn" onclick="showPage('monetary')">Go to Monetary Table ▶</button>
      <button class="nav-btn" onclick="showPage('overview')">Back to Overview ▶</button>
    </div>

    <div class="items-top-row">
      <div class="items-categories">
        <div class="stat-card stat-card--narrow">
          <div class="stat-card-label">Total Item Logs</div>
          <div class="stat-card-value">
            <?php
            $itCount = $conn->query("SELECT COUNT(*) AS cnt FROM item_donations");
            echo $itCount ? $itCount->fetch_assoc()['cnt'] : 0;
            ?>
          </div>
        </div>
        <?php foreach ($categoriesList as $cat): ?>
        <div class="category-card">
          <div class="category-card-label"><?php echo $cat; ?></div>
          <div class="category-card-value"><?php echo $globalCategories[$cat]; ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="drives-row drives-row-items">
        <?php foreach ($drives as $drive): ?>
        <div class="drive-card">
          <div class="drive-card-title">
            <?php 
              if($drive === 'feed') echo 'Feed the Poor';
              elseif($drive === 'disaster') echo 'Disaster Response';
              else echo ucfirst($drive);
            ?>
          </div>
          <div class="drive-items-grid">
            <?php foreach ($categoriesList as $cat): ?>
            <div>
              <div class="drive-stat-label"><?php echo $cat === 'Learning Materials' ? 'Learning' : $cat; ?></div>
              <div class="drive-stat-value drive-stat-value--sm"><?php echo $driveStats[$drive]['categories'][$cat]; ?></div>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="drive-stat-row drive-total">
            <span class="drive-stat-label">Total Items</span>
            <span class="drive-stat-value"><?php echo $driveStats[$drive]['item_count']; ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="table-section">
      <div class="table-section-title">Item Log Details</div>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Donor Name</th>
            <th>Drive Target</th>
            <th>Item Specified</th>
            <th>Quantity</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM item_donations ORDER BY id DESC");
          if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><strong><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></strong></td>
            <td>
              <?php 
                $dLabel = strtolower(trim($row['drive']));
                if(strpos($dLabel, 'feed') !== false) echo 'Feed the Poor';
                elseif(strpos($dLabel, 'disaster') !== false) echo 'Disaster Response';
                else echo ucfirst($dLabel);
              ?>
            </td>
            <td><?php echo htmlspecialchars($row['item_name']); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
              <a class="edit-btn" href="actions/item_update.php?id=<?php echo $row['id']; ?>">Update</a>
              <a class="edit-btn delete" href="actions/delete_item.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this package inventory item?');">Delete</a>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" style="text-align:center; color:#aaa;">No item logs recorded.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<script>
  const titles = { overview: 'Overview', monetary: 'Monetary Table', items: 'Item Table' };
  const navItems = document.querySelectorAll('.nav-item');

  function showPage(name) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById('page-' + name).classList.add('active');
    document.getElementById('pageHeaderTitle').textContent = titles[name];
    navItems.forEach(n => {
      n.classList.toggle('active', n.textContent.trim().toLowerCase().includes(
        name === 'overview' ? 'over' : name === 'monetary' ? 'monetary' : 'items'
      ));
    });
  }
</script>
</body>
</html>