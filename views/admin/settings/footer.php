<?php
// views/admin/settings/footer.php
?>

<script>
  // Toast notification function
  function showToast(type, message) {
    const toastClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

    const toast = $(`
      <div class="alert ${toastClass}">
        <i class="fas ${icon} mr-2"></i>${message}
      </div>
    `).appendTo("body");

    setTimeout(() => {
      toast.fadeOut(300, function() {
        $(this).remove();
      });
    }, 3000);
  }

  // Function to close modal with animation
  function closeModalWithAnimation(modalId) {
    const modal = $(modalId);
    const backdrop = $('.modal-backdrop');

    modal.addClass('closing');
    backdrop.addClass('closing');

    setTimeout(() => {
      modal.modal('hide');

      setTimeout(() => {
        modal.removeClass('closing');
        backdrop.removeClass('closing');
      }, 300);
    }, 200);
  }

  // Function to show/hide table loading overlay
  function showTableLoading() {
    const overlay = $('.table-loading-overlay');
    overlay.css('display', 'flex');
    setTimeout(() => {
      overlay.addClass('active');
    }, 10);
  }

  function hideTableLoading() {
    const overlay = $('.table-loading-overlay');
    overlay.removeClass('active');
    setTimeout(() => {
      overlay.css('display', 'none');
    }, 300);
  }

  // Function to fetch users data via AJAX
  function fetchUsersData() {
    return new Promise((resolve, reject) => {
      $('#usersTable').addClass('table-refreshing');

      $.ajax({
        url: '/admin/settings/users',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          setTimeout(() => {
            $('#usersTable').removeClass('table-refreshing');
          }, 500);
          resolve(response.data || []);
        },
        error: function(xhr, status, error) {
          $('#usersTable').removeClass('table-refreshing');
          reject(error);
        }
      });
    });
  }

  // Function to update table with animation
  function updateUsersTableWithAnimation(users) {
    const table = $('#usersTable').DataTable();
    showTableLoading();

    // Clear existing rows
    table.rows().every(function(rowIdx, tableLoop, rowLoop) {
      const node = this.node();
      $(node).addClass('table-fade-out');
    });

    setTimeout(() => {
      table.clear();

      users.forEach((user, index) => {
        const statusClass = user.status === 'Online' ? 'status-online' : 'status-offline';

        const rowHtml = `
          <tr class="table-fade-in" style="animation-delay: ${index * 0.05}s">
            <td>${user.first_name}</td>
            <td>${user.last_name}</td>
            <td>${user.username}</td>
            <td>
              <span class="status-badge ${statusClass}">${user.status}</span>
            </td>
            <td>
              <div class="action-buttons">
                <button class="btn btn-view btn-sm btn-transition" data-id="${user.id}" title="View User">
                  <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-edit btn-sm btn-transition" data-id="${user.id}" title="Edit User">
                  <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-delete btn-sm btn-transition" data-id="${user.id}" title="Delete User">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
            </td>
          </tr>
        `;

        table.row.add($(rowHtml));
      });

      table.draw();

      setTimeout(() => {
        hideTableLoading();
        attachRowEventHandlers();
      }, 500);
    }, 400);
  }

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // View button click
    $('#usersTable').off('click', '.btn-view').on('click', '.btn-view', function(e) {
      e.stopPropagation();
      const userId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get user data from row
      const firstName = row.find('td:eq(0)').text();
      const lastName = row.find('td:eq(1)').text();
      const username = row.find('td:eq(2)').text();
      const statusText = row.find('.status-badge').text();
      const statusClass = row.find('.status-badge').hasClass('status-online') ? 'status-online' : 'status-offline';

      // Populate view modal
      $('#viewFirstName').text(firstName);
      $('#viewLastName').text(lastName);
      $('#viewUsername').text(username);
      $('#viewRole').text('User'); // You'll need to get this from your data

      $('#viewUserModal').modal('show');
    });

    // Edit button click
    $('#usersTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const userId = $(this).data('id');
      // Implement edit functionality
      showToast('info', 'Edit functionality coming soon!');
    });

    // Delete button click
    $('#usersTable').off('click', '.btn-delete').on('click', '.btn-delete', function(e) {
      e.stopPropagation();
      const userId = $(this).data('id');
      const row = $(this).closest('tr');

      const firstName = row.find('td:eq(0)').text();
      const lastName = row.find('td:eq(1)').text();
      const username = row.find('td:eq(2)').text();

      window.userToDelete = {
        id: userId,
        name: `${firstName} ${lastName}`,
        username: username,
        rowElement: row
      };

      $('#deleteUserName').text(`${firstName} ${lastName}`);
      $('#deleteUserRole').text('User'); // You'll need to get this from your data

      $('#deleteUserConfirmModal').modal('show');
    });
  }

  // Auto-uppercase input fields
  function setupAutoUppercase() {
    $('.content-area input[type="text"], .content-area textarea, .modal-body input[type="text"], .modal-body textarea').on('input', function() {
      const start = this.selectionStart;
      const end = this.selectionEnd;
      $(this).val($(this).val().toUpperCase());
      this.setSelectionRange(start, end);
    });

    $('.content-area input[type="text"], .content-area textarea, .modal-body input[type="text"], .modal-body textarea').on('keyup', function() {
      const start = this.selectionStart;
      const end = this.selectionEnd;
      $(this).val($(this).val().toUpperCase());
      this.setSelectionRange(start, end);
    });
  }

  // Initialize DataTable
  $(document).ready(function() {
    // Animate initial rows
    setTimeout(() => {
      $('#usersTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Initialize DataTable
    window.usersTable = $('#usersTable').DataTable({
      destroy: true,
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
        '<"row"<"col-sm-12"tr>>' +
        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
      pageLength: 5,
      order: [
        [0, 'asc']
      ], // Sort by first name ascending
      language: {
        search: "",
        searchPlaceholder: "Search users...",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        emptyTable: "No users found",
        paginate: {
          first: "First",
          last: "Last",
          next: "Next",
          previous: "Previous",
        },
      },
      columnDefs: [{
        targets: '_all',
        orderable: false,
        searchable: true,
      }, {
        targets: [4], // Actions column
        searchable: false,
        orderable: false,
      }],
      scrollX: true,
      autoWidth: false,
      fixedHeader: true,
      responsive: true,
      initComplete: function() {
        // Remove sorting classes
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#usersTable thead th').css('cursor', 'default');
      },
      drawCallback: function(settings) {
        // Add animation to new rows
        setTimeout(() => {
          $('#usersTable tbody tr').each(function(index) {
            if (!$(this).hasClass('table-fade-in')) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.03}s`);
            }
          });
        }, 50);

        // Re-attach event handlers
        attachRowEventHandlers();
      }
    });

    // Setup auto-uppercase
    setupAutoUppercase();

    // Custom search functionality
    $('.dataTables_filter input').on('keyup', function() {
      const searchValue = this.value;

      if (searchValue.length > 0) {
        $('#usersTable').addClass('table-refreshing');
      }

      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        usersTable.search(searchValue).draw();

        setTimeout(() => {
          $('#usersTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Create user form submission
    $('#createUserForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#firstName', '#lastName', '#username', '#password', '#confirmPassword'];

      requiredFields.forEach(fieldId => {
        const field = $(fieldId);
        if (!field.val() || field.val().trim() === '') {
          field.addClass('is-invalid');
          isValid = false;
        } else {
          field.removeClass('is-invalid');
        }
      });

      // Validate password match
      const password = $('#password').val();
      const confirmPassword = $('#confirmPassword').val();
      if (password !== confirmPassword) {
        $('#confirmPassword').addClass('is-invalid');
        $('#confirmPassword').siblings('.invalid-feedback').text('Passwords do not match');
        isValid = false;
      }

      if (!isValid) return;

      const btn = $('#submitUserBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = $(this).serialize();

      $.ajax({
        url: '/admin/settings/users/create',
        type: 'POST',
        data: formData,
        success: function(response) {
          let responseData;
          try {
            responseData = typeof response === 'string' ? JSON.parse(response) : response;
          } catch (e) {
            responseData = {
              success: false,
              message: 'Invalid response from server.'
            };
          }

          if (responseData.success) {
            showToast('success', responseData.message || 'User created successfully!');
            closeModalWithAnimation('#createUserModal');
            $('#createUserForm')[0].reset();

            // Refresh table
            fetchUsersData()
              .then(data => updateUsersTableWithAnimation(data))
              .catch(error => console.error('Error refreshing table:', error));
          } else {
            showToast('error', responseData.message || 'Error creating user.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error creating user. Please try again.';
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.message) errorMsg = response.message;
          } catch (e) {}

          showToast('error', errorMsg);
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        }
      });
    });

    // Delete user confirmation
    $('#confirmDeleteUserBtn').on('click', function() {
      if (!window.userToDelete) return;

      const btn = $(this);
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      $.ajax({
        url: '/admin/settings/users/delete',
        type: 'POST',
        data: {
          id: window.userToDelete.id
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            showToast('success', response.message || 'User deleted successfully!');
            closeModalWithAnimation('#deleteUserConfirmModal');

            // Refresh table
            fetchUsersData()
              .then(data => updateUsersTableWithAnimation(data))
              .catch(error => console.error('Error refreshing table:', error));

            window.userToDelete = null;
          } else {
            showToast('error', response.message || 'Error deleting user.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error deleting user. Please try again.';
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.message) errorMsg = response.message;
          } catch (e) {}

          showToast('error', errorMsg);
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        }
      });
    });

    // Modal close handlers
    $('#createUserModalCloseBtn, #createUserModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#createUserModal');
      $('#createUserForm')[0].reset();
    });

    $('#viewUserModalCloseBtn, #viewUserModalCloseBtn2').on('click', function() {
      closeModalWithAnimation('#viewUserModal');
    });

    $('#deleteUserModalCloseBtn, #deleteUserModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#deleteUserConfirmModal');
      window.userToDelete = null;
    });

    // Real-time validation
    $('input').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Password match validation
    $('#confirmPassword').on('input', function() {
      const password = $('#password').val();
      const confirmPassword = $(this).val();

      if (confirmPassword && password !== confirmPassword) {
        $(this).addClass('is-invalid');
        $(this).siblings('.invalid-feedback').text('Passwords do not match');
      } else if (confirmPassword && password === confirmPassword) {
        $(this).removeClass('is-invalid');
      }
    });

    // Attach initial event handlers
    attachRowEventHandlers();
  });
</script>

</html>