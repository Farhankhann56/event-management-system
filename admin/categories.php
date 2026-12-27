<?php
require_once __DIR__ . '/../includes/admin_common.php';

$categories = $pdo->query("
    SELECT c.*, COUNT(e.id) AS event_count
    FROM categories c
    LEFT JOIN events e ON e.category_id = c.id
    GROUP BY c.id ORDER BY c.name
")->fetchAll();
$cat_count = count($categories);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Categories — GDC Events Portal Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="../assets/css/global.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
  <a href="dashboard.php" class="sidebar-logo">
    <div class="sidebar-logo-icon">🎟️</div>
    <div class="sidebar-logo-text"><span class="logo-gdc" style="-webkit-text-fill-color:inherit;background:none;color:#fff;">GDC</span> <span style="color:var(--cyan);">Events</span></div>
    <div class="sidebar-logo-badge">Portal</div>
  </a>
  <div class="sidebar-user">
    <div class="sidebar-avatar"><?= $initials ?></div>
    <div>
      <div class="sidebar-user-name"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
      <div class="sidebar-user-role"><i class="fa fa-circle"></i> Super Admin</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="sidebar-link"><i class="fa fa-grid-2"></i> Dashboard</a>
    <a href="events.php" class="sidebar-link"><i class="fa fa-calendar-days"></i> Manage Events</a>
    <a href="categories.php" class="sidebar-link active"><i class="fa fa-tags"></i> Categories</a>
    <a href="registrations.php" class="sidebar-link"><i class="fa fa-ticket"></i> Registrations <?php if($pending_regs>0): ?><span class="sidebar-badge"><?= $pending_regs ?></span><?php endif; ?></a>
    <a href="users.php" class="sidebar-link"><i class="fa fa-users"></i> Manage Users</a>
    <div class="sidebar-section-label">Insights</div>
    <a href="reports.php" class="sidebar-link"><i class="fa fa-chart-line"></i> Reports</a>
    <a href="notifications.php" class="sidebar-link"><i class="fa fa-bell"></i> Notifications <?php if($notif_count>0): ?><span class="sidebar-badge"><?= $notif_count ?></span><?php endif; ?></a>
    <div class="sidebar-section-label">Account</div>
    <a href="profile.php" class="sidebar-link"><i class="fa fa-user"></i> Admin Profile</a>
    <a href="settings.php" class="sidebar-link"><i class="fa fa-gear"></i> Settings</a>
    <a href="../index.php" class="sidebar-link"><i class="fa fa-globe"></i> View Site</a>
  </nav>
  <div class="sidebar-bottom">
    <a href="../actions/logout.php" class="sidebar-link logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
  </div>
</aside>

<div class="main">
  <div class="topbar">
    <div class="topbar-title">
      <h1>Manage Categories</h1>
      <p>Add, edit, or delete event categories.</p>
    </div>
    <div class="topbar-actions">
      <a href="notifications.php" class="topbar-icon-btn"><i class="fa fa-bell"></i><?php if($notif_count>0): ?><span class="notif-dot"></span><?php endif; ?></a>
      <div class="topbar-avatar">SA</div>
    </div>
  </div>

  <div class="content">
    <div class="page-grid">

      <!-- ADD CATEGORY FORM -->
      <div class="add-card">
        <h3><i class="fa fa-plus-circle"></i> <span id="formTitle">Add New Category</span></h3>
        <form id="catForm" method="POST" action="actions/category-save.php">
          <input type="hidden" id="catId" name="cat_id" value="">

          <div class="form-group">
            <label>Category Name</label>
            <div class="input-wrap">
              <i class="fa fa-tag input-icon"></i>
              <input type="text" id="catName" name="name" placeholder="e.g. Seminar" required>
            </div>
          </div>

          <div class="form-group">
            <label>Choose Icon / Emoji</label>
            <div class="emoji-grid">
              <button type="button" class="emoji-btn selected" data-emoji="🎤" onclick="selectEmoji(this)">🎤</button>
              <button type="button" class="emoji-btn" data-emoji="🛠️" onclick="selectEmoji(this)">🛠️</button>
              <button type="button" class="emoji-btn" data-emoji="🏆" onclick="selectEmoji(this)">🏆</button>
              <button type="button" class="emoji-btn" data-emoji="⚽" onclick="selectEmoji(this)">⚽</button>
              <button type="button" class="emoji-btn" data-emoji="💻" onclick="selectEmoji(this)">💻</button>
              <button type="button" class="emoji-btn" data-emoji="🎨" onclick="selectEmoji(this)">🎨</button>
              <button type="button" class="emoji-btn" data-emoji="📚" onclick="selectEmoji(this)">📚</button>
              <button type="button" class="emoji-btn" data-emoji="🤖" onclick="selectEmoji(this)">🤖</button>
              <button type="button" class="emoji-btn" data-emoji="🎭" onclick="selectEmoji(this)">🎭</button>
              <button type="button" class="emoji-btn" data-emoji="🎵" onclick="selectEmoji(this)">🎵</button>
              <button type="button" class="emoji-btn" data-emoji="🏅" onclick="selectEmoji(this)">🏅</button>
              <button type="button" class="emoji-btn" data-emoji="🔬" onclick="selectEmoji(this)">🔬</button>
            </div>
          </div>

          <div class="form-group">
            <label>Color Theme</label>
            <div class="input-wrap">
              <i class="fa fa-palette input-icon"></i>
              <select id="catColor">
                <option value="blue">Blue — Tech / IT</option>
                <option value="purple">Purple — Seminar</option>
                <option value="yellow">Yellow — Workshop</option>
                <option value="green">Green — Sports</option>
                <option value="red">Red — Competition</option>
                <option value="pink">Pink — Arts / Design</option>
              </select>
            </div>
          </div>

          <div style="display:flex;gap:10px;margin-top:8px;">
            <input type="hidden" id="emojiInput" name="emoji" value="🎤"><button type="submit" class="btn-primary" style="flex:1;justify-content:center;"><i class="fa fa-floppy-disk"></i> <span id="submitLabel">Add Category</span></button>
            <button type="button" id="resetBtn" style="display:none;padding:11px 16px;border-radius:10px;background:var(--glass-bg);color:var(--gray-300);border:1px solid var(--glass-border);cursor:pointer;" onclick="resetForm()"><i class="fa fa-rotate-left"></i></button>
          </div>
        </form>
      </div>

      <!-- CATEGORIES LIST -->
      <div>
        <div class="cat-list-card">
          <div class="cat-list-header">
            <h3>All Categories</h3>
            <span class="cat-count-badge"><?= $cat_count ?> Categories</span>
          </div>

          <div id="catList">
            <?php if(empty($categories)): ?>
            <div style="text-align:center;padding:40px;color:var(--gray-500);">No categories found. Add one above!</div>
            <?php else: foreach($categories as $cat): ?>
            <div class="cat-item">
              <div class="cat-icon-box" style="background:<?= htmlspecialchars($cat['color']) ?>22;"><?= $cat['emoji'] ?></div>
              <div class="cat-info">
                <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
                <div class="cat-meta">
                  <span><i class="fa fa-calendar-days"></i> <?= $cat['event_count'] ?> events</span>
                </div>
              </div>
              <div class="cat-actions">
                <button class="btn-edit" onclick="editCat(<?= $cat['id'] ?>,'<?= htmlspecialchars(addslashes($cat['name'])) ?>','<?= $cat['emoji'] ?>','<?= $cat['color'] ?>')"><i class="fa fa-pen"></i></button>
                <button class="btn-danger" onclick="delCat(<?= $cat['id'] ?>,'<?= htmlspecialchars(addslashes($cat['name'])) ?>')"><i class="fa fa-trash"></i></button>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal-overlay" id="deleteModal">
  <div class="delete-modal">
    <div class="delete-icon"><i class="fa fa-trash"></i></div>
    <h3>Delete Category?</h3>
    <p>Are you sure you want to delete <strong id="deleteCatName"></strong>? Events in this category will become uncategorized. This cannot be undone.</p>
    <div class="delete-modal-btns">
      <button class="btn-cancel-modal" onclick="closeDeleteModal()">Cancel</button>
      <input type="hidden" id="deleteCatId" name="cat_id"><button type="submit" class="btn-confirm-delete"><i class="fa fa-trash"></i> Delete</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"><i class="fa fa-circle-check"></i> <span id="toastMsg"></span></div>


<script>
function editCat(id, name, emoji, color) {
  document.getElementById('catId').value    = id;
  document.getElementById('catName').value  = name;
  document.getElementById('catColor').value = color;
  document.getElementById('emojiInput').value = emoji;
  document.getElementById('formTitle').textContent   = 'Edit Category';
  document.getElementById('submitLabel').textContent = 'Update Category';
  document.getElementById('resetBtn').style.display  = 'flex';
  document.querySelectorAll('.emoji-btn').forEach(b => b.classList.toggle('selected', b.dataset.emoji === emoji));
  window.scrollTo({top:0,behavior:'smooth'});
}
function delCat(id, name) {
  document.getElementById('deleteCatId').value = id;
  document.getElementById('deleteCatName').textContent = name;
  document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('open'); }
function resetForm() {
  document.getElementById('catForm').reset();
  document.getElementById('catId').value = '';
  document.getElementById('formTitle').textContent   = 'Add New Category';
  document.getElementById('submitLabel').textContent = 'Add Category';
  document.getElementById('resetBtn').style.display  = 'none';
  document.getElementById('emojiInput').value = '🎤';
  document.querySelectorAll('.emoji-btn').forEach((b,i) => b.classList.toggle('selected', i===0));
}
document.querySelectorAll('.emoji-btn').forEach(btn => {
  btn.addEventListener('click', () => { document.getElementById('emojiInput').value = btn.dataset.emoji; });
});
</script>
<script src="../assets/js/global.js"></script>
<script src="../assets/js/admin.js"></script>
</body>
</html>