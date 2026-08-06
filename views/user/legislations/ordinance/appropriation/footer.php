<script>
  // Helper function to parse ordinance number and get ordering value
  function getOrderingValue(ordinanceNo) {
    if (!ordinanceNo) return '0000|0000';

    // Extract series year (S. YYYY) or use '0000' if not found
    let seriesMatch = ordinanceNo.match(/S\.\s*(\d{4})/i);
    let seriesYear = seriesMatch ? seriesMatch[1] : '0000';

    // Extract ordinance number (digits after NO.)
    let numberMatch = ordinanceNo.match(/NO\.\s*(\d+)/i);
    let ordinanceNumber = numberMatch ? numberMatch[1].padStart(4, '0') : '0000';

    // Return combined string for sorting: seriesYear + ordinanceNumber
    return seriesYear + '|' + ordinanceNumber;
  }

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

  // Function to convert date format from YYYY-MM-DD to MM/DD/YYYY
  function formatDateForDisplay(dateStr) {
    if (!dateStr) return 'N/A';

    // Check if date is already in MM/DD/YYYY format
    if (dateStr.match(/^\d{2}\/\d{2}\/\d{4}$/)) {
      return dateStr;
    }

    // Try to parse YYYY-MM-DD format
    const date = new Date(dateStr);
    if (isNaN(date.getTime())) {
      return dateStr; // Return original if not a valid date
    }

    // Format to MM/DD/YYYY
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const year = date.getFullYear();

    return `${month}/${day}/${year}`;
  }

  // Function to convert date format from MM/DD/YYYY to YYYY-MM-DD for server
  function formatDateForServer(dateStr) {
    if (!dateStr) return '';

    // Check if date is already in YYYY-MM-DD format
    if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) {
      return dateStr;
    }

    // Try to parse MM/DD/YYYY format
    const parts = dateStr.split('/');
    if (parts.length === 3) {
      const [month, day, year] = parts;
      return `${year}-${month.padStart(2, '0')}-${day.padStart(2, '0')}`;
    }

    return dateStr; // Return original if format doesn't match
  }

  // Function to update table with animation (Communication-style)
  function updateTableWithAnimation(newData) {
    const table = $('#ordinanceTable').DataTable();
    const tbody = $('#ordinanceTable tbody');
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
        const fileUrl = item.document_file ? '/uploads/legislations/ordinances/appropriation/' + item.document_file : '';

        // Format comments for display
        const commentsDisplay = item.comments ?
          `<span class="comments-preview" title="${item.comments}">` +
          item.comments.substring(0, 50) +
          (item.comments.length > 50 ? '...' : '') +
          '</span>' :
          '<span class="text-muted"></span>';

        // Format date for display (MM/DD/YYYY)
        const dateDisplay = formatDateForDisplay(item.date_received);

        // Get ordering value for sorting
        const orderingValue = getOrderingValue(item.order_number);

        // Create row HTML
        const rowHtml = `
          <tr class="table-fade-in"
              data-file="${fileUrl}"
              data-date-received="${item.date_received || ''}"
              data-ordering="${orderingValue}"
              style="animation-delay: ${index * 0.05}s">
            <td>
              ${item.order_number}
            </td>
            <td>${item.particular}</td>
            <td>${dateDisplay}</td>
            <td>${commentsDisplay}</td>
            <td>
              <div class="action-buttons">
                <button class="btn btn-edit btn-sm btn-transition" data-id="${item.id}">
                  <i class="fas fa-edit"></i> Edit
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
  function fetchOrdinancesData() {
    return new Promise((resolve, reject) => {
      // Add shimmer effect to table
      $('#ordinanceTable').addClass('table-refreshing');

      $.ajax({
        url: window.location.pathname,
        type: 'GET',
        dataType: 'html',
        success: function(response) {
          // Parse the response to extract table data
          const parser = new DOMParser();
          const doc = parser.parseFromString(response, 'text/html');
          const rows = doc.querySelectorAll('#ordinanceTable tbody tr');

          const data = Array.from(rows).map(row => {
            const ordinanceNumberCell = row.querySelector('td:first-child');
            let ordinanceNumber = '';
            if (ordinanceNumberCell) {
              // Get only the text content, excluding any HTML (like badges)
              ordinanceNumber = Array.from(ordinanceNumberCell.childNodes)
                .filter(node => node.nodeType === Node.TEXT_NODE)
                .map(node => node.textContent)
                .join('')
                .trim();
            }

            // Get comments cell (4th column)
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

            // Get date from data attribute (YYYY-MM-DD format)
            const dateReceived = row.getAttribute('data-date-received') || '';

            return {
              id: row.querySelector('.btn-edit')?.getAttribute('data-id') || '',
              order_number: ordinanceNumber,
              particular: row.querySelector('td:nth-child(2)')?.textContent || '',
              date_received: dateReceived,
              comments: comments === 'No comments' ? '' : comments,
              document_file: row.getAttribute('data-file')?.split('/').pop() || ''
            };
          });

          // Remove shimmer effect
          setTimeout(() => {
            $('#ordinanceTable').removeClass('table-refreshing');
          }, 500);

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#ordinanceTable').removeClass('table-refreshing');
          reject(error);
        }
      });
    });
  }

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#ordinanceTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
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
    $('#ordinanceTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const ordinanceId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get data from table
      const ordinanceNoCell = row.find('td:eq(0)');
      const ordinanceNo = ordinanceNoCell.contents().filter(function() {
        return this.nodeType === 3; // Get text nodes only
      }).text().trim();
      const particular = row.find('td:eq(1)').text().trim();

      // Get date from data attribute (YYYY-MM-DD format)
      const dateReceived = row.attr('data-date-received') || '';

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
      $('#editOrdinanceId').val(ordinanceId);
      $('#editOrdinanceNo').val(ordinanceNo);
      $('#editParticular').val(particular);
      $('#editComments').val(comments);

      // Initialize datepicker and set date (convert to MM/DD/YYYY for display)
      initializeEditDatepicker();
      if (dateReceived) {
        const displayDate = formatDateForDisplay(dateReceived);
        $('#editDateReceived').datepicker('setDate', displayDate);
      }

      // Show current file if exists
      const currentFileContainer = $('#currentFileContainer');
      currentFileContainer.empty();
      if (fileUrl) {
        currentFileContainer.html(`
          <div class="alert alert-info py-2" style="font-size: 0.9rem;">
            <i class="fas fa-paperclip mr-1"></i>
            Current file: 
            <a href="${fileUrl}" target="_blank" class="ml-1">
              ${fileUrl.split('/').pop()}
            </a>
          </div>
        `);
      }

      $('#editFileLabel').text('Choose file (leave empty to keep current)');
      $('#editOrdinanceModal').modal('show');
    });
  }

  function initializeEditDatepicker() {
    $('#editDateReceived').datepicker({
      dateFormat: 'mm/dd/yy', // Changed to MM/DD/YYYY format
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
    if (window.ordinanceTable) {
      // Force column adjustment with multiple attempts to ensure proper alignment
      setTimeout(() => {
        window.ordinanceTable.columns.adjust().draw();
      }, 50);

      setTimeout(() => {
        window.ordinanceTable.columns.adjust().draw();
      }, 150);

      setTimeout(() => {
        window.ordinanceTable.columns.adjust().draw();
      }, 300);
    }
  }

  // Initialize DataTable with Communication-style animations
  $(document).ready(function() {
    // Animate initial rows
    setTimeout(() => {
      $('#ordinanceTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Custom sorting function for ordinance numbers
    jQuery.fn.dataTable.ext.type.order['ordinance-pre'] = function(d) {
      if (!d) return '0000|0000';

      // Extract series year (S. YYYY) or use '0000' if not found
      let seriesMatch = d.match(/S\.\s*(\d{4})/i);
      let seriesYear = seriesMatch ? seriesMatch[1] : '0000';

      // Extract ordinance number (digits after NO.)
      let numberMatch = d.match(/NO\.\s*(\d+)/i);
      let ordinanceNumber = numberMatch ? numberMatch[1].padStart(4, '0') : '0000';

      // Return combined string for sorting: seriesYear + ordinanceNumber
      return seriesYear + '|' + ordinanceNumber;
    };

    // Custom sorting function for dates in MM/DD/YYYY format
    jQuery.fn.dataTable.ext.type.order['date-us-pre'] = function(d) {
      if (!d || d === 'N/A') {
        return 0;
      }

      try {
        // Parse MM/DD/YYYY format
        const parts = d.split('/');
        if (parts.length === 3) {
          const month = parseInt(parts[0], 10);
          const day = parseInt(parts[1], 10);
          const year = parseInt(parts[2], 10);

          // Create a date object for comparison
          return new Date(year, month - 1, day).getTime();
        }
      } catch (e) {
        console.error('Error parsing date for sorting:', e);
      }

      return 0;
    };

    // Store DataTable instance globally for easy access
    window.ordinanceTable = $('#ordinanceTable').DataTable({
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
        [0, 'desc'] // Sort by ORDINANCE NO. descending using custom ordering
      ],
      language: {
        search: "",
        searchPlaceholder: "Search records...",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        emptyTable: "No appropriation ordinances found",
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
        targets: [0], // Ordinance No. column - custom sorting
        render: function(data, type, row) {
          if (type === 'sort' || type === 'type') {
            // For sorting, use the data-ordering attribute
            const tr = $(this).closest('tr');
            return tr.attr('data-ordering') || '0000|0000';
          }
          // For display, show the original ordinance number
          return data;
        },
        type: 'ordinance' // Use custom ordinance sorting
      }, {
        targets: [2], // Date Received column - custom sorting
        render: function(data, type, row) {
          if (type === 'sort' || type === 'type') {
            // For sorting, use the data-date-received attribute (YYYY-MM-DD format)
            const tr = $(this).closest('tr');
            const dateStr = tr.attr('data-date-received') || '';
            return formatDateForServer(dateStr) || '';
          }
          // For display, show MM/DD/YYYY format
          return data;
        },
        type: 'date' // Treat as date for sorting
      }, {
        targets: [4], // Actions column (5th column)
        searchable: false,
        orderable: false,
        width: '140px'
      }],
      scrollX: false, // DISABLED to prevent misalignment
      autoWidth: true, // Let table adjust width automatically
      fixedHeader: true,
      responsive: true,
      initComplete: function(settings, json) {
        // Remove sorting classes from headers
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#ordinanceTable thead th').css('cursor', 'default');

        // Force column width recalculation after initialization
        setTimeout(() => {
          this.api().columns.adjust().draw();
        }, 100);

        setTimeout(() => {
          this.api().columns.adjust().draw();
        }, 300);
      },
      drawCallback: function(settings) {
        // Add animation to new rows after search/sort/pagination
        setTimeout(() => {
          $('#ordinanceTable tbody tr').each(function(index) {
            if (!$(this).hasClass('table-fade-in')) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.03}s`);
            }
          });
        }, 50);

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
        $('#ordinanceTable').addClass('table-refreshing');
      }

      // Debounce the search
      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        ordinanceTable.search(searchValue).draw();

        // Remove searching animation after delay
        setTimeout(() => {
          $('#ordinanceTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Year filter functionality - Updated for MM/DD/YYYY format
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
          const row = ordinanceTable.row(dataIndex).node();
          const dateStr = $(row).attr('data-date-received'); // Get YYYY-MM-DD format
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

      ordinanceTable.draw();

      // Fix alignment after filter
      setTimeout(() => {
        ordinanceTable.columns.adjust();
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

    // Datepicker initialization for create modal
    function initializeDatepicker() {
      $('#dateReceived').datepicker({
        dateFormat: 'mm/dd/yy', // Changed to MM/DD/YYYY format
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

    // Initialize datepicker when create modal is shown
    $('#createOrdinanceModal').on('show.bs.modal', function() {
      $('#createOrdinanceForm')[0].reset();
      $('#fileLabel').text('Choose file');
      initializeDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editOrdinanceModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createOrdinanceForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#ordinanceNo', '#dateReceived', '#particular'];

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

      const btn = $('#submitOrdinanceBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      // Convert date from MM/DD/YYYY to YYYY-MM-DD for server
      const dateValue = $('#dateReceived').val();
      if (dateValue) {
        const serverDate = formatDateForServer(dateValue);
        // Update the form data with server-friendly date format
        formData.set('date_received', serverDate);
      }

      $.ajax({
        url: '/appropriation/create',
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
            showToast('success', responseData.message || 'Appropriation Ordinance created successfully!');
            closeModalWithAnimation('#createOrdinanceModal');

            // Refresh the table data
            fetchOrdinancesData()
              .then(data => {
                updateTableWithAnimation(data);
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            // Reset form
            $('#createOrdinanceForm')[0].reset();
            $('#fileLabel').text('Choose file');
          } else {
            showToast('error', responseData.message || 'Error creating appropriation ordinance.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
          console.error('Create error:', error);
          let errorMsg = 'Error creating appropriation ordinance. Please try again.';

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
    $('#editOrdinanceForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#editOrdinanceNo', '#editDateReceived', '#editParticular'];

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

      const btn = $('#updateOrdinanceBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      // Convert date from MM/DD/YYYY to YYYY-MM-DD for server
      const dateValue = $('#editDateReceived').val();
      if (dateValue) {
        const serverDate = formatDateForServer(dateValue);
        // Update the form data with server-friendly date format
        formData.set('date_received', serverDate);
      }

      $.ajax({
        url: '/appropriation/edit',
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
            showToast('success', responseData.message || 'Appropriation Ordinance updated successfully!');
            closeModalWithAnimation('#editOrdinanceModal');

            // Refresh the table data
            fetchOrdinancesData()
              .then(data => {
                updateTableWithAnimation(data);
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            // Reset the form
            $('#editFileUpload').val('');
            $('#editFileLabel').text('Choose file (leave empty to keep current)');
          } else {
            showToast('error', responseData.message || 'Error updating appropriation ordinance.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error updating appropriation ordinance. Please try again.';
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

    // Modal close handlers
    $('#createModalCloseBtn, #createModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#createOrdinanceModal');
    });

    $('#editModalCloseBtn, #editModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#editOrdinanceModal');
    });

    // Real-time validation
    $('input, textarea').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Fix for sorting classes that might still appear
    setTimeout(function() {
      $('#ordinanceTable thead th').removeClass('sorting sorting_asc sorting_desc sorting_disabled');
      $('#ordinanceTable thead th').css('cursor', 'default');
    }, 100);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Adjust columns on window resize
    $(window).on('resize', function() {
      if (window.ordinanceTable) {
        setTimeout(function() {
          window.ordinanceTable.columns.adjust();
        }, 100);
      }
    });
  });
</script>

</html>