<script>
  // Pass PHP data to JavaScript
  const paginationData = <?php echo json_encode($pagination); ?>;

  // Make it globally available
  window.paginationData = paginationData;

  // ============================================
  // TOAST NOTIFICATION
  // ============================================
  function showToast(type, message) {
    // Remove any existing toasts first
    $('.desktop-alert').remove();

    const toastClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

    const toast = $(`
        <div class="desktop-alert alert ${toastClass}">
          <i class="fas ${icon} mr-2"></i>${message}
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
    }).appendTo("body");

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
  // TABLE LOADING OVERLAY
  // ============================================
  function showTableLoading() {
    const overlay = $('.table-loading-overlay');
    if (overlay.length) {
      overlay.css('display', 'flex').hide().fadeIn(200);
    }
  }

  function hideTableLoading() {
    const overlay = $('.table-loading-overlay');
    if (overlay.length) {
      overlay.fadeOut(200, function() {
        $(this).css('display', 'none');
      });
    }
  }

  // Animate table rows
  function animateTableRows() {
    $('#agreementsTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // DATE FORMAT HELPERS
  // ============================================
  // Function to format date from YYYY-MM-DD to MM/DD/YYYY
  function formatDateForDisplay(dateStr) {
    if (!dateStr || dateStr.trim() === '') return '';

    // Check if date is already in MM/DD/YYYY format
    if (dateStr.match(/^\d{2}\/\d{2}\/\d{4}$/)) {
      return dateStr;
    }

    try {
      const date = new Date(dateStr);
      if (isNaN(date.getTime())) return dateStr;

      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      const year = date.getFullYear();

      return `${month}/${day}/${year}`;
    } catch (e) {
      return dateStr;
    }
  }

  // Function to format date from MM/DD/YYYY to YYYY-MM-DD for server
  function formatDateForServer(dateStr) {
    if (!dateStr || dateStr.trim() === '') return '';

    // Check if date is already in YYYY-MM-DD format
    if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
      return dateStr;
    }

    try {
      const parts = dateStr.split('/');
      if (parts.length !== 3) return dateStr;

      const month = parts[0].padStart(2, '0');
      const day = parts[1].padStart(2, '0');
      const year = parts[2];

      return `${year}-${month}-${day}`;
    } catch (e) {
      return dateStr;
    }
  }

  // ============================================
  // DELETE MODAL STATE RESET
  // ============================================
  function resetDeleteModalState() {
    // Reset to default delete state
    $('#modalActionTitle').text('Confirm Delete');
    $('#modalActionText').text('Are you sure you want to delete this agreement?');
    $('#deleteItemDetails').text('This action cannot be undone.');
    $('#confirmButtonText').text('Delete');

    // Reset icon to delete state
    $('#modalActionIcon i').removeClass('fa-trash-restore text-success').addClass('fa-trash-alt text-danger');
    $('#modalActionIcon').removeClass('restore-action-icon').addClass('delete-action-icon');

    // Reset text classes
    $('#modalActionText').removeClass('restore-action-text').addClass('delete-action-text');
    $('#modalItemDetails').removeClass('restore-item-details').addClass('delete-item-details');

    // Reset button
    $('#confirmDeleteBtn').removeClass('btn-success').addClass('btn-danger');
    $('#confirmDeleteBtn i').removeClass('fa-trash-restore').addClass('fa-trash');
  }

  // ============================================
  // PAGINATION FUNCTIONALITY
  // ============================================

  // Function to load a specific page via AJAX
  function loadPage(page, search = '', showDeleted = false) {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    if (search) {
      url.searchParams.set('search', search);
    } else {
      url.searchParams.delete('search');
    }
    if (showDeleted) {
      url.searchParams.set('show_deleted', '1');
    } else {
      url.searchParams.delete('show_deleted');
    }

    // Show loading overlay
    showTableLoading();

    // Fetch the page
    $.ajax({
      url: url.toString(),
      type: 'GET',
      dataType: 'html',
      // Send AJAX header so server knows to apply search
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      },
      success: function(response) {
        // Parse the response
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');

        // Extract the table body
        const newTableBody = doc.querySelector('#agreementsTableBody');
        if (newTableBody) {
          $('#agreementsTableBody').html(newTableBody.innerHTML);
        }

        // Update pagination info
        const newPaginationInfo = doc.querySelector('.pagination-info');
        if (newPaginationInfo) {
          $('.pagination-info').html(newPaginationInfo.innerHTML);
        }

        // Update pagination list
        const newPaginationList = doc.querySelector('#paginationList');
        if (newPaginationList) {
          $('#paginationList').html(newPaginationList.innerHTML);
        }

        // Update toggle state
        const newToggle = doc.querySelector('#showDeletedToggle');
        if (newToggle) {
          $('#showDeletedToggle').prop('checked', newToggle.checked);
        }

        // Only update search input value if user is NOT currently typing in it
        const searchInput = document.getElementById('globalSearchInput');
        const isSearchInputFocused = document.activeElement === searchInput;

        if (!isSearchInputFocused) {
          const newSearchInput = doc.querySelector('#globalSearchInput');
          if (newSearchInput) {
            $('#globalSearchInput').val(newSearchInput.value);
          }
        }

        // Update URL without reloading
        window.history.pushState({}, '', url.toString());

        // Hide loading overlay
        hideTableLoading();

        // Re-attach event handlers and add animations
        attachRowEventHandlers();
        animateTableRows();

        // Update global pagination data
        const newPaginationScript = doc.querySelector('script:last-of-type');
        if (newPaginationScript) {
          const paginationMatch = newPaginationScript.textContent.match(/const paginationData = (.+?);/);
          if (paginationMatch) {
            try {
              window.paginationData = JSON.parse(paginationMatch[1]);
            } catch (e) {
              console.error('Error parsing pagination data:', e);
            }
          }
        }

        // Re-apply year filter if set
        const year = $('#yearFilter').val();
        if (year) {
          applyYearFilter(year);
        }

        // Re-apply category filter if set
        const category = $('#categoryFilter').val();
        if (category) {
          applyCategoryFilter(category);
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading page:', error);
        hideTableLoading();
        showToast('error', 'Failed to load page. Please try again.');
      }
    });
  }

  // Handle pagination link clicks
  $(document).on('click', '#paginationList .page-link', function(e) {
    e.preventDefault();

    const pageItem = $(this).closest('.page-item');
    if (pageItem.hasClass('disabled') || pageItem.hasClass('active')) {
      return;
    }

    const page = $(this).data('page');
    if (page) {
      const search = $('#globalSearchInput').val().trim();
      const showDeleted = $('#showDeletedToggle').is(':checked');
      loadPage(page, search, showDeleted);
    }
  });

  // Handle search input
  let searchTimeout;
  $('#globalSearchInput').on('input', function() {
    clearTimeout(searchTimeout);
    const searchValue = $(this).val().trim();

    searchTimeout = setTimeout(() => {
      const showDeleted = $('#showDeletedToggle').is(':checked');
      // Reset to page 1 when searching
      loadPage(1, searchValue, showDeleted);
    }, 500); // Debounce 500ms
  });

  // Handle search on Enter key
  $('#globalSearchInput').on('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      clearTimeout(searchTimeout);
      const searchValue = $(this).val().trim();
      const showDeleted = $('#showDeletedToggle').is(':checked');
      loadPage(1, searchValue, showDeleted);
    }
  });

  // ============================================
  // YEAR FILTER - Applied client-side on current page
  // ============================================
  function applyYearFilter(year) {
    $('#agreementsTableBody tr').each(function() {
      if (!year) {
        $(this).show();
        return;
      }
      const dateStr = $(this).data('date-signed') || '';
      if (dateStr && String(dateStr).substring(0, 4) === year) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  }

  $(document).on('change', '#yearFilter', function() {
    applyYearFilter($(this).val());
  });

  // ============================================
  // CATEGORY FILTER - Applied client-side on current page
  // ============================================
  function applyCategoryFilter(category) {
    $('#agreementsTableBody tr').each(function() {
      if (!category) {
        $(this).show();
        return;
      }
      const rowCategory = $(this).data('category') || '';
      if (rowCategory && String(rowCategory) === category) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  }

  $(document).on('change', '#categoryFilter', function() {
    applyCategoryFilter($(this).val());
  });

  // ============================================
  // TOGGLE SWITCH
  // ============================================
  function initializeToggle() {
    const toggleSwitch = $("#showDeletedToggle");
    const toggleContainer = $(".deleted-toggle-container");
    const toggleLabel = $(".toggle-label");

    if (toggleSwitch.length === 0) return;

    toggleSwitch.off("change").on("change", function() {
      const showDeleted = $(this).is(':checked');
      const isAdmin = <?php echo json_encode($isAdmin); ?>;

      if (!isAdmin) return;

      // Disable toggle during loading
      toggleSwitch.prop('disabled', true);
      toggleContainer.addClass('loading');

      // Update label text
      toggleLabel.text(showDeleted ? "Loading deleted..." : "Loading active...");

      const search = $('#globalSearchInput').val().trim();

      // Load page 1 with new toggle state
      loadPage(1, search, showDeleted);

      // Re-enable toggle after loading
      setTimeout(() => {
        toggleSwitch.prop('disabled', false);
        toggleContainer.removeClass('loading');
        toggleLabel.text(showDeleted ? "Hide Deleted" : "Show Deleted");
      }, 1000);
    });

    // Add click effect to toggle container
    toggleContainer.off('click').on('click', function(e) {
      if (!$(e.target).is('input') && !toggleSwitch.is(':disabled')) {
        toggleSwitch.trigger('click');
      }
    });
  }

  // ============================================
  // DATE PICKERS
  // ============================================
  function initializeEditDatepicker() {
    $('#editDateSigned').datepicker({
      dateFormat: 'mm/dd/yy',
      changeMonth: true,
      changeYear: true,
      yearRange: '2020:2030',
      beforeShow: function(input, inst) {
        setTimeout(function() {
          inst.dpDiv.css({
            'z-index': '1060'
          });
        }, 0);
      }
    });
  }

  function initializeCreateDatepicker() {
    $('#dateSigned').datepicker({
      dateFormat: 'mm/dd/yy',
      changeMonth: true,
      changeYear: true,
      yearRange: '2020:2030',
      beforeShow: function(input, inst) {
        setTimeout(function() {
          inst.dpDiv.css({
            'z-index': '1060'
          });
        }, 0);
      }
    }).datepicker('setDate', new Date());
  }

  // ============================================
  // ROW EVENT HANDLERS
  // ============================================
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#agreementsTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
      // Check if click was on action buttons or comments cell
      if ($(e.target).closest('.action-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0 ||
        $(e.target).closest('td:nth-child(4)').length > 0) {
        return; // Don't open file if clicking on action buttons or comments
      }

      const fileUrl = $(this).attr('data-file');
      if (fileUrl && fileUrl.trim() !== '') {
        window.open(fileUrl, '_blank');
      }
    });

    // Handle edit button click
    $('#agreementsTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const agreementId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get data from row data attributes
      const agreements = row.attr('data-agreement') || '';
      const category = row.attr('data-category') || '';
      const dateSigned = row.attr('data-date-signed') || '';
      const comments = row.attr('data-comments') || '';
      const fileUrl = row.attr('data-file');
      const fileName = $(row).attr('data-filename') || 'View file';

      // Populate edit form
      $('#editAgreementId').val(agreementId);
      $('#editAgreements').val(agreements);
      $('#editCategory').val(category);
      $('#editComments').val(comments);

      // Initialize datepicker and set date (convert to MM/DD/YYYY for display)
      initializeEditDatepicker();
      if (dateSigned) {
        const displayDate = formatDateForDisplay(dateSigned);
        $('#editDateSigned').datepicker('setDate', displayDate);
      }

      // Show current file if exists
      const currentFileContainer = $('#currentFileContainer');
      currentFileContainer.empty();
      if (fileUrl && fileUrl.trim() !== '') {
        const fileName = fileUrl.split('/').pop();
        currentFileContainer.html(`
            <div class="alert alert-info py-2" style="font-size: 0.9rem;">
              <i class="fas fa-paperclip mr-1"></i>
              Current file: 
              <a href="${fileUrl}" target="_blank" class="ml-1">${fileName}</a>
              <br>
              <small class="text-muted">Click to view current file</small>
            </div>
          `);
      } else {
        currentFileContainer.html(`
            <div class="alert alert-warning py-2" style="font-size: 0.9rem;">
              <i class="fas fa-exclamation-triangle mr-1"></i>
              No file attached to this agreement.
            </div>
          `);
      }

      $('#editFileLabel').text('Choose file (leave empty to keep current)');
      $('#editAgreementModal').modal('show');
    });

    // Handle delete/restore button click
    $('#agreementsTable').off('click', '.btn-delete').on('click', '.btn-delete', function(e) {
      e.stopPropagation();
      const agreementId = $(this).data('id');
      const row = $(this).closest('tr');
      const isRestoreAction = $(this).data('deleted') == 1;

      // Get data from row data attributes
      const agreements = row.attr('data-agreement') || '';
      const comments = row.attr('data-comments') || '';

      window.itemToDelete = {
        id: agreementId,
        agreements: agreements,
        comments: comments,
        isDeleted: isRestoreAction,
        rowElement: row
      };

      // Set the text in the modal (will be truncated by CSS)
      $('#deleteAgreement').text(agreements || '-');
      $('#deleteItemComments').text(comments || '-');

      // Update modal based on action type
      if (isRestoreAction) {
        // Restore action
        $('#modalActionTitle').text('Confirm Restore');
        $('#modalActionText').text('Are you sure you want to restore this agreement?');
        $('#deleteItemDetails').text('This will make the item visible to all users.');
        $('#confirmButtonText').text('Restore');

        // Update icon and styles
        $('#modalActionIcon').removeClass('delete-action-icon').addClass('restore-action-icon');
        $('#modalActionIcon').find('i')
          .removeClass('fa-trash-alt text-danger')
          .addClass('fa-trash-restore text-success');

        $('#modalActionText').removeClass('delete-action-text').addClass('restore-action-text');
        $('#modalItemDetails').removeClass('delete-item-details').addClass('restore-item-details');
        $('#confirmDeleteBtn').removeClass('btn-danger').addClass('btn-success');
        $('#confirmDeleteBtn').find('i')
          .removeClass('fa-trash')
          .addClass('fa-trash-restore');
      } else {
        // Delete action
        resetDeleteModalState();
      }

      $('#deleteConfirmModal').modal('show');
    });
  }

  // ============================================
  // AUTO-UPPERCASE INPUTS
  // ============================================
  function setupAutoUppercase() {
    $('.content-area input[type="text"], .content-area textarea, .modal-body input[type="text"], .modal-body textarea').off('input').on('input', function() {
      const start = this.selectionStart;
      const end = this.selectionEnd;
      $(this).val($(this).val().toUpperCase());
      this.setSelectionRange(start, end);
    });

    // Don't uppercase comments field
    $('#comments, #editComments').off('input keyup').on('input keyup', function() {
      // Keep comments as-is (no auto-uppercase)
    });
  }

  // ============================================
  // MAIN INITIALIZATION
  // ============================================
  function initializeAgreementsPage() {
    // Setup auto-uppercase
    setupAutoUppercase();

    // Animate initial rows
    setTimeout(() => {
      animateTableRows();
    }, 100);

    // Initialize toggle
    initializeToggle();

    // File input label update
    $('#fileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#fileLabel').text(fileName || 'Choose file');
    });

    $('#editFileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#editFileLabel').text(fileName || 'Choose file (leave empty to keep current)');
    });

    // Initialize datepicker when create modal is shown
    $('#createAgreementModal').on('show.bs.modal', function() {
      $('#createAgreementForm')[0].reset();
      $('#fileLabel').text('Choose file');
      $('#category').val('');
      initializeCreateDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editAgreementModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createAgreementForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      // Validate form (no required fields currently)
      let isValid = true;
      const requiredFields = [];

      requiredFields.forEach(fieldId => {
        const field = $(fieldId);
        if (!field.val() || field.val().trim() === '') {
          field.addClass('is-invalid');
          isValid = false;
        } else {
          field.removeClass('is-invalid');
        }
      });

      if (!isValid) return;

      const btn = $('#submitAgreementBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      // Convert date from MM/DD/YYYY to YYYY-MM-DD before sending
      const formData = new FormData(this);
      const dateValue = $('#dateSigned').val();
      if (dateValue) {
        formData.set('date_signed', formatDateForServer(dateValue));
      }

      $.ajax({
        url: '/agreement/create',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          let responseData;
          try {
            responseData = typeof response === 'string' ? JSON.parse(response) : response;
          } catch (e) {
            console.error('Error parsing response:', e);
            responseData = {
              success: false,
              message: 'Invalid response from server.'
            };
          }

          if (responseData.success) {
            showToast('success', responseData.message || 'Agreement created successfully!');
            closeModalWithAnimation('#createAgreementModal');

            // Refresh the table data - go to page 1 to show newest items
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            loadPage(1, search, showDeleted);

            // Reset form
            $('#createAgreementForm')[0].reset();
            $('#fileLabel').text('Choose file');
            $('#category').val('');
          } else {
            showToast('error', responseData.message || 'Error creating agreement.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
          console.error('Create error:', error);
          let errorMsg = 'Error creating agreement. Please try again.';

          try {
            const response = JSON.parse(xhr.responseText);
            if (response.message) errorMsg = response.message;
          } catch (e) {
            if (xhr.responseText.includes('error')) {
              errorMsg = xhr.responseText;
            }
          }

          showToast('error', errorMsg);
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        }
      });
    });

    // Handle edit form submission
    $('#editAgreementForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      // Validate form (no required fields currently)
      let isValid = true;
      const requiredFields = [];

      requiredFields.forEach(fieldId => {
        const field = $(fieldId);
        if (!field.val() || field.val().trim() === '') {
          field.addClass('is-invalid');
          isValid = false;
        } else {
          field.removeClass('is-invalid');
        }
      });

      if (!isValid) return;

      const btn = $('#updateAgreementBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      // Convert date from MM/DD/YYYY to YYYY-MM-DD before sending
      const formData = new FormData(this);
      const dateValue = $('#editDateSigned').val();
      if (dateValue) {
        formData.set('date_signed', formatDateForServer(dateValue));
      }

      $.ajax({
        url: '/agreement/edit',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          let responseData;
          try {
            responseData = typeof response === 'string' ? JSON.parse(response) : response;
          } catch (e) {
            console.error('Error parsing response:', e);
            responseData = {
              success: false,
              message: 'Invalid response from server.'
            };
          }

          if (responseData.success) {
            showToast('success', responseData.message || 'Agreement updated successfully!');
            closeModalWithAnimation('#editAgreementModal');

            // Refresh the current page data
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            // Reset the form
            $('#editFileUpload').val('');
            $('#editFileLabel').text('Choose file (leave empty to keep current)');
          } else {
            showToast('error', responseData.message || 'Error updating agreement.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error updating agreement. Please try again.';
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.message) errorMsg = response.message;
          } catch (e) {
            if (xhr.responseText) {
              errorMsg = xhr.responseText.substring(0, 100);
            }
          }

          showToast('error', errorMsg);
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        }
      });
    });

    // Handle delete/restore confirmation
    $('#confirmDeleteBtn').off('click').on('click', function() {
      if (!window.itemToDelete) return;

      const btn = $(this);
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const endpoint = window.itemToDelete.isDeleted ? '/agreement/restore' : '/agreement/delete';
      const data = window.itemToDelete.isDeleted ? {
        item_id: window.itemToDelete.id
      } : {
        id: window.itemToDelete.id
      };

      $.ajax({
        url: endpoint,
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            const action = window.itemToDelete.isDeleted ? 'restored' : 'deleted';
            showToast('success', response.message || `Agreement ${action} successfully!`);
            closeModalWithAnimation('#deleteConfirmModal');

            // Reset modal state
            setTimeout(() => {
              resetDeleteModalState();
            }, 300);

            // Refresh the current page data
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            window.itemToDelete = null;
          } else {
            showToast('error', response.message || `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} agreement.`);
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} agreement. Please try again.`;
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
    $('#createModalCloseBtn, #createModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#createAgreementModal');
    });

    $('#editModalCloseBtn, #editModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#editAgreementModal');
    });

    $('#deleteModalCloseBtn, #deleteModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#deleteConfirmModal');
      setTimeout(() => {
        resetDeleteModalState();
      }, 300);
    });

    // Real-time validation
    $('input, textarea').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Real-time validation for select
    $('select').on('change', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Attach initial event handlers
    attachRowEventHandlers();

    // Handle browser back/forward for pagination
    window.addEventListener('popstate', function() {
      const url = new URL(window.location.href);
      const page = url.searchParams.get('page') || 1;
      const search = url.searchParams.get('search') || '';
      const showDeleted = url.searchParams.get('show_deleted') === '1';
      loadPage(page, search, showDeleted);
    });
  }

  // Initialize page when document is ready
  $(document).ready(function() {
    // Clean up URL params on fresh load (same as Communication page)
    const url = new URL(window.location.href);
    const hasSearchParam = url.searchParams.has('search');
    const hasPageParam = url.searchParams.has('page');

    if (hasSearchParam || hasPageParam) {
      // Build a clean URL keeping only show_deleted (if present and admin)
      const cleanUrl = new URL(window.location.href);
      cleanUrl.searchParams.delete('search');
      cleanUrl.searchParams.delete('page');

      // Replace current URL without adding to history
      window.history.replaceState({}, '', cleanUrl.toString());

      // Also clear the search input visually
      $('#globalSearchInput').val('');
    }

    initializeAgreementsPage();
  });
</script>

</html>