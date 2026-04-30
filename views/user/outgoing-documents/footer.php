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

    // Initialize datepickers for export modal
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

  // Function to format date from YYYY-MM-DD to MM/DD/YYYY for display
  function formatDateForDisplay(dateStr) {
    if (!dateStr || dateStr.trim() === '' || dateStr === 'N/A') return '';
    if (dateStr.match(/^\d{2}\/\d{2}\/\d{4}$/)) return dateStr;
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
    if (dateStr.match(/^\d{4}-\d{2}-\d{2}$/)) return dateStr;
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
    if (!window.outgoingDocumentsTable) return [];

    const table = window.outgoingDocumentsTable;
    const allRows = [];
    const headers = ["DATE", "ADDRESSEE", "OFFICE/AGENCY", "ISO NO.", "PARTICULAR(S)", "CMO PERSONNEL", "ACTION UPDATES"];

    allRows.push({
      type: 'header',
      data: headers
    });

    // Temporarily show ALL records
    const originalPageLen = table.page.len();
    const currentPage = table.page();
    const currentSearch = table.search();

    table.page.len(-1).draw();

    table.rows({
      search: 'applied'
    }).every(function() {
      const node = this.node();
      const $row = $(node);
      const isDeleted = $row.data('deleted') == '1';
      const date = $row.data('date') || '';

      const rowData = [];
      $row.find("td").each(function(index) {
        if (index < 7) {
          let cellContent = $(this).text().trim();
          rowData.push(cellContent || '-');
        }
      });

      if (rowData.length > 0) {
        allRows.push({
          type: 'main',
          data: rowData,
          id: $row.data('id'),
          date: date,
          isDeleted: isDeleted
        });
      }
    });

    table.page.len(originalPageLen).page(currentPage).search(currentSearch).draw();

    return allRows;
  }

  // Function to filter data by date range
  function filterDataByDateRange(allRows, dateFrom, dateTo) {
    if (!dateFrom && !dateTo) return allRows;

    return allRows.filter(row => {
      if (row.type === 'header') return true;
      let rowDate = row.date;
      if (!rowDate || rowDate === '-' || rowDate === 'N/A') return true;

      const dateObj = new Date(rowDate);
      if (isNaN(dateObj.getTime())) return true;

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
          toDateObj.setHours(23, 59, 59, 999);
        }
      }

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
    let allRows = collectExportData(dateFrom, dateTo);
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);
    allRows = allRows.filter(row => {
      if (row.type === 'header') return true;
      return !row.isDeleted;
    });

    if (allRows.length <= 1) {
      showToast('warning', 'No data to export for the selected date range.');
      return;
    }

    const headers = allRows[0].data;
    const formattedHeaders = headers.map(header => ({
      text: header,
      style: "tableHeader",
      alignment: "center",
      bold: true,
      fontSize: 8
    }));

    const tableBody = [formattedHeaders];
    let mainItemCount = 0;

    for (let i = 1; i < allRows.length; i++) {
      const row = allRows[i];
      const rowCells = row.data.map((cell, cellIndex) => {
        let cellText = cell === 'N/A' ? '' : cell;
        return {
          text: cellText,
          fontSize: 7,
          margin: [2, 2, 2, 2]
        };
      });
      tableBody.push(rowCells);
      mainItemCount++;
    }

    const columnWidths = [
      '10%', // DATE
      '15%', // ADDRESSEE
      '15%', // OFFICE/AGENCY
      '10%', // ISO NO.
      '25%', // PARTICULAR(S)
      '12%', // CMO PERSONNEL
      '13%' // ACTION UPDATES
    ];

    let dateRangeText = 'ALL RECORDS';
    if (dateFrom && dateTo) {
      dateRangeText = `${dateFrom} TO ${dateTo}`;
    } else if (dateFrom) {
      dateRangeText = `${dateFrom} ONWARDS`;
    } else if (dateTo) {
      dateRangeText = `UP TO ${dateTo}`;
    }

    const docDefinition = {
      pageSize: "A4",
      pageOrientation: "landscape",
      pageMargins: [40, 80, 40, 60],
      header: {
        text: "OFFICE OF THE CITY MAYOR\nOUTGOING DOCUMENTS RECORDS",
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

    pdfMake.createPdf(docDefinition).download(`outgoing_documents_${new Date().toISOString().split("T")[0]}.pdf`);
    showToast('success', 'PDF file generated successfully!');
  }

  // Function to export to Excel
  function exportToExcel(dateFrom, dateTo) {
    let allRows = collectExportData(dateFrom, dateTo);
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);
    allRows = allRows.filter(row => {
      if (row.type === 'header') return true;
      return !row.isDeleted;
    });

    if (allRows.length <= 1) {
      showToast('warning', 'No data to export for the selected date range.');
      return;
    }

    const excelData = allRows.map(row => row.data);
    let mainItemCount = excelData.length - 1;

    let dateRangeText = 'ALL RECORDS';
    if (dateFrom && dateTo) {
      dateRangeText = `${dateFrom} TO ${dateTo}`;
    } else if (dateFrom) {
      dateRangeText = `${dateFrom} ONWARDS`;
    } else if (dateTo) {
      dateRangeText = `UP TO ${dateTo}`;
    }

    const summaryRows = [
      [`EXPORT SUMMARY - OUTGOING DOCUMENTS RECORDS`],
      [`Date Range: ${dateRangeText}`],
      [`Total Records: ${mainItemCount}`],
      [``],
    ];

    const finalData = [...summaryRows, ...excelData];
    const ws = XLSX.utils.aoa_to_sheet(finalData);

    if (!ws['!merges']) ws['!merges'] = [];
    for (let i = 0; i < 3; i++) {
      ws['!merges'].push({
        s: {
          r: i,
          c: 0
        },
        e: {
          r: i,
          c: 6
        }
      });
    }

    const wscols = [{
        wch: 12
      }, // DATE
      {
        wch: 20
      }, // ADDRESSEE
      {
        wch: 20
      }, // OFFICE/AGENCY
      {
        wch: 10
      }, // ISO NO.
      {
        wch: 40
      }, // PARTICULAR(S)
      {
        wch: 15
      }, // CMO PERSONNEL
      {
        wch: 20
      }, // ACTION UPDATES
    ];

    ws['!cols'] = wscols;

    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Outgoing Documents");

    const wbout = XLSX.write(wb, {
      bookType: 'xlsx',
      type: 'binary'
    });

    function s2ab(s) {
      const buf = new ArrayBuffer(s.length);
      const view = new Uint8Array(buf);
      for (let i = 0; i < s.length; i++) view[i] = s.charCodeAt(i) & 0xFF;
      return buf;
    }

    const blob = new Blob([s2ab(wbout)], {
      type: "application/octet-stream"
    });
    const fileName = `outgoing_documents_${new Date().toISOString().split("T")[0]}.xlsx`;
    saveAs(blob, fileName);

    showToast('success', 'Excel file generated successfully!');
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

  // Function to update table with animation
  function updateTableWithAnimation(newData, showDeleted) {
    const table = $('#outgoingDocumentsTable').DataTable();
    const tbody = $('#outgoingDocumentsTable tbody');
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
        const fileUrl = item.document_file ? '/uploads/outgoing_documents/' + item.document_file : '';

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
              data-date="${item.date || ''}"
              style="animation-delay: ${index * 0.05}s">
            <td data-order="${item.date || ''}">${item.date || 'N/A'}</td>
            <td>${item.addressee || 'N/A'}</td>
            <td>${item.office_agency || 'N/A'}</td>
            <td>${item.iso_number || 'N/A'}</td>
            <td>${item.particular || 'N/A'}</td>
            <td>${item.cmo_personnel || 'N/A'}</td>
            <td>${item.action_updates || 'N/A'}</td>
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
                <button class="btn btn-info btn-sm btn-transition btn-comment" 
                        data-id="${item.id}"
                        data-comment="${(item.comment || '').replace(/"/g, '&quot;')}"
                        data-addressee="${item.addressee || ''}"
                        data-date="${item.date || ''}">
                  <i class="fas fa-info-circle"></i> Other Info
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

      // Force column width recalculation to fix alignment
      setTimeout(() => {
        table.columns.adjust().draw();
      }, 100);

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
  function fetchOutgoingDocumentsData(showDeleted) {
    return new Promise((resolve, reject) => {
      // Add shimmer effect to table
      $('#outgoingDocumentsTable').addClass('table-refreshing');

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
          const rows = doc.querySelectorAll('#outgoingDocumentsTable tbody tr');

          const data = Array.from(rows).map(row => {
            const isDeleted = row.getAttribute('data-deleted') === '1';
            const comment = row.getAttribute('data-comment') || '';
            const date = row.getAttribute('data-date') || '';

            return {
              id: row.querySelector('.btn-delete')?.getAttribute('data-id') || '',
              date: date,
              addressee: row.querySelector('td:nth-child(2)')?.textContent || '',
              office_agency: row.querySelector('td:nth-child(3)')?.textContent || '',
              iso_number: row.querySelector('td:nth-child(4)')?.textContent || '',
              particular: row.querySelector('td:nth-child(5)')?.textContent || '',
              cmo_personnel: row.querySelector('td:nth-child(6)')?.textContent || '',
              action_updates: row.querySelector('td:nth-child(7)')?.textContent || '',
              document_file: row.getAttribute('data-file')?.split('/').pop() || '',
              comment: comment,
              is_deleted: isDeleted ? '1' : '0'
            };
          });

          // Remove shimmer effect
          setTimeout(() => {
            $('#outgoingDocumentsTable').removeClass('table-refreshing');
          }, 500);

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#outgoingDocumentsTable').removeClass('table-refreshing');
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
      fetchOutgoingDocumentsData(showDeleted)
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
    $('#editDate').datepicker({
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

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#outgoingDocumentsTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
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
    $('#outgoingDocumentsTable').off('click', '.btn-edit').on('click', '.btn-edit', function(e) {
      e.stopPropagation();
      const documentId = $(this).data('id');
      const row = $(this).closest('tr');

      // Get data from table
      const date = row.find('td:eq(0)').text().trim();
      const addressee = row.find('td:eq(1)').text().trim();
      const officeAgency = row.find('td:eq(2)').text().trim();
      const isoNumber = row.find('td:eq(3)').text().trim();
      const particular = row.find('td:eq(4)').text().trim();
      const cmoPersonnel = row.find('td:eq(5)').text().trim();
      const actionUpdates = row.find('td:eq(6)').text().trim();
      const fileUrl = row.attr('data-file');
      const comment = row.attr('data-comment') || '';

      // Populate edit form
      $('#editOutgoingDocumentId').val(documentId);
      $('#editDate').val(date);
      $('#editAddressee').val(addressee);
      $('#editOfficeAgency').val(officeAgency);
      $('#editIsoNumber').val(isoNumber === 'N/A' ? '' : isoNumber);
      $('#editParticular').val(particular);
      $('#editCmoPersonnel').val(cmoPersonnel === 'N/A' ? '' : cmoPersonnel);
      $('#editActionUpdates').val(actionUpdates === 'N/A' ? '' : actionUpdates);
      $('#editComment').val(comment === 'N/A' ? '' : comment);

      // Initialize datepicker and set date
      initializeEditDatepicker();
      if (date !== 'N/A') {
        $('#editDate').datepicker('setDate', date);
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
      $('#editOutgoingDocumentModal').modal('show');
    });

    // Handle comment button click
    $('#outgoingDocumentsTable').off('click', '.btn-comment').on('click', '.btn-comment', function(e) {
      e.stopPropagation();
      const comment = $(this).data('comment') || 'No comment available.';
      const addressee = $(this).data('addressee') || 'N/A';
      const date = $(this).data('date') || 'N/A';

      $('#commentDate').text(date);
      $('#commentAddressee').text(addressee);
      $('#commentContent').text(comment);

      $('#commentModal').modal('show');
    });

    // Handle delete/restore button click
    $('#outgoingDocumentsTable').off('click', '.btn-delete').on('click', '.btn-delete', function(e) {
      e.stopPropagation();
      const documentId = $(this).data('id');
      const row = $(this).closest('tr');
      const isRestoreAction = $(this).data('deleted') == 1;

      const date = row.find('td:eq(0)').text().trim();
      const addressee = row.find('td:eq(1)').text().trim();
      const officeAgency = row.find('td:eq(2)').text().trim();

      window.itemToDelete = {
        id: documentId,
        date: date,
        addressee: addressee,
        officeAgency: officeAgency,
        isDeleted: isRestoreAction,
        rowElement: row
      };

      $('#deleteDate').text(date);
      $('#deleteItemAddressee').text(addressee);
      $('#deleteItemOfficeAgency').text(officeAgency);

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
        modalText.text('Are you sure you want to restore this outgoing document?');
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
        modalText.text('Are you sure you want to delete this outgoing document?');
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
  }

  // Initialize DataTable with animations
  $(document).ready(function() {
    // Animate initial rows
    setTimeout(() => {
      $('#outgoingDocumentsTable tbody tr').each(function(index) {
        $(this).addClass('table-fade-in');
        $(this).css('animation-delay', `${index * 0.05}s`);
      });
    }, 100);

    // Store DataTable instance globally for easy access
    window.outgoingDocumentsTable = $('#outgoingDocumentsTable').DataTable({
      destroy: true,
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
        '<"row"<"col-sm-12"tr>>' +
        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
      pageLength: -1,
      order: [
        [0, 'desc'] // Sort by DATE descending
      ],
      scrollX: true,
      scrollCollapse: true,
      fixedHeader: true,
      autoWidth: false,
      scrollY: false,
      language: {
        search: "",
        searchPlaceholder: "Search records...",
      },
      columnDefs: [{
          targets: '_all',
          orderable: false,
          searchable: true,
          width: 'auto',
          className: 'dt-nowrap'
        },
        {
          targets: [7], // Actions column
          searchable: false,
          orderable: false,
          width: '200px'
        }
      ],
      initComplete: function(settings, json) {
        // Remove sorting classes from headers
        $('.sorting, .sorting_asc, .sorting_desc').removeClass('sorting sorting_asc sorting_desc');
        $('#outgoingDocumentsTable thead th').css('cursor', 'default');

        // Force column width recalculation
        this.api().columns.adjust().draw();

        // Fix header alignment
        $('.dataTables_scrollHeadInner').width($('#outgoingDocumentsTable').width());

        // Initialize toggle after table is ready
        setTimeout(() => {
          initializeToggle();
        }, 300);
      },
      drawCallback: function(settings) {
        // Fix header alignment on each draw
        $('.dataTables_scrollHeadInner').width($('#outgoingDocumentsTable').width());

        // Add animation to new rows after search/sort/pagination
        setTimeout(() => {
          $('#outgoingDocumentsTable tbody tr').each(function(index) {
            if (!$(this).hasClass('table-fade-in')) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.03}s`);
            }
          });
        }, 50);

        // Re-attach event handlers after each draw
        attachRowEventHandlers();

        // Force column width adjustment
        settings.oInstance.api().columns.adjust();
      }
    });

    // Setup auto-uppercase
    setupAutoUppercase();

    // Custom search functionality with animation
    $('.dataTables_filter input').on('keyup', function() {
      const searchValue = this.value;

      // Add searching animation
      if (searchValue.length > 0) {
        $('#outgoingDocumentsTable').addClass('table-refreshing');
      }

      // Debounce the search
      clearTimeout(window.searchTimeout);
      window.searchTimeout = setTimeout(() => {
        outgoingDocumentsTable.search(searchValue).draw();

        // Remove searching animation after delay
        setTimeout(() => {
          $('#outgoingDocumentsTable').removeClass('table-refreshing');
        }, 500);
      }, 300);
    });

    // Year filter functionality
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
          const row = outgoingDocumentsTable.row(dataIndex).node();
          const dateStr = $(row).attr('data-date');
          if (!dateStr || dateStr === 'N/A') return false;
          try {
            const dateYear = dateStr.substring(0, 4);
            return dateYear === year;
          } catch (e) {
            return false;
          }
        });
        yearFilterApplied = true;
      }

      outgoingDocumentsTable.draw();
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

    // Datepicker initialization
    function initializeDatepicker() {
      $('#date').datepicker({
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
    $('#createOutgoingDocumentModal').on('show.bs.modal', function() {
      $('#createOutgoingDocumentForm')[0].reset();
      $('#fileLabel').text('Choose file');
      initializeDatepicker();
      setupAutoUppercase();
    });

    // Initialize edit modal when shown
    $('#editOutgoingDocumentModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Handle create form submission
    $('#createOutgoingDocumentForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#date', '#addressee', '#officeAgency', '#isoNumber', '#cmoPersonnel', '#particular'];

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

      const btn = $('#submitOutgoingDocumentBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      $.ajax({
        url: '/outgoing-document/create',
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
            showToast('success', responseData.message || 'Outgoing document created successfully!');
            closeModalWithAnimation('#createOutgoingDocumentModal');

            // Refresh the table data
            fetchOutgoingDocumentsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            // Reset form
            $('#createOutgoingDocumentForm')[0].reset();
            $('#fileLabel').text('Choose file');
          } else {
            showToast('error', responseData.message || 'Error creating outgoing document.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
          console.error('Create error:', error);
          let errorMsg = 'Error creating outgoing document. Please try again.';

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
    $('#editOutgoingDocumentForm').on('submit', function(e) {
      e.preventDefault();

      // Validate form
      let isValid = true;
      const requiredFields = ['#editDate', '#editAddressee', '#editOfficeAgency', '#editIsoNumber', '#editCmoPersonnel', '#editParticular'];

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

      const btn = $('#updateOutgoingDocumentBtn');
      btn.addClass('btn-loading');
      btn.prop('disabled', true);
      btn.find('.btn-text').hide();
      btn.find('.spinner-border').show();

      const formData = new FormData(this);

      $.ajax({
        url: '/outgoing-document/edit',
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
            showToast('success', responseData.message || 'Outgoing document updated successfully!');
            closeModalWithAnimation('#editOutgoingDocumentModal');

            // Refresh the table data
            fetchOutgoingDocumentsData($('#showDeletedToggle').is(':checked'))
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
            showToast('error', responseData.message || 'Error updating outgoing document.');
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = 'Error updating outgoing document. Please try again.';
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

      const endpoint = window.itemToDelete.isDeleted ? '/outgoing-document/restore' : '/outgoing-document/delete';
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
            showToast('success', response.message || `Outgoing document ${action} successfully!`);
            closeModalWithAnimation('#deleteConfirmModal');

            // Refresh the table data
            fetchOutgoingDocumentsData($('#showDeletedToggle').is(':checked'))
              .then(data => {
                updateTableWithAnimation(data, $('#showDeletedToggle').is(':checked'));
              })
              .catch(error => {
                console.error('Error refreshing table:', error);
              });

            window.itemToDelete = null;
          } else {
            showToast('error', response.message || `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} outgoing document.`);
          }

          // Reset button state
          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr) {
          let errorMsg = `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} outgoing document. Please try again.`;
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
      closeModalWithAnimation('#createOutgoingDocumentModal');
    });

    $('#editModalCloseBtn, #editModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#editOutgoingDocumentModal');
    });

    $('#deleteModalCloseBtn, #deleteModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#deleteConfirmModal');
    });

    $('#commentModalCloseBtn, #commentModalCancelBtn').on('click', function() {
      closeModalWithAnimation('#commentModal');
    });

    // Export dropdown handler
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

      if (!exportType) {
        $('#exportType').addClass('is-invalid');
        return;
      }

      $('#exportType').removeClass('is-invalid');

      if (dateFrom && dateTo) {
        const fromParts = dateFrom.split('/');
        const toParts = dateTo.split('/');
        const fromDate = new Date(`${fromParts[2]}-${fromParts[0]}-${fromParts[1]}`);
        const toDate = new Date(`${toParts[2]}-${toParts[0]}-${toParts[1]}`);
        if (fromDate > toDate) {
          showToast('error', 'From date cannot be later than To date.');
          return;
        }
      }

      exportBtn.addClass("btn-loading");
      exportBtn.prop("disabled", true);
      exportBtn.find(".btn-text").hide();
      exportBtn.find(".spinner-border").show();

      closeExportModalWithAnimation();

      setTimeout(() => {
        if (exportType === 'excel') {
          exportToExcel(dateFrom, dateTo);
        } else if (exportType === 'pdf') {
          exportToPDF(dateFrom, dateTo);
        }

        setTimeout(() => {
          exportBtn.removeClass("btn-loading");
          exportBtn.prop("disabled", false);
          exportBtn.find(".btn-text").show();
          exportBtn.find(".spinner-border").hide();
        }, 2000);
      }, 300);
    });

    $('input, textarea').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    // Fix for sorting classes that might still appear
    setTimeout(function() {
      $('#outgoingDocumentsTable thead th').removeClass('sorting sorting_asc sorting_desc sorting_disabled');
      $('#outgoingDocumentsTable thead th').css('cursor', 'default');

      // Force column width adjustment after page load
      if (window.outgoingDocumentsTable) {
        window.outgoingDocumentsTable.columns.adjust().draw();
      }
    }, 500);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Fix alignment on window resize
    $(window).on('resize', function() {
      if (window.outgoingDocumentsTable) {
        window.outgoingDocumentsTable.columns.adjust().draw();
      }
    });
  });
</script>