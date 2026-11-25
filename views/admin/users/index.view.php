<?php
// user management view (admin only)
$currentPage = 'user-management';
$pageTitle = 'USER MANAGEMENT';
$pageIcon = 'users-cog';

// Pass variables from controller
$users = $users ?? [];
$currentUserId = $currentUserId ?? 0;

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/admin/users/styles.php');
?>

<body>
  <!-- Content Area -->
  <div class="content-area">
    <!-- Header: search + summary -->
    <div class="um-header">
      <div class="um-search">
        <label for="userSearchInput">SEARCH:</label>
        <input type="search" id="userSearchInput" class="form-control" placeholder="Search name or username..." autocomplete="off" />
      </div>
      <div class="um-summary">
        <span class="badge badge-secondary" id="userCountBadge"><?php echo count($users); ?> user(s)</span>
      </div>
    </div>

    <div class="table-responsive">
      <table id="usersTable" class="table table-bordered" style="width: 100%">
        <thead>
          <tr>
            <th>NAME</th>
            <th>USERNAME</th>
            <th>ROLE</th>
            <th>STATUS</th>
            <th>LAST ACTIVITY</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody id="usersTableBody">
          <?php foreach ($users as $user): ?>
            <?php $isSelf = ((int) $user['id'] === (int) $currentUserId); ?>
            <tr
              data-id="<?php echo (int) $user['id']; ?>"
              data-first-name="<?php echo htmlspecialchars($user['first_name']); ?>"
              data-last-name="<?php echo htmlspecialchars($user['last_name']); ?>"
              data-username="<?php echo htmlspecialchars($user['username']); ?>"
              data-active="<?php echo (int) $user['is_active']; ?>">
              <td class="user-fullname">
                <span class="full-name"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
                <?php if ($isSelf): ?>
                  <span class="badge badge-info ml-1">You</span>
                <?php endif; ?>
              </td>
              <td class="user-username"><?php echo htmlspecialchars($user['username']); ?></td>
              <td>
                <?php if ($user['is_admin']): ?>
                  <span class="badge badge-primary">Admin</span>
                <?php else: ?>
                  <span class="badge badge-light border">User</span>
                <?php endif; ?>
              </td>
              <td class="user-status">
                <?php if ($user['is_active']): ?>
                  <span class="badge badge-success">Active</span>
                <?php else: ?>
                  <span class="badge badge-danger">Inactive</span>
                <?php endif; ?>
              </td>
              <td><?php echo !empty($user['last_activity']) ? htmlspecialchars($user['last_activity']) : '—'; ?></td>
              <td>
                <div class="action-buttons">
                  <button class="btn btn-edit btn-sm btn-transition" data-id="<?php echo (int) $user['id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($users)): ?>
            <tr class="um-empty-row">
              <td colspan="6" class="text-muted py-4">No users found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div id="noMatchMessage" class="text-center text-muted py-4" style="display: none;">No matching users.</div>
    </div>
  </div>

  <!-- Edit User Modal -->
  <div
    class="modal fade"
    id="editUserModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editUserModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editUserModalLabel">
            <i class="fas fa-user-edit mr-2"></i>Edit User
          </h5>
          <button type="button" class="close" id="editUserModalCloseBtn" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editUserForm" method="POST" autocomplete="off">
          <?= csrf_field() ?>
          <input type="hidden" id="editUserId" name="id">
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editFirstName" class="required">First Name</label>
                  <input type="text" class="form-control" id="editFirstName" name="first_name" maxlength="50" placeholder="Enter first name" />
                  <div class="invalid-feedback">Please enter a first name.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editLastName" class="required">Last Name</label>
                  <input type="text" class="form-control" id="editLastName" name="last_name" maxlength="50" placeholder="Enter last name" />
                  <div class="invalid-feedback">Please enter a last name.</div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editUsername" class="required">Username</label>
                  <input type="text" class="form-control" id="editUsername" name="username" maxlength="30" placeholder="Enter username" autocomplete="off" />
                  <div class="invalid-feedback">Username must be 3 to 30 characters.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editIsActive">Status</label>
                  <select class="form-control" id="editIsActive" name="is_active">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                  </select>
                  <small class="form-text text-muted" id="selfStatusNote" style="display: none;">You cannot deactivate your own account.</small>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="editPassword">New Password</label>
              <div class="password-wrapper">
                <input type="password" class="form-control" id="editPassword" name="password" maxlength="72" placeholder="Leave blank to keep the current password" autocomplete="new-password" />
                <button type="button" class="password-toggle" id="editPasswordToggle" aria-label="Show password">
                  <i class="fas fa-eye"></i>
                </button>
                <div class="invalid-feedback">Password must be at least 8 characters long.</div>
              </div>
              <small class="form-text text-muted">Leave blank to keep the current password. Minimum of 8 characters if changed.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="editUserModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="updateUserBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Changes
              </span>
              <span
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/admin/users/footer.php'); ?>