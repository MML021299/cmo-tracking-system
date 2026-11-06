<?php
// views/admin/settings/index.view.php
$currentPage = 'admin-settings';
$pageTitle = 'ADMIN SETTINGS';
$pageIcon = 'fas fa-cog';

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/admin/settings/styles.php');
?>

<body>
  <!-- Content Area -->
  <div class="content-area">
    <!-- Admin Settings Tabs -->
    <div class="admin-tabs">
      <ul class="nav nav-tabs" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link active" id="users-tab" data-toggle="tab" href="#users" role="tab" aria-controls="users" aria-selected="true">
            <i class="fas fa-users mr-2"></i>Users
          </a>
        </li>
        <!-- Add more tabs here in the future -->
      </ul>
    </div>

    <!-- Tab Content -->
    <div class="tab-content" id="adminTabsContent">
      <!-- Users Tab -->
      <div class="tab-pane fade show active" id="users" role="tabpanel" aria-labelledby="users-tab">
        <!-- Custom DataTable Header -->
        <div class="dataTables_header">
          <div class="dataTables_header_left">
            <div class="dataTables_filter">
              <label>
                Search:
                <input type="search" placeholder="Search users..." />
              </label>
            </div>
          </div>
          <!-- <div class="dataTables_header_right">
            <button class="btn btn-create btn-sm" id="createNewUser" data-toggle="modal" data-target="#createUserModal">
              <i class="fas fa-plus"></i>
              <span>Create new user</span>
            </button>
          </div> -->
        </div>

        <div class="table-responsive" style="position: relative;">
          <!-- Loading Overlay -->
          <div class="table-loading-overlay" style="display: none;">
            <div class="table-loading-spinner"></div>
            <div class="table-loading-text">Loading users...</div>
          </div>

          <table id="usersTable" class="table table-bordered" style="width: 100%">
            <thead>
              <tr>
                <th>FIRST NAME</th>
                <th>LAST NAME</th>
                <th>USERNAME</th>
                <th>STATUS</th>
                <th>ACTIONS</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $user): ?>
                <?php
                // Determine user status (you'll need to implement this logic)
                // Check if user has activity within 3 minutes
                $isOnline = $user['last_activity'] && (strtotime($user['last_activity']) >= (time() - 3 * 60));
                $status = $isOnline ? 'Online' : 'Offline';
                $statusClass = $isOnline ? 'status-online' : 'status-offline';
                ?>
                <tr class="table-fade-in">
                  <td><?php echo htmlspecialchars($user['first_name']); ?></td>
                  <td><?php echo htmlspecialchars($user['last_name']); ?></td>
                  <td><?php echo htmlspecialchars($user['username']); ?></td>
                  <td>
                    <span class="status-badge <?php echo $statusClass; ?>">
                      <?php echo $status; ?>
                    </span>
                  </td>
                  <td>
                    <div class="action-buttons">
                      <button class="btn btn-view btn-sm btn-transition" data-id="<?php echo $user['id']; ?>" title="View User">
                        <i class="fas fa-eye"></i>
                      </button>
                      <button class="btn btn-edit btn-sm btn-transition" data-id="<?php echo $user['id']; ?>" title="Edit User">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button class="btn btn-delete btn-sm btn-transition" data-id="<?php echo $user['id']; ?>" title="Delete User">
                        <i class="fas fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Create User Modal -->
  <div class="modal fade" id="createUserModal" tabindex="-1" role="dialog" aria-labelledby="createUserModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createUserModalLabel">
            <i class="fas fa-user-plus mr-2"></i>Create New User
          </h5>
          <button type="button" class="close" id="createUserModalCloseBtn" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createUserForm" method="POST">
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="firstName" class="required">First Name</label>
                  <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter first name" required />
                  <div class="invalid-feedback">Please enter first name.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="lastName" class="required">Last Name</label>
                  <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter last name" required />
                  <div class="invalid-feedback">Please enter last name.</div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="username" class="required">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required />
                  <div class="invalid-feedback">Please enter username.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="password" class="required">Password</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required />
                  <div class="invalid-feedback">Please enter password.</div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="confirmPassword" class="required">Confirm Password</label>
                  <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm password" required />
                  <div class="invalid-feedback">Please confirm password.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="userRole">Role</label>
                  <select class="form-control" id="userRole" name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="createUserModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitUserBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save User
              </span>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="display: none"></span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- View User Modal -->
  <div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog" aria-labelledby="viewUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="viewUserModalLabel">
            <i class="fas fa-user mr-2"></i>User Details
          </h5>
          <button type="button" class="close" id="viewUserModalCloseBtn" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="user-details">
            <div class="row mb-3">
              <div class="col-6">
                <p class="text-muted mb-1"><small>First Name:</small></p>
                <p class="font-weight-bold" id="viewFirstName">-</p>
              </div>
              <div class="col-6">
                <p class="text-muted mb-1"><small>Last Name:</small></p>
                <p class="font-weight-bold" id="viewLastName">-</p>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-6">
                <p class="text-muted mb-1"><small>Username:</small></p>
                <p class="font-weight-bold" id="viewUsername">-</p>
              </div>
              <div class="col-6">
                <p class="text-muted mb-1"><small>Role:</small></p>
                <p class="font-weight-bold" id="viewRole">-</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="viewUserModalCloseBtn2">
            <i class="fas fa-times mr-1"></i> Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Delete User Confirmation Modal -->
  <div class="modal fade" id="deleteUserConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteUserConfirmModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteUserConfirmModalLabel">
            <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete
          </h5>
          <button type="button" class="close" id="deleteUserModalCloseBtn" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3">
            <div class="action-icon mb-3 delete-action-icon">
              <i class="fas fa-trash-alt fa-3x text-danger"></i>
            </div>
            <h5 class="mb-3 delete-action-text">Are you sure you want to delete this user?</h5>
            <p class="text-muted mb-2">This action cannot be undone.</p>
            <div class="item-details mt-3 delete-item-details">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-user mr-1"></i>User:</small><br />
                    <strong id="deleteUserName" class="order-no">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-user-tag mr-1"></i>Role:</small><br />
                    <span id="deleteUserRole" class="item-particular">-</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100 d-flex flex-column flex-md-row justify-content-between gap-3">
            <button type="button" class="btn btn-outline-secondary btn-cancel flex-fill" id="deleteUserModalCancelBtn">
              <i class="fas fa-times mr-2"></i>
              <span class="btn-text">Cancel</span>
            </button>
            <button type="button" class="btn btn-danger btn-confirm-action flex-fill" id="confirmDeleteUserBtn">
              <span class="btn-text">
                <i class="fas fa-trash mr-2"></i>
                <span id="confirmDeleteButtonText">Delete</span>
              </span>
              <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true" style="display: none"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/admin/settings/footer.php'); ?>