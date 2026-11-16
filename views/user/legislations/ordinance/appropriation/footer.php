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
    $('#ordinanceTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // DATE FORMAT HELPERS
  // ============================================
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

  // ============================================
  // PAGINATION FUNCTIONALITY
  // ============================================

  // Function to load a specific page via AJAX
  function loadPage(page, search = '') {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    if (search) {
      url.searchParams.set('search', search);
    } else {
      url.searchParams.delete('search');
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
        const newTableBody = doc.querySelector('#ordinanceTableBody');
        if (newTableBody) {
          // Update table body
          $('#ordinanceTableBody').html(newTableBody.innerHTML);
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
      loadPage(page, search);
    }
  });

  // Handle search input
  let searchTimeout;
  $('#globalSearchInput').on('input', function() {
    clearTimeout(searchTimeout);
    const searchValue = $(this).val().trim();

    searchTimeout = setTimeout(() => {
      // Reset to page 1 when searching
      loadPage(1, searchValue);
    }, 500); // Debounce 500ms
  });

  // Handle search on Enter key
  $('#globalSearchInput').on('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      clearTimeout(searchTimeout);
      const searchValue = $(this).val().trim();
      loadPage(1, searchValue);
    }
  });

  // ============================================
  // YEAR FILTER - Applied client-side on current page
  // ============================================
  function applyYearFilter(year) {
    $('#ordinanceTableBody tr').each(function() {
      if (!year) {
        $(this).show();
        return;
      }
      const dateStr = $(this).data('date-received') || '';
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
  // ROW EVENT HANDLERS
  // ============================================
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

      // Get data from row data attributes (more reliable than parsing cells)
      const ordinanceNo = row.attr('data-order-number') || '';
      const particular = row.attr('data-particular') || '';
      const dateReceived = row.attr('data-date-received') || '';
      const comments = row.attr('data-comments') || '';
      const fileUrl = row.attr('data-file');
      const fileName = $(row).attr('data-filename') || 'View file';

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
            <a href="${fileUrl}" target="_blank" class="ml-1">${fileName}</a>
          </div>
        `);
      }

      $('#editFileLabel').text('Choose file (leave empty to keep current)');
      $('#editOrdinanceModal').modal('show');
    });
  }

  // ============================================
  // DATE PICKERS
  // ============================================
  function initializeEditDatepicker() {
    $('#editDateReceived').datepicker({
      dateFormat: 'mm/dd/yy', // MM/DD/YYYY format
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
    $('#dateReceived').datepicker({
      dateFormat: 'mm/dd/yy', // MM/DD/YYYY format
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
  function initializeAppropriationPage() {
    // Setup auto-uppercase
    setupAutoUppercase();

    // Animate initial rows
    setTimeout(() => {
      animateTableRows();
    }, 100);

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
    $('#createOrdinanceModal').on('show.bs.modal', function() {
      $('#createOrdinanceForm')[0].reset();
      $('#fileLabel').text('Choose file');
      initializeCreateDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editOrdinanceModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createOrdinanceForm').off('submit').on('submit', function(e) {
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

      // Validate file is selected - disabled for now
      // const fileInput = $('#fileUpload')[0];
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
            const search = $('#globalSearchInput').val().trim();
            loadPage(1, search); // Go to page 1 to show newest items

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
    $('#editOrdinanceForm').off('submit').on('submit', function(e) {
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

            // Refresh the current page data
            const search = $('#globalSearchInput').val().trim();
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search);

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

    // Attach initial event handlers
    attachRowEventHandlers();

    // Handle browser back/forward for pagination
    window.addEventListener('popstate', function() {
      const url = new URL(window.location.href);
      const page = url.searchParams.get('page') || 1;
      const search = url.searchParams.get('search') || '';
      loadPage(page, search);
    });
  }

  // Initialize page when document is ready
  $(document).ready(function() {
    // Clean up URL params on fresh load (same as Communication page)
    const url = new URL(window.location.href);
    const hasSearchParam = url.searchParams.has('search');
    const hasPageParam = url.searchParams.has('page');

    if (hasSearchParam || hasPageParam) {
      // Build a clean URL
      const cleanUrl = new URL(window.location.href);
      cleanUrl.searchParams.delete('search');
      cleanUrl.searchParams.delete('page');

      // Replace current URL without adding to history
      window.history.replaceState({}, '', cleanUrl.toString());

      // Also clear the search input visually
      $('#globalSearchInput').val('');
    }

    initializeAppropriationPage();
  });
</script>

</html>