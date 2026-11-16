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

  // Function to truncate text with ellipsis
  function truncateText(text, maxLength) {
    if (!text) return '-';
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
  }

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
        $('#exportDateFrom').datepicker('destroy');
        $('#exportDateTo').datepicker('destroy');
      }, 300);
    }, 200);
  }

  function openExportModal() {
    $('#exportForm')[0].reset();
    $('#exportType').removeClass('is-invalid');

    setTimeout(() => {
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

      $('#exportDateFrom').attr('placeholder', 'MM/DD/YYYY');
      $('#exportDateTo').attr('placeholder', 'MM/DD/YYYY');
    }, 100);

    $('#exportModal').modal({
      backdrop: 'static',
      keyboard: false
    });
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

  function animateTableRows() {
    $('#endorsementTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // DATE FORMAT HELPERS
  // ============================================
  function formatDateForDisplay(dateStr) {
    if (!dateStr || dateStr.trim() === '') return '';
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

  // ============================================
  // PAGINATION FUNCTIONALITY
  // ============================================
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

    showTableLoading();

    $.ajax({
      url: url.toString(),
      type: 'GET',
      dataType: 'html',
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      },
      success: function(response) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');

        const newTableBody = doc.querySelector('#endorsementTableBody');
        if (newTableBody) {
          $('#endorsementTableBody').html(newTableBody.innerHTML);
        }

        const newPaginationInfo = doc.querySelector('.pagination-info');
        if (newPaginationInfo) {
          $('.pagination-info').html(newPaginationInfo.innerHTML);
        }

        const newPaginationList = doc.querySelector('#paginationList');
        if (newPaginationList) {
          $('#paginationList').html(newPaginationList.innerHTML);
        }

        const newToggle = doc.querySelector('#showDeletedToggle');
        if (newToggle) {
          $('#showDeletedToggle').prop('checked', newToggle.checked);
        }

        const searchInput = document.getElementById('globalSearchInput');
        const isSearchInputFocused = document.activeElement === searchInput;

        if (!isSearchInputFocused) {
          const newSearchInput = doc.querySelector('#globalSearchInput');
          if (newSearchInput) {
            $('#globalSearchInput').val(newSearchInput.value);
          }
        }

        window.history.pushState({}, '', url.toString());

        hideTableLoading();

        attachRowEventHandlers();
        animateTableRows();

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

  let searchTimeout;
  $('#globalSearchInput').on('input', function() {
    clearTimeout(searchTimeout);
    const searchValue = $(this).val().trim();

    searchTimeout = setTimeout(() => {
      const showDeleted = $('#showDeletedToggle').is(':checked');
      loadPage(1, searchValue, showDeleted);
    }, 500);
  });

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
    $('#endorsementTableBody tr').each(function() {
      if (!year) {
        $(this).show();
        return;
      }
      const dateStr = $(this).data('date') || '';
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

      toggleSwitch.prop('disabled', true);
      toggleContainer.addClass('loading');

      toggleLabel.text(showDeleted ? "Loading deleted..." : "Loading active...");

      const search = $('#globalSearchInput').val().trim();

      loadPage(1, search, showDeleted);

      setTimeout(() => {
        toggleSwitch.prop('disabled', false);
        toggleContainer.removeClass('loading');
        toggleLabel.text(showDeleted ? "Hide Deleted" : "Show Deleted");
      }, 1000);
    });

    toggleContainer.off('click').on('click', function(e) {
      if (!$(e.target).is('input') && !toggleSwitch.is(':disabled')) {
        toggleSwitch.trigger('click');
      }
    });
  }

  // ============================================
  // DATE PICKERS
  // ============================================
  function initializeEditDatepickers() {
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
  }

  function initializeCreateDatepickers() {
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

  // ============================================
  // ROW EVENT HANDLERS
  // ============================================
  function attachRowEventHandlers() {
    // Handle row click to open file
    $('#endorsementTable tbody').off('click', 'tr').on('click', 'tr', function(e) {
      if ($(e.target).closest('.action-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0 ||
        $(e.target).closest('td:nth-child(4)').length > 0) {
        return;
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

      // Get data from row data attributes
      const date = row.attr('data-date') || '';
      const dateReceived = row.attr('data-date-received') || '';
      const particular = row.attr('data-particular') || '';
      const remarks = row.attr('data-remarks') || '';
      const fileUrl = row.attr('data-file');
      const fileName = $(row).attr('data-filename') || 'View file';

      // Populate edit form
      $('#editEndorsementId').val(endorsementId);
      $('#editParticular').val(particular);
      $('#editRemarks').val(remarks);

      // Initialize datepickers
      initializeEditDatepickers();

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
            <a href="${fileUrl}" target="_blank" class="ml-1">${fileName}</a>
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
      const particular = row.attr('data-particular') || row.find('td:eq(1)').text().trim();
      const truncatedParticular = truncateText(particular, 100);

      window.itemToDelete = {
        id: endorsementId,
        date: date,
        particular: particular,
        truncatedParticular: truncatedParticular,
        isDeleted: isRestoreAction,
        rowElement: row
      };

      $('#deleteDate').text(date);
      $('#deleteItemParticular').text(truncatedParticular);

      // Update modal based on action type
      if (isRestoreAction) {
        $('#modalActionTitle').text('Confirm Restore');
        $('#modalActionText').text('Are you sure you want to restore this endorsement?');
        $('#deleteItemDetails').text('This will make the item visible to all users.');
        $('#confirmButtonText').text('Restore');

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
        $('#modalActionTitle').text('Confirm Delete');
        $('#modalActionText').text('Are you sure you want to delete this endorsement?');
        $('#deleteItemDetails').text('This action cannot be undone.');
        $('#confirmButtonText').text('Delete');

        $('#modalActionIcon').removeClass('restore-action-icon').addClass('delete-action-icon');
        $('#modalActionIcon').find('i')
          .removeClass('fa-trash-restore text-success')
          .addClass('fa-trash-alt text-danger');

        $('#modalActionText').removeClass('restore-action-text').addClass('delete-action-text');
        $('#modalItemDetails').removeClass('restore-item-details').addClass('delete-item-details');
        $('#confirmDeleteBtn').removeClass('btn-success').addClass('btn-danger');
        $('#confirmDeleteBtn').find('i')
          .removeClass('fa-trash-restore')
          .addClass('fa-trash');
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

    $('#remarks, #editRemarks').off('input keyup').on('input keyup', function() {
      // Keep remarks as-is (no auto-uppercase)
    });
  }

  // ============================================
  // EXPORT FUNCTIONS
  // ============================================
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

  function filterItemsByDateRange(items, dateFrom, dateTo) {
    if (!dateFrom && !dateTo) return items;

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

    return items.filter(item => {
      let rowDate = item.date_received;
      if (!rowDate || rowDate === '-' || rowDate === '') return true;

      const dateObj = new Date(rowDate);
      if (isNaN(dateObj.getTime())) return true;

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

  function extractDatePart(dateTime) {
    if (!dateTime) return '';
    if (String(dateTime).indexOf(' ') !== -1) {
      return String(dateTime).split(' ')[0];
    }
    return dateTime;
  }

  function exportToPDF(dateFrom, dateTo) {
    fetchExportData()
      .done(function(response) {
        if (!response.success) {
          showToast('error', 'Failed to fetch export data.');
          return;
        }

        let items = response.endorsements || [];
        items = filterItemsByDateRange(items, dateFrom, dateTo);
        items = items.filter(item => !item.is_deleted || item.is_deleted == 0);

        if (items.length === 0) {
          showToast('warning', 'No data to export for the selected date range.');
          return;
        }

        const headers = ["DATE", "PARTICULAR(S)", "DATE RECEIVED", "REMARKS"];
        const formattedHeaders = headers.map(header => ({
          text: header,
          style: "tableHeader",
          alignment: "center",
          bold: true,
          fontSize: 9
        }));

        const tableBody = [formattedHeaders];

        items.forEach(function(item) {
          const displayDate = formatDateForDisplay(extractDatePart(item.date));
          const displayDateReceived = formatDateForDisplay(extractDatePart(item.date_received));
          const rowData = [
            displayDate || '-',
            item.particular || '-',
            displayDateReceived || '-',
            item.remarks || '-'
          ];
          const rowCells = rowData.map(function(cell) {
            return {
              text: String(cell),
              fontSize: 8,
              margin: [2, 2, 2, 2]
            };
          });
          tableBody.push(rowCells);
        });

        const columnWidths = [
          '12%', // DATE
          '48%', // PARTICULAR(S)
          '12%', // DATE RECEIVED
          '28%' // REMARKS
        ];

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
              fontSize: 12,
              bold: true,
              color: "#2c80ff",
              margin: [0, 0, 0, 5],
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

        pdfMake.createPdf(docDefinition).download(`endorsement_to_sp_${new Date().toISOString().split("T")[0]}.pdf`);
        showToast('success', 'PDF file generated successfully!');
      })
      .fail(function(xhr, status, error) {
        console.error('Error fetching export data:', error);
        showToast('error', 'Failed to fetch export data. Please try again.');
      });
  }

  function exportToExcel(dateFrom, dateTo) {
    fetchExportData()
      .done(function(response) {
        if (!response.success) {
          showToast('error', 'Failed to fetch export data.');
          return;
        }

        let items = response.endorsements || [];
        items = filterItemsByDateRange(items, dateFrom, dateTo);
        items = items.filter(item => !item.is_deleted || item.is_deleted == 0);

        if (items.length === 0) {
          showToast('warning', 'No data to export for the selected date range.');
          return;
        }

        const headers = ["DATE", "PARTICULAR(S)", "DATE RECEIVED", "REMARKS"];
        const excelData = [headers];
        items.forEach(function(item) {
          const displayDate = formatDateForDisplay(extractDatePart(item.date));
          const displayDateReceived = formatDateForDisplay(extractDatePart(item.date_received));
          excelData.push([
            displayDate || '-',
            item.particular || '-',
            displayDateReceived || '-',
            item.remarks || '-'
          ]);
        });

        let dateRangeText = 'ALL RECORDS';
        if (dateFrom && dateTo) {
          dateRangeText = `${dateFrom} TO ${dateTo}`;
        } else if (dateFrom) {
          dateRangeText = `${dateFrom} ONWARDS`;
        } else if (dateTo) {
          dateRangeText = `UP TO ${dateTo}`;
        }

        const summaryRows = [
          [`EXPORT SUMMARY - ENDORSEMENT TO SP RECORDS`],
          [`Date Range: ${dateRangeText}`],
          [`Total Records: ${items.length}`],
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
              c: 3
            }
          });
        }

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

        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Endorsement to SP");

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

        const fileName = `endorsement_to_sp_${new Date().toISOString().split("T")[0]}.xlsx`;
        saveAs(blob, fileName);

        showToast('success', 'Excel file generated successfully!');
      })
      .fail(function(xhr, status, error) {
        console.error('Error fetching export data:', error);
        showToast('error', 'Failed to fetch export data. Please try again.');
      });
  }

  // ============================================
  // MAIN INITIALIZATION
  // ============================================
  function initializeEndorsementPage() {
    setupAutoUppercase();

    setTimeout(() => {
      animateTableRows();
    }, 100);

    initializeToggle();

    $('#fileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#fileLabel').text(fileName || 'Choose file');
    });

    $('#editFileUpload').off('change').on('change', function() {
      const fileName = $(this).val().split('\\').pop();
      $('#editFileLabel').text(fileName || 'Choose file (leave empty to keep current)');
    });

    $('#createEndorsementModal').on('show.bs.modal', function() {
      $('#createEndorsementForm')[0].reset();
      $('#fileLabel').text('Choose file');
      initializeCreateDatepickers();
      setupAutoUppercase();
    });

    $('#editEndorsementModal').on('show.bs.modal', function() {
      setupAutoUppercase();
    });

    // Create form submission
    $('#createEndorsementForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      let isValid = true;
      const requiredFields = ['#date', '#particular'];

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
            responseData = {
              success: false,
              message: 'Invalid response from server.'
            };
          }

          if (responseData.success) {
            showToast('success', responseData.message || 'Endorsement created successfully!');
            closeModalWithAnimation('#createEndorsementModal');

            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            loadPage(1, search, showDeleted);

            $('#createEndorsementForm')[0].reset();
            $('#fileLabel').text('Choose file');
          } else {
            showToast('error', responseData.message || 'Error creating endorsement.');
          }

          btn.removeClass('btn-loading');
          btn.prop('disabled', false);
          btn.find('.btn-text').show();
          btn.find('.spinner-border').hide();
        },
        error: function(xhr, status, error) {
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

    // Edit form submission
    $('#editEndorsementForm').off('submit').on('submit', function(e) {
      e.preventDefault();

      let isValid = true;
      const requiredFields = ['#editDate', '#editParticular'];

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
            responseData = {
              success: false,
              message: 'Invalid response from server.'
            };
          }

          if (responseData.success) {
            showToast('success', responseData.message || 'Endorsement updated successfully!');
            closeModalWithAnimation('#editEndorsementModal');

            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            $('#editFileUpload').val('');
            $('#editFileLabel').text('Choose file (leave empty to keep current)');
          } else {
            showToast('error', responseData.message || 'Error updating endorsement.');
          }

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

    // Delete/restore confirmation
    $('#confirmDeleteBtn').off('click').on('click', function() {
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

            const search = $('#globalSearchInput').val().trim();
            const showDeleted = $('#showDeletedToggle').is(':checked');
            const currentPage = window.paginationData ? window.paginationData.current_page : 1;
            loadPage(currentPage, search, showDeleted);

            window.itemToDelete = null;
          } else {
            showToast('error', response.message || `Error ${window.itemToDelete.isDeleted ? 'restoring' : 'deleting'} endorsement.`);
          }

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

    // Export dropdown - open export modal
    $('#exportDropdown').on('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      openExportModal();
    });

    $('#exportModalCloseBtn, #exportModalCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeExportModalWithAnimation();
    });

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

    // Real-time validation
    $('input, textarea').on('input', function() {
      if ($(this).val() && $(this).val().trim() !== '') {
        $(this).removeClass('is-invalid');
      }
    });

    attachRowEventHandlers();

    // Browser back/forward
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
    const url = new URL(window.location.href);
    const hasSearchParam = url.searchParams.has('search');
    const hasPageParam = url.searchParams.has('page');

    if (hasSearchParam || hasPageParam) {
      const cleanUrl = new URL(window.location.href);
      cleanUrl.searchParams.delete('search');
      cleanUrl.searchParams.delete('page');

      window.history.replaceState({}, '', cleanUrl.toString());
      $('#globalSearchInput').val('');
    }

    initializeEndorsementPage();
  });
</script>

</html>