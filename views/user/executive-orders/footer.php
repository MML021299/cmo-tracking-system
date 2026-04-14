<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>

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

  // Function to get all current table data for export
  function getAllTableDataForExport() {
    const allRows = [];

    if (window.executiveOrdersTable) {
      const table = window.executiveOrdersTable;

      // Temporarily show all records
      const originalPageLen = table.page.len();
      const currentPage = table.page();
      const currentSearch = table.search();

      // Show all records
      table.page.len(-1).draw();

      // Get all rows
      table.rows({
        search: 'applied'
      }).every(function() {
        const node = this.node();
        const $row = $(node);

        // Get row data from cells or data attributes
        const rowData = [];

        // Order No.
        let orderNo = $row.find('td:first-child').text().trim();
        rowData.push(orderNo || '-');

        // Particular(s)
        let particular = $row.find('td:nth-child(2)').text().trim();
        rowData.push(particular || '-');

        // Date Signed
        let dateSigned = $row.find('td:nth-child(3)').text().trim();
        rowData.push(dateSigned || '-');

        // Action Taken
        let actionTaken = $row.find('td:nth-child(4)').text().trim();
        rowData.push(actionTaken || '-');

        // Comment (from data attribute)
        let comment = $row.data('comment') || '';
        rowData.push(comment || '-');

        allRows.push(rowData);
      });

      // Restore original pagination
      table.page.len(originalPageLen).page(currentPage).search(currentSearch).draw();
    }

    return allRows;
  }

  // Export to PDF function
  function exportToPDF() {
    // Show loading state
    const exportBtn = $("#exportDropdown");
    const originalHtml = exportBtn.html();
    exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating PDF...');
    exportBtn.prop("disabled", true);

    try {
      // Get ALL rows from the table
      const allRows = getAllTableDataForExport();

      console.log("Total rows for PDF:", allRows.length);

      if (allRows.length === 0) {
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

      // Add all rows
      allRows.forEach((row, index) => {
        const rowCells = row.map((cell, cellIndex) => {
          return {
            text: cell,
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

    } catch (error) {
      console.error("PDF generation error:", error);
      showToast('error', 'Failed to generate PDF. Please try again.');
    } finally {
      // Reset button after delay
      setTimeout(function() {
        const exportBtn = $("#exportDropdown");
        exportBtn.html(originalHtml);
        exportBtn.prop("disabled", false);
      }, 2000);
    }
  }

  // Export to Excel function
  function exportToExcel() {
    // Show loading state
    const exportBtn = $("#exportDropdown");
    const originalHtml = exportBtn.html();
    exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating Excel...');
    exportBtn.prop("disabled", true);

    try {
      // Get ALL rows from the table
      const allRows = getAllTableDataForExport();

      // Add headers
      const headers = [
        "ORDER NO.",
        "PARTICULAR(S)",
        "DATE SIGNED",
        "ACTION TAKEN",
        "COMMENT"
      ];

      // Prepare data for Excel (headers + rows)
      const excelData = [headers, ...allRows];

      console.log("Total rows for Excel:", allRows.length);

      if (allRows.length === 0) {
        showToast('warning', 'No data to export.');
        exportBtn.html(originalHtml);
        exportBtn.prop("disabled", false);
        return;
      }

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

    } catch (error) {
      console.error("Excel generation error:", error);
      showToast('error', 'Failed to generate Excel file. Please try again.');
    } finally {
      // Reset button after delay
      setTimeout(function() {
        const exportBtn = $("#exportDropdown");
        exportBtn.html(originalHtml);
        exportBtn.prop("disabled", false);
      }, 2000);
    }
  }

  // Handle export dropdown clicks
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

  // Function to update table with animation (Communication-style)
  function updateTableWithAnimation(newData, showDeleted) {
    const table = window.executiveOrdersTable;
    const tableContainer = $('.table-responsive');

    // Show loading overlay with animation
    showTableLoading();

    // Clear existing rows with fade-out animation
    if (table && table.rows) {
      table.rows().every(function(rowIdx, tableLoop, rowLoop) {
        const node = this.node();
        if (node) {
          $(node).addClass('table-fade-out');
        }
      });
    }

    // Wait for fade-out animation to complete
    setTimeout(() => {
      // Clear the table
      if (table) {
        table.clear();
      }

      // Add new rows with fade-in animation
      newData.forEach((item, index) => {
        const isDeleted = item.is_deleted == '1';
        const rowClass = isDeleted ? 'deleted-row' : '';
        const fileUrl = item.document_file ? '/uploads/executive_orders/' + item.document_file : '';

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
              data-comment="${(item.comment || '').replace(/"/g, '&quot;')}"
              data-order-number="${(item.order_number || '').replace(/"/g, '&quot;')}"
              data-particular="${(item.particular || '').replace(/"/g, '&quot;')}"
              data-date-signed="${item.date_signed || ''}"
              data-action-taken="${item.action_taken || ''}"
              style="animation-delay: ${index * 0.05}s">
            <td>
              ${item.order_number}
            </td>
            <td>${item.particular}</td>
            <td>${item.date_signed || ''}</td>
            <td>${item.action_taken || ''}</td>
            <td>
              <div class="action-buttons">
                ${!isDeleted ? `<button class="btn btn-edit btn-sm btn-transition" data-id="${item.id}">
                  <i class="fas fa-edit"></i> Edit
                </button>` : ''}
                <button class="btn btn-sm btn-transition ${isDeleted ? 'btn-restore' : 'btn-delete'}" 
                        data-id="${item.id}"
                        data-deleted="${isDeleted ? '1' : '0'}">
                  <i class="fas ${isDeleted ? 'fa-trash-restore' : 'fa-trash'}"></i>
                  ${isDeleted ? ' Restore' : ' Delete'}
                </button>
                <button class="btn btn-info btn-sm btn-transition btn-comment" 
                        data-id="${item.id}"
                        data-comment="${(item.comment || '').replace(/"/g, '&quot;')}"
                        data-order-number="${item.order_number || ''}"
                        data-particular="${item.particular || ''}">
                  <i class="fas fa-info-circle"></i> Other Info
                </button>
              </div>
            </td>
          </tr>
        `;

        // Add row to DataTable
        if (table) {
          table.row.add($(rowHtml));
        }
      });

      // Draw the table and adjust columns
      if (table) {
        table.draw(false); // Don't reset paging
        // Force column width recalculation
        setTimeout(() => {
          table.columns.adjust().draw();
          // Force another adjustment after a brief delay
          setTimeout(() => {
            table.columns.adjust().draw();
          }, 100);
        }, 50);
      }

      // Remove loading overlay with animation
      setTimeout(() => {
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
      }, 500);
    }, 400);
  }

  // Function to fetch data via AJAX with loading animation
  function fetchExecutiveOrdersData(showDeleted) {
    return new Promise((resolve, reject) => {
      // Add shimmer effect to table
      $('#executiveOrdersTable').addClass('table-refreshing');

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
          const rows = doc.querySelectorAll('#executiveOrdersTable tbody tr');

          const data = Array.from(rows).map(row => {
            const orderNumberCell = row.querySelector('td:first-child');
            let orderNumber = '';
            if (orderNumberCell) {
              // Get only the text content, excluding any HTML (like badges)
              orderNumber = Array.from(orderNumberCell.childNodes)
                .filter(node => node.nodeType === Node.TEXT_NODE)
                .map(node => node.textContent)
                .join('')
                .trim();
            }

            const isDeleted = row.getAttribute('data-deleted') === '1';
            const comment = row.getAttribute('data-comment') || '';

            return {
              id: row.querySelector('.btn-delete, .btn-restore')?.getAttribute('data-id') || '',
              order_number: orderNumber,
              particular: row.querySelector('td:nth-child(2)')?.textContent || '',
              date_signed: row.querySelector('td:nth-child(3)')?.textContent || '',
              action_taken: row.querySelector('td:nth-child(4)')?.textContent || '',
              document_file: row.getAttribute('data-file')?.split('/').pop() || '',
              comment: comment,
              is_deleted: isDeleted ? '1' : '0'
            };
          });

          // Remove shimmer effect
          setTimeout(() => {
            $('#executiveOrdersTable').removeClass('table-refreshing');
          }, 500);

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#executiveOrdersTable').removeClass('table-refreshing');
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
      fetchExecutiveOrdersData(showDeleted)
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

  // Function to reset delete modal state to default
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

  // Function to attach event handlers to table rows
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

      // Get data from table
      const orderNoCell = row.find('td:eq(0)');
      const orderNo = orderNoCell.contents().filter(function() {
        return this.nodeType === 3;
      }).text().trim().replace(' DELETED', '').trim();
      const particular = row.find('td:eq(1)').text().trim();
      const dateSigned = row.find('td:eq(2)').text().trim();
      const actionTaken = row.find('td:eq(3)').text().trim();
      const fileUrl = row.attr('data-file');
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
            <a href="${fileUrl}" target="_blank" class="ml-1">
              ${fileUrl.split('/').pop()}
            </a>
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
      const orderNumber = $(this).data('order-number') || 'N/A';
      const particular = $(this).data('particular') || 'N/A';

      $('#commentContent').text(comment);
      $('#commentModal').modal('show');
    });

    // Handle delete/restore button click
    $('#executiveOrdersTable').off('click', '.btn-delete, .btn-restore').on('click', '.btn-delete, .btn-restore', function(e) {
      e.stopPropagation();
      const executiveOrderId = $(this).data('id');
      const row = $(this).closest('tr');
      const isRestoreAction = $(this).data('deleted') == 1;

      // Get Order No. from the first cell
      const orderNoCell = row.find('td:eq(0)');
      const orderNo = orderNoCell.contents().filter(function() {
        return this.nodeType === 3;
      }).text().trim().replace(' DELETED', '').trim();

      const particular = row.find('td:eq(1)').text().trim();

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
        $('#modalActionTitle').text('Confirm Delete');
        $('#modalActionText').text('Are you sure you want to delete this executive order?');
        $('#deleteItemDetails').text('This action cannot be undone.');
        $('#confirmButtonText').text('Delete');

        // Update icon
        $('#modalActionIcon').removeClass('fa-trash-restore text-success').addClass('fa-trash-alt text-danger');

        // Update container class and animation
        $('#modalActionIconContainer').removeClass('restore-icon').addClass('delete-icon');

        // Update text classes
        $('#modalActionText').removeClass('restore-confirm-text').addClass('delete-confirm-text');
        $('.restore-item-details').removeClass('restore-item-details').addClass('delete-item-details');

        // Update button
        $('#confirmDeleteBtn').removeClass('btn-success').addClass('btn-danger');
        $('#confirmButtonIcon').removeClass('fa-trash-restore').addClass('fa-trash');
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
  }

  // Flag to track if DataTable is already initialized
  let dataTableInitialized = false;

  // Function to properly initialize DataTable with column width fixes
  function initializeDataTable() {
    // Return if already initialized
    if (dataTableInitialized && $.fn.DataTable.isDataTable('#executiveOrdersTable')) {
      return window.executiveOrdersTable;
    }

    // Store DataTable instance globally for easy access
    window.executiveOrdersTable = $('#executiveOrdersTable').DataTable({
      destroy: false, // Changed from true to false
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
        '<"row"<"col-sm-12"tr>>' +
        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
      pageLength: -1,
      order: [
        [0, 'desc'] // ORDER NO. descending
      ],
      language: {
        search: "",
        searchPlaceholder: "Search records...",
      },
      columnDefs: [{
          targets: '_all',
          orderable: false,
          searchable: true,
        },
        {
          targets: [4], // Actions column
          searchable: false,
          orderable: false,
        }
      ],
      scrollX: true,
      autoWidth: false,
      fixedHeader: true,
      responsive: true,
      initComplete: function(settings, json) {
        // Mark as initialized
        dataTableInitialized = true;

        // Remove sorting classes from headers
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#executiveOrdersTable thead th').css('cursor', 'default');

        // Force column width adjustment after initialization
        setTimeout(() => {
          this.api().columns.adjust().draw();
          // Force another adjustment after render
          setTimeout(() => {
            this.api().columns.adjust().draw();
          }, 100);
        }, 200);

        // Initialize toggle after table is ready
        setTimeout(() => {
          initializeToggle();
        }, 300);
      },
      drawCallback: function(settings) {
        // Add animation to new rows after search/sort/pagination
        setTimeout(() => {
          $('#executiveOrdersTable tbody tr').each(function(index) {
            if (!$(this).hasClass('table-fade-in')) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.03}s`);
            }
          });
        }, 50);

        // Re-attach event handlers after each draw
        attachRowEventHandlers();
      }
    });

    return window.executiveOrdersTable;
  }

  // Main initialization function - FIXED VERSION
  function initializeExecutiveOrdersPage() {
    // Setup auto-uppercase
    setupAutoUppercase();

    // Animate initial rows
    setTimeout(() => {
      $('#executiveOrdersTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Initialize DataTable only once
    if (!dataTableInitialized) {
      const table = initializeDataTable();

      // Force column width adjustment after everything is loaded
      setTimeout(() => {
        if (table && table.columns) {
          table.columns.adjust().draw();
        }
      }, 300);
    }

    // Custom search functionality with animation
    $('.dataTables_filter input').off('keyup').on('keyup', function() {
      const searchValue = this.value;

      // Add searching animation
      if (searchValue.length > 0) {
        $('#executiveOrdersTable').addClass('table-refreshing');
      }

      // Debounce the search
      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        if (window.executiveOrdersTable) {
          window.executiveOrdersTable.search(searchValue).draw();
          // Force column width adjustment after search
          setTimeout(() => {
            window.executiveOrdersTable.columns.adjust().draw();
          }, 50);
        }

        // Remove searching animation after delay
        setTimeout(() => {
          $('#executiveOrdersTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Year filter functionality - FIXED COLUMN ALIGNMENT
    let yearFilterApplied = false;
    $('#yearFilter').off('change').on('change', function() {
      const year = $(this).val();

      // Clear any existing year filter
      if (yearFilterApplied) {
        $.fn.dataTable.ext.search.pop();
        yearFilterApplied = false;
      }

      if (year) {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
          const dateStr = data[2];
          if (!dateStr || dateStr === '') return false;
          try {
            const dateYear = dateStr.substring(0, 4);
            return dateYear === year;
          } catch (e) {
            return false;
          }
        });
        yearFilterApplied = true;
      }

      // Apply filter and adjust columns
      if (window.executiveOrdersTable) {
        window.executiveOrdersTable.draw();
        // Force column width adjustment after filter is applied
        setTimeout(() => {
          window.executiveOrdersTable.columns.adjust().draw();
        }, 50);
      }
    });

    // File input label update
    $('#fileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#fileLabel').text(fileName || 'Choose file');
    });

    $('#editFileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#editFileLabel').text(fileName || 'Choose file (leave empty to keep current)');
    });

    // Datepicker initialization
    function initializeDatepicker() {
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

    // Initialize datepicker when create modal is shown
    $('#createExecutiveOrderModal').on('show.bs.modal', function() {
      $('#createExecutiveOrderForm')[0].reset();
      $('#fileLabel').text('Choose file');
      $('#actionTaken').val('');
      $('#comment').val('');
      initializeDatepicker();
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
            fetchExecutiveOrdersData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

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

            // Refresh the table data
            fetchExecutiveOrdersData($('#showDeletedToggle').is(':checked'))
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

            // Refresh the table data
            fetchExecutiveOrdersData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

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

    // Fix for sorting classes that might still appear
    setTimeout(function() {
      $('#executiveOrdersTable thead th').removeClass('sorting sorting_asc sorting_desc sorting_disabled');
      $('#executiveOrdersTable thead th').css('cursor', 'default');
    }, 100);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Force column adjustment on window resize
    $(window).on('resize', function() {
      if (window.executiveOrdersTable) {
        setTimeout(() => {
          window.executiveOrdersTable.columns.adjust().draw();
        }, 100);
      }
    });
  }

  // Initialize page when document is ready
  $(document).ready(function() {
    initializeExecutiveOrdersPage();
  });
</script>

</html>