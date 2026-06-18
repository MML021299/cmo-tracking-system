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

  // Function to truncate text with ellipsis (like Executive Orders page)
  function truncateText(text, maxLength) {
    if (!text) return '-';
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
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

  // Function to close export modal with animation
  function closeExportModalWithAnimation() {
    const modal = $("#exportModal");
    const backdrop = $(".modal-backdrop");

    modal.addClass("closing");
    backdrop.addClass("closing");

    setTimeout(() => {
      modal.modal("hide");
      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");
        // Destroy datepickers to prevent conflicts
        $('#exportDateFrom').datepicker('destroy');
        $('#exportDateTo').datepicker('destroy');
      }, 300);
    }, 200);
  }

  // Function to open export modal
  function openExportModal() {
    // Reset form
    $('#exportForm')[0].reset();
    $('#exportType').removeClass('is-invalid');

    // Initialize datepickers for export modal with proper styling (same as Communication page)
    setTimeout(() => {
      // Date From picker
      $('#exportDateFrom').datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "mm/dd/yy",
        constrainInput: true,
        beforeShow: function(input, inst) {
          setTimeout(function() {
            inst.dpDiv.css({
              "margin-top": "2px",
              "z-index": "1060",
            });
          }, 0);
        },
      });

      // Date To picker
      $('#exportDateTo').datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "mm/dd/yy",
        constrainInput: true,
        beforeShow: function(input, inst) {
          setTimeout(function() {
            inst.dpDiv.css({
              "margin-top": "2px",
              "z-index": "1060",
            });
          }, 0);
        },
      });

      // Set placeholder text
      $('#exportDateFrom').attr('placeholder', 'MM/DD/YYYY');
      $('#exportDateTo').attr('placeholder', 'MM/DD/YYYY');
    }, 100);

    // Show modal
    $('#exportModal').modal({
      backdrop: 'static',
      keyboard: false
    });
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

  // Function to collect all data for export
  function collectExportData(dateFrom, dateTo) {
    if (!window.endorsementTable) return [];

    const table = window.endorsementTable;
    const allRows = [];
    const headers = ["DATE", "PARTICULAR(S)", "DATE RECEIVED", "REMARKS"];

    // Add header row
    allRows.push({
      type: 'header',
      data: headers
    });

    // Temporarily show ALL records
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
      const isDeleted = $row.data('deleted') == '1';
      const date = $row.data('date') || '';
      const dateReceived = $row.data('date-received') || '';

      // Get row data from cells
      const rowData = [];
      $row.find("td").each(function(index) {
        if (index < 4) { // Only first 4 columns
          let cellContent = $(this).text().trim();
          rowData.push(cellContent || '-');
        }
      });

      if (rowData.length > 0) {
        allRows.push({
          type: 'main',
          data: rowData,
          id: $row.data('id'),
          date: date, // Store date for filtering (YYYY-MM-DD format)
          dateReceived: dateReceived, // Store date_received for filtering (YYYY-MM-DD format)
          isDeleted: isDeleted
        });
      }
    });

    // Restore original pagination
    table.page.len(originalPageLen).page(currentPage).search(currentSearch).draw();

    return allRows;
  }

  // Function to filter data by date range (using date_received column)
  function filterDataByDateRange(allRows, dateFrom, dateTo) {
    if (!dateFrom && !dateTo) return allRows;

    return allRows.filter(row => {
      // Skip header row
      if (row.type === 'header') return true;

      // Get the date_received from the row
      let rowDate = row.dateReceived;

      if (!rowDate || rowDate === '-') return true; // Keep rows without date

      // Parse the date (assuming format YYYY-MM-DD)
      const dateObj = new Date(rowDate);
      if (isNaN(dateObj.getTime())) return true; // Keep if date is invalid

      // Convert filter dates from MM/DD/YYYY to Date objects
      let fromDateObj = null;
      let toDateObj = null;

      if (dateFrom) {
        const fromParts = dateFrom.split('/');
        if (fromParts.length === 3) {
          fromDateObj = new Date(`${fromParts[2]}-${fromParts[0]}-${fromParts[1]}`);
        }
      }

      if (dateTo) {
        const toParts = dateTo.split('/');
        if (toParts.length === 3) {
          toDateObj = new Date(`${toParts[2]}-${toParts[0]}-${toParts[1]}`);
        }
      }

      // Check date range
      if (fromDateObj && toDateObj) {
        return dateObj >= fromDateObj && dateObj <= toDateObj;
      } else if (fromDateObj) {
        return dateObj >= fromDateObj;
      } else if (toDateObj) {
        return dateObj <= toDateObj;
      }

      return true;
    });
  }

  // Function to export to PDF
  function exportToPDF(dateFrom, dateTo) {
    // Get all data
    let allRows = collectExportData(dateFrom, dateTo);

    // Filter by date range (using date_received)
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);

    // Filter out deleted items (only show non-deleted for export)
    allRows = allRows.filter(row => {
      if (row.type === 'header') return true;
      return !row.isDeleted;
    });

    if (allRows.length <= 1) {
      showToast('warning', 'No data to export for the selected date range.');
      return;
    }

    // Extract headers
    const headers = allRows[0].data;

    // Format headers for PDF
    const formattedHeaders = headers.map(header => ({
      text: header,
      style: "tableHeader",
      alignment: "center",
      bold: true,
      fontSize: 9
    }));

    // Build table body
    const tableBody = [formattedHeaders];

    // Count items
    let mainItemCount = 0;

    // Add all data rows
    for (let i = 1; i < allRows.length; i++) {
      const row = allRows[i];
      const rowCells = row.data.map((cell, cellIndex) => {
        return {
          text: cell,
          fontSize: 8,
          margin: [2, 2, 2, 2]
        };
      });
      tableBody.push(rowCells);
      mainItemCount++;
    }

    // Define column widths
    const columnWidths = [
      '12%', // DATE
      '48%', // PARTICULAR(S)
      '12%', // DATE RECEIVED
      '28%' // REMARKS
    ];

    // Build date range text
    let dateRangeText = 'ALL RECORDS';
    if (dateFrom && dateTo) {
      dateRangeText = `${dateFrom} TO ${dateTo}`;
    } else if (dateFrom) {
      dateRangeText = `${dateFrom} ONWARDS`;
    } else if (dateTo) {
      dateRangeText = `UP TO ${dateTo}`;
    }

    // Create PDF document definition
    const docDefinition = {
      pageSize: "A4",
      pageOrientation: "portrait",
      pageMargins: [40, 80, 40, 60],
      header: {
        text: "OFFICE OF THE CITY MAYOR\nENDORSEMENT TO SP RECORDS",
        style: "header",
        alignment: "center",
        margin: [0, 20, 0, 10],
      },
      content: [
        // {
        //   text: `Export Summary\nDate Range: ${dateRangeText}\nTotal Records: ${mainItemCount}`,
        //   style: "summary",
        //   alignment: "center",
        //   margin: [0, 0, 0, 15]
        // },
        {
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
        }
      ],
      styles: {
        header: {
          fontSize: 12,
          bold: true,
          color: "#2c80ff",
          margin: [0, 0, 0, 5],
        },
        summary: {
          fontSize: 10,
          color: "#495057",
          margin: [0, 0, 0, 10],
        },
        tableHeader: {
          fontSize: 9,
          color: "white",
          fillColor: "#2c80ff",
        },
      },
      defaultStyle: {
        fontSize: 8,
        margin: [0, 1, 0, 1],
      },
    };

    // Generate and download PDF
    pdfMake.createPdf(docDefinition).download(`endorsement_to_sp_${new Date().toISOString().split("T")[0]}.pdf`);
    showToast('success', 'PDF file generated successfully!');
  }

  // Function to export to Excel
  function exportToExcel(dateFrom, dateTo) {
    // Get all data
    let allRows = collectExportData(dateFrom, dateTo);

    // Filter by date range (using date_received)
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);

    // Filter out deleted items (only show non-deleted for export)
    allRows = allRows.filter(row => {
      if (row.type === 'header') return true;
      return !row.isDeleted;
    });

    if (allRows.length <= 1) {
      showToast('warning', 'No data to export for the selected date range.');
      return;
    }

    // Convert to array of arrays for Excel
    const excelData = allRows.map(row => row.data);

    // Count items
    let mainItemCount = excelData.length - 1; // Subtract header

    // Build date range text
    let dateRangeText = 'ALL RECORDS';
    if (dateFrom && dateTo) {
      dateRangeText = `${dateFrom} TO ${dateTo}`;
    } else if (dateFrom) {
      dateRangeText = `${dateFrom} ONWARDS`;
    } else if (dateTo) {
      dateRangeText = `UP TO ${dateTo}`;
    }

    // Add summary as first rows
    const summaryRows = [
      [`EXPORT SUMMARY - ENDORSEMENT TO SP RECORDS`],
      [`Date Range: ${dateRangeText}`],
      [`Total Records: ${mainItemCount}`],
      [``], // Empty row for spacing
    ];

    // Combine summary with data
    const finalData = [...summaryRows, ...excelData];

    // Create worksheet
    const ws = XLSX.utils.aoa_to_sheet(finalData);

    // Merge cells for summary
    if (!ws['!merges']) ws['!merges'] = [];
    ws['!merges'].push({
      s: {
        r: 0,
        c: 0
      },
      e: {
        r: 0,
        c: 3
      }
    });
    ws['!merges'].push({
      s: {
        r: 1,
        c: 0
      },
      e: {
        r: 1,
        c: 3
      }
    });
    ws['!merges'].push({
      s: {
        r: 2,
        c: 0
      },
      e: {
        r: 2,
        c: 3
      }
    });

    // Style the worksheet columns
    const wscols = [{
        wch: 12
      }, // DATE
      {
        wch: 50
      }, // PARTICULAR(S)
      {
        wch: 12
      }, // DATE RECEIVED
      {
        wch: 30
      }, // REMARKS
    ];

    ws['!cols'] = wscols;

    // Create workbook
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Endorsement to SP");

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

    const fileName = `endorsement_to_sp_${new Date().toISOString().split("T")[0]}.xlsx`;
    saveAs(blob, fileName);

    showToast('success', 'Excel file generated successfully!');
  }

  // Function to update table with animation (Communication-style)
  function updateTableWithAnimation(newData, showDeleted) {
    const table = $('#endorsementTable').DataTable();
    const tbody = $('#endorsementTable tbody');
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
        const fileUrl = item.document_file ? '/uploads/legislations/endorsements/' + item.document_file : '';

        // Format dates for display
        const displayDate = formatDateForDisplay(item.date || '');
        const displayDateReceived = formatDateForDisplay(item.date_received || '');

        // Format remarks with preview
        const remarksDisplay = item.remarks ?
          `<span class="remarks-preview" title="${item.remarks}">` +
          item.remarks.substring(0, 50) +
          (item.remarks.length > 50 ? '...' : '') +
          '</span>' :
          '<span class="text-muted"></span>';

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
              data-date="${item.date || ''}"
              data-date-received="${item.date_received || ''}"
              style="animation-delay: ${index * 0.05}s">
            <td data-order="${item.date || ''}">${displayDate}</td>
            <td class="particular-cell">${item.particular}</td>
            <td data-order="${item.date_received || ''}">${displayDateReceived}</td>
            <td class="remarks-cell">${remarksDisplay}</td>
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
  function fetchEndorsementsData(showDeleted) {
    return new Promise((resolve, reject) => {
      // Add shimmer effect to table
      $('#endorsementTable').addClass('table-refreshing');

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
          const rows = doc.querySelectorAll('#endorsementTable tbody tr');

          const data = Array.from(rows).map(row => {
            const isDeleted = row.getAttribute('data-deleted') === '1';
            const date = row.getAttribute('data-date') || '';
            const dateReceived = row.getAttribute('data-date-received') || '';

            // Get remarks cell (4th column) with preview handling
            const remarksCell = row.querySelector('td:nth-child(4)');
            let remarks = '';
            if (remarksCell) {
              const remarksPreview = remarksCell.querySelector('.remarks-preview');
              if (remarksPreview) {
                remarks = remarksPreview.getAttribute('title') || remarksPreview.textContent;
              } else {
                remarks = remarksCell.textContent.trim();
              }
            }

            return {
              id: row.querySelector('.btn-delete')?.getAttribute('data-id') || '',
              date: date,
              particular: row.querySelector('td:nth-child(2)')?.textContent || '',
              date_received: dateReceived,
              remarks: remarks === 'No remarks' ? '' : remarks,
              document_file: row.getAttribute('data-file')?.split('/').pop() || '',
              is_deleted: isDeleted ? '1' : '0'
            };
          });

          // Remove shimmer effect
          setTimeout(() => {
            $('#endorsementTable').removeClass('table-refreshing');
          }, 500);

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#endorsementTable').removeClass('table-refreshing');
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
      fetchEndorsementsData(showDeleted)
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

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#endorsementTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
      // Check if click was on action buttons or remarks cell
      if ($(e.target).closest('.action-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0 ||
        $(e.target).closest('td:nth-child(4)').length > 0) {
        return; // Don't open file if clicking on action buttons or remarks
      }

      const fileUrl = $(this).attr('data-file');
      if (fileUrl && fileUrl.trim() !== '') {
        window.open(fileUrl, '_blank');
      }
    });

    // Handle edit button click
    $('#endorsementTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const endorsementId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get data from table attributes (original YYYY-MM-DD format)
      const date = row.attr('data-date') || '';
      const dateReceived = row.attr('data-date-received') || '';
      const particular = row.find('td:eq(1)').text().trim();

      // Get remarks (handle both full text and preview)
      const remarksCell = row.find('td:eq(3)');
      let remarks = '';
      const remarksPreview = remarksCell.find('.remarks-preview');
      if (remarksPreview.length > 0) {
        remarks = remarksPreview.attr('title') || remarksPreview.text();
      } else {
        remarks = remarksCell.text().trim();
        if (remarks === 'No remarks') {
          remarks = '';
        }
      }

      const fileUrl = row.attr('data-file');

      // Populate edit form
      $('#editEndorsementId').val(endorsementId);
      $('#editParticular').val(particular);
      $('#editRemarks').val(remarks);

      // Initialize datepickers with MM/DD/YYYY format
      $('#editDate').datepicker({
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

      $('#editDateReceived').datepicker({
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

      // Set dates (convert from YYYY-MM-DD to MM/DD/YYYY for display)
      if (date !== '') {
        const formattedDate = formatDateForDisplay(date);
        $('#editDate').datepicker('setDate', formattedDate);
      }

      if (dateReceived !== '') {
        const formattedDateReceived = formatDateForDisplay(dateReceived);
        $('#editDateReceived').datepicker('setDate', formattedDateReceived);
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
      $('#editEndorsementModal').modal('show');
    });

    // Handle delete/restore button click
    $('#endorsementTable').off('click', '.btn-delete').on('click', '.btn-delete', function(e) {
      e.stopPropagation();
      const endorsementId = $(this).data('id');
      const row = $(this).closest('tr');
      const isRestoreAction = $(this).data('deleted') == 1;

      const date = row.find('td:eq(0)').text().trim();
      let particular = row.find('td:eq(1)').text().trim();

      // Truncate particular text to prevent overflow (like Executive Orders page)
      const truncatedParticular = truncateText(particular, 100);

      window.itemToDelete = {
        id: endorsementId,
        date: date,
        particular: particular, // Store full text for reference
        truncatedParticular: truncatedParticular, // Store truncated version for display
        isDeleted: isRestoreAction,
        rowElement: row
      };

      // Set the values in the modal (use truncated version for display)
      $('#deleteDate').text(date);
      $('#deleteItemParticular').text(truncatedParticular);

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
        modalText.text('Are you sure you want to restore this endorsement?');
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
        modalText.text('Are you sure you want to delete this endorsement?');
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

    // Don't uppercase remarks field
    $('#remarks, #editRemarks').off('input keyup').on('input keyup', function() {
      // Keep remarks as-is (no auto-uppercase)
    });
  }

  // Function to ensure table columns are properly aligned
  function fixTableAlignment() {
    if (window.endorsementTable) {
      // Force column adjustment with multiple attempts to ensure proper alignment
      setTimeout(() => {
        window.endorsementTable.columns.adjust().draw();
      }, 50);

      setTimeout(() => {
        window.endorsementTable.columns.adjust().draw();
      }, 150);

      setTimeout(() => {
        window.endorsementTable.columns.adjust().draw();
      }, 300);
    }
  }

  // Function to find DataTable row by endorsement ID
  function findRowByEndorsementId(table, endorsementId) {
    let foundRow = null;
    table.rows().every(function(rowIdx, tableLoop, rowLoop) {
      const data = this.data();
      const rowNode = this.node();
      const editButton = $(rowNode).find('.btn-edit[data-id="' + endorsementId + '"]');

      if (editButton.length > 0) {
        foundRow = this;
        return false; // Break the loop
      }
    });
    return foundRow;
  }

  // Initialize DataTable with Communication-style animations
  $(document).ready(function() {
    // Animate initial rows
    setTimeout(() => {
      $('#endorsementTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Store DataTable instance globally for easy access
    window.endorsementTable = $('#endorsementTable').DataTable({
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
        [0, 'desc'] // Sort by DATE descending (using hidden YYYY-MM-DD format)
      ],
      language: {
        search: "",
        searchPlaceholder: "Search records...",
        lengthMenu: "Show _MENU_ entries",
        info: "Showing _START_ to _END_ of _TOTAL_ entries",
        infoEmpty: "Showing 0 to 0 of 0 entries",
        infoFiltered: "(filtered from _MAX_ total entries)",
        emptyTable: "No endorsements found",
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
        targets: [0, 2], // Date columns (0: DATE, 2: DATE RECEIVED)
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
      initComplete: function() {
        // Remove sorting classes from headers
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#endorsementTable thead th').css('cursor', 'default');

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
          $('#endorsementTable tbody tr').each(function(index) {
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
        $('#endorsementTable').addClass('table-refreshing');
      }

      // Debounce the search
      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        endorsementTable.search(searchValue).draw();

        // Remove searching animation after delay
        setTimeout(() => {
          $('#endorsementTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Year filter functionality (updated for MM/DD/YYYY format)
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
          const row = endorsementTable.row(dataIndex).node();
          const dateStr = $(row).attr('data-date'); // Get YYYY-MM-DD format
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

      endorsementTable.draw();

      // Fix alignment after filter
      setTimeout(() => {
        endorsementTable.columns.adjust();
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

    // Datepicker initialization for create modal with MM/DD/YYYY format
    function initializeDatepicker() {
      $('#date').datepicker({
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

      $('#dateReceived').datepicker({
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

    // Initialize datepicker when create modal is shown
    $('#createEndorsementModal').on('show.bs.modal', function() {
      $('#createEndorsementForm')[0].reset();
      $('#fileLabel').text('Choose file');
      initializeDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editEndorsementModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createEndorsementForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#date', '#particular']; // Only date and particular are required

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

      const btn = $('#submitEndorsementBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      // Convert dates from MM/DD/YYYY to YYYY-MM-DD for server
      const dateValue = $('#date').val();
      const dateReceivedValue = $('#dateReceived').val();

      if (dateValue) {
        formData.set('date', formatDateForServer(dateValue));
      }

      if (dateReceivedValue) {
        formData.set('date_received', formatDateForServer(dateReceivedValue));
      }

      $.ajax({
        url: '/endorsement-to-sp/create',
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
            showToast('success', responseData.message || 'Endorsement created successfully!');
            closeModalWithAnimation('#createEndorsementModal');

            // Refresh the table data
            fetchEndorsementsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            // Reset form
            $('#createEndorsementForm')[0].reset();
            $('#fileLabel').text('Choose file');
          } else {
            showToast('error', responseData.message || 'Error creating endorsement.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
          console.error('Create error:', error);
          let errorMsg = 'Error creating endorsement. Please try again.';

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
    $('#editEndorsementForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#editDate', '#editParticular']; // Only date and particular are required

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

      const btn = $('#updateEndorsementBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      // Convert dates from MM/DD/YYYY to YYYY-MM-DD for server
      const dateValue = $('#editDate').val();
      const dateReceivedValue = $('#editDateReceived').val();

      if (dateValue) {
        formData.set('date', formatDateForServer(dateValue));
      }

      if (dateReceivedValue) {
        formData.set('date_received', formatDateForServer(dateReceivedValue));
      }

      $.ajax({
        url: '/endorsement-to-sp/edit',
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
            showToast('success', responseData.message || 'Endorsement updated successfully!');
            closeModalWithAnimation('#editEndorsementModal');

            // Refresh the table data
            fetchEndorsementsData($('#showDeletedToggle').is(':checked'))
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
            showToast('error', responseData.message || 'Error updating endorsement.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error updating endorsement. Please try again.';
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

      const endpoint = window.itemToDelete.isDeleted ? '/endorsement-to-sp/restore' : '/endorsement-to-sp/delete';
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
            showToast('success', response.message || `Endorsement ${action} successfully!`);
            closeModalWithAnimation('#deleteConfirmModal');

            // Refresh the table data
            fetchEndorsementsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            window.itemToDelete = null;
          } else {
            showToast('error', response.message || `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} endorsement.`);
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} endorsement. Please try again.`;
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
      closeModalWithAnimation('#createEndorsementModal');
    });

    $('#editModalCloseBtn, #editModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#editEndorsementModal');
    });

    $('#deleteModalCloseBtn, #deleteModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#deleteConfirmModal');
    });

    // Export dropdown handler - open export modal instead of dropdown
    $('#exportDropdown').on('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      openExportModal();
    });

    // Export modal close handlers
    $('#exportModalCloseBtn, #exportModalCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeExportModalWithAnimation();
    });

    // Handle confirm export button click
    $('#confirmExportBtn').on('click', function(e) {
      e.preventDefault();

      const exportBtn = $(this);
      const exportType = $('#exportType').val();
      const dateFrom = $('#exportDateFrom').val();
      const dateTo = $('#exportDateTo').val();

      // Validate export type
      if (!exportType) {
        $('#exportType').addClass('is-invalid');
        return;
      }

      $('#exportType').removeClass('is-invalid');

      // Validate date range
      if (dateFrom && dateTo) {
        // Parse dates in MM/DD/YYYY format
        const fromParts = dateFrom.split('/');
        const toParts = dateTo.split('/');
        const fromDate = new Date(`${fromParts[2]}-${fromParts[0]}-${fromParts[1]}`);
        const toDate = new Date(`${toParts[2]}-${toParts[0]}-${toParts[1]}`);
        if (fromDate > toDate) {
          showToast('error', 'From date cannot be later than To date.');
          return;
        }
      }

      // Disable button during export
      exportBtn.addClass("btn-loading");
      exportBtn.prop("disabled", true);
      exportBtn.find(".btn-text").hide();
      exportBtn.find(".spinner-border").show();

      // Close modal
      closeExportModalWithAnimation();

      // Small delay to allow modal to close
      setTimeout(() => {
        if (exportType === 'excel') {
          exportToExcel(dateFrom, dateTo);
        } else if (exportType === 'pdf') {
          exportToPDF(dateFrom, dateTo);
        }

        // Reset button
        setTimeout(() => {
          exportBtn.removeClass("btn-loading");
          exportBtn.prop("disabled", false);
          exportBtn.find(".btn-text").show();
          exportBtn.find(".spinner-border").hide();
        }, 2000);
      }, 300);
    });

    // Real-time validation
    $('input, textarea').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Fix for sorting classes that might still appear
    setTimeout(function() {
      $('#endorsementTable thead th').removeClass('sorting sorting_asc sorting_desc sorting_disabled');
      $('#endorsementTable thead th').css('cursor', 'default');
    }, 100);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Adjust columns on window resize
    $(window).on('resize', function() {
      if (window.endorsementTable) {
        setTimeout(function() {
          window.endorsementTable.columns.adjust();
        }, 100);
      }
    });
  });
</script>

</html>