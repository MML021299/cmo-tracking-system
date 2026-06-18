<script>
  // Toast notification function
  function showToast(type, message) {
    const toastClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

    const toast = $(`
                <div class="alert ${toastClass}" style="position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 350px; padding: 12px 16px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); animation: fadeInRight 0.3s ease; border-left: ${type === 'success' ? '4px solid #28a745' : '4px solid #dc3545'};">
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

  // Function to show/hide table loading overlay with animation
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

  // Function to reset delete modal state to default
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

  // Function to update table with animation (Communication-style)
  function updateTableWithAnimation(newData, showDeleted) {
    const table = $('#agreementsTable').DataTable();
    const tbody = $('#agreementsTable tbody');
    const tableContainer = $('.table-responsive');

    // Show loading overlay with animation
    showTableLoading();

    // Clear existing rows with fade-out animation
    table.rows().every(function(rowIdx, tableLoop, rowLoop) {
      const node = this.node();
      $(node).addClass('table-fade-out');
    });

    // Wait for fade-out animation to complete
    setTimeout(() => {
      // Clear the table
      table.clear();

      // Add new rows with fade-in animation
      newData.forEach((item, index) => {
        const isDeleted = item.is_deleted == '1';
        const rowClass = isDeleted ? 'deleted-row' : '';
        const fileUrl = item.document_file ? '/uploads/legislations/agreements/' + item.document_file : '';

        // Format comments with preview
        const commentsDisplay = item.comments ?
          `<span class="comments-preview" title="${item.comments}">` +
          item.comments.substring(0, 50) +
          (item.comments.length > 50 ? '...' : '') +
          '</span>' :
          '<span class="text-muted"></span>';

        // Format date for display (MM/DD/YYYY)
        const displayDate = formatDateForDisplay(item.date_signed || '');

        // Skip deleted items if not showing deleted
        if (!showDeleted && isDeleted) {
          return;
        }

        // Create row HTML
        const rowHtml = `
          <tr class="${rowClass} table-fade-in"
              data-id="${item.id}"
              data-file="${fileUrl}"
              data-deleted="${isDeleted ? '1' : '0'}"
              data-date-signed="${item.date_signed || ''}"
              data-agreement="${(item.agreements || '').replace(/"/g, '&quot;')}"
              data-comments="${(item.comments || '').replace(/"/g, '&quot;')}"
              style="animation-delay: ${index * 0.05}s">
            <td>${item.agreements || ''}</td>
            <td>${item.category || ''}</td>
            <td data-order="${item.date_signed || ''}">${displayDate}</td>
            <td>${commentsDisplay}</td>
            <td>
              <div class="action-buttons">
                ${!isDeleted ? `<button class="btn btn-edit btn-sm btn-transition" data-id="${item.id}">
                  <i class="fas fa-edit"></i> Edit
                </button>` : ''}
                <button class="btn btn-delete btn-sm btn-transition" 
                        data-id="${item.id}"
                        data-deleted="${isDeleted ? '1' : '0'}">
                  <i class="fas ${isDeleted ? 'fa-trash-restore' : 'fa-trash'}"></i>
                  ${isDeleted ? ' Restore' : ' Delete'}
                </button>
              </div>
            </td>
          </tr>
        `;

        // Add row to DataTable
        table.row.add($(rowHtml));
      });

      // Draw the table
      table.draw();

      // Force column adjustment after draw with a slight delay to ensure DOM is updated
      setTimeout(() => {
        table.columns.adjust().draw();

        // Remove loading overlay with animation
        hideTableLoading();

        // Re-attach event handlers
        attachRowEventHandlers();

        // Add hover effects to buttons
        $('.btn-transition').hover(
          function() {
            $(this).addClass('hover');
          },
          function() {
            $(this).removeClass('hover');
          }
        );
      }, 100);
    }, 400);
  }

  // Function to fetch data via AJAX with loading animation
  function fetchAgreementsData(showDeleted) {
    return new Promise((resolve, reject) => {
      // Add shimmer effect to table
      $('#agreementsTable').addClass('table-refreshing');

      $.ajax({
        url: window.location.pathname,
        type: 'GET',
        data: showDeleted ? {
          show_deleted: '1'
        } : {},
        dataType: 'html',
        success: function(response) {
          // Parse the response to extract table data
          const parser = new DOMParser();
          const doc = parser.parseFromString(response, 'text/html');
          const rows = doc.querySelectorAll('#agreementsTable tbody tr');

          const data = Array.from(rows).map(row => {
            const isDeleted = row.getAttribute('data-deleted') === '1';
            const dateSigned = row.getAttribute('data-date-signed') || '';

            // Get comments cell (4th column) with preview handling
            const commentsCell = row.querySelector('td:nth-child(4)');
            let comments = '';
            if (commentsCell) {
              const commentsPreview = commentsCell.querySelector('.comments-preview');
              if (commentsPreview) {
                comments = commentsPreview.getAttribute('title') || commentsPreview.textContent;
              } else {
                comments = commentsCell.textContent.trim();
              }
            }

            return {
              id: row.querySelector('.btn-delete')?.getAttribute('data-id') || '',
              agreements: row.querySelector('td:nth-child(1)')?.textContent || '',
              category: row.querySelector('td:nth-child(2)')?.textContent || '',
              date_signed: dateSigned,
              comments: comments === 'No comments' ? '' : comments,
              document_file: row.getAttribute('data-file')?.split('/').pop() || '',
              is_deleted: isDeleted ? '1' : '0'
            };
          });

          // Remove shimmer effect
          setTimeout(() => {
            $('#agreementsTable').removeClass('table-refreshing');
          }, 500);

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#agreementsTable').removeClass('table-refreshing');
          reject(error);
        }
      });
    });
  }

  // Enhanced toggle functionality with proper animations
  function initializeToggle() {
    const toggleSwitch = $("#showDeletedToggle");
    const toggleContainer = $(".deleted-toggle-container");
    const toggleLabel = $(".toggle-label");

    if (toggleSwitch.length === 0) return;

    toggleSwitch.on("change", function() {
      const showDeleted = $(this).is(':checked');

      // Disable toggle during loading
      toggleSwitch.prop('disabled', true);
      toggleContainer.addClass('loading');
      toggleSwitch.parent().addClass('loading');

      // Update label text with loading state
      const originalText = toggleLabel.text();
      toggleLabel.text(showDeleted ? "Loading deleted items..." : "Loading active items...");

      // Store current state for potential rollback
      const previousState = !showDeleted;

      // Show table loading overlay
      showTableLoading();

      // Fetch new data
      fetchAgreementsData(showDeleted)
        .then(data => {
          // Update table with animation
          updateTableWithAnimation(data, showDeleted);

          // Update URL without reloading page
          const url = new URL(window.location);
          if (showDeleted) {
            url.searchParams.set('show_deleted', '1');
          } else {
            url.searchParams.delete('show_deleted');
          }
          window.history.pushState({}, '', url);

          // Update toggle label after successful load
          setTimeout(() => {
            toggleLabel.text(showDeleted ? "Hide Deleted" : "Show Deleted");

            // Re-enable toggle with animation
            toggleSwitch.prop('disabled', false);
            toggleContainer.removeClass('loading');
            toggleSwitch.parent().removeClass('loading');
          }, 600);
        })
        .catch(error => {
          console.error('Error fetching data:', error);

          // Revert toggle state with animation
          toggleSwitch.prop('checked', previousState);
          toggleContainer.addClass('error');

          // Show error message
          showToast('error', 'Failed to load data. Please try again.');

          // Hide loading overlay
          hideTableLoading();

          // Re-enable toggle
          setTimeout(() => {
            toggleSwitch.prop('disabled', false);
            toggleContainer.removeClass('loading');
            toggleContainer.removeClass('error');
            toggleSwitch.parent().removeClass('loading');
            toggleLabel.text(previousState ? "Hide Deleted" : "Show Deleted");
          }, 1000);
        });
    });

    // Add click effect to toggle container
    toggleContainer.on('click', function(e) {
      if (!$(e.target).is('input') && !toggleSwitch.is(':disabled')) {
        toggleSwitch.trigger('click');
      }
    });

    // Add hover effect to toggle
    toggleContainer.hover(
      function() {
        if (!toggleSwitch.is(':disabled')) {
          $(this).css('transform', 'translateY(-1px)');
        }
      },
      function() {
        if (!toggleSwitch.is(':disabled')) {
          $(this).css('transform', 'translateY(0)');
        }
      }
    );
  }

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

  // Function to attach event handlers to table rows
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

      // Get data from table
      const agreements = row.find('td:eq(0)').text().trim();
      const category = row.find('td:eq(1)').text().trim();

      // Get date from data attribute (YYYY-MM-DD format)
      const dateSigned = row.attr('data-date-signed') || '';

      // Get comments (handle both full text and preview)
      const commentsCell = row.find('td:eq(3)');
      let comments = '';
      const commentsPreview = commentsCell.find('.comments-preview');
      if (commentsPreview.length > 0) {
        comments = commentsPreview.attr('title') || commentsPreview.text();
      } else {
        comments = commentsCell.text().trim();
        if (comments === 'No comments') {
          comments = '';
        }
      }

      const fileUrl = row.attr('data-file');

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
              <a href="${fileUrl}" target="_blank" class="ml-1" id="currentFileLink">
                ${fileName}
              </a>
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

      // Get data from data attributes (stored in TR)
      const agreements = row.data('agreement') || row.find('td:eq(0)').text().trim();
      const comments = row.data('comments') || row.find('td:eq(3)').text().trim();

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
      const modalIcon = $('#modalActionIcon');
      const modalTitle = $('#modalActionTitle');
      const modalText = $('#modalActionText');
      const itemDetails = $('#modalItemDetails');
      const confirmBtn = $('#confirmDeleteBtn');
      const confirmBtnText = $('#confirmButtonText');
      const deleteDetails = $('#deleteItemDetails');

      if (isRestoreAction) {
        // Restore action
        modalTitle.text('Confirm Restore');
        modalText.text('Are you sure you want to restore this agreement?');
        deleteDetails.text('This will make the item visible to all users.');
        confirmBtnText.text('Restore');

        // Update icon and styles
        modalIcon.removeClass('delete-action-icon').addClass('restore-action-icon');
        modalIcon.find('i')
          .removeClass('fa-trash-alt text-danger')
          .addClass('fa-trash-restore text-success');

        modalText.removeClass('delete-action-text').addClass('restore-action-text');
        itemDetails.removeClass('delete-item-details').addClass('restore-item-details');
        confirmBtn.removeClass('btn-danger').addClass('btn-success');
        confirmBtn.find('i')
          .removeClass('fa-trash')
          .addClass('fa-trash-restore');
      } else {
        // Delete action
        modalTitle.text('Confirm Delete');
        modalText.text('Are you sure you want to delete this agreement?');
        deleteDetails.text('This action cannot be undone.');
        confirmBtnText.text('Delete');

        // Update icon and styles
        modalIcon.removeClass('restore-action-icon').addClass('delete-action-icon');
        modalIcon.find('i')
          .removeClass('fa-trash-restore text-success')
          .addClass('fa-trash-alt text-danger');

        modalText.removeClass('restore-action-text').addClass('delete-action-text');
        itemDetails.removeClass('restore-item-details').addClass('delete-item-details');
        confirmBtn.removeClass('btn-success').addClass('btn-danger');
        confirmBtn.find('i')
          .removeClass('fa-trash-restore')
          .addClass('fa-trash');
      }

      $('#deleteConfirmModal').modal('show');
    });
  }

  // Auto-uppercase input fields as user types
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

    // Don't uppercase comments field
    $('#comments, #editComments').off('input keyup').on('input keyup', function() {
      // Keep comments as-is (no auto-uppercase)
    });
  }

  // Function to ensure table columns are properly aligned
  function fixTableAlignment() {
    if (window.agreementsTable) {
      // Force column adjustment with multiple attempts to ensure proper alignment
      setTimeout(() => {
        window.agreementsTable.columns.adjust().draw();
      }, 50);

      setTimeout(() => {
        window.agreementsTable.columns.adjust().draw();
      }, 150);

      setTimeout(() => {
        window.agreementsTable.columns.adjust().draw();
      }, 300);
    }
  }

  // Function to find DataTable row by agreement ID
  function findRowByAgreementId(table, agreementId) {
    let foundRow = null;
    table.rows().every(function(rowIdx, tableLoop, rowLoop) {
      const data = this.data();
      const rowNode = this.node();
      const editButton = $(rowNode).find('.btn-edit[data-id="' + agreementId + '"]');

      if (editButton.length > 0) {
        foundRow = this;
        return false; // Break the loop
      }
    });
    return foundRow;
  }

  // Function to parse MM/DD/YYYY date for sorting
  function parseDateForSorting(dateStr) {
    if (!dateStr) return null;

    try {
      // Parse MM/DD/YYYY format
      const parts = dateStr.split('/');
      if (parts.length === 3) {
        const month = parseInt(parts[0], 10);
        const day = parseInt(parts[1], 10);
        const year = parseInt(parts[2], 10);

        // Create date in YYYYMMDD format for sorting
        return new Date(year, month - 1, day).getTime();
      }
    } catch (e) {
      console.error('Error parsing date:', e);
    }

    return null;
  }

  // Initialize DataTable with Communication-style animations
  $(document).ready(function() {
    // Animate initial rows
    setTimeout(() => {
      $('#agreementsTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Store DataTable instance globally for easy access
    window.agreementsTable = $('#agreementsTable').DataTable({
      destroy: true,
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
        '<"row"<"col-sm-12"tr>>' +
        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
      pageLength: -1,
      lengthMenu: [
        [-1, 10, 25, 50, 100],
        ["All", 10, 25, 50, 100]
      ],
      order: [
        [2, 'desc'] // Sort by Date Signed descending (column index 2)
      ],
      language: {
        search: "",
        searchPlaceholder: "Search records...",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        emptyTable: "No agreements found",
        paginate: {
          first: "First",
          last: "Last",
          next: "Next",
          previous: "Previous",
        },
      },
      // FIX: Define columns to ensure proper header alignment
      columns: [{
          title: "AGREEMENTS",
          width: "250px"
        },
        {
          title: "CATEGORY",
          width: "200px"
        },
        {
          title: "DATE SIGNED",
          width: "120px"
        },
        {
          title: "COMMENTS",
          width: "200px"
        },
        {
          title: "ACTIONS",
          width: "140px"
        }
      ],
      columnDefs: [{
        targets: '_all',
        orderable: false,
        searchable: true,
        className: 'text-center',
      }, {
        targets: [2], // Date Signed column
        orderable: true,
        type: 'date', // Specify date type for proper sorting
        render: function(data, type, row, meta) {
          if (type === 'sort' || type === 'type') {
            // Get the original date from data attribute for proper sorting
            const tr = $(meta.row).closest('tr');
            const originalDate = tr.attr('data-date-signed');
            return originalDate || data;
          }
          if (type === 'display') {
            // Format date for display if needed
            return data;
          }
          return data;
        }
      }, {
        targets: [4], // Actions column (now index 4)
        searchable: false,
        orderable: false,
        className: 'text-center',
      }],
      scrollX: false, // DISABLED to prevent misalignment
      autoWidth: true, // Let table adjust width automatically
      fixedHeader: true,
      responsive: true,
      initComplete: function() {
        // Apply center alignment to all headers after initialization
        $('#agreementsTable thead th').css({
          'text-align': 'center',
          'vertical-align': 'middle'
        });

        // Remove sorting classes from headers
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#agreementsTable thead th').css('cursor', 'default');

        // Force column width recalculation after initialization
        setTimeout(() => {
          this.api().columns.adjust().draw();
        }, 100);

        setTimeout(() => {
          this.api().columns.adjust().draw();
        }, 300);

        // Initialize toggle after table is ready
        setTimeout(() => {
          initializeToggle();
        }, 300);
      },
      drawCallback: function(settings) {
        // Add animation to new rows after search/sort/pagination
        setTimeout(() => {
          $('#agreementsTable tbody tr').each(function(index) {
            if (!$(this).hasClass('table-fade-in')) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.03}s`);
            }
          });
        }, 50);

        // Ensure all headers are centered after each draw
        $('#agreementsTable thead th').css({
          'text-align': 'center',
          'vertical-align': 'middle'
        });

        // Re-attach event handlers after each draw
        attachRowEventHandlers();

        // Ensure proper column alignment
        setTimeout(() => {
          this.api().columns.adjust();
        }, 50);
      }
    });

    // Fix table alignment after everything is loaded
    setTimeout(fixTableAlignment, 500);

    // Also fix on window load (after all images/fonts are loaded)
    $(window).on('load', function() {
      fixTableAlignment();
    });

    // Setup auto-uppercase
    setupAutoUppercase();

    // Custom search functionality with animation
    $('.dataTables_filter input').on('keyup', function() {
      const searchValue = this.value;

      // Add searching animation
      if (searchValue.length > 0) {
        $('#agreementsTable').addClass('table-refreshing');
      }

      // Debounce the search
      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        agreementsTable.search(searchValue).draw();

        // Remove searching animation after delay
        setTimeout(() => {
          $('#agreementsTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Year filter functionality - UPDATED for MM/DD/YYYY format
    let yearFilterApplied = false;
    $('#yearFilter').on('change', function() {
      const year = $(this).val();

      // Clear any existing year filter
      if (yearFilterApplied) {
        $.fn.dataTable.ext.search.pop();
        yearFilterApplied = false;
      }

      if (year) {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
          const row = agreementsTable.row(dataIndex).node();
          const dateStr = $(row).attr('data-date-signed'); // Get YYYY-MM-DD format
          if (!dateStr) return false;

          try {
            const dateYear = dateStr.substring(0, 4); // Extract year from YYYY-MM-DD
            return dateYear === year;
          } catch (e) {
            return false;
          }
        });
        yearFilterApplied = true;
      }

      agreementsTable.draw();

      // Fix alignment after filter
      setTimeout(() => {
        agreementsTable.columns.adjust();
      }, 100);
    });

    // Category filter functionality
    let categoryFilterApplied = false;
    $('#categoryFilter').on('change', function() {
      const category = $(this).val();

      // Clear any existing category filter
      if (categoryFilterApplied) {
        $.fn.dataTable.ext.search.pop();
        categoryFilterApplied = false;
      }

      if (category) {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
          const categoryValue = data[1]; // Category is in column index 1
          return categoryValue === category;
        });
        categoryFilterApplied = true;
      }

      agreementsTable.draw();

      // Fix alignment after filter
      setTimeout(() => {
        agreementsTable.columns.adjust();
      }, 100);
    });

    // File input label update
    $('#fileUpload').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#fileLabel').text(fileName || 'Choose file');
    });

    $('#editFileUpload').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#editFileLabel').text(fileName || 'Choose file (leave empty to keep current)');
    });

    // Datepicker initialization with MM/DD/YYYY format
    function initializeDatepicker() {
      $('.fc-datepicker').datepicker({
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

      // Set current date for Date Signed
      $('#dateSigned').datepicker('setDate', new Date());
    }

    // Initialize datepicker when create modal is shown
    $('#createAgreementModal').on('show.bs.modal', function() {
      $('#createAgreementForm')[0].reset();
      $('#fileLabel').text('Choose file');
      $('#category').val(''); // Reset category dropdown
      initializeDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editAgreementModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createAgreementForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      // Remove required fields for now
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

      // Validate file is selected
      const fileInput = $('#fileUpload')[0];
      // Disable for now
      // if (!fileInput.files || fileInput.files.length === 0) {
      //   $('#fileLabel').addClass('is-invalid');
      //   isValid = false;
      // } else {
      //   $('#fileLabel').removeClass('is-invalid');
      // }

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

            // Refresh the table data
            fetchAgreementsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            // Reset form
            $('#createAgreementForm')[0].reset();
            $('#fileLabel').text('Choose file');
            $('#category').val(''); // Reset category dropdown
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
    $('#editAgreementForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      // Remove required fields for now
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

            // Refresh the table data
            fetchAgreementsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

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
    $('#confirmDeleteBtn').on('click', function() {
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

            // Refresh the table data
            fetchAgreementsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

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

    // Fix for sorting classes that might still appear
    setTimeout(function() {
      $('#agreementsTable thead th').removeClass('sorting sorting_asc sorting_desc sorting_disabled');
      $('#agreementsTable thead th').css('cursor', 'default');
    }, 100);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Adjust columns on window resize
    $(window).on('resize', function() {
      if (window.agreementsTable) {
        setTimeout(function() {
          window.agreementsTable.columns.adjust();
        }, 100);
      }
    });
  });
</script>

</html>