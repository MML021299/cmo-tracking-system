<script>
  // Id of the currently logged-in admin (used to prevent self-deactivation)
  const currentUserId = <?php echo json_encode((int) ($_SESSION['user']['user_id'] ?? 0)); ?>;

  // Snapshot of the form values when the edit modal was opened (used for change detection)
  let originalFormValues = null;

  // ============================================
  // TOAST NOTIFICATION
  // ============================================
  function showToast(type, message) {
    // Remove any existing toasts first
    $('.desktop-alert').remove();

    const toastClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

    // Build with .text() so server messages are never interpreted as HTML
    const toast = $(`
        <div class="desktop-alert alert ${toastClass}">
          <i class="fas ${icon} mr-2"></i><span class="toast-message"></span>
        </div>
      `).css({
      position: "fixed",
      top: "20px",
      right: "20px",
      "z-index": "9999",
      "max-width": "350px",
      padding: "12px 16px",
      "border-radius": "8px",
      "box-shadow": "0 4px 12px rgba(0,0,0,0.15)",
      animation: "fadeInRight 0.3s ease",
      "border-left": type === 'success' ? "4px solid #28a745" : "4px solid #dc3545",
    });

    toast.find('.toast-message').text(message);
    toast.appendTo("body");

    setTimeout(() => {
      toast.fadeOut(300, function() {
        $(this).remove();
      });
    }, 3000);
  }

  window.showToast = showToast;

  // ============================================
  // MODAL HELPERS
  // ============================================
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

  // ============================================
  // HELPERS
  // ============================================
  function statusBadgeHtml(isActive) {
    return Number(isActive) === 1 ?
      '<span class="badge badge-success">Active</span>' :
      '<span class="badge badge-danger">Inactive</span>';
  }

  function animateTableRows() {
    $('#usersTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // CHANGE DETECTION
  // ============================================

  // Read the current values of the editable fields.
  // Text fields are trimmed because the server trims them as well.
  function getCurrentFormValues() {
    return {
      first_name: $('#editFirstName').val().trim(),
      last_name: $('#editLastName').val().trim(),
      username: $('#editUsername').val().trim(),
      is_active: $('#editIsActive').val(),
      password: $('#editPassword').val()
    };
  }

  // Returns true if anything differs from the snapshot taken when the modal opened
  function hasFormChanges() {
    if (!originalFormValues) return false;

    const current = getCurrentFormValues();

    return (
      current.first_name !== originalFormValues.first_name ||
      current.last_name !== originalFormValues.last_name ||
      current.username !== originalFormValues.username ||
      current.is_active !== originalFormValues.is_active ||
      current.password !== ''
    );
  }

  // Enable the submit button only when there are changes
  function updateSubmitButtonState() {
    $('#updateUserBtn').prop('disabled', !hasFormChanges());
  }

  // ============================================
  // SEARCH (client-side — the users list is small)
  // ============================================
  function applyUserSearch() {
    const term = $('#userSearchInput').val().trim().toLowerCase();
    let visible = 0;

    $('#usersTableBody tr').not('.um-empty-row').each(function() {
      const row = $(this);
      const haystack = (
        (row.attr('data-first-name') || '') + ' ' +
        (row.attr('data-last-name') || '') + ' ' +
        (row.attr('data-username') || '')
      ).toLowerCase();

      const match = term === '' || haystack.indexOf(term) !== -1;
      row.toggle(match);
      if (match) visible++;
    });

    const hasRows = $('#usersTableBody tr').not('.um-empty-row').length > 0;
    $('#noMatchMessage').toggle(hasRows && visible === 0);
    $('#userCountBadge').text(visible + ' user(s)');
  }

  $('#userSearchInput').on('input', applyUserSearch);

  // ============================================
  // EDIT MODAL
  // ============================================
  $('#usersTable').on('click', '.btn-edit', function(e) {
    e.preventDefault();

    const row = $(this).closest('tr');
    const userId = Number(row.attr('data-id'));

    // Reset validation state and populate the form from the row's data attributes
    $('#editUserForm').find('.form-control').removeClass('is-invalid');

    $('#editUserId').val(userId);
    $('#editFirstName').val(row.attr('data-first-name') || '');
    $('#editLastName').val(row.attr('data-last-name') || '');
    $('#editUsername').val(row.attr('data-username') || '');
    $('#editIsActive').val(row.attr('data-active') === '1' ? '1' : '0');

    // Password is always blank when opening — blank means "keep current password"
    $('#editPassword').val('').attr('type', 'password');
    $('#editPasswordToggle i').removeClass('fa-eye-slash').addClass('fa-eye');
    $('#editPasswordToggle').attr('aria-label', 'Show password');

    // An admin cannot deactivate their own account
    const isSelf = userId === currentUserId;
    $('#editIsActive').prop('disabled', isSelf);
    $('#selfStatusNote').toggle(isSelf);

    // Take a snapshot of the starting values and disable the submit button until something changes
    originalFormValues = getCurrentFormValues();
    updateSubmitButtonState();

    $('#editUserModal').modal({
      backdrop: 'static',
      keyboard: false
    });
  });

  // Show / hide password
  $('#editPasswordToggle').on('click', function() {
    const input = $('#editPassword');
    const showing = input.attr('type') === 'text';

    input.attr('type', showing ? 'password' : 'text');
    $(this).find('i')
      .toggleClass('fa-eye', showing)
      .toggleClass('fa-eye-slash', !showing);
    $(this).attr('aria-label', showing ? 'Show password' : 'Hide password');
  });

  // Modal close handlers
  $('#editUserModalCloseBtn, #editUserModalCancelBtn').on('click', function(e) {
    e.preventDefault();
    closeModalWithAnimation('#editUserModal');
  });

  // Clear password field whenever the modal is hidden
  $('#editUserModal').on('hidden.bs.modal', function() {
    $('#editPassword').val('');
    originalFormValues = null;
  });

  // Real-time validation clearing
  $('#editUserForm .form-control').on('input change', function() {
    if ($(this).val() && $(this).val().trim() !== '') {
      $(this).removeClass('is-invalid');
    }
  });

  // Re-check for changes on every edit (typing, dropdown change, paste, autofill)
  $('#editUserForm .form-control').on('input change keyup', updateSubmitButtonState);

  // ============================================
  // SUBMIT
  // ============================================
  $('#editUserForm').on('submit', function(e) {
    e.preventDefault();

    // Guard: nothing changed, nothing to save
    if (!hasFormChanges()) return;

    // Client-side validation
    let isValid = true;

    const firstName = $('#editFirstName');
    const lastName = $('#editLastName');
    const username = $('#editUsername');
    const password = $('#editPassword');

    [firstName, lastName].forEach(field => {
      if (!field.val() || field.val().trim() === '') {
        field.addClass('is-invalid');
        isValid = false;
      } else {
        field.removeClass('is-invalid');
      }
    });

    const usernameVal = username.val().trim();
    if (usernameVal.length < 3 || usernameVal.length > 30) {
      username.addClass('is-invalid');
      isValid = false;
    } else {
      username.removeClass('is-invalid');
    }

    // Password is optional, but if provided it must be at least 8 characters
    if (password.val() !== '' && password.val().length < 8) {
      password.addClass('is-invalid');
      isValid = false;
    } else {
      password.removeClass('is-invalid');
    }

    if (!isValid) return;

    const btn = $('#updateUserBtn');
    btn.addClass('btn-loading');
    btn.prop('disabled', true);
    btn.find('.btn-text').hide();
    btn.find('.spinner-border').show();

    // Note: the CSRF token is sent both as a hidden field and via the global X-CSRF-Token ajax header
    $.ajax({
      url: '/user-management/update',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(response) {
        if (response.success) {
          showToast('success', response.message || 'User updated successfully!');
          closeModalWithAnimation('#editUserModal');

          // Update the table row in place — no page reload needed
          const d = response.data;
          const row = $('#usersTableBody tr[data-id="' + d.id + '"]');

          row.attr('data-first-name', d.first_name);
          row.attr('data-last-name', d.last_name);
          row.attr('data-username', d.username);
          row.attr('data-active', d.is_active);

          row.find('.full-name').text(d.first_name + ' ' + d.last_name);
          row.find('.user-username').text(d.username);
          row.find('.user-status').html(statusBadgeHtml(d.is_active));

          // If the admin edited their own username, reflect it also in the navbar
          if (Number(d.id) === currentUserId) {
            $('#profileDropdown span.d-none').text(d.username);
          }

          row.addClass('row-updated');
          setTimeout(() => row.removeClass('row-updated'), 1300);

          applyUserSearch();
        } else {
          showToast('error', response.message || 'Error updating user.');
        }

        btn.removeClass('btn-loading');
        btn.find('.btn-text').show();
        btn.find('.spinner-border').hide();
      },
      error: function(xhr) {
        let errorMsg = 'Error updating user. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) errorMsg = response.message;
          else if (response.error) errorMsg = response.error;
        } catch (e) {}

        showToast('error', errorMsg);
        btn.removeClass('btn-loading');
        btn.find('.btn-text').show();
        btn.find('.spinner-border').hide();
      }
    });
  });

  // The global "disable modal forms during AJAX" script in head.php re-enables every control
  // (including the submit button) after the request completes. Re-apply the change-detection
  // state right after it so the button is only enabled when there are actual changes
  $(document).ajaxComplete(function(event, jqXHR, settings) {
    if (settings.url === '/user-management/update') {
      setTimeout(updateSubmitButtonState, 0);
    }
  });

  // ============================================
  // INIT
  // ============================================
  $(document).ready(function() {
    setTimeout(() => {
      animateTableRows();
    }, 100);
  });
</script>

</html>