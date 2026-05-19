<!-- Incoming Communication Specific JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>

<script>
  // Pass PHP data to JavaScript
  const historyData = <?php echo json_encode($histories); ?>;

  // Make it globally available
  window.historyData = historyData;

  // Debug log to verify data
  console.log('History data loaded:', window.historyData);

  // Toast notification function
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

  // Helper function to convert 12-hour time to 24-hour format for sorting
  function convertTimeTo24Hour(timeStr) {
    if (!timeStr) return 0;

    // Remove any extra spaces
    timeStr = timeStr.trim();

    // If already in 24-hour format or empty, return as number
    if (!timeStr.includes('AM') && !timeStr.includes('PM')) {
      const parts = timeStr.split(':');
      if (parts.length >= 2) {
        return parseInt(parts[0]) * 60 + parseInt(parts[1] || 0);
      }
      return 0;
    }

    // Parse 12-hour format like "9:30 AM" or "2:00 PM"
    const match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
    if (!match) return 0;

    let hour = parseInt(match[1]);
    const minute = parseInt(match[2]);
    const period = match[3].toUpperCase();

    // Convert to 24-hour format
    if (period === 'PM' && hour < 12) hour += 12;
    if (period === 'AM' && hour === 12) hour = 0;

    // Return total minutes for sorting
    return hour * 60 + minute;
  }

  // Helper function to convert time format for backend - UPDATED
  function formatTimeForBackend(timeStr) {
    if (!timeStr) return '';

    console.log("Formatting time for backend:", timeStr); // Debug log

    // If already in 24-hour format (HH:MM:00), return as is
    if (timeStr.includes(':') && timeStr.split(':').length === 3) {
      return timeStr;
    }

    // Convert "09:30 AM" or "09:30 AM" to "09:30:00"
    const match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
    if (!match) {
      console.log("No AM/PM match found, returning as-is:", timeStr);
      return timeStr;
    }

    let hour = parseInt(match[1]);
    const minute = match[2];
    const period = match[3].toUpperCase();

    if (period === 'PM' && hour < 12) hour += 12;
    if (period === 'AM' && hour === 12) hour = 0;

    const result = `${hour.toString().padStart(2, '0')}:${minute}:00`;
    console.log("Converted time:", result);
    return result;
  }

  // Function to convert 24-hour time to 12-hour format
  function formatTimeTo12Hour(timeStr) {
    if (!timeStr) return '';

    // If already in 12-hour format, return as is
    if (timeStr.includes('AM') || timeStr.includes('PM')) {
      return timeStr;
    }

    // Convert "09:30:00" to "09:30 AM"
    const parts = timeStr.split(':');
    if (parts.length < 2) return timeStr;

    let hour = parseInt(parts[0]);
    const minute = parts[1];
    const period = hour >= 12 ? 'PM' : 'AM';
    hour = hour % 12 || 12;

    return `${hour.toString()}:${minute} ${period}`;
  }

  // Function to add new row to DataTable without reloading
  function addNewRowToTable(newItemData) {
    if (!window.communicationDataTable) return;

    // Determine if this is a deleted item
    const isDeleted = newItemData.is_deleted || 0;

    // Create the new row HTML
    const newRow = `
    <tr data-id="${newItemData.id}" data-deleted="${isDeleted}" data-particular="${newItemData.particular || ''}" class="table-fade-in">
      <td class="date-received">${newItemData.date_received || ''}</td>
      <td class="time-received">${newItemData.time_received.toUpperCase() || ''}</td>
      <td class="receiver">${newItemData.receiver || 'Received'}</td>
      <td class="reference-code">${newItemData.reference_code || ''}</td>
      <td class="document-type">${newItemData.document_type || ''}</td>
      <td class="office">${newItemData.office || ''}</td>
      <td class="particular">${newItemData.particular || ''}</td>
      <td class="file-copy">${newItemData.file_copy == '1' ? 'YES' : 'NO'}</td>
      <td class="action-taken">${newItemData.action_taken || 'Pending'}</td>
      <td>
        <div class="doc-info-buttons">
          <button class="btn btn-view btn-sm btn-transition" data-id="${newItemData.id}">
            <i class="fas fa-eye"></i> View
          </button>
          ${isDeleted == '0' ? `<button class="btn btn-update btn-sm btn-transition" data-id="${newItemData.id}">
            <i class="fas fa-edit"></i> Update
          </button>` : ''}
        </div>
      </td>
      <td>
        ${isDeleted == '1' ? `<button class="btn btn-restore btn-sm btn-transition" data-id="${newItemData.id}">
          <i class="fas fa-undo"></i>
        </button>` : `<button class="btn btn-delete btn-sm btn-transition" data-id="${newItemData.id}">
          <i class="fas fa-trash"></i>
        </button>`}
      </td>
    </tr>
  `;

    // Add the row to DataTable
    window.communicationDataTable.row.add($(newRow)).draw(false);

    // Animate the new row
    setTimeout(() => {
      const addedRow = window.communicationDataTable.rows().nodes().to$().last();
      addedRow.addClass('table-fade-in');

      // Re-attach event handlers to the new row
      attachRowEventHandlers();
    }, 50);
  }

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // View button handler
    $("#incomingCommunicationTable").off('click', '.btn-view').on("click", ".btn-view", function(e) {
      e.preventDefault();
      const itemId = $(this).data('id');

      // Show loading overlay
      const loadingOverlay = $('<div class="loading-overlay">')
        .css({
          position: 'fixed',
          top: 0,
          left: 0,
          width: '100%',
          height: '100%',
          backgroundColor: 'rgba(255, 255, 255, 0.8)',
          zIndex: 9999,
          display: 'flex',
          alignItems: 'center',
          justifyContent: 'center'
        })
        .html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>')
        .appendTo('body');

      // Load the history modal via AJAX
      $.ajax({
        url: '/communication-history',
        type: 'GET',
        data: {
          id: itemId
        },
        success: function(response) {
          loadingOverlay.remove();

          // Inject the modal HTML
          $('#historyModalContainer').html(response);

          // Show the modal
          $('#historyModal').modal({
            backdrop: 'static',
            keyboard: false
          });
        },
        error: function(xhr, status, error) {
          loadingOverlay.remove();
          console.error('Error loading history:', error);

          // Show error message
          showToast('error', 'Failed to load communication history.');
        }
      });
    });

    // Update button handler (only for non-deleted items)
    $("#incomingCommunicationTable").off('click', '.btn-update').on("click", ".btn-update", function() {
      const itemId = $(this).data('id');
      const row = $(this).closest("tr");

      // Get the row data from table cells
      const rowData = {
        id: itemId,
        date_created: row.find(".date-received").text().trim() + ' ' + row.find(".time-received").text().trim(),
        receiver: row.find(".receiver").text().trim(),
        reference_code: row.find(".reference-code").text().trim(),
        document_type: row.find(".document-type").text().trim(),
        office: row.find(".office").text().trim(),
        particular: row.find(".particular").text().trim(),
        action_taken: row.find(".action-taken").text().trim(),
        comment: "" // Comment not shown in table, will be fetched if needed
      };

      // Open update modal with row data
      openUpdateModal(rowData, row[0]);
    });

    // Delete button handler
    $("#incomingCommunicationTable").off('click', '.btn-delete').on("click", ".btn-delete", function() {
      const itemId = $(this).data('id');
      const row = $(this).closest("tr");
      const referenceCode = row.find(".reference-code").text();
      const particular = row.find(".particular").text();

      // Store row element for removal
      deleteRowElement = row[0];

      // Open delete confirmation modal
      openDeleteConfirmModal(itemId, referenceCode, particular);
    });

    // Restore button handler
    $("#incomingCommunicationTable").off('click', '.btn-restore').on("click", ".btn-restore", function() {
      const itemId = $(this).data('id');
      const row = $(this).closest("tr");
      const referenceCode = row.find(".reference-code").text();
      const particular = row.find(".particular").text();

      // Store row element for update
      restoreRowElement = row[0];

      // Open restore confirmation modal
      openRestoreConfirmModal(itemId, referenceCode, particular);
    });
  }

  // Function to open edit particular modal
  function openEditParticularModal(commId, currentParticular) {
    // Set values in the modal
    $('#editParticularCommId').val(commId);
    $('#editParticularHistoryId').val(commId);
    $('#editParticularText').val(currentParticular);

    // Remove any validation classes
    $('#editParticularText').removeClass('is-invalid');

    // Reset button state
    const saveBtn = $('#saveParticularBtn');
    saveBtn.removeClass("btn-loading");
    saveBtn.prop("disabled", false);
    saveBtn.find(".btn-text").show();
    saveBtn.find(".spinner-border").hide();

    // Convert to uppercase as user types
    $('#editParticularText').off('input').on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);

      // Remove invalid class if there's content
      if ($(this).val().trim()) {
        $(this).removeClass('is-invalid');
      }
    });

    // Show the modal
    $('#editParticularModal').modal({
      backdrop: "static",
      keyboard: false,
    });

    // Focus on the textarea after modal is shown
    setTimeout(() => {
      $('#editParticularText').focus();
    }, 300);
  }

  // Function to close edit particular modal
  function closeEditParticularModal() {
    const modal = $('#editParticularModal');
    const backdrop = $('.modal-backdrop');

    // Add closing animation
    modal.addClass("closing");
    backdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      modal.modal("hide");

      // Remove closing classes after hiding
      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");

        // Clear form
        $('#editParticularForm')[0].reset();
      }, 300);
    }, 200);
  }

  // Function to open edit file copy modal
  function openEditFileCopyModal(commId, currentValue) {
    // Set values in the modal
    $('#editFileCopyCommId').val(commId);
    $('#editFileCopyValue').val(currentValue);

    // Remove any validation classes
    $('#editFileCopyValue').removeClass('is-invalid');

    // Reset button state
    const saveBtn = $('#saveFileCopyBtn');
    saveBtn.removeClass("btn-loading");
    saveBtn.prop("disabled", false);
    saveBtn.find(".btn-text").show();
    saveBtn.find(".spinner-border").hide();

    // Show the modal
    $('#editFileCopyModal').modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  // Function to close edit file copy modal
  function closeEditFileCopyModal() {
    const modal = $('#editFileCopyModal');
    const backdrop = $('.modal-backdrop');

    // Add closing animation
    modal.addClass("closing");
    backdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      modal.modal("hide");

      // Remove closing classes after hiding
      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");

        // Clear form
        $('#editFileCopyForm')[0].reset();
      }, 300);
    }, 200);
  }

  function updateTableRow(rowElement, updatedData) {
    // Update ONLY the Action Taken column
    const row = $(rowElement);

    // Update only the Action Taken cell
    row.find('.action-taken').text(updatedData.action_taken || 'Pending');

    // If using DataTables, you might need to redraw
    if (window.communicationDataTable) {
      window.communicationDataTable.draw(false);
    }
  }

  // Function to smoothly update table with new data
  function updateTableWithAnimation(newData, showDeleted) {
    if (!window.communicationDataTable) return;

    const table = window.communicationDataTable;
    const tbody = $('#incomingCommunicationTable tbody');
    const tableContainer = $('.table-responsive');

    // Add loading overlay
    const loadingOverlay = $('<div class="table-loading-overlay">')
      .html(`
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading communication data...</div>
      `)
      .appendTo(tableContainer);

    // Show loading overlay with animation
    setTimeout(() => {
      loadingOverlay.addClass('active');
    }, 10);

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
        // Parse date and time
        const dateReceived = item.date_created ? item.date_created.substring(0, 10) : '';
        const timeReceived = item.date_created ? item.date_created.substring(11, 8).toUpperCase() : '';

        // Create row HTML
        const rowHtml = `
          <tr data-id="${item.id}" data-deleted="${item.is_deleted}" data-particular="${item.particular || ''}" class="table-fade-in" style="animation-delay: ${index * 0.05}s">
            <td class="date-received">${dateReceived}</td>
            <td class="time-received">${timeReceived}</td>
            <td class="receiver">${item.receiver || 'Received'}</td>
            <td class="reference-code">${item.reference_code || ''}</td>
            <td class="document-type">${item.document_type || ''}</td>
            <td class="office">${item.office || ''}</td>
            <td class="particular">${item.particular || ''}</td>
            <td class="file-copy">${item.file_copy == '1' ? 'YES' : 'NO'}</td>
            <td class="action-taken">${item.action_taken || 'Pending'}</td>
            <td>
              <div class="doc-info-buttons">
                <button class="btn btn-view btn-sm btn-transition" data-id="${item.id}">
                  <i class="fas fa-eye"></i> View
                </button>
                ${item.is_deleted == '0' ? `<button class="btn btn-update btn-sm btn-transition" data-id="${item.id}">
                  <i class="fas fa-edit"></i> Update
                </button>` : ''}
              </div>
            </td>
            <td>
              ${item.is_deleted == '1' ? `<button class="btn btn-restore btn-sm btn-transition" data-id="${item.id}">
                <i class="fas fa-undo"></i>
              </button>` : `<button class="btn btn-delete btn-sm btn-transition" data-id="${item.id}">
                <i class="fas fa-trash"></i>
              </button>`}
            </td>
          </tr>
        `;

        // Add row to DataTable
        table.row.add($(rowHtml));
      });

      // Draw the table without resetting pagination
      table.draw(false);

      // Remove loading overlay
      setTimeout(() => {
        loadingOverlay.removeClass('active');
        setTimeout(() => {
          loadingOverlay.remove();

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
        }, 300);
      }, 500);
    }, 400);
  }

  // Function to fetch data via AJAX
  function fetchCommunicationData(showDeleted) {
    return new Promise((resolve, reject) => {
      $.ajax({
        url: window.location.pathname,
        type: 'GET',
        data: showDeleted ? {
          show_deleted: '1'
        } : {},
        dataType: 'html',
        beforeSend: function() {
          // Add shimmer effect to table
          $('#incomingCommunicationTable').addClass('table-refreshing');
        },
        success: function(response) {
          // Parse the response to extract table data
          const parser = new DOMParser();
          const doc = parser.parseFromString(response, 'text/html');
          const rows = doc.querySelectorAll('#incomingCommunicationTable tbody tr');

          const data = Array.from(rows).map(row => {
            return {
              id: row.getAttribute('data-id'),
              date_created: row.querySelector('.date-received')?.textContent + ' ' + row.querySelector('.time-received')?.textContent,
              receiver: row.querySelector('.receiver')?.textContent,
              reference_code: row.querySelector('.reference-code')?.textContent,
              document_type: row.querySelector('.document-type')?.textContent,
              office: row.querySelector('.office')?.textContent,
              particular: row.querySelector('.particular')?.textContent,
              file_copy: row.querySelector('.file-copy')?.textContent === 'YES' ? '1' : '0',
              action_taken: row.querySelector('.action-taken')?.textContent,
              is_deleted: row.getAttribute('data-deleted')
            };
          });

          // Remove shimmer effect
          $('#incomingCommunicationTable').removeClass('table-refreshing');

          resolve(data);
        },
        error: function(xhr, status, error) {
          // Remove shimmer effect on error
          $('#incomingCommunicationTable').removeClass('table-refreshing');
          reject(error);
        }
      });
    });
  }

  // Store original row state before deletion/restoration
  const rowOriginalStates = new Map();

  // Function to store original row state
  function storeOriginalRowState(rowElement) {
    const row = $(rowElement);
    const rowId = row.data('id');
    const originalState = {
      id: rowId,
      is_deleted: row.data('deleted'),
      html: row.html(),
      action_taken: row.find('.action-taken').text(),
      has_update_button: row.find('.btn-update').length > 0,
      button_type: row.find('.btn-delete').length > 0 ? 'delete' : 'restore'
    };

    rowOriginalStates.set(rowId, originalState);
    console.log('Stored original state for row:', rowId, originalState);
  }

  // Function to revert row to original state
  function revertRowToOriginalState(rowElement) {
    const row = $(rowElement);
    const rowId = row.data('id');

    if (rowOriginalStates.has(rowId)) {
      const originalState = rowOriginalStates.get(rowId);

      // Add fade out animation
      row.addClass('table-fade-out');

      setTimeout(() => {
        // Restore original HTML
        row.html(originalState.html);

        // Restore data attributes
        row.attr('data-deleted', originalState.is_deleted);

        // Restore styling based on deleted status
        if (originalState.is_deleted == '1') {
          row.css('background-color', 'rgba(220, 53, 69, 0.05)');
          row.css('opacity', '0.7');
        } else {
          row.css('background-color', '');
          row.css('opacity', '');
        }

        // Remove fade out and add fade in animation
        row.removeClass('table-fade-out');
        row.addClass('table-fade-in');

        // Re-attach event handlers
        attachRowEventHandlers();
        console.log('Reverted row to original state:', rowId);

        // Remove from storage
        rowOriginalStates.delete(rowId);
      }, 300);
    }
  }

  // Enhanced toggle functionality with animations
  function initializeToggle() {
    const toggleSwitch = $("#showDeletedToggle");
    const toggleContainer = $(".deleted-toggle-container");
    const toggleLabel = $(".toggle-label");

    if (toggleSwitch.length === 0) return;

    toggleSwitch.on("change", function() {
      const showDeleted = $(this).is(':checked');
      const isAdmin = <?php echo json_encode($isAdmin); ?>;

      if (!isAdmin) return;

      // Disable toggle during loading
      toggleSwitch.prop('disabled', true);
      toggleContainer.addClass('loading');
      toggleSwitch.parent().addClass('loading');

      // Update label text
      const originalText = toggleLabel.text();
      toggleLabel.text(showDeleted ? "Loading deleted..." : "Loading active...");

      // Store current state for potential rollback
      const previousState = !showDeleted;

      // Fetch new data
      fetchCommunicationData(showDeleted)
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

          // Re-enable toggle with animation
          setTimeout(() => {
            toggleSwitch.prop('disabled', false);
            toggleContainer.removeClass('loading');
            toggleSwitch.parent().removeClass('loading');
            toggleLabel.text(showDeleted ? "Hide Deleted" : "Show Deleted");
          }, 600);
        })
        .catch(error => {
          console.error('Error fetching data:', error);

          // Revert toggle state with animation
          toggleSwitch.prop('checked', previousState);
          toggleContainer.addClass('error');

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

  // Custom Timepicker Functionality - FIXED VERSION
  function initializeTimepicker() {
    const timeInput = $("#timeReceived");
    const timepickerDropdown = $("#timepickerDropdown");
    const timepickerOptions = $("#timepickerOptions");

    // Generate time options (every 15 minutes from 8:00 AM to 5:00 PM)
    const times = [];
    for (let hour = 8; hour <= 17; hour++) {
      for (let minute = 0; minute < 60; minute += 15) {
        const displayHour = hour > 12 ? hour - 12 : hour;
        const period = hour >= 12 ? "PM" : "AM";
        const displayMinute = minute.toString().padStart(2, "0");
        const timeValue = `${displayHour}:${displayMinute} ${period}`;
        times.push(timeValue);
      }
    }

    // Add additional common times
    const commonTimes = [];

    // Combine and remove duplicates
    const allTimes = [...new Set([...times, ...commonTimes])];

    // Sort times properly
    allTimes.sort((a, b) => {
      const getTimeValue = (timeStr) => {
        const match = timeStr.match(/(\d+):(\d+) (\w+)/);
        let hour = parseInt(match[1]);
        const minute = parseInt(match[2]);
        const period = match[3];

        if (period === "PM" && hour !== 12) hour += 12;
        if (period === "AM" && hour === 12) hour = 0;

        return hour * 60 + minute;
      };

      return getTimeValue(a) - getTimeValue(b);
    });

    // Clear and populate time options
    timepickerOptions.empty();
    allTimes.forEach((time) => {
      const option = $("<div>").addClass("timepicker-option").text(time);
      option.data("value", time);
      timepickerOptions.append(option);
    });

    // Show/hide dropdown on focus/blur
    timeInput.on("focus", function() {
      timepickerDropdown.addClass("show");
    });

    // Handle time selection
    timepickerOptions.on("click", ".timepicker-option", function() {
      const selectedTime = $(this).data("value");
      timeInput.val(selectedTime);
      timepickerDropdown.removeClass("show");
      timeInput.removeClass("is-invalid");
    });

    // Filter time options based on input
    timeInput.on("input", function() {
      const searchValue = this.value.toLowerCase();
      const allOptions = timepickerOptions.find(".timepicker-option");

      allOptions.each(function() {
        const optionText = $(this).text().toLowerCase();
        if (optionText.includes(searchValue)) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    });

    // Handle keyboard navigation
    timeInput.on("keydown", function(e) {
      const allOptions = timepickerOptions.find(
        ".timepicker-option:visible"
      );
      const currentActive = timepickerOptions.find(
        ".timepicker-option.active"
      );
      let currentIndex = currentActive.index();

      if (e.key === "ArrowDown") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex < allOptions.length - 1) {
          currentIndex++;
        } else {
          currentIndex = 0;
        }

        const nextOption = allOptions.eq(currentIndex);
        nextOption.addClass("active");
        nextOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex > 0) {
          currentIndex--;
        } else {
          currentIndex = allOptions.length - 1;
        }

        const prevOption = allOptions.eq(currentIndex);
        prevOption.addClass("active");
        prevOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          const selectedTime = currentActive.data("value");
          timeInput.val(selectedTime);
          timepickerDropdown.removeClass("show");
          timeInput.removeClass("is-invalid");
        }
      } else if (e.key === "Escape") {
        timepickerDropdown.removeClass("show");
      }
    });

    // Close dropdown when clicking outside
    $(document).on("click", function(e) {
      if (!$(e.target).closest(".timepicker-wrapper").length) {
        timepickerDropdown.removeClass("show");
      }
    });

    // Set current time as default
    const now = new Date();
    const hours = now.getHours();
    const minutes = now.getMinutes();
    const roundedMinutes = Math.round(minutes / 15) * 15;
    const displayHour = hours > 12 ? hours - 12 : hours === 0 ? 12 : hours;
    const period = hours >= 12 ? "PM" : "AM";
    const displayMinute = roundedMinutes.toString().padStart(2, "0");
    const defaultTime = `${displayHour}:${displayMinute} ${period}`;

    // Check if default time exists in options, otherwise use closest
    if (allTimes.includes(defaultTime)) {
      timeInput.val(defaultTime);
    } else {
      // Find closest time
      const closestTime = allTimes.reduce((prev, curr) => {
        const getTimeValue = (timeStr) => {
          const match = timeStr.match(/(\d+):(\d+) (\w+)/);
          let hour = parseInt(match[1]);
          const minute = parseInt(match[2]);
          const period = match[3];

          if (period === "PM" && hour !== 12) hour += 12;
          if (period === "AM" && hour === 12) hour = 0;

          return hour * 60 + minute;
        };

        const defaultVal = getTimeValue(defaultTime);
        const prevDiff = Math.abs(getTimeValue(prev) - defaultVal);
        const currDiff = Math.abs(getTimeValue(curr) - defaultVal);

        return currDiff < prevDiff ? curr : prev;
      });

      timeInput.val(closestTime);
    }
  }

  // Function to initialize update modal timepicker - FIXED VERSION
  function initializeUpdateTimepicker() {
    const timeInput = $("#updateTimeReceived");
    const timepickerDropdown = $("#updateTimepickerDropdown");
    const timepickerOptions = $("#updateTimepickerOptions");

    // Generate time options (every 15 minutes from 8:00 AM to 5:00 PM)
    const times = [];
    for (let hour = 8; hour <= 17; hour++) {
      for (let minute = 0; minute < 60; minute += 15) {
        const displayHour = hour > 12 ? hour - 12 : hour;
        const period = hour >= 12 ? "PM" : "AM";
        const displayMinute = minute.toString().padStart(2, "0");
        const timeValue = `${displayHour}:${displayMinute} ${period}`;
        times.push(timeValue);
      }
    }

    // Add additional common times
    const commonTimes = [];

    // Combine and remove duplicates
    const allTimes = [...new Set([...times, ...commonTimes])];

    // Sort times properly
    allTimes.sort((a, b) => {
      const getTimeValue = (timeStr) => {
        const match = timeStr.match(/(\d+):(\d+) (\w+)/);
        let hour = parseInt(match[1]);
        const minute = parseInt(match[2]);
        const period = match[3];

        if (period === "PM" && hour !== 12) hour += 12;
        if (period === "AM" && hour === 12) hour = 0;

        return hour * 60 + minute;
      };

      return getTimeValue(a) - getTimeValue(b);
    });

    // Clear and populate time options
    timepickerOptions.empty();
    allTimes.forEach((time) => {
      const option = $("<div>").addClass("timepicker-option").text(time);
      option.data("value", time);
      timepickerOptions.append(option);
    });

    // Show/hide dropdown on focus/blur
    timeInput.on("focus", function() {
      timepickerDropdown.addClass("show");
    });

    // Handle time selection
    timepickerOptions.on("click", ".timepicker-option", function() {
      const selectedTime = $(this).data("value");
      timeInput.val(selectedTime);
      timepickerDropdown.removeClass("show");
      timeInput.removeClass("is-invalid");
    });

    // Filter time options based on input
    timeInput.on("input", function() {
      const searchValue = this.value.toLowerCase();
      const allOptions = timepickerOptions.find(".timepicker-option");

      allOptions.each(function() {
        const optionText = $(this).text().toLowerCase();
        if (optionText.includes(searchValue)) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    });

    // Handle keyboard navigation
    timeInput.on("keydown", function(e) {
      const allOptions = timepickerOptions.find(
        ".timepicker-option:visible"
      );
      const currentActive = timepickerOptions.find(
        ".timepicker-option.active"
      );
      let currentIndex = currentActive.index();

      if (e.key === "ArrowDown") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex < allOptions.length - 1) {
          currentIndex++;
        } else {
          currentIndex = 0;
        }

        const nextOption = allOptions.eq(currentIndex);
        nextOption.addClass("active");
        nextOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex > 0) {
          currentIndex--;
        } else {
          currentIndex = allOptions.length - 1;
        }

        const prevOption = allOptions.eq(currentIndex);
        prevOption.addClass("active");
        prevOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          const selectedTime = currentActive.data("value");
          timeInput.val(selectedTime);
          timepickerDropdown.removeClass("show");
          timeInput.removeClass("is-invalid");
        }
      } else if (e.key === "Escape") {
        timepickerDropdown.removeClass("show");
      }
    });

    // Close dropdown when clicking outside
    $(document).on("click", function(e) {
      if (!$(e.target).closest(".timepicker-wrapper").length) {
        timepickerDropdown.removeClass("show");
      }
    });
  }

  // Custom dropdown functionality for Received/Created field (CREATE MODAL)
  function initializeCreateCustomDropdown() {
    const inputField = $("#receivedCreated");
    const dropdown = $("#receivedCreatedDropdown");
    const options = dropdown.find(".custom-dropdown-option");

    // Show dropdown on focus
    inputField.on("focus", function() {
      dropdown.addClass("show");
    });

    // Handle option selection
    options.on("click", function() {
      const selectedValue = $(this).data("value");
      inputField.val(selectedValue);
      dropdown.removeClass("show");
      inputField.removeClass("is-invalid");
    });

    // Filter options based on input
    inputField.on("input", function() {
      const searchValue = this.value.toLowerCase();

      options.each(function() {
        const optionText = $(this).text().toLowerCase();
        if (optionText.includes(searchValue)) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });

      // Show dropdown if there are matching options
      const visibleOptions = options.filter(":visible");
      if (visibleOptions.length > 0) {
        dropdown.addClass("show");
      } else {
        dropdown.removeClass("show");
      }
    });

    // Handle keyboard navigation
    inputField.on("keydown", function(e) {
      const visibleOptions = dropdown.find(".custom-dropdown-option:visible");
      const currentActive = dropdown.find(".custom-dropdown-option.active");
      let currentIndex = currentActive.index();

      if (e.key === "ArrowDown") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex < visibleOptions.length - 1) {
          currentIndex++;
        } else {
          currentIndex = 0;
        }

        const nextOption = visibleOptions.eq(currentIndex);
        nextOption.addClass("active");
        nextOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex > 0) {
          currentIndex--;
        } else {
          currentIndex = visibleOptions.length - 1;
        }

        const prevOption = visibleOptions.eq(currentIndex);
        prevOption.addClass("active");
        prevOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          const selectedValue = currentActive.data("value");
          inputField.val(selectedValue);
          dropdown.removeClass("show");
          inputField.removeClass("is-invalid");
        }
      } else if (e.key === "Escape") {
        dropdown.removeClass("show");
      }
    });

    // Close dropdown when clicking outside
    $(document).on("click", function(e) {
      if (!$(e.target).closest(".custom-dropdown-wrapper").length) {
        dropdown.removeClass("show");
      }
    });
  }

  // Custom dropdown functionality for Received/Created field (UPDATE MODAL)
  function initializeUpdateCustomDropdown() {
    const inputField = $("#updateReceivedCreated");
    const dropdown = $("#updateReceivedCreatedDropdown");
    const options = dropdown.find(".custom-dropdown-option");

    // Show dropdown on focus
    inputField.on("focus", function() {
      dropdown.addClass("show");
    });

    // Handle option selection
    options.on("click", function() {
      const selectedValue = $(this).data("value");
      inputField.val(selectedValue);
      dropdown.removeClass("show");
      inputField.removeClass("is-invalid");
    });

    // Filter options based on input
    inputField.on("input", function() {
      const searchValue = this.value.toLowerCase();

      options.each(function() {
        const optionText = $(this).text().toLowerCase();
        if (optionText.includes(searchValue)) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });

      // Show dropdown if there are matching options
      const visibleOptions = options.filter(":visible");
      if (visibleOptions.length > 0) {
        dropdown.addClass("show");
      } else {
        dropdown.removeClass("show");
      }
    });

    // Handle keyboard navigation
    inputField.on("keydown", function(e) {
      const visibleOptions = dropdown.find(".custom-dropdown-option:visible");
      const currentActive = dropdown.find(".custom-dropdown-option.active");
      let currentIndex = currentActive.index();

      if (e.key === "ArrowDown") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex < visibleOptions.length - 1) {
          currentIndex++;
        } else {
          currentIndex = 0;
        }

        const nextOption = visibleOptions.eq(currentIndex);
        nextOption.addClass("active");
        nextOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        if (currentIndex > 0) {
          currentIndex--;
        } else {
          currentIndex = visibleOptions.length - 1;
        }

        const prevOption = visibleOptions.eq(currentIndex);
        prevOption.addClass("active");
        prevOption[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          const selectedValue = currentActive.data("value");
          inputField.val(selectedValue);
          dropdown.removeClass("show");
          inputField.removeClass("is-invalid");
        }
      } else if (e.key === "Escape") {
        dropdown.removeClass("show");
      }
    });

    // Close dropdown when clicking outside
    $(document).on("click", function(e) {
      if (!$(e.target).closest(".custom-dropdown-wrapper").length) {
        dropdown.removeClass("show");
      }
    });
  }

  // Function to open update modal with row data
  function openUpdateModal(rowData, rowElement) {
    // Parse date and time from date_created field
    const dateTime = rowData.date_created.split(' ');
    const dateReceived = dateTime[0] || '';
    const timeReceived = dateTime[1] || '';

    // Convert time format if needed (e.g., "08:00:00" to "08:00 AM")
    let formattedTime = formatTimeTo12Hour(timeReceived);

    // Store the row data for later use
    window.currentUpdateRow = {
      id: rowData.id,
      element: rowElement,
      originalData: rowData,
    };

    // Populate ONLY the required fields (Particular, Date Received, Time Received/Transmitted)
    $("#updateRowId").val(rowData.id);
    $("#updateParticular").val(rowData.particular || "");
    $("#updateDateReceived").val(dateReceived || "");
    $("#updateTimeReceived").val(formattedTime || "");

    // REMOVE VALUES FROM ALL OTHER FIELDS (as requested)
    $("#updateReceivedCreated").val("");
    $("#updateReferenceCode").val("");
    $("#updateDocumentType").val("");
    $("#updateOffice").val("");
    $("#updateActionTaken").val("");
    $("#updateComment").val("");

    // Initialize datepicker
    $("#updateDateReceived")
      .datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "yy-mm-dd",
        constrainInput: true,
        beforeShow: function(input, inst) {
          setTimeout(function() {
            inst.dpDiv.css({
              "margin-top": "2px",
              "z-index": "1060",
            });
          }, 0);
        },
      })
      .datepicker("setDate", dateReceived || new Date());

    // Initialize timepicker and custom dropdown
    initializeUpdateTimepicker();
    initializeUpdateCustomDropdown();

    // Convert all text inputs to uppercase as user types (except date, time, and dropdown)
    $("#updateItemModal input[type='text']:not(#updateDateReceived):not(#updateTimeReceived):not(#updateReceivedCreated), #updateItemModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    // Show the modal
    $("#updateItemModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  // Function to close update modal with animation
  function closeUpdateModalWithAnimation() {
    const modal = $("#updateItemModal");
    const modalDialog = modal.find(".modal-dialog");
    const backdrop = $(".modal-backdrop");

    // Add closing animation classes
    modal.addClass("closing");
    backdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      modal.modal("hide");

      // Remove closing classes after hiding
      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");

        // Clear stored row data
        window.currentUpdateRow = null;
      }, 300);
    }, 200);
  }

  // Function to close delete confirmation modal with animation
  function closeDeleteModalWithAnimation() {
    const deleteModal = $("#deleteConfirmModal");
    const deleteModalDialog = deleteModal.find(".modal-dialog");
    const deleteBackdrop = $(".modal-backdrop");

    // Restore body scrolling on mobile
    if (window.innerWidth <= 768) {
      $("body").css("overflow", "");
    }

    // Add closing animation classes
    deleteModal.addClass("closing");
    deleteBackdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      deleteModal.modal("hide");

      // Remove closing classes after hanging
      setTimeout(() => {
        deleteModal.removeClass("closing");
        deleteBackdrop.removeClass("closing");

        // Reset delete variables
        itemToDelete = null;
        deleteRowElement = null;
      }, 300);
    }, 200);
  }

  // Function to close restore confirmation modal with animation
  function closeRestoreModalWithAnimation() {
    const restoreModal = $("#restoreConfirmModal");
    const restoreBackdrop = $(".modal-backdrop");

    // Restore body scrolling on mobile
    if (window.innerWidth <= 768) {
      $("body").css("overflow", "");
    }

    // Add closing animation classes
    restoreModal.addClass("closing");
    restoreBackdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      restoreModal.modal("hide");

      // Remove closing classes after hanging
      setTimeout(() => {
        restoreModal.removeClass("closing");
        restoreBackdrop.removeClass("closing");

        // Reset restore variables
        itemToRestore = null;
        restoreRowElement = null;
      }, 300);
    }, 200);
  }

  // Initialize update modal when shown
  $("#updateItemModal").on("show.bs.modal", function() {
    // Reset validation classes
    $("#updateItemForm").find(".form-control").removeClass("is-invalid");

    // Reset submit button to enable it again
    const submitBtn = $("#updateSubmitBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  // Handle update modal hidden event
  $("#updateItemModal").on("hidden.bs.modal", function() {
    // Destroy datepicker to prevent conflicts
    $("#updateDateReceived").datepicker("destroy");

    // Clean up timepicker
    $("#updateTimeReceived").off("focus input keydown");
    $("#updateTimepickerOptions").off("click");
    $(document).off("click.updateTimepicker");

    // Clean up custom dropdown
    $("#updateReceivedCreated").off("focus input keydown");
    $("#updateReceivedCreatedDropdown .custom-dropdown-option").off("click");
    $(document).off("click.customDropdown");

    // Remove uppercase conversion handlers
    $("#updateItemModal input[type='text'], #updateItemModal textarea").off('input');
  });

  // Handle update modal close button clicks
  $("#updateModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  $("#updateModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  // Update form submission - FIXED VERSION WITH SINGLE CLICK PROTECTION
  $("#updateItemForm").on("submit", function(e) {
    e.preventDefault();

    // Check if button is already disabled (prevent multiple submissions)
    const submitBtn = $("#updateSubmitBtn");
    if (submitBtn.prop("disabled")) {
      return;
    }

    // Validate form - only validate required fields
    let isValid = true;
    const requiredFields = [
      "#updateDateReceived",
      "#updateTimeReceived",
      "#updateParticular"
    ];

    // Check each required field
    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    // Validate time format
    const timeField = $("#updateTimeReceived");
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if (timeField.val() && !timePattern.test(timeField.val())) {
      timeField.addClass("is-invalid");
      isValid = false;
    }

    // Validate date format
    const dateField = $("#updateDateReceived");
    const datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    // Disable the button to prevent multiple clicks
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    // Debug: Log the time being sent
    const timeValue = $("#updateTimeReceived").val();
    const formattedTime = formatTimeForBackend(timeValue);
    console.log("Time value from form:", timeValue);
    console.log("Formatted time for backend:", formattedTime);

    // Prepare form data - convert all text fields to uppercase before sending
    const formData = {
      id: $("#updateRowId").val(),
      user_id: $("#updateUserId").val(),

      // Communication table fields - convert text fields to uppercase
      date_created: $("#updateDateReceived").val() + ' ' + formattedTime,
      receiver: $("#updateReceivedCreated").val().toUpperCase(), // Convert to uppercase
      reference_code: $("#updateReferenceCode").val().toUpperCase(), // Convert to uppercase
      document_type: $("#updateDocumentType").val().toUpperCase(), // Convert to uppercase
      office: $("#updateOffice").val().toUpperCase(), // Convert to uppercase
      particular: $("#updateParticular").val().toUpperCase(), // Convert to uppercase
      comment: $("#updateComment").val().toUpperCase(), // Convert to uppercase
      action_taken: ($("#updateActionTaken").val() || 'Pending').toUpperCase(), // Convert to uppercase
      user: '<?php echo ($_SESSION["user"]["first_name"] ?? "") . " " . ($_SESSION["user"]["last_name"] ?? ""); ?>',

      // History table fields (required by your backend)
      date_processed: $("#updateDateReceived").val(),
      time_processed: formattedTime,
      received_by: $("#updateReceivedCreated").val().toUpperCase(), // Convert to uppercase
      action_taken: ($("#updateActionTaken").val() || 'Updated').toUpperCase(), // Convert to uppercase
    };

    console.log("Form data being sent:", formData); // Debug log

    // Submit the form via AJAX
    $.ajax({
      url: '/communication/update',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        // Close modal
        closeUpdateModalWithAnimation();

        // Show success message
        showToast('success', 'Item updated successfully!');

        // Update ONLY the Action Taken column in the table without reloading the page
        if (window.currentUpdateRow && window.currentUpdateRow.element) {
          // Create updated data object for the table - ONLY with action_taken
          const updatedData = {
            action_taken: response.action_taken
          };

          // Update ONLY the Action Taken column in the table row
          updateTableRow(window.currentUpdateRow.element, updatedData);
        }
      },
      error: function(xhr, status, error) {
        console.error('Update xhr:', xhr.responseText);
        console.error('Update error:', error);

        // Show error message
        showToast('error', 'Error updating item. Please try again.');

        // Reset button state - re-enable the button
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  // Real-time validation for update form fields
  $("#updateItemForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // Time format validation on blur for update form
  $("#updateTimeReceived").on("blur", function() {
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if ($(this).val() && !timePattern.test($(this).val())) {
      $(this).addClass("is-invalid");
      $(this)
        .parent()
        .next(".invalid-feedback")
        .text("Please enter a valid time (e.g., 09:30 AM)");
    } else if ($(this).val()) {
      $(this).removeClass("is-invalid");
    }
  })

  // Modal close with animation function (ENHANCED)
  function closeModalWithAnimation() {
    const modal = $("#createItemModal");
    const modalDialog = modal.find(".modal-dialog");
    const backdrop = $(".modal-backdrop");

    // Add closing animation classes
    modal.addClass("closing");
    backdrop.addClass("closing");

    // Wait for animation to complete, then hide modal
    setTimeout(() => {
      modal.modal("hide");

      // Remove closing classes after hiding
      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");
      }, 300);
    }, 200); // Match this with CSS animation duration
  }

  // Delete Confirmation Modal Functions
  let itemToDelete = null;
  let deleteRowElement = null;

  // Restore Confirmation Modal Functions
  let itemToRestore = null;
  let restoreRowElement = null;

  // Function to open delete confirmation modal
  function openDeleteConfirmModal(itemId, referenceCode, particular) {
    itemToDelete = {
      id: itemId,
      referenceCode: referenceCode,
      particular: particular,
    };

    // Store original row state before deletion

    if (deleteRowElement) {
      storeOriginalRowState(deleteRowElement);
    }

    // Update modal content
    $("#deleteReferenceCode").text(referenceCode);
    $("#deleteItemParticular").text(
      particular || "No description available"
    );
    $("#deleteItemDetails").html(
      `You are about to delete this communication item. This action cannot be undone.`
    );

    // Show modal with animation
    $("#deleteConfirmModal").modal({
      backdrop: "static",
      keyboard: false,
    });

    // Prevent body scrolling on mobile when modal is open
    if (window.innerWidth <= 768) {
      $("body").css("overflow", "hidden");
    }
  }

  // Function to open restore confirmation modal
  function openRestoreConfirmModal(itemId, referenceCode, particular) {
    itemToRestore = {
      id: itemId,
      referenceCode: referenceCode,
      particular: particular,
    };

    // Store original row state before restoration

    if (restoreRowElement) {
      storeOriginalRowState(restoreRowElement);
    }

    // Update modal content
    $("#restoreReferenceCode").text(referenceCode);
    $("#restoreItemParticular").text(
      particular || "No description available"
    );
    $("#restoreItemDetails").html(
      `You are about to restore this communication item. It will appear in the regular list.`
    );

    // Show modal with animation
    $("#restoreConfirmModal").modal({
      backdrop: "static",
      keyboard: false,
    });

    // Prevent body scrolling on mobile when modal is open
    if (window.innerWidth <= 768) {
      $("body").css("overflow", "hidden");
    }
  }

  // Initialize when modal is shown
  $("#createItemModal").on("show.bs.modal", function() {
    // Reset form when modal is about to show
    $("#createItemForm")[0].reset();

    // Remove validation classes
    $("#createItemForm").find(".form-control").removeClass("is-invalid");

    // Reset submit button to enable it again
    const submitBtn = $("#submitItemBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Set today's date as default
    const today = new Date();
    const formattedDate = today.toISOString().split("T")[0]; // YYYY-MM-DD
    $("#dateReceived").val(formattedDate);

    // Set current time as default
    const hours = today.getHours();
    const minutes = today.getMinutes();
    const roundedMinutes = Math.round(minutes / 15) * 15;
    const displayHour = hours > 12 ? hours - 12 : hours === 0 ? 12 : hours;
    const period = hours >= 12 ? "PM" : "AM";
    const displayMinute = roundedMinutes.toString().padStart(2, "0");
    const defaultTime = `${displayHour}:${displayMinute} ${period}`;
    $("#timeReceived").val(defaultTime);

    // Initialize datepicker WITHOUT auto-focus
    $("#dateReceived")
      .datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "yy-mm-dd",
        constrainInput: true,
        beforeShow: function(input, inst) {
          setTimeout(function() {
            inst.dpDiv.css({
              "margin-top": "2px",
              "z-index": "1060",
            });
          }, 0);
        },
      })
      .datepicker("setDate", new Date());

    // Initialize timepicker
    initializeTimepicker();

    // Initialize custom dropdown for Received/Created field
    initializeCreateCustomDropdown();

    // Make all inputs uppercase as user types (except date and time fields)
    $("#createItemModal input[type='text']:not(#dateReceived):not(#timeReceived):not(#receivedCreated), #createItemModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);
    });
  });

  // Handle modal hidden event
  $("#createItemModal").on("hidden.bs.modal", function() {
    // Destroy datepicker to prevent conflicts
    $("#dateReceived").datepicker("destroy");

    // Clean up timepicker (but don't remove all event handlers)
    $("#timeReceived").off("focus input keydown");
    $("#timepickerOptions").off("click");
    $(document).off("click.timepicker");

    // Clean up custom dropdown
    $("#receivedCreated").off("focus input keydown");
    $("#receivedCreatedDropdown .custom-dropdown-option").off("click");
    $(document).off("click.createCustomDropdown");

    // Remove uppercase conversion handlers
    $("#createItemModal input[type='text'], #createItemModal textarea").off('input');
  });

  // Initialize delete modal when shown
  $("#deleteConfirmModal").on("show.bs.modal", function() {
    // Reset button states
    const confirmDeleteBtn = $("#confirmDeleteBtn");
    confirmDeleteBtn.removeClass("btn-loading");
    confirmDeleteBtn.prop("disabled", false);
    confirmDeleteBtn.find(".btn-text").show();
    confirmDeleteBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Adjust modal position for mobile
    if (window.innerWidth <= 576) {
      $(this).find(".modal-dialog").css({
        "margin-top": "20px",
        "margin-bottom": "20px",
      });
    }

    // Disable backdrop click (already done via backdrop: 'static')
    $(this).data("bs.modal")._config.backdrop = "static";
    $(this).data("bs.modal")._config.keyboard = false;
  });

  // Initialize restore modal when shown
  $("#restoreConfirmModal").on("show.bs.modal", function() {
    // Reset button states
    const confirmRestoreBtn = $("#confirmRestoreBtn");
    confirmRestoreBtn.removeClass("btn-loading");
    confirmRestoreBtn.prop("disabled", false);
    confirmRestoreBtn.find(".btn-text").show();
    confirmRestoreBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Adjust modal position for mobile
    if (window.innerWidth <= 576) {
      $(this).find(".modal-dialog").css({
        "margin-top": "20px",
        "margin-bottom": "20px",
      });
    }

    // Disable backdrop click (already done via backdrop: 'static')
    $(this).data("bs.modal")._config.backdrop = "static";
    $(this).data("bs.modal")._config.keyboard = false;
  });

  // Handle delete modal hidden event
  $("#deleteConfirmModal").on("hidden.bs.modal", function() {
    // Ensure closing classes are removed
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Restore body scrolling
    $("body").css("overflow", "");

    // Reset modal styles
    $(this).find(".modal-dialog").css({
      "margin-top": "",
      "margin-bottom": "",
    });

    const modalContent = $(this).find(".modal-content");
    modalContent.css("max-height", "");
    modalContent.css("overflow-y", "");

    // Remove backdrop click handler
    $(".modal-backdrop").off("click");
  });

  // Handle restore modal hidden event
  $("#restoreConfirmModal").on("hidden.bs.modal", function() {
    // Ensure closing classes are removed
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Restore body scrolling
    $("body").css("overflow", "");

    // Reset modal styles
    $(this).find(".modal-dialog").css({
      "margin-top": "",
      "margin-bottom": "",
    });

    const modalContent = $(this).find(".modal-content");
    modalContent.css("max-height", "");
    modalContent.css("overflow-y", "");

    // Remove backdrop click handler
    $(".modal-backdrop").off("click");
  });

  // Handle modal close button clicks
  $("#modalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

  $("#modalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

  // Handle delete modal close button clicks
  $("#deleteModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    closeDeleteModalWithAnimation();
  });

  $("#deleteModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    closeDeleteModalWithAnimation();
  });

  // Handle restore modal close button clicks
  $("#restoreModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    closeRestoreModalWithAnimation();
  });

  $("#restoreModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    closeRestoreModalWithAnimation();
  });

  // Initialize edit particular modal handlers
  $(document).ready(function() {
    // Handle modal close button clicks
    $('#editParticularModalCloseBtn').on('click', function(e) {
      e.preventDefault();
      closeEditParticularModal();
    });

    $('#editParticularCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeEditParticularModal();
    });

    // Handle save button click - UPDATED
    $('#saveParticularBtn').on('click', function(e) {
      e.preventDefault();

      // Check if button is already disabled (prevent multiple submissions)
      const saveBtn = $(this);
      if (saveBtn.prop("disabled")) {
        return;
      }

      const particularText = $('#editParticularText').val().trim();
      const commId = $('#editParticularCommId').val();

      console.log("Saving particular - commId:", commId, "text:", particularText); // Debug log

      // Validate
      if (!particularText) {
        $('#editParticularText').addClass('is-invalid');
        return;
      }

      // Disable the button to prevent multiple clicks
      saveBtn.addClass("btn-loading");
      saveBtn.prop("disabled", true);
      saveBtn.find(".btn-text").hide();
      saveBtn.find(".spinner-border").show();

      // Prepare data for AJAX request - SIMPLIFIED VERSION
      const formData = {
        id: commId, // Send as both id and commId for compatibility
        commId: commId,
        column: 'particular',
        value: particularText
        // Removed isFirst and multipleHistory since they're not needed anymore
      };

      console.log("Sending formData:", formData); // Debug log

      // Send AJAX request to update particular
      $.ajax({
        url: '/communication/edit-direct',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
          console.log("Edit response:", response); // Debug log
          if (response.success) {
            // Close modal
            closeEditParticularModal();

            // Show success message
            showToast('success', 'Particular updated successfully!');

            // Update the table cell without reloading
            const row = $(`tr[data-id="${commId}"]`);
            if (row.length) {
              // Add fade animation
              const cell = row.find('.particular');
              cell.addClass('updating');

              // Update the text
              cell.text(particularText.toUpperCase());

              // Remove animation class after delay
              setTimeout(() => {
                cell.removeClass('updating');
              }, 300);

              // If using DataTables, trigger update
              if (window.communicationDataTable) {
                window.communicationDataTable.draw(false);
              }
            }
          } else {
            showToast('error', 'Failed to update particular.');

            // Reset button state - re-enable the button
            saveBtn.removeClass("btn-loading");
            saveBtn.prop("disabled", false);
            saveBtn.find(".btn-text").show();
            saveBtn.find(".spinner-border").hide();
          }
        },
        error: function(xhr, status, error) {
          console.error('Error updating particular:', error, xhr.responseText);

          // Parse error message
          let errorMessage = 'Error updating particular. Please try again.';
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {
            // If response is not JSON, use default message
          }

          showToast('error', errorMessage);

          // Reset button state - re-enable the button
          saveBtn.removeClass("btn-loading");
          saveBtn.prop("disabled", false);
          saveBtn.find(".btn-text").show();
          saveBtn.find(".spinner-border").hide();
        }
      });
    });

    // Handle particular cell click in the table
    $('#incomingCommunicationTable').on('click', '.particular', function() {
      // Only allow editing if the row is not deleted
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted == '1') {
        return; // Don't allow editing deleted items
      }

      const commId = row.data('id');
      const currentParticular = $(this).text().trim();

      console.log("Opening edit modal for commId:", commId, "current:", currentParticular); // Debug log

      // Open edit modal
      openEditParticularModal(commId, currentParticular);
    });

    // Handle file copy cell click in the table
    $('#incomingCommunicationTable').on('click', '.file-copy', function() {
      // Only allow editing if the row is not deleted
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted == '1') {
        return; // Don't allow editing deleted items
      }

      const commId = row.data('id');
      const currentValue = $(this).text().trim() === 'YES' ? '1' : '0';

      console.log("Opening edit file copy modal for commId:", commId, "current:", currentValue);

      // Open edit modal
      openEditFileCopyModal(commId, currentValue);
    });

    // Handle save file copy button click
    $('#saveFileCopyBtn').on('click', function(e) {
      e.preventDefault();

      // Check if button is already disabled (prevent multiple submissions)
      const saveBtn = $(this);
      if (saveBtn.prop("disabled")) {
        return;
      }

      const fileCopyValue = $('#editFileCopyValue').val();
      const commId = $('#editFileCopyCommId').val();

      console.log("Saving file copy - commId:", commId, "value:", fileCopyValue);

      // Disable the button to prevent multiple clicks
      saveBtn.addClass("btn-loading");
      saveBtn.prop("disabled", true);
      saveBtn.find(".btn-text").hide();
      saveBtn.find(".spinner-border").show();

      // Prepare data for AJAX request
      const formData = {
        id: commId,
        commId: commId,
        column: 'file_copy',
        value: fileCopyValue
      };

      console.log("Sending formData:", formData);

      // Send AJAX request to update file copy
      $.ajax({
        url: '/communication/edit-direct',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
          console.log("Edit response:", response);
          if (response.success) {
            // Close modal
            closeEditFileCopyModal();

            // Show success message
            showToast('success', 'File copy status updated successfully!');

            // Update the table cell without reloading
            const row = $(`tr[data-id="${commId}"]`);
            if (row.length) {
              // Add fade animation
              const cell = row.find('.file-copy');
              cell.addClass('updating');

              // Update the text
              const newText = fileCopyValue === '1' ? 'YES' : 'NO';
              cell.text(newText);

              // Remove animation class after delay
              setTimeout(() => {
                cell.removeClass('updating');
              }, 300);

              // If using DataTables, trigger update
              if (window.communicationDataTable) {
                window.communicationDataTable.draw(false);
              }
            }
          } else {
            showToast('error', 'Failed to update file copy status.');

            // Reset button state - re-enable the button
            saveBtn.removeClass("btn-loading");
            saveBtn.prop("disabled", false);
            saveBtn.find(".btn-text").show();
            saveBtn.find(".spinner-border").hide();
          }
        },
        error: function(xhr, status, error) {
          console.error('Error updating file copy:', error, xhr.responseText);

          // Parse error message
          let errorMessage = 'Error updating file copy status. Please try again.';
          try {
            const response = JSON.parse(xhr.responseText);
            if (response.error) {
              errorMessage = response.error;
            }
          } catch (e) {
            // If response is not JSON, use default message
          }

          showToast('error', errorMessage);

          // Reset button state - re-enable the button
          saveBtn.removeClass("btn-loading");
          saveBtn.prop("disabled", false);
          saveBtn.find(".btn-text").show();
          saveBtn.find(".spinner-border").hide();
        }
      });
    });

    // Handle modal close button clicks for file copy modal
    $('#editFileCopyModalCloseBtn').on('click', function(e) {
      e.preventDefault();
      closeEditFileCopyModal();
    });

    $('#editFileCopyCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeEditFileCopyModal();
    });

    // Handle modal hidden event for file copy modal
    $('#editFileCopyModal').on('hidden.bs.modal', function() {
      // Remove closing classes if they exist
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");
    });

    // Handle modal shown event for file copy modal
    $('#editFileCopyModal').on('show.bs.modal', function() {
      // Remove closing classes if they exist
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");
    });

    // Add hover effect to particular cells
    $('#incomingCommunicationTable').on('mouseenter', '.particular', function() {
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted != '1') {
        $(this).addClass('editable-cell');
      }
    }).on('mouseleave', '.particular', function() {
      $(this).removeClass('editable-cell');
    });

    // Add hover effect to file copy cells
    $('#incomingCommunicationTable').on('mouseenter', '.file-copy', function() {
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted != '1') {
        $(this).addClass('editable-cell');
      }
    }).on('mouseleave', '.file-copy', function() {
      $(this).removeClass('editable-cell');
    });

    // Handle modal hidden event
    $('#editParticularModal').on('hidden.bs.modal', function() {
      // Clean up event handlers
      $('#editParticularText').off('input');

      // Remove closing classes if they exist
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");
    });

    // Handle modal shown event
    $('#editParticularModal').on('show.bs.modal', function() {
      // Remove closing classes if they exist
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");

      // Focus on the textarea
      setTimeout(() => {
        $('#editParticularText').focus();
      }, 300);
    });
  });

  // Update the create form submission with proper AJAX - NO PAGE RELOAD WITH SINGLE CLICK PROTECTION
  $("#createItemForm").on("submit", function(e) {
    e.preventDefault();

    // Check if button is already disabled (prevent multiple submissions)
    const submitBtn = $("#submitItemBtn");
    if (submitBtn.prop("disabled")) {
      return;
    }

    // Validate form
    let isValid = true;
    const requiredFields = [
      "#dateReceived",
      "#particular",
    ];

    // Check each required field
    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    // Validate time format
    const timeField = $("#timeReceived");
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if (timeField.val() && !timePattern.test(timeField.val())) {
      timeField.addClass("is-invalid");
      isValid = false;
    }

    // Validate date format
    const dateField = $("#dateReceived");
    const datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    // Disable the button to prevent multiple clicks
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    // Prepare form data with backend's expected field names
    const formData = {
      // Use backend's expected field names
      date: $("#dateReceived").val(),
      time: $("#timeReceived").val(), // Send as-is in HH:MM AM/PM format

      // Communication table fields - all uppercase
      received_by: $("#receivedCreated").val().toUpperCase(),
      reference_code: $("#referenceCode").val().toUpperCase(),
      document: $("#documentType").val().toUpperCase(), // Backend expects 'document' not 'document_type'
      office: $("#office").val().toUpperCase(),
      particular: $("#particular").val().toUpperCase(),
      file_copy: $("#fileCopy").val(),
      comment: $("#comment").val().toUpperCase(),
      action_taken: 'RECORDED', // Default action taken

      // User info (from PHP session)
      user_id: '<?php echo $_SESSION["user"]["user_id"] ?? ""; ?>'
    };

    console.log("Sending create data:", formData); // For debugging

    // Submit form via AJAX
    $.ajax({
      url: '/communication/create',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        // Close modal
        closeModalWithAnimation();

        // Show success message
        showToast('success', 'Item created successfully!');

        // Add the new item to the DataTable WITHOUT reloading the page
        if (response && response.id) {
          // Parse the response to get date and time
          const dateReceived = response.date || $("#dateReceived").val();
          const timeReceived = response.time ? formatTimeTo12Hour(response.time) : $("#timeReceived").val();

          // Prepare the new item data for the table
          const newItemData = {
            id: response.id,
            date_received: dateReceived,
            time_received: timeReceived,
            receiver: response.received_by || $("#receivedCreated").val().toUpperCase(),
            reference_code: response.reference_code || $("#referenceCode").val().toUpperCase(),
            document_type: response.document || $("#documentType").val().toUpperCase(), // Map 'document' to 'document_type' for display
            office: response.office || $("#office").val().toUpperCase(),
            particular: response.particular || $("#particular").val().toUpperCase(),
            file_copy: response.file_copy !== undefined ? response.file_copy : $("#fileCopy").val(),
            action_taken: response.action_taken || 'RECORDED',
            comment: response.comment || $("#comment").val().toUpperCase(),
            is_deleted: '0'
          };

          // Add the new row to the DataTable
          addNewRowToTable(newItemData);
        }
      },
      error: function(xhr, status, error) {
        console.error('Create error:', error, xhr.responseText);

        // Parse error message if available
        let errorMessage = 'Error creating item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          } else if (response.errors && response.errors.length > 0) {
            // Show all validation errors
            errorMessage = response.errors.join('<br>');
          }
        } catch (e) {
          // If response is not JSON, use default message
        }

        // Show error message
        showToast('error', errorMessage);

        // Reset button state - re-enable the button
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  // Real-time validation for form fields
  $("#createItemForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // Time format validation on blur
  $("#timeReceived").on("blur", function() {
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if ($(this).val() && !timePattern.test($(this).val())) {
      $(this).addClass("is-invalid");
      $(this)
        .parent()
        .next(".invalid-feedback")
        .text("Please enter a valid time (e.g., 09:30 AM)");
    } else if ($(this).val()) {
      $(this).removeClass("is-invalid");
    }
  });

  // Disable ESC key for delete and restore modals
  $(document).on("keydown", function(e) {
    if (e.key === "Escape" && ($("#deleteConfirmModal").hasClass("show") || $("#restoreConfirmModal").hasClass("show"))) {
      e.preventDefault();
      // Do nothing - modal won't close on ESC
    }
  });

  // Adjust modal on window resize
  $(window).on("resize", function() {
    if ($("#deleteConfirmModal").hasClass("show") || $("#restoreConfirmModal").hasClass("show")) {
      // Re-adjust modal position for mobile
      if (window.innerWidth <= 576) {
        $("#deleteConfirmModal").find(".modal-dialog").css({
          "margin-top": "20px",
          "margin-bottom": "20px",
        });
        $("#restoreConfirmModal").find(".modal-dialog").css({
          "margin-top": "20px",
          "margin-bottom": "20px",
        });
      } else {
        $("#deleteConfirmModal").find(".modal-dialog").css({
          "margin-top": "",
          "margin-bottom": "",
        });
        $("#restoreConfirmModal").find(".modal-dialog").css({
          "margin-top": "",
          "margin-bottom": "",
        });
      }

      // Adjust for landscape mode
      if (window.innerWidth <= 768 && window.innerHeight <= 500) {
        const modalContent = $("#deleteConfirmModal").find(
          ".modal-content"
        );
        const maxHeight = window.innerHeight * 0.8;
        modalContent.css("max-height", maxHeight + "px");
        modalContent.css("overflow-y", "auto");

        const restoreModalContent = $("#restoreConfirmModal").find(
          ".modal-content"
        );
        restoreModalContent.css("max-height", maxHeight + "px");
        restoreModalContent.css("overflow-y", "auto");
      } else {
        const modalContent = $("#deleteConfirmModal").find(
          ".modal-content"
        );
        modalContent.css("max-height", "");
        modalContent.css("overflow-y", "");

        const restoreModalContent = $("#restoreConfirmModal").find(
          ".modal-content"
        );
        restoreModalContent.css("max-height", "");
        restoreModalContent.css("overflow-y", "");
      }
    }
  });

  // Update the view button handler in communication.view.php
  $("#incomingCommunicationTable").on("click", ".btn-view", function(e) {
    e.preventDefault();
    const itemId = $(this).data('id');

    // Show loading overlay
    const loadingOverlay = $('<div class="loading-overlay">')
      .css({
        position: 'fixed',
        top: 0,
        left: 0,
        width: '100%',
        height: '100%',
        backgroundColor: 'rgba(255, 255, 255, 0.8)',
        zIndex: 9999,
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center'
      })
      .html('<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>')
      .appendTo('body');

    // Load the history modal via AJAX
    $.ajax({
      url: '/communication-history',
      type: 'GET',
      data: {
        id: itemId
      },
      success: function(response) {
        loadingOverlay.remove();

        // Inject the modal HTML
        $('#historyModalContainer').html(response);

        // Show the modal
        $('#historyModal').modal({
          backdrop: 'static',
          keyboard: false
        });
      },
      error: function(xhr, status, error) {
        loadingOverlay.remove();
        console.error('Error loading history:', error);

        // Show error message
        showToast('error', 'Failed to load communication history.');
      }
    });
  });

  $("#incomingCommunicationTable").on("click", ".btn-update", function() {
    const itemId = $(this).data('id');
    const row = $(this).closest("tr");

    // Get the row data from table cells
    const rowData = {
      id: itemId,
      date_created: row.find(".date-received").text().trim() + ' ' + row.find(".time-received").text().trim(),
      receiver: row.find(".receiver").text().trim(),
      reference_code: row.find(".reference-code").text().trim(),
      document_type: row.find(".document-type").text().trim(),
      office: row.find(".office").text().trim(),
      particular: row.find(".particular").text().trim(),
      action_taken: row.find(".action-taken").text().trim(),
      comment: "" // Comment not shown in table, will be fetched if needed
    };

    // Open update modal with row data
    openUpdateModal(rowData, row[0]);
  });

  // Store the row element when opening delete modal
  $("#incomingCommunicationTable").on("click", ".btn-delete", function() {
    const itemId = $(this).data('id');
    const row = $(this).closest("tr");
    const referenceCode = row.find(".reference-code").text();
    const particular = row.find(".particular").text();

    // Store row element for removal
    deleteRowElement = row[0];

    // Open delete confirmation modal
    openDeleteConfirmModal(itemId, referenceCode, particular);
  });

  // Store the row element when opening restore modal
  $("#incomingCommunicationTable").on("click", ".btn-restore", function() {
    const itemId = $(this).data('id');
    const row = $(this).closest("tr");
    const referenceCode = row.find(".reference-code").text();
    const particular = row.find(".particular").text();

    // Store row element for update
    restoreRowElement = row[0];

    // Open restore confirmation modal
    openRestoreConfirmModal(itemId, referenceCode, particular);
  });

  // Handle confirm delete button click - FIXED VERSION
  $("#confirmDeleteBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!itemToDelete) {
      closeDeleteModalWithAnimation();
      return;
    }

    // Show loading state
    const confirmDeleteBtn = $(this);
    confirmDeleteBtn.addClass("btn-loading");
    confirmDeleteBtn.prop("disabled", true);
    confirmDeleteBtn.find(".btn-text").hide();
    confirmDeleteBtn.find(".spinner-border").show();

    // Store original row state before deletion
    if (deleteRowElement) {
      storeOriginalRowState(deleteRowElement);
    }

    // Send delete request via AJAX
    $.ajax({
      url: '/communication/delete',
      type: 'POST',
      data: {
        item_id: itemToDelete.id // Your backend expects 'item_id'
      },
      dataType: 'json',
      success: function(response) {
        // Close modal
        closeDeleteModalWithAnimation();

        // Show success message
        showToast('success', 'Item deleted successfully!');

        // Check if we're showing deleted items
        const showDeleted = $("#showDeletedToggle").is(':checked');
        const isAdmin = <?php echo json_encode($isAdmin); ?>;

        if (deleteRowElement) {
          const row = $(deleteRowElement);

          if (showDeleted && isAdmin) {
            // If showing deleted items and user is admin, update the row in place
            // Add fade out animation
            row.addClass('table-fade-out');

            setTimeout(() => {
              // Update the data-deleted attribute
              row.attr('data-deleted', '1');

              // Apply deleted row styling
              row.css('background-color', 'rgba(220, 53, 69, 0.05)');
              row.css('opacity', '0.7');

              // Change delete button to restore button
              const actionCell = row.find('td:last-child');
              actionCell.html(`
                <button class="btn btn-restore btn-sm btn-transition" data-id="${itemToDelete.id}">
                  <i class="fas fa-undo"></i>
                </button>
              `);

              // Remove update button from doc info column
              const docInfoCell = row.find('.doc-info-buttons');
              docInfoCell.find('.btn-update').remove();

              // Remove fade out and add fade in animation
              row.removeClass('table-fade-out');
              row.addClass('table-fade-in');

              // Re-attach event handlers to the new restore button
              attachRowEventHandlers();
            }, 300);
          } else {
            // If not showing deleted items, remove the row with animation
            row.addClass('table-fade-out');

            setTimeout(() => {
              if (window.communicationDataTable) {
                const dataTableRow = window.communicationDataTable.row($(row));
                dataTableRow.remove().draw(false);
              }
            }, 300);
          }

          // Clear the stored original state (operation succeeded)
          if (rowOriginalStates.has(itemToDelete.id)) {
            rowOriginalStates.delete(itemToDelete.id);
          }
        }
      },
      error: function(xhr, status, error) {
        console.error('Delete error:', error);
        console.error('Delete xhr.responseText:', xhr.responseText);

        // Parse error message if available
        let errorMessage = 'Error deleting item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          } else if (response.error) {
            errorMessage = response.error;
          }
        } catch (e) {
          // If response is not JSON, use default message
        }

        // Show error message
        showToast('error', errorMessage);

        // Reset button state
        confirmDeleteBtn.removeClass("btn-loading");
        confirmDeleteBtn.prop("disabled", false);
        confirmDeleteBtn.find(".btn-text").show();
        confirmDeleteBtn.find(".spinner-border").hide();

        // REVERT ROW TO ORIGINAL STATE ON ERROR
        if (deleteRowElement) {
          revertRowToOriginalState(deleteRowElement);
        }

        closeDeleteModalWithAnimation();
      }
    });
  });

  // Handle confirm restore button click - FIXED VERSION
  $("#confirmRestoreBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!itemToRestore) {
      closeRestoreModalWithAnimation();
      return;
    }

    // Show loading state
    const confirmRestoreBtn = $(this);
    confirmRestoreBtn.addClass("btn-loading");
    confirmRestoreBtn.prop("disabled", true);
    confirmRestoreBtn.find(".btn-text").hide();
    confirmRestoreBtn.find(".spinner-border").show();

    // Store original row state before restoration
    if (restoreRowElement) {
      storeOriginalRowState(restoreRowElement);
    }

    // Send restore request via AJAX
    $.ajax({
      url: '/communication/restore',
      type: 'POST',
      data: {
        item_id: itemToRestore.id
      },
      dataType: 'json',
      success: function(response) {
        // Close modal
        closeRestoreModalWithAnimation();

        // Show success message
        showToast('success', 'Item restored successfully!');

        // Update the row in DataTable to show delete button
        if (restoreRowElement) {
          const row = $(restoreRowElement);

          // Add fade out animation
          row.addClass('table-fade-out');

          setTimeout(() => {
            // Update the data-deleted attribute
            row.attr('data-deleted', '0');

            // Remove deleted row styling
            row.css('background-color', '');
            row.css('opacity', '');

            // Change restore button to delete button
            const actionCell = row.find('td:last-child');
            actionCell.html(`
              <button class="btn btn-delete btn-sm btn-transition" data-id="${itemToRestore.id}">
                <i class="fas fa-trash"></i>
              </button>
            `);

            // Add update button back to doc info column
            const docInfoCell = row.find('.doc-info-buttons');
            if (docInfoCell.find('.btn-update').length === 0) {
              docInfoCell.append(`
                <button class="btn btn-update btn-sm btn-transition" data-id="${itemToRestore.id}">
                  <i class="fas fa-edit"></i> Update
                </button>
              `);
            }

            // Remove fade out and add fade in animation
            row.removeClass('table-fade-out');
            row.addClass('table-fade-in');

            // Re-attach event handlers to the new buttons
            attachRowEventHandlers();

            // Clear the stored original state (operation succeeded)
            if (rowOriginalStates.has(itemToRestore.id)) {
              rowOriginalStates.delete(itemToRestore.id);
            }

            // If we're not showing deleted items, remove the row with animation
            const showDeleted = $("#showDeletedToggle").is(':checked');
            if (!showDeleted) {
              setTimeout(() => {
                if (window.communicationDataTable) {
                  const dataTableRow = window.communicationDataTable.row($(restoreRowElement));
                  dataTableRow.remove().draw(false);
                }
              }, 300);
            }
          }, 300);
        }
      },
      error: function(xhr, status, error) {
        console.error('Restore error:', error);
        console.error('Restore xhr.responseText:', xhr.responseText);

        // Parse error message if available
        let errorMessage = 'Error restoring item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          } else if (response.error) {
            errorMessage = response.error;
          }
        } catch (e) {
          // If response is not JSON, use default message
        }

        // Show error message
        showToast('error', errorMessage);

        // Reset button state
        confirmRestoreBtn.removeClass("btn-loading");
        confirmRestoreBtn.prop("disabled", false);
        confirmRestoreBtn.find(".btn-text").show();
        confirmRestoreBtn.find(".spinner-border").hide();

        // REVERT ROW TO ORIGINAL STATE ON ERROR
        if (restoreRowElement) {
          revertRowToOriginalState(restoreRowElement);
        }

        closeRestoreModalWithAnimation();
      }
    });
  });

  // ============================================
  // NEW EXPORT FUNCTIONALITY WITH DATE RANGE
  // ============================================

  // Function to filter data by date range
  function filterDataByDateRange(allRows, dateFrom, dateTo) {
    if (!dateFrom && !dateTo) return allRows;

    return allRows.filter(row => {
      // Skip header row
      if (row.type === 'header') return true;
      
      // Get the date from the row (first column)
      let rowDate = null;
      if (row.type === 'main' && row.data && row.data[0]) {
        rowDate = row.data[0];
      } else if (row.type === 'history' && row.data && row.data[0]) {
        rowDate = row.data[0];
      }
      
      if (!rowDate || rowDate === '-') return true; // Keep rows without date
      
      // Parse the date (assuming format YYYY-MM-DD)
      const dateObj = new Date(rowDate);
      if (isNaN(dateObj.getTime())) return true; // Keep if date is invalid
      
      // Check date range
      if (dateFrom && dateTo) {
        const fromDate = new Date(dateFrom);
        const toDate = new Date(dateTo);
        return dateObj >= fromDate && dateObj <= toDate;
      } else if (dateFrom) {
        const fromDate = new Date(dateFrom);
        return dateObj >= fromDate;
      } else if (dateTo) {
        const toDate = new Date(dateTo);
        return dateObj <= toDate;
      }
      
      return true;
    });
  }

  // Function to open export modal
  function openExportModal() {
    // Reset form
    $('#exportForm')[0].reset();
    $('#exportType').removeClass('is-invalid');
    
    // Initialize datepickers for export modal
    setTimeout(() => {
      $('.fc-datepicker-export').datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "yy-mm-dd",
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
    }, 100);
    
    // Show modal
    $('#exportModal').modal({
      backdrop: 'static',
      keyboard: false
    });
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
      }, 300);
    }, 200);
  }
  
  // Function to collect all data for export
  function collectExportData(dateFrom, dateTo) {
    const allRows = [];
    const headers = [
      "DATE RECEIVED",
      "TIME RECEIVED/TRANSMITTED",
      "RECEIVED/CREATED",
      "REFERENCE CODE",
      "DOCUMENT TYPE",
      "OFFICE",
      "PARTICULAR",
      "WITH FILE COPY",
      "ACTION TAKEN"
    ];
    
    // Add header row
    allRows.push({ type: 'header', data: headers });
    
    if (!window.communicationDataTable) return allRows;
    
    const table = window.communicationDataTable;
    
    // Temporarily show ALL records
    const originalPageLen = table.page.len();
    const currentPage = table.page();
    const currentSearch = table.search();
    
    // Show all records
    table.page.len(-1).draw();
    
    // Get all rows
    table.rows({ search: 'applied' }).every(function() {
      const node = this.node();
      const $row = $(node);
      const commId = $row.data('id');
      const particular = $row.data('particular');
      
      // Get row data from cells
      const rowData = [];
      $row.find("td").each(function(index) {
        if (index < 9) { // Only first 9 columns
          let cellContent = $(this).text().trim();
          if (index === 8 && (!cellContent || cellContent === '')) {
            cellContent = 'Pending';
          }
          rowData.push(cellContent || '-');
        }
      });
      
      if (rowData.length > 0) {
        // Add main row
        allRows.push({
          type: 'main',
          data: rowData,
          commId: commId,
          date: rowData[0] // Store date for filtering
        });
        
        // Check for history records
        if (window.historyData && window.historyData[commId]) {
          const historyRecords = window.historyData[commId];
          
          historyRecords.forEach((history) => {
            const historyParticular = 'REPLY TO ' + particular;
            
            // Format history row
            const historyRow = [
              history.date_processed || '-',
              history.time_processed || '-',
              history.received_by || '-',
              history.reference_code || '-',
              history.document_type || '-',
              history.office || '-',
              historyParticular || '-',
              '-', // File copy column for history (not applicable)
              history.action_taken || '-'
            ];
            
            allRows.push({
              type: 'history',
              data: historyRow,
              commId: commId,
              date: history.date_processed || '-' // Store date for filtering
            });
          });
        }
      }
    });
    
    // Restore original pagination
    table.page.len(originalPageLen).page(currentPage).search(currentSearch).draw();
    
    return allRows;
  }
  
  // Updated exportToPDF function with date range
  function exportToPDF(dateFrom, dateTo) {
    // Get all data
    let allRows = collectExportData(dateFrom, dateTo);
    
    // Filter by date range
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);
    
    console.log("Total rows for PDF:", allRows.length - 1); // Subtract header row
    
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
      fontSize: 8
    }));
    
    // Build table body
    const tableBody = [formattedHeaders];
    
    // Count items (excluding header and history rows? count main rows only)
    let mainItemCount = 0;
    let totalRowsCount = 0;
    
    // Add all data rows
    for (let i = 1; i < allRows.length; i++) {
      const row = allRows[i];
      const rowCells = row.data.map((cell, cellIndex) => {
        return {
          text: cell,
          fontSize: 7,
          margin: [2, 2, 2, 2]
        };
      });
      tableBody.push(rowCells);
      totalRowsCount++;
      if (row.type === 'main') mainItemCount++;
    }
    
    // Define column widths
    const columnWidths = [
      '10%', // DATE RECEIVED
      '10%', // TIME RECEIVED/TRANSMITTED
      '12%', // RECEIVED/CREATED
      '12%', // REFERENCE CODE
      '12%', // DOCUMENT TYPE
      '12%', // OFFICE
      '18%', // PARTICULAR
      '6%',  // FILE COPY
      '8%'   // ACTION TAKEN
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
      pageOrientation: "landscape",
      pageMargins: [40, 80, 40, 60],
      header: {
        text: "OFFICE OF THE CITY MAYOR\nINCOMING COMMUNICATION RECORDS",
        style: "header",
        alignment: "center",
        margin: [0, 20, 0, 10],
      },
      content: [
        // {
        //   text: `EXPORT SUMMARY\nDate Range: ${dateRangeText}\nTotal Records: ${mainItemCount} | Total Entries (including replies): ${totalRowsCount}`,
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
          fontSize: 10,
          bold: true,
          color: "#2c80ff",
          margin: [0, 0, 0, 5],
        },
        summary: {
          fontSize: 9,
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
    
    // Generate and download PDF
    pdfMake.createPdf(docDefinition).download(`incoming_communication_${new Date().toISOString().split("T")[0]}.pdf`);
    showToast('success', 'PDF file generated successfully!');
  }
  
  // Updated exportToExcel function with date range
  function exportToExcel(dateFrom, dateTo) {
    // Get all data
    let allRows = collectExportData(dateFrom, dateTo);
    
    // Filter by date range
    allRows = filterDataByDateRange(allRows, dateFrom, dateTo);
    
    console.log("Total rows for Excel:", allRows.length - 1); // Subtract header row
    
    if (allRows.length <= 1) {
      showToast('warning', 'No data to export for the selected date range.');
      return;
    }
    
    // Convert to array of arrays for Excel
    const excelData = allRows.map(row => row.data);
    
    // Count items for summary
    let mainItemCount = 0;
    let totalRowsCount = excelData.length - 1; // Subtract header
    
    for (let i = 1; i < allRows.length; i++) {
      if (allRows[i].type === 'main') mainItemCount++;
    }
    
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
      [`EXPORT SUMMARY - INCOMING COMMUNICATION RECORDS`],
      [`Date Range: ${dateRangeText}`],
      [`Total Records: ${mainItemCount} | Total Entries (including replies): ${totalRowsCount}`],
      [``], // Empty row for spacing
    ];
    
    // Combine summary with data
    const finalData = [...summaryRows, ...excelData];
    
    // Create worksheet
    const ws = XLSX.utils.aoa_to_sheet(finalData);
    
    // Merge cells for summary
    if (!ws['!merges']) ws['!merges'] = [];
    ws['!merges'].push({ s: { r: 0, c: 0 }, e: { r: 0, c: 8 } });
    ws['!merges'].push({ s: { r: 1, c: 0 }, e: { r: 1, c: 8 } });
    ws['!merges'].push({ s: { r: 2, c: 0 }, e: { r: 2, c: 8 } });
    
    // Style the worksheet columns
    const wscols = [
      { wch: 12 }, // DATE RECEIVED
      { wch: 12 }, // TIME RECEIVED/TRANSMITTED
      { wch: 18 }, // RECEIVED/CREATED
      { wch: 15 }, // REFERENCE CODE
      { wch: 15 }, // DOCUMENT TYPE
      { wch: 20 }, // OFFICE
      { wch: 35 }, // PARTICULAR
      { wch: 10 }, // FILE COPY
      { wch: 30 }, // ACTION TAKEN
    ];
    
    ws['!cols'] = wscols;
    
    // Create workbook
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Incoming Communication");
    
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
    
    const fileName = `incoming_communication_${new Date().toISOString().split("T")[0]}.xlsx`;
    saveAs(blob, fileName);
    
    showToast('success', 'Excel file generated successfully!');
  }
  
  // Handle export button click - open modal instead of dropdown
  $('#exportDropdown').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    openExportModal();
  });
  
  // Handle export modal close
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
    
    // Validate date range (optional)
    if (dateFrom && dateTo && dateFrom > dateTo) {
      showToast('error', 'From date cannot be later than To date.');
      return;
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
  
  // Remove old export dropdown handling
  // The old export dropdown click handlers are no longer needed
  
  // DataTable Initialization - FIXED VERSION WITH PROPER HEADER ALIGNMENT
  if (document.getElementById("incomingCommunicationTable")) {
    $(document).ready(function() {
      // Check if DataTable is already initialized
      if ($.fn.DataTable.isDataTable('#incomingCommunicationTable')) {
        console.log('DataTable already initialized, destroying...');
        $('#incomingCommunicationTable').DataTable().destroy(true);
      }

      // Initialize DataTable with proper configuration for header alignment
      window.communicationDataTable = $('#incomingCommunicationTable').DataTable({
        dom: '<"row"<"col-sm-12"tr>>' +
          '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        pageLength: -1,
        order: [
          [0, 'desc'], // Sort by DATE RECEIVED (column 0) descending
          [1, 'desc'] // Sort by TIME RECEIVED/TRANSMITTED (column 1) descending
        ],
        language: {
          search: "",
          searchPlaceholder: "Search records...",
          info: "Showing _START_ to _END_ of _TOTAL_ entries",
          infoEmpty: "Showing 0 to 0 of 0 entries",
          infoFiltered: "(filtered from _MAX_ total entries)",
          paginate: {
            first: "First",
            last: "Last",
            next: '<i class="fas fa-chevron-right"></i>',
            previous: '<i class="fas fa-chevron-left"></i>',
          },
          processing: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div> Loading...',
        },
        processing: true,
        columnDefs: [{
            targets: [9, 10], // DOC INFO and Delete columns
            orderable: false,
            searchable: false,
          },
          {
            targets: [0], // DATE RECEIVED column
            type: 'date', // Use date type for proper sorting
            orderable: false,
          },
          {
            targets: [1], // TIME RECEIVED/TRANSMITTED column
            orderable: false,
            type: 'num', // Use numeric type for custom sorting
            render: function(data, type, row) {
              // For display, return the time as is
              if (type === 'display') {
                return data;
              }
              // For sorting, convert to total minutes
              return convertTimeTo24Hour(data);
            }
          },
          {
            targets: [2, 3, 4, 5, 6, 7, 8], // Other columns including FILE COPY
            orderable: false,
          },
        ],
        scrollX: false, // DISABLE SCROLLX TO PREVENT HEADER MISALIGNMENT
        autoWidth: true, // Enable autoWidth for better column sizing
        fixedHeader: false, // Disable fixedHeader to prevent misalignment
        responsive: false, // Disable responsive to prevent recalculation
        initComplete: function(settings, json) {
          // Add animation to initial rows
          setTimeout(() => {
            $('#incomingCommunicationTable tbody tr').each(function(index) {
              $(this).addClass('table-fade-in');
              $(this).css('animation-delay', `${index * 0.05}s`);
            });
          }, 100);

          // Initialize toggle after table is ready
          setTimeout(() => {
            initializeToggle();
          }, 300);

          // Re-attach event handlers to initial rows
          attachRowEventHandlers();

          // Force header alignment after initialization
          setTimeout(() => {
            $(window).trigger('resize');
          }, 200);
        },
        drawCallback: function(settings) {
          // Add animation to new rows after search/sort/pagination
          setTimeout(() => {
            $('#incomingCommunicationTable tbody tr').each(function(index) {
              if (!$(this).hasClass('table-fade-in')) {
                $(this).addClass('table-fade-in');
                $(this).css('animation-delay', `${index * 0.03}s`);
              }
            });
          }, 50);

          // Re-attach event handlers after redraw
          setTimeout(() => {
            attachRowEventHandlers();
          }, 100);

          // Force header alignment after draw
          setTimeout(() => {
            $(window).trigger('resize');
          }, 50);
        }
      });

      // Custom search functionality with animation (moved outside DataTable init)
      $(".dataTables_filter input").on("keyup", function() {
        const searchValue = this.value;

        // Add searching animation
        if (searchValue.length > 0) {
          $('#incomingCommunicationTable').addClass('table-refreshing');
        }

        // Debounce the search
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(() => {
          window.communicationDataTable.search(searchValue).draw();

          // Remove searching animation after delay
          setTimeout(() => {
            $('#incomingCommunicationTable').removeClass('table-refreshing');
          }, 500);
        }, 300);
      });

      // Add animation to sort buttons
      $(document).on('click', 'th.sorting', function() {
        $('#incomingCommunicationTable').addClass('table-refreshing');
        setTimeout(() => {
          $('#incomingCommunicationTable').removeClass('table-refreshing');
        }, 500);
      });

      // Handle window resize to maintain header alignment
      $(window).on('resize', function() {
        if (window.communicationDataTable) {
          setTimeout(() => {
            window.communicationDataTable.columns.adjust();
          }, 100);
        }
      });
    });
  }

  // Function to close history modal with animation
  function closeHistoryModalWithAnimation() {
    const modal = $('#historyModal');
    const backdrop = $('.modal-backdrop');

    if (modal.length) {
      modal.addClass('closing');
      backdrop.addClass('closing');

      setTimeout(() => {
        modal.modal('hide');

        setTimeout(() => {
          modal.removeClass('closing');
          backdrop.removeClass('closing');
          $('#historyModalContainer').empty(); // Clean up modal HTML
        }, 300);
      }, 200);
    }
  }

  // Update close handlers in the dynamically loaded modal
  $(document).on('click', '#historyModalCloseBtn, #historyModalCancelBtn', function(e) {
    e.preventDefault();
    closeHistoryModalWithAnimation();
  });
</script>

</html>