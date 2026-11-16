<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>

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
    $('#executiveOrdersTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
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
        const newTableBody = doc.querySelector('#executiveOrdersTableBody');
        if (newTableBody) {
          // Update table body
          $('#executiveOrdersTableBody').html(newTableBody.innerHTML);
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
  $(document).on('change', '#yearFilter', function() {
    const year = $(this).val();
    $('#executiveOrdersTableBody tr').each(function() {
      if (!year) {
        $(this).show();
        return;
      }
      const dateSigned = $(this).data('date-signed') || '';
      if (dateSigned && String(dateSigned).substring(0, 4) === year) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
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
      const originalText = toggleLabel.text();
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
      dateFormat: 'yy-mm-dd',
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
      dateFormat: 'yy-mm-dd',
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
  // DELETE MODAL STATE RESET
  // ============================================
  function resetDeleteModalState() {
    // Reset to default delete state
    $('#modalActionTitle').text('Confirm Delete');
    $('#modalActionText').text('Are you sure you want to delete this executive order?');
    $('#deleteItemDetails').text('This action cannot be undone.');
    $('#confirmButtonText').text('Delete');

    // Reset icon to delete state
    $('#modalActionIcon').removeClass('fa-trash-restore text-success').addClass('fa-trash-alt text-danger');

    // Reset container
    $('#modalActionIconContainer').removeClass('restore-icon').addClass('delete-icon');

    // Reset text classes
    $('#modalActionText').removeClass('restore-confirm-text').addClass('delete-confirm-text');
    $('.restore-item-details').removeClass('restore-item-details').addClass('delete-item-details');

    // Reset button
    $('#confirmDeleteBtn').removeClass('btn-success').addClass('btn-danger');
    $('#confirmButtonIcon').removeClass('fa-trash-restore').addClass('fa-trash');
  }

  // ============================================
  // ROW EVENT HANDLERS
  // ============================================
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#executiveOrdersTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
      // Check if click was on action buttons
      if ($(e.target).closest('.action-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0) {
        return; // Don't open file if clicking on action buttons
      }

      const fileUrl = $(this).attr('data-file');
      if (fileUrl && fileUrl.trim() !== '') {
        window.open(fileUrl, '_blank');
      }
    });

    // Handle edit button click
    $('#executiveOrdersTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const executiveOrderId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get data from row data attributes (more reliable than parsing cells)
      const orderNo = row.attr('data-order-number') || '';
      const particular = row.attr('data-particular') || '';
      const dateSigned = row.attr('data-date-signed') || '';
      const actionTaken = row.attr('data-action-taken') || '';
      const fileUrl = row.attr('data-file');
      const fileName = $(row).attr('data-filename') || 'View file';
      const comment = row.attr('data-comment') || '';

      // Populate edit form
      $('#editExecutiveOrderId').val(executiveOrderId);
      $('#editOrderNo').val(orderNo);
      $('#editParticular').val(particular);
      $('#editActionTaken').val(actionTaken);
      $('#editComment').val(comment === 'N/A' ? '' : comment);

      // Initialize datepicker and set date
      initializeEditDatepicker();
      if (dateSigned !== '') {
        $('#editDateSigned').datepicker('setDate', dateSigned);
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
      $('#editExecutiveOrderModal').modal('show');
    });

    // Handle comment button click
    $('#executiveOrdersTable').off('click', '.btn-comment').on('click', '.btn-comment', function(e) {
      e.stopPropagation();
      const comment = $(this).data('comment') || 'No comment available.';
      $('#commentContent').text(comment);
      $('#commentModal').modal('show');
    });

    // Handle delete/restore button click
    $('#executiveOrdersTable').off('click', '.btn-delete, .btn-restore').on('click', '.btn-delete, .btn-restore', function(e) {
      e.stopPropagation();
      const executiveOrderId = $(this).data('id');
      const row = $(this).closest('tr');
      const isRestoreAction = $(this).data('deleted') == 1;

      // Get data from row data attributes
      const orderNo = row.attr('data-order-number') || '';
      const particular = row.attr('data-particular') || '';

      window.itemToDelete = {
        id: executiveOrderId,
        orderNo: orderNo,
        particular: particular,
        isDeleted: isRestoreAction,
        rowElement: row
      };

      $('#deleteOrderNo').text(orderNo);
      $('#deleteItemParticular').text(particular);

      // Update modal based on action type
      if (isRestoreAction) {
        // Restore action
        $('#modalActionTitle').text('Confirm Restore');
        $('#modalActionText').text('Are you sure you want to restore this executive order?');
        $('#deleteItemDetails').text('This will make the item visible to all users.');
        $('#confirmButtonText').text('Restore');

        // Update icon
        $('#modalActionIcon').removeClass('fa-trash-alt text-danger').addClass('fa-trash-restore text-success');

        // Update container class and animation
        $('#modalActionIconContainer').removeClass('delete-icon').addClass('restore-icon');

        // Update text classes
        $('#modalActionText').removeClass('delete-confirm-text').addClass('restore-confirm-text');
        $('.delete-item-details').removeClass('delete-item-details').addClass('restore-item-details');

        // Update button
        $('#confirmDeleteBtn').removeClass('btn-danger').addClass('btn-success');
        $('#confirmButtonIcon').removeClass('fa-trash').addClass('fa-trash-restore');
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
  }

  // ============================================
  // EXPORT FUNCTIONS
  // ============================================

  // Function to fetch ALL export data from the server (bypasses pagination)
  function fetchExportData() {
    return $.ajax({
      url: window.location.pathname,
      type: 'GET',
      data: {
        export_data: '1'
      },
      dataType: 'json'
    });
  }

  // Function to fetch all rows for export
  function getAllTableDataForExport() {
    // The export now fetches data directly from the server endpoint
    return new Promise((resolve, reject) => {
      fetchExportData()
        .done(function(response) {
          if (!response.success) {
            reject(new Error('Failed to fetch export data.'));
            return;
          }
          resolve(response.executiveOrders || []);
        })
        .fail(function(xhr, status, error) {
          reject(error);
        });
    });
  }

  // Export to PDF function
  function exportToPDF() {
    // Show loading state
    const exportBtn = $("#exportDropdown");
    const originalHtml = exportBtn.html();
    exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating PDF...');
    exportBtn.prop("disabled", true);

    getAllTableDataForExport()
      .then(function(items) {
        if (items.length === 0) {
          showToast('warning', 'No data to export.');
          exportBtn.html(originalHtml);
          exportBtn.prop("disabled", false);
          return;
        }

        // Define headers
        const headers = [
          "ORDER NO.",
          "PARTICULAR(S)",
          "DATE SIGNED",
          "ACTION TAKEN",
          "COMMENT"
        ];

        // Format headers for PDF
        const formattedHeaders = headers.map(header => ({
          text: header,
          style: "tableHeader",
          alignment: "center",
          bold: true,
          fontSize: 8
        }));

        // Build table body
        const tableBody = [formattedHeaders];

        items.forEach(function(item) {
          const rowData = [
            item.order_number || '-',
            item.particular || '-',
            item.date_signed || '-',
            item.action_taken || '-',
            item.comment || '-'
          ];
          const rowCells = rowData.map(function(cell) {
            return {
              text: String(cell),
              fontSize: 7,
              margin: [2, 2, 2, 2]
            };
          });
          tableBody.push(rowCells);
        });

        // Define column widths
        const columnWidths = [
          '12%', // ORDER NO.
          '38%', // PARTICULAR(S)
          '12%', // DATE SIGNED
          '20%', // ACTION TAKEN
          '18%' // COMMENT
        ];

        // Create PDF document definition
        const docDefinition = {
          pageSize: "A4",
          pageOrientation: "landscape",
          pageMargins: [40, 60, 40, 60],
          header: {
            text: "OFFICE OF THE CITY MAYOR - TRACKING OFFICE\nEXECUTIVE ORDERS RECORDS",
            style: "header",
            alignment: "center",
            margin: [0, 20, 0, 10],
          },
          content: [{
            table: {
              headerRows: 1,
              widths: columnWidths,
              body: tableBody,
            },
            layout: {
              hLineWidth: function(i, node) {
                return i === 0 || i === 1 || i === node.table.body.length ? 0.5 : 0.3;
              },
              vLineWidth: function(i, node) {
                return 0.3;
              },
              hLineColor: function(i, node) {
                return i === 0 || i === 1 ? "#2c80ff" : "#dddddd";
              },
              vLineColor: function() {
                return "#dddddd";
              },
              fillColor: function(rowIndex, node, colIndex) {
                if (rowIndex === 0) return "#2c80ff";
                return null;
              },
              paddingLeft: function(i, node) {
                return 2;
              },
              paddingRight: function(i, node) {
                return 2;
              },
              paddingTop: function(i, node) {
                return 2;
              },
              paddingBottom: function(i, node) {
                return 2;
              }
            },
          }],
          styles: {
            header: {
              fontSize: 10,
              bold: true,
              color: "#2c80ff",
              margin: [0, 0, 0, 5],
            },
            tableHeader: {
              fontSize: 8,
              color: "white",
              fillColor: "#2c80ff",
            },
          },
          defaultStyle: {
            fontSize: 7,
            margin: [0, 1, 0, 1],
          },
        };

        // Generate and download PDF
        pdfMake.createPdf(docDefinition).download(`executive_orders_${new Date().toISOString().split("T")[0]}.pdf`);

        showToast('success', 'PDF file generated successfully!');
      })
      .catch(function(error) {
        console.error("PDF generation error:", error);
        showToast('error', 'Failed to generate PDF. Please try again.');
      })
      .finally(function() {
        // Reset button after delay
        setTimeout(function() {
          const exportBtn = $("#exportDropdown");
          exportBtn.html(originalHtml);
          exportBtn.prop("disabled", false);
        }, 2000);
      });
  }

  // Export to Excel function
  function exportToExcel() {
    // Show loading state
    const exportBtn = $("#exportDropdown");
    const originalHtml = exportBtn.html();
    exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating Excel...');
    exportBtn.prop("disabled", true);

    getAllTableDataForExport()
      .then(function(items) {
        if (items.length === 0) {
          showToast('warning', 'No data to export.');
          exportBtn.html(originalHtml);
          exportBtn.prop("disabled", false);
          return;
        }

        // Add headers
        const headers = [
          "ORDER NO.",
          "PARTICULAR(S)",
          "DATE SIGNED",
          "ACTION TAKEN",
          "COMMENT"
        ];

        // Prepare data for Excel (headers + rows)
        const excelData = [headers];
        items.forEach(function(item) {
          excelData.push([
            item.order_number || '-',
            item.particular || '-',
            item.date_signed || '-',
            item.action_taken || '-',
            item.comment || '-'
          ]);
        });

        // Create worksheet
        const ws = XLSX.utils.aoa_to_sheet(excelData);

        // Style the worksheet - set column widths
        const wscols = [{
            wch: 15
          }, // ORDER NO.
          {
            wch: 50
          }, // PARTICULAR(S)
          {
            wch: 15
          }, // DATE SIGNED
          {
            wch: 30
          }, // ACTION TAKEN
          {
            wch: 40
          } // COMMENT
        ];

        ws['!cols'] = wscols;

        // Create workbook
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Executive Orders");

        // Generate Excel file
        const wbout = XLSX.write(wb, {
          bookType: 'xlsx',
          type: 'binary'
        });

        // Convert to Blob and save
        function s2ab(s) {
          const buf = new ArrayBuffer(s.length);
          const view = new Uint8Array(buf);
          for (let i = 0; i < s.length; i++) view[i] = s.charCodeAt(i) & 0xFF;
          return buf;
        }

        const blob = new Blob([s2ab(wbout)], {
          type: "application/octet-stream"
        });

        // Download the file
        const fileName = `executive_orders_${new Date().toISOString().split("T")[0]}.xlsx`;
        saveAs(blob, fileName);

        showToast('success', 'Excel file generated successfully!');
      })
      .catch(function(error) {
        console.error("Excel generation error:", error);
        showToast('error', 'Failed to generate Excel file. Please try again.');
      })
      .finally(function() {
        // Reset button after delay
        setTimeout(function() {
          const exportBtn = $("#exportDropdown");
          exportBtn.html(originalHtml);
          exportBtn.prop("disabled", false);
        }, 2000);
      });
  }

  // ============================================
  // EXPORT DROPDOWN HANDLING
  // ============================================
  $(document).on('click', '.export-option', function(e) {
    e.preventDefault();
    e.stopPropagation();

    const exportType = $(this).data('type');

    // Close the dropdown
    $('.export-dropdown .dropdown-menu').removeClass('show');

    if (exportType === 'pdf') {
      exportToPDF();
    } else if (exportType === 'excel') {
      exportToExcel();
    }
  });

  // Fix for Bootstrap dropdown positioning issue
  $(document).ready(function() {
    // Manually handle export dropdown to fix positioning
    $('#exportDropdown').on('click', function(e) {
      e.preventDefault();
      e.stopPropagation();

      const dropdown = $(this).closest('.export-dropdown');
      const menu = dropdown.find('.dropdown-menu');

      // Toggle the dropdown
      if (menu.hasClass('show')) {
        menu.removeClass('show');
      } else {
        // Close any other open dropdowns
        $('.dropdown-menu').removeClass('show');

        // Force position calculation before showing
        setTimeout(() => {
          // Show the dropdown
          menu.addClass('show');

          // Ensure it's positioned correctly
          menu.css({
            'position': 'absolute',
            'top': '100%',
            'right': '0',
            'left': 'auto',
            'transform': 'none',
            'margin-top': '2px'
          });
        }, 10);
      }
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
      if (!$(e.target).closest('.export-dropdown').length) {
        $('.export-dropdown .dropdown-menu').removeClass('show');
      }
    });
  });

  // ============================================
  // MAIN INITIALIZATION
  // ============================================
  function initializeExecutiveOrdersPage() {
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
    $('#createExecutiveOrderModal').on('show.bs.modal', function() {
      $('#createExecutiveOrderForm')[0].reset();
      $('#fileLabel').text('Choose file');
      $('#actionTaken').val('');
      $('#comment').val('');
      initializeCreateDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editExecutiveOrderModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createExecutiveOrderForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#orderNo', '#dateSigned', '#particular', '#actionTaken'];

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
      if (!fileInput.files || fileInput.files.length === 0) {
        $('#fileLabel').addClass('is-invalid');
        isValid = false;
      } else {
        $('#fileLabel').removeClass('is-invalid');
      }

      if (!isValid) return;

      const btn = $('#submitExecutiveOrderBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      $.ajax({
        url: '/executive-order/create',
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
            showToast('success', responseData.message || 'Executive order created successfully!');
            closeModalWithAnimation('#createExecutiveOrderModal');

            // Refresh the table data
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            loadPage(1, search, showDeleted); // Go to page 1 to show newest items

            // Reset form
            $('#createExecutiveOrderForm')[0].reset();
            $('#fileLabel').text('Choose file');
          } else {
            showToast('error', responseData.message || 'Error creating executive order.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
          console.error('Create error:', error);
          let errorMsg = 'Error creating executive order. Please try again.';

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
    $('#editExecutiveOrderForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#editOrderNo', '#editDateSigned', '#editParticular', '#editActionTaken'];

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

      const btn = $('#updateExecutiveOrderBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      $.ajax({
        url: '/executive-order/edit',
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
            showToast('success', responseData.message || 'Executive order updated successfully!');
            closeModalWithAnimation('#editExecutiveOrderModal');

            // Refresh the current page data
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            // Reset the form
            $('#editFileUpload').val('');
            $('#editFileLabel').text('Choose file (leave empty to keep current)');
          } else {
            showToast('error', responseData.message || 'Error updating executive order.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error updating executive order. Please try again.';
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

      const endpoint = window.itemToDelete.isDeleted ? '/executive-order/restore' : '/executive-order/delete';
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
            showToast('success', response.message || `Executive order ${action} successfully!`);
            closeModalWithAnimation('#deleteConfirmModal');

            // Reset modal state
            resetDeleteModalState();

            // Refresh the current page data
            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            window.itemToDelete = null;
          } else {
            showToast('error', response.message || `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} executive order.`);
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} executive order. Please try again.`;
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
      closeModalWithAnimation('#createExecutiveOrderModal');
    });

    $('#editModalCloseBtn, #editModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#editExecutiveOrderModal');
    });

    $('#deleteModalCloseBtn, #deleteModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#deleteConfirmModal');
      // Reset modal state after closing
      setTimeout(() => {
        resetDeleteModalState();
      }, 300);
    });

    $('#commentModalCloseBtn, #commentModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#commentModal');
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

    initializeExecutiveOrdersPage();
  });
</script>