<!-- Incoming Communication Specific JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>

<script>
  // Pass PHP data to JavaScript
  const historyData = <?php echo json_encode($histories); ?>;
  const paginationData = <?php echo json_encode($pagination); ?>;

  // Make it globally available
  window.historyData = historyData;
  window.paginationData = paginationData;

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
      // ============================================
      // Send AJAX header so server knows to apply search
      // ============================================
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      },
      success: function(response) {
        // Parse the response
        const parser = new DOMParser();
        const doc = parser.parseFromString(response, 'text/html');

        // Extract the table body
        const newTableBody = doc.querySelector('#communicationTableBody');
        if (newTableBody) {
          // Update table body
          $('#communicationTableBody').html(newTableBody.innerHTML);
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

        // Update history data for new page
        const newHistoryScript = doc.querySelector('script');
        if (newHistoryScript) {
          const scriptContent = newHistoryScript.textContent;
          const historyMatch = scriptContent.match(/const historyData = (.+?);/);
          if (historyMatch) {
            try {
              window.historyData = JSON.parse(historyMatch[1]);
              console.log('Updated history data:', window.historyData);
            } catch (e) {
              console.error('Error parsing history data:', e);
            }
          }
        }

        // ============================================
        // FIX 1: Only update search input value if user is NOT currently typing in it
        // ============================================
        const searchInput = document.getElementById('globalSearchInput');
        const isSearchInputFocused = document.activeElement === searchInput;

        if (!isSearchInputFocused) {
          // Only update if user is not actively typing
          const newSearchInput = doc.querySelector('#globalSearchInput');
          if (newSearchInput) {
            $('#globalSearchInput').val(newSearchInput.value);
          }
        }
        // ============================================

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

  // Show table loading overlay
  function showTableLoading() {
    const overlay = $('.table-loading-overlay');
    if (overlay.length) {
      overlay.css('display', 'flex').hide().fadeIn(200);
    }
  }

  // Hide table loading overlay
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
    $('#communicationTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // PAGINATION EVENT HANDLERS
  // ============================================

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

  // Expose showToast globally so the files module can reuse it
  window.showToast = showToast;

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

    // If already in 24-hour format (HH:MM:00), return as is
    if (timeStr.includes(':') && timeStr.split(':').length === 3) {
      return timeStr;
    }

    // Convert "09:30 AM" or "09:30 AM" to "09:30:00"
    const match = timeStr.match(/(\d+):(\d+)\s*(AM|PM)/i);
    if (!match) return timeStr;
    let hour = parseInt(match[1]);
    const minute = match[2];
    const period = match[3].toUpperCase();

    if (period === 'PM' && hour < 12) hour += 12;
    if (period === 'AM' && hour === 12) hour = 0;
    return `${hour.toString().padStart(2, '0')}:${minute}:00`;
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

  // ============================================
  // UPDATE MODAL
  // ============================================

  function openUpdateModal(rowData, rowElement) {
    const dateTime = rowData.date_created.split(' ');
    const dateReceived = dateTime[0] || '';
    const timeReceived = dateTime[1] || '';

    let formattedTime = formatTimeTo12Hour(timeReceived);

    window.currentUpdateRow = {
      id: rowData.id,
      element: rowElement,
      originalData: rowData,
    };

    $("#updateRowId").val(rowData.id);
    $("#updateParticular").val(rowData.particular || "");
    $("#updateDateReceived").val(dateReceived || "");
    $("#updateTimeReceived").val(formattedTime || "");

    $("#updateReceivedCreated").val("");
    $("#updateReferenceCode").val("");
    $("#updateDocumentType").val("");
    $("#updateOffice").val("");
    $("#updateActionTaken").val("");
    $("#updateComment").val("");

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

    initializeUpdateTimepicker();
    initializeUpdateCustomDropdown();

    $("#updateItemModal input[type='text']:not(#updateDateReceived):not(#updateTimeReceived):not(#updateReceivedCreated), #updateItemModal textarea").on('input', function() {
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
    $("#updateItemModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  // Function to close edit particular modal
  function closeUpdateModalWithAnimation() {
    const modal = $("#updateItemModal");
    const backdrop = $(".modal-backdrop");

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
        window.currentUpdateRow = null;
      }, 300);
    }, 200);
  }

  $("#updateItemModal").on("show.bs.modal", function() {
    $("#updateItemForm").find(".form-control").removeClass("is-invalid");
    const submitBtn = $("#updateSubmitBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  $("#updateItemModal").on("hidden.bs.modal", function() {
    $("#updateDateReceived").datepicker("destroy");
    $("#updateTimeReceived").off("focus input keydown");
    $("#updateTimepickerOptions").off("click");
    $(document).off("click.updateTimepicker");
    $("#updateReceivedCreated").off("focus input keydown");
    $("#updateReceivedCreatedDropdown .custom-dropdown-option").off("click");
    $(document).off("click.customDropdown");
    $("#updateItemModal input[type='text'], #updateItemModal textarea").off('input');
  });

  $("#updateModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  $("#updateModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  // Update form submission
  $("#updateItemForm").on("submit", function(e) {
    e.preventDefault();

    const submitBtn = $("#updateSubmitBtn");
    if (submitBtn.prop("disabled")) {
      return;
    }

    let isValid = true;
    const requiredFields = ["#updateDateReceived", "#updateTimeReceived", "#updateParticular"];

    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    const timeField = $("#updateTimeReceived");
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if (timeField.val() && !timePattern.test(timeField.val())) {
      timeField.addClass("is-invalid");
      isValid = false;
    }

    const dateField = $("#updateDateReceived");
    const datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    const timeValue = $("#updateTimeReceived").val();
    const formattedTime = formatTimeForBackend(timeValue);

    const formData = {
      id: $("#updateRowId").val(),
      user_id: $("#updateUserId").val(),
      date_created: $("#updateDateReceived").val() + ' ' + formattedTime,
      receiver: $("#updateReceivedCreated").val().toUpperCase(),
      reference_code: $("#updateReferenceCode").val().toUpperCase(),
      document_type: $("#updateDocumentType").val().toUpperCase(),
      office: $("#updateOffice").val().toUpperCase(),
      particular: $("#updateParticular").val().toUpperCase(),
      comment: $("#updateComment").val().toUpperCase(),
      action_taken: ($("#updateActionTaken").val() || 'Pending').toUpperCase(),
      user: '<?php echo ($_SESSION["user"]["first_name"] ?? "") . " " . ($_SESSION["user"]["last_name"] ?? ""); ?>',
      date_processed: $("#updateDateReceived").val(),
      time_processed: formattedTime,
      received_by: $("#updateReceivedCreated").val().toUpperCase(),
    };

    $.ajax({
      url: '/communication/update',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        closeUpdateModalWithAnimation();
        showToast('success', 'Item updated successfully!');

        if (window.currentUpdateRow && window.currentUpdateRow.element) {
          const updatedData = {
            action_taken: response.action_taken
          };
          updateTableRow(window.currentUpdateRow.element, updatedData);
        }
      },
      error: function(xhr, status, error) {
        console.error('Update error:', error);
        showToast('error', 'Error updating item. Please try again.');
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  $("#updateItemForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  $("#updateTimeReceived").on("blur", function() {
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if ($(this).val() && !timePattern.test($(this).val())) {
      $(this).addClass("is-invalid");
      $(this).parent().next(".invalid-feedback").text("Please enter a valid time (e.g., 09:30 AM)");
    } else if ($(this).val()) {
      $(this).removeClass("is-invalid");
    }
  });

  function updateTableRow(rowElement, updatedData) {
    const row = $(rowElement);
    row.find('.action-taken').text(updatedData.action_taken || 'Pending');
  }

  // ============================================
  // CREATE MODAL
  // ============================================

  function closeModalWithAnimation() {
    const modal = $("#createItemModal");
    const backdrop = $(".modal-backdrop");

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

  let itemToDelete = null;
  let deleteRowElement = null;
  let itemToRestore = null;
  let restoreRowElement = null;

  function openDeleteConfirmModal(itemId, referenceCode, particular) {
    itemToDelete = {
      id: itemId,
      referenceCode: referenceCode,
      particular: particular
    };

    $("#deleteReferenceCode").text(referenceCode);
    $("#deleteItemParticular").text(particular || "No description available");

    $("#deleteConfirmModal").modal({
      backdrop: "static",
      keyboard: false,
    });

    if (window.innerWidth <= 768) {
      $("body").css("overflow", "hidden");
    }
  }

  function openRestoreConfirmModal(itemId, referenceCode, particular) {
    itemToRestore = {
      id: itemId,
      referenceCode: referenceCode,
      particular: particular
    };

    $("#restoreReferenceCode").text(referenceCode);
    $("#restoreItemParticular").text(particular || "No description available");

    $("#restoreConfirmModal").modal({
      backdrop: "static",
      keyboard: false,
    });

    if (window.innerWidth <= 768) {
      $("body").css("overflow", "hidden");
    }
  }

  $("#createItemModal").on("show.bs.modal", function() {
    $("#createItemForm")[0].reset();
    $("#createItemForm").find(".form-control").removeClass("is-invalid");

    const submitBtn = $("#submitItemBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    const today = new Date();
    const formattedDate = today.toISOString().split("T")[0];
    $("#dateReceived").val(formattedDate);

    const hours = today.getHours();
    const minutes = today.getMinutes();

    // Round to nearest 15 minutes, handling overflow
    let roundedMinutes = Math.round(minutes / 15) * 15;
    let adjustedHours = hours;

    if (roundedMinutes >= 60) {
      roundedMinutes = 0;
      adjustedHours = (hours + 1) % 24;
    }

    const displayHour = adjustedHours > 12 ? adjustedHours - 12 : adjustedHours === 0 ? 12 : adjustedHours;
    const period = adjustedHours >= 12 ? "PM" : "AM";
    const displayMinute = roundedMinutes.toString().padStart(2, "0");
    const defaultTime = `${displayHour}:${displayMinute} ${period}`;

    $("#timeReceived").val(defaultTime);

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

    initializeTimepicker();
    initializeCreateCustomDropdown();

    $("#createItemModal input[type='text']:not(#dateReceived):not(#timeReceived):not(#receivedCreated), #createItemModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;
      $(this).val(currentValue.toUpperCase());
      this.setSelectionRange(cursorPosition, cursorPosition);
    });
  });

  $("#createItemModal").on("hidden.bs.modal", function() {
    $("#dateReceived").datepicker("destroy");
    $("#timeReceived").off("focus input keydown");
    $("#timepickerOptions").off("click");
    $(document).off("click.timepicker");
    $("#receivedCreated").off("focus input keydown");
    $("#receivedCreatedDropdown .custom-dropdown-option").off("click");
    $(document).off("click.createCustomDropdown");
    $("#createItemModal input[type='text'], #createItemModal textarea").off('input');
  });

  $("#modalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

  $("#modalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

  // Create form submission
  $("#createItemForm").on("submit", function(e) {
    e.preventDefault();

    const submitBtn = $("#submitItemBtn");
    if (submitBtn.prop("disabled")) {
      return;
    }

    let isValid = true;
    const requiredFields = ["#dateReceived", "#particular"];

    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    const timeField = $("#timeReceived");
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if (timeField.val() && !timePattern.test(timeField.val())) {
      timeField.addClass("is-invalid");
      isValid = false;
    }

    const dateField = $("#dateReceived");
    const datePattern = /^\d{4}-\d{2}-\d{2}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    const formData = {
      date: $("#dateReceived").val(),
      time: $("#timeReceived").val(),
      received_by: $("#receivedCreated").val().toUpperCase(),
      reference_code: $("#referenceCode").val().toUpperCase(),
      document: $("#documentType").val().toUpperCase(),
      office: $("#office").val().toUpperCase(),
      particular: $("#particular").val().toUpperCase(),
      file_copy: $("#fileCopy").val(),
      comment: $("#comment").val().toUpperCase(),
      action_taken: 'RECORDED',
      user_id: '<?php echo $_SESSION["user"]["user_id"] ?? ""; ?>'
    };

    $.ajax({
      url: '/communication/create',
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        closeModalWithAnimation();
        showToast('success', 'Item created successfully!');

        // Reload the current page to show the new item
        const search = $('#globalSearchInput').val().trim();
        const showDeleted = $('#showDeletedToggle').is(':checked');
        loadPage(1, search, showDeleted); // Go to page 1 to show newest items
      },
      error: function(xhr, status, error) {
        console.error('Create error:', error);
        let errorMessage = 'Error creating item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          } else if (response.errors && response.errors.length > 0) {
            errorMessage = response.errors.join('<br>');
          }
        } catch (e) {}
        showToast('error', errorMessage);
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  $("#createItemForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  $("#timeReceived").on("blur", function() {
    const timePattern = /^(0?[1-9]|1[0-2]):[0-5][0-9] (AM|PM)$/i;
    if ($(this).val() && !timePattern.test($(this).val())) {
      $(this).addClass("is-invalid");
      $(this).parent().next(".invalid-feedback").text("Please enter a valid time (e.g., 09:30 AM)");
    } else if ($(this).val()) {
      $(this).removeClass("is-invalid");
    }
  });

  // ============================================
  // DELETE AND RESTORE
  // ============================================

  function closeDeleteModalWithAnimation() {
    const deleteModal = $("#deleteConfirmModal");
    const deleteBackdrop = $(".modal-backdrop");

    if (window.innerWidth <= 768) {
      $("body").css("overflow", "");
    }

    deleteModal.addClass("closing");
    deleteBackdrop.addClass("closing");

    setTimeout(() => {
      deleteModal.modal("hide");
      setTimeout(() => {
        deleteModal.removeClass("closing");
        deleteBackdrop.removeClass("closing");
        itemToDelete = null;
        deleteRowElement = null;
      }, 300);
    }, 200);
  }

  function closeRestoreModalWithAnimation() {
    const restoreModal = $("#restoreConfirmModal");
    const restoreBackdrop = $(".modal-backdrop");

    if (window.innerWidth <= 768) {
      $("body").css("overflow", "");
    }

    restoreModal.addClass("closing");
    restoreBackdrop.addClass("closing");

    setTimeout(() => {
      restoreModal.modal("hide");
      setTimeout(() => {
        restoreModal.removeClass("closing");
        restoreBackdrop.removeClass("closing");
        itemToRestore = null;
        restoreRowElement = null;
      }, 300);
    }, 200);
  }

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

  $("#deleteConfirmModal").on("show.bs.modal", function() {
    const confirmDeleteBtn = $("#confirmDeleteBtn");
    confirmDeleteBtn.removeClass("btn-loading");
    confirmDeleteBtn.prop("disabled", false);
    confirmDeleteBtn.find(".btn-text").show();
    confirmDeleteBtn.find(".spinner-border").hide();
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  $("#restoreConfirmModal").on("show.bs.modal", function() {
    const confirmRestoreBtn = $("#confirmRestoreBtn");
    confirmRestoreBtn.removeClass("btn-loading");
    confirmRestoreBtn.prop("disabled", false);
    confirmRestoreBtn.find(".btn-text").show();
    confirmRestoreBtn.find(".spinner-border").hide();
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  $("#deleteConfirmModal").on("hidden.bs.modal", function() {
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
    $("body").css("overflow", "");
  });

  $("#restoreConfirmModal").on("hidden.bs.modal", function() {
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
    $("body").css("overflow", "");
  });

  $("#confirmDeleteBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!itemToDelete) {
      closeDeleteModalWithAnimation();
      return;
    }

    const confirmDeleteBtn = $(this);
    confirmDeleteBtn.addClass("btn-loading");
    confirmDeleteBtn.prop("disabled", true);
    confirmDeleteBtn.find(".btn-text").hide();
    confirmDeleteBtn.find(".spinner-border").show();

    $.ajax({
      url: '/communication/delete',
      type: 'POST',
      data: {
        item_id: itemToDelete.id
      },
      dataType: 'json',
      success: function(response) {
        closeDeleteModalWithAnimation();
        showToast('success', 'Item deleted successfully!');

        // Reload the current page
        const search = $('#globalSearchInput').val().trim();
        const showDeleted = $('#showDeletedToggle').is(':checked');
        const currentPage = window.paginationData ? window.paginationData.current_page : 1;
        loadPage(currentPage, search, showDeleted);
      },
      error: function(xhr, status, error) {
        console.error('Delete error:', error);
        let errorMessage = 'Error deleting item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          }
        } catch (e) {}
        showToast('error', errorMessage);
        confirmDeleteBtn.removeClass("btn-loading");
        confirmDeleteBtn.prop("disabled", false);
        confirmDeleteBtn.find(".btn-text").show();
        confirmDeleteBtn.find(".spinner-border").hide();
        closeDeleteModalWithAnimation();
      }
    });
  });

  $("#confirmRestoreBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!itemToRestore) {
      closeRestoreModalWithAnimation();
      return;
    }

    const confirmRestoreBtn = $(this);
    confirmRestoreBtn.addClass("btn-loading");
    confirmRestoreBtn.prop("disabled", true);
    confirmRestoreBtn.find(".btn-text").hide();
    confirmRestoreBtn.find(".spinner-border").show();

    $.ajax({
      url: '/communication/restore',
      type: 'POST',
      data: {
        item_id: itemToRestore.id
      },
      dataType: 'json',
      success: function(response) {
        closeRestoreModalWithAnimation();
        showToast('success', 'Item restored successfully!');

        // Reload the current page
        const search = $('#globalSearchInput').val().trim();
        const showDeleted = $('#showDeletedToggle').is(':checked');
        const currentPage = window.paginationData ? window.paginationData.current_page : 1;
        loadPage(currentPage, search, showDeleted);
      },
      error: function(xhr, status, error) {
        console.error('Restore error:', error);
        let errorMessage = 'Error restoring item. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          }
        } catch (e) {}
        showToast('error', errorMessage);
        confirmRestoreBtn.removeClass("btn-loading");
        confirmRestoreBtn.prop("disabled", false);
        confirmRestoreBtn.find(".btn-text").show();
        confirmRestoreBtn.find(".spinner-border").hide();
        closeRestoreModalWithAnimation();
      }
    });
  });

  // ============================================
  // SHOW DELETED TOGGLE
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
  // CUSTOM DROPDOWNS AND TIMEPICKERS
  // ============================================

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
        times.push(`${displayHour}:${displayMinute} ${period}`);
      }
    }

    const allTimes = [...new Set(times)];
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
        currentIndex = currentIndex < allOptions.length - 1 ? currentIndex + 1 : 0;
        allOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        currentIndex = currentIndex > 0 ? currentIndex - 1 : allOptions.length - 1;
        allOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          timeInput.val(currentActive.data("value"));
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
        times.push(`${displayHour}:${displayMinute} ${period}`);
      }
    }

    // Combine and remove duplicates
    const allTimes = [...new Set(times)];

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
        currentIndex = currentIndex < allOptions.length - 1 ? currentIndex + 1 : 0;
        allOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (allOptions.length === 0) return;

        currentActive.removeClass("active");
        currentIndex = currentIndex > 0 ? currentIndex - 1 : allOptions.length - 1;
        allOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          timeInput.val(currentActive.data("value"));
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
        $(this).toggle(optionText.includes(searchValue));
      });
      const visibleOptions = options.filter(":visible");
      dropdown.toggleClass("show", visibleOptions.length > 0);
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
        currentIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
        visibleOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        currentIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
        visibleOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          inputField.val(currentActive.data("value"));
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
        $(this).toggle(optionText.includes(searchValue));
      });

      // Show dropdown if there are matching options
      const visibleOptions = options.filter(":visible");
      dropdown.toggleClass("show", visibleOptions.length > 0);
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
        currentIndex = currentIndex < visibleOptions.length - 1 ? currentIndex + 1 : 0;
        visibleOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        if (visibleOptions.length === 0) return;

        currentActive.removeClass("active");
        currentIndex = currentIndex > 0 ? currentIndex - 1 : visibleOptions.length - 1;
        visibleOptions.eq(currentIndex).addClass("active")[0].scrollIntoView({
          block: "nearest"
        });
      } else if (e.key === "Enter") {
        e.preventDefault();
        if (currentActive.length > 0) {
          inputField.val(currentActive.data("value"));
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

  // ============================================
  // EDIT PARTICULAR AND FILE COPY MODALS
  // ============================================

  function openEditParticularModal(commId, currentParticular) {
    $('#editParticularCommId').val(commId);
    $('#editParticularHistoryId').val(commId);
    $('#editParticularText').val(currentParticular);
    $('#editParticularText').removeClass('is-invalid');

    const saveBtn = $('#saveParticularBtn');
    saveBtn.removeClass("btn-loading");
    saveBtn.prop("disabled", false);
    saveBtn.find(".btn-text").show();
    saveBtn.find(".spinner-border").hide();

    $('#editParticularText').off('input').on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);
      if ($(this).val().trim()) {
        $(this).removeClass('is-invalid');
      }
    });

    // Show the modal
    $('#editParticularModal').modal({
      backdrop: "static",
      keyboard: false,
    });

    setTimeout(() => {
      $('#editParticularText').focus();
    }, 300);
  }

  // Function to close update modal with animation
  function closeEditParticularModal() {
    const modal = $('#editParticularModal');
    const backdrop = $('.modal-backdrop');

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
        $('#editParticularForm')[0].reset();
      }, 300);
    }, 200);
  }

  function openEditFileCopyModal(commId, currentValue) {
    $('#editFileCopyCommId').val(commId);
    $('#editFileCopyValue').val(currentValue);
    $('#editFileCopyValue').removeClass('is-invalid');

    const saveBtn = $('#saveFileCopyBtn');
    saveBtn.removeClass("btn-loading");
    saveBtn.prop("disabled", false);
    saveBtn.find(".btn-text").show();
    saveBtn.find(".spinner-border").hide();

    $('#editFileCopyModal').modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  function closeEditFileCopyModal() {
    const modal = $('#editFileCopyModal');
    const backdrop = $('.modal-backdrop');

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
        $('#editFileCopyForm')[0].reset();
      }, 300);
    }, 200); // Match this with CSS animation duration
  }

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
      if (saveBtn.prop("disabled")) return;

      const particularText = $('#editParticularText').val().trim();
      const commId = $('#editParticularCommId').val();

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

      // Send AJAX request to update particular
      $.ajax({
        url: '/communication/edit-direct',
        type: 'POST',
        data: {
          id: commId,
          commId: commId,
          column: 'particular',
          value: particularText
        },
        dataType: 'json',
        success: function(response) {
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
              setTimeout(() => cell.removeClass('updating'), 300);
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
          console.error('Error updating particular:', error);
          showToast('error', 'Error updating particular. Please try again.');

          // Reset button state - re-enable the button
          saveBtn.removeClass("btn-loading");
          saveBtn.prop("disabled", false);
          saveBtn.find(".btn-text").show();
          saveBtn.find(".spinner-border").hide();
        }
      });
    });

    $('#editFileCopyModalCloseBtn').on('click', function(e) {
      e.preventDefault();
      closeEditFileCopyModal();
    });

    $('#editFileCopyCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeEditFileCopyModal();
    });

    // Handle save file copy button click
    $('#saveFileCopyBtn').on('click', function(e) {
      e.preventDefault();

      // Check if button is already disabled (prevent multiple submissions)
      const saveBtn = $(this);
      if (saveBtn.prop("disabled")) return;

      const fileCopyValue = $('#editFileCopyValue').val();
      const commId = $('#editFileCopyCommId').val();

      // Disable the button to prevent multiple clicks
      saveBtn.addClass("btn-loading");
      saveBtn.prop("disabled", true);
      saveBtn.find(".btn-text").hide();
      saveBtn.find(".spinner-border").show();

      $.ajax({
        url: '/communication/edit-direct',
        type: 'POST',
        data: {
          id: commId,
          commId: commId,
          column: 'file_copy',
          value: fileCopyValue
        },
        dataType: 'json',
        success: function(response) {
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
              cell.text(fileCopyValue === '1' ? 'YES' : 'NO');

              // Remove animation class after delay
              setTimeout(() => cell.removeClass('updating'), 300);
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
          console.error('Error updating file copy:', error);
          showToast('error', 'Error updating file copy status. Please try again.');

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
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted == '1') return;

      const commId = row.data('id');
      const currentParticular = $(this).text().trim();
      openEditParticularModal(commId, currentParticular);
    });

    // Handle file copy cell click in the table
    $('#incomingCommunicationTable').on('click', '.file-copy', function() {
      const row = $(this).closest('tr');
      const isDeleted = row.data('deleted');

      if (isDeleted == '1') return;

      const commId = row.data('id');
      const currentValue = $(this).text().trim() === 'YES' ? '1' : '0';
      openEditFileCopyModal(commId, currentValue);
    });

    // Add hover effect to particular cells
    $('#incomingCommunicationTable').on('mouseenter', '.particular', function() {
      const row = $(this).closest('tr');
      if (row.data('deleted') != '1') {
        $(this).addClass('editable-cell');
      }
    }).on('mouseleave', '.particular', function() {
      $(this).removeClass('editable-cell');
    });

    // Add hover effect to file copy cells
    $('#incomingCommunicationTable').on('mouseenter', '.file-copy', function() {
      const row = $(this).closest('tr');
      if (row.data('deleted') != '1') {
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

    $('#editFileCopyModal').on('hidden.bs.modal', function() {
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");
    });

    $('#editFileCopyModal').on('show.bs.modal', function() {
      $(this).removeClass("closing");
      $(".modal-backdrop").removeClass("closing");
    });
  });

  // ============================================
  // NEW EXPORT FUNCTIONALITY WITH DATE RANGE
  // ============================================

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

  // Function to fetch ALL export data from the server (bypasses pagination)
  function fetchExportData(dateFrom, dateTo) {
    return $.ajax({
      url: window.location.pathname,
      type: 'GET',
      data: {
        export_data: '1',
        date_from: dateFrom,
        date_to: dateTo
      },
      dataType: 'json'
    });
  }

  // Function to build export rows from raw API data
  function buildExportRows(communication, histories) {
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
    allRows.push({
      type: 'header',
      data: headers
    });

    // Get all rows from the fetched data
    communication.forEach(function(item) {
      const dateReceived = (item.date_created || '').substring(0, 10);
      const timeReceived = (item.date_created || '').substring(11, 19);

      const rowData = [
        dateReceived || '-',
        timeReceived || '-',
        item.receiver || 'Received',
        item.reference_code || '-',
        item.document_type || '-',
        item.office || '-',
        item.particular || '-',
        item.file_copy ? 'YES' : 'NO',
        item.action_taken || 'Pending'
      ];

      allRows.push({
        type: 'main',
        data: rowData,
        commId: item.id,
        date: dateReceived
      });

      // Check for history records
      if (histories && histories[item.id]) {
        histories[item.id].forEach(function(history) {
          const historyRow = [
            history.date_processed || '-',
            history.time_processed || '-',
            history.received_by || '-',
            history.reference_code || '-',
            history.document_type || '-',
            history.office || '-',
            'REPLY TO ' + (item.particular || '-'),
            '-', // File copy column for history (not applicable)
            history.action_taken || '-'
          ];

          allRows.push({
            type: 'history',
            data: historyRow,
            commId: item.id,
            date: history.date_processed || '-'
          });
        });
      }
    });

    return allRows;
  }

  function exportToPDF(dateFrom, dateTo) {
    // Fetch ALL data from server (bypasses pagination)
    fetchExportData(dateFrom, dateTo).done(function(response) {
      if (!response.success) {
        showToast('error', 'Failed to fetch export data.');
        return;
      }

      const allRows = buildExportRows(response.communication, response.histories);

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
        const rowCells = row.data.map((cell) => ({
          text: cell,
          fontSize: 7,
          margin: [2, 2, 2, 2]
        }));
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
            vLineWidth: function() {
              return 0.3;
            },
            hLineColor: function(i) {
              return i === 0 || i === 1 ? "#2c80ff" : "#dddddd";
            },
            vLineColor: function() {
              return "#dddddd";
            },
            fillColor: function(rowIndex) {
              return rowIndex === 0 ? "#2c80ff" : null;
            },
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
      pdfMake.createPdf(docDefinition).download(`incoming_communication_${new Date().toISOString().split("T")[0]}.pdf`);
      showToast('success', 'PDF file generated successfully!');
    }).fail(function(xhr, status, error) {
      console.error('Error fetching export data:', error);
      showToast('error', 'Failed to fetch export data. Please try again.');
    });
  }

  // Updated exportToExcel function with date range
  function exportToExcel(dateFrom, dateTo) {
    // Fetch ALL data from server (bypasses pagination)
    fetchExportData(dateFrom, dateTo).done(function(response) {
      if (!response.success) {
        showToast('error', 'Failed to fetch export data.');
        return;
      }

      const allRows = buildExportRows(response.communication, response.histories);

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
      ws['!cols'] = [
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

      saveAs(blob, `incoming_communication_${new Date().toISOString().split("T")[0]}.xlsx`);
      showToast('success', 'Excel file generated successfully!');
    }).fail(function(xhr, status, error) {
      console.error('Error fetching export data:', error);
      showToast('error', 'Failed to fetch export data. Please try again.');
    });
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

  // ============================================
  // INITIALIZATION
  // ============================================

  $(document).ready(function() {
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
    // ============================================

    // Initialize toggle
    initializeToggle();

    // Attach row event handlers
    attachRowEventHandlers();

    // Animate initial rows
    animateTableRows();

    // Handle popstate for browser back/forward
    window.addEventListener('popstate', function() {
      const url = new URL(window.location.href);
      const page = url.searchParams.get('page') || 1;
      const search = url.searchParams.get('search') || '';
      const showDeleted = url.searchParams.get('show_deleted') === '1';
      loadPage(page, search, showDeleted);
    });

    // Handle window resize to maintain header alignment
    $(window).on('resize', function() {
      // Adjust for responsive
    });
  });

  // ESC key handler for delete and restore modals
  $(document).on("keydown", function(e) {
    if (e.key === "Escape" && ($("#deleteConfirmModal").hasClass("show") || $("#restoreConfirmModal").hasClass("show"))) {
      e.preventDefault();
    }
  });
</script>

<script>
  /* ============================================================
   COMMUNICATION FILES MODAL
   ============================================================ */
  (function() {
    const FILE_API = {
      list: '/communication/attachments',
      upload: '/communication/attachments/upload',
      delete: '/communication/attachments/delete',
      count: '/communication/attachments/count',
      serve: '/communication/attachments/serve'
    };

    let currentCommId = null;
    let currentRowElement = null;

    // ---------- Helpers ----------
    function formatBytes(bytes) {
      bytes = Number(bytes) || 0;
      if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
      if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
      if (bytes >= 1024) return (bytes / 1024).toFixed(2) + ' KB';
      return bytes + ' B';
    }

    function escapeHtml(s) {
      return String(s == null ? '' : s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function getFileIcon(ext) {
      ext = (ext || '').toLowerCase();
      const map = {
        pdf: {
          icon: 'fa-file-pdf',
          color: '#dc3545'
        },
        doc: {
          icon: 'fa-file-word',
          color: '#2b579a'
        },
        docx: {
          icon: 'fa-file-word',
          color: '#2b579a'
        },
        xls: {
          icon: 'fa-file-excel',
          color: '#217346'
        },
        xlsx: {
          icon: 'fa-file-excel',
          color: '#217346'
        },
        ppt: {
          icon: 'fa-file-powerpoint',
          color: '#d24726'
        },
        pptx: {
          icon: 'fa-file-powerpoint',
          color: '#d24726'
        },
        zip: {
          icon: 'fa-file-archive',
          color: '#f0ad4e'
        },
        rar: {
          icon: 'fa-file-archive',
          color: '#f0ad4e'
        },
        '7z': {
          icon: 'fa-file-archive',
          color: '#f0ad4e'
        },
        jpg: {
          icon: 'fa-file-image',
          color: '#6f42c1'
        },
        jpeg: {
          icon: 'fa-file-image',
          color: '#6f42c1'
        },
        png: {
          icon: 'fa-file-image',
          color: '#6f42c1'
        },
        gif: {
          icon: 'fa-file-image',
          color: '#6f42c1'
        },
        webp: {
          icon: 'fa-file-image',
          color: '#6f42c1'
        },
        txt: {
          icon: 'fa-file-alt',
          color: '#6c757d'
        },
        csv: {
          icon: 'fa-file-csv',
          color: '#217346'
        }
      };
      return map[ext] || {
        icon: 'fa-file',
        color: '#6c757d'
      };
    }

    // ---------- Open modal ----------
    function openFilesModal(commId, row) {
      currentCommId = commId;
      currentRowElement = row || null;

      // Populate item summary from row
      if (row) {
        const $row = $(row);
        $('#filesItemReference').text($row.find('.reference-code').text().trim() || '-');
        $('#filesItemDate').text(
          ($row.find('.date-received').text().trim() || '') + ' ' +
          ($row.find('.time-received').text().trim() || '')
        );
        $('#filesItemParticular').text($row.find('.particular').text().trim() || '-');
        $('#filesModalRefCode').text(
          $row.find('.reference-code').text().trim() ?
          '(' + $row.find('.reference-code').text().trim() + ')' : ''
        );
      } else {
        $('#filesItemReference').text('-');
        $('#filesItemDate').text('-');
        $('#filesItemParticular').text('-');
        $('#filesModalRefCode').text('');
      }

      // Reset UI
      $('#filesList').html(
        '<div class="files-empty-state text-center py-4 text-muted">' +
        '<div class="spinner-border text-primary" role="status"></div>' +
        '<p class="mb-0 mt-2">Loading files...</p></div>'
      );
      $('#filesCountBadge').text('0');
      $('#uploadProgress').hide();
      $('#fileUploadInput').val('');

      // Show the modal
      $('#filesModal').modal({
        backdrop: 'static',
        keyboard: false
      });

      // Load files
      loadFiles(commId);
    }

    function closeFilesModal() {
      const modal = $('#filesModal');
      const backdrop = $('.modal-backdrop');
      modal.addClass('closing');
      backdrop.addClass('closing');
      setTimeout(() => {
        modal.modal('hide');
        setTimeout(() => {
          modal.removeClass('closing');
          backdrop.removeClass('closing');
          currentCommId = null;
          currentRowElement = null;
          $('#uploadProgress').hide();
          $('#fileUploadInput').val('');
        }, 250);
      }, 150);
    }

    // ---------- Load files ----------
    function loadFiles(commId) {
      $.ajax({
        url: FILE_API.list,
        type: 'GET',
        data: {
          comm_id: commId
        },
        dataType: 'json',
        success: function(resp) {
          if (!resp.success) {
            renderFilesError('Failed to load files.');
            return;
          }
          renderFiles(resp.files || []);
        },
        error: function() {
          renderFilesError('Failed to load files.');
        }
      });
    }

    function renderFilesError(msg) {
      $('#filesList').html(
        '<div class="text-center text-danger py-4">' +
        '<i class="fas fa-exclamation-circle fa-2x mb-2"></i>' +
        '<p class="mb-0">' + escapeHtml(msg) + '</p></div>'
      );
    }

    function renderFiles(files) {
      $('#filesCountBadge').text(files.length);

      if (!files.length) {
        $('#filesList').html(
          '<div class="files-empty-state text-center py-4 text-muted">' +
          '<i class="fas fa-inbox fa-2x mb-2"></i>' +
          '<p class="mb-0">No files uploaded yet.</p></div>'
        );
        updateFileBadge(currentCommId, 0);
        return;
      }

      let html = '<div class="files-grid">';
      files.forEach(function(f) {
        const icon = getFileIcon(f.file_extension);
        const previewable = f.is_image || f.is_pdf;
        const sizeText = f.formatted_size || formatBytes(f.file_size);
        const viewUrl = FILE_API.serve + '?file_id=' + encodeURIComponent(f.id) + '&mode=inline';
        const dlUrl = FILE_API.serve + '?file_id=' + encodeURIComponent(f.id) + '&mode=download';

        html +=
          '<div class="file-card" data-file-id="' + f.id + '">' +
          '<div class="file-icon-col" style="color:' + icon.color + '">' +
          '<i class="fas ' + icon.icon + ' fa-2x"></i>' +
          '</div>' +
          '<div class="file-info-col">' +
          '<div class="file-name" title="' + escapeHtml(f.original_name) + '">' +
          escapeHtml(f.original_name) +
          '</div>' +
          '<div class="file-meta">' +
          '<span><i class="fas fa-hdd mr-1"></i>' + escapeHtml(sizeText) + '</span>' +
          '<span class="ml-2"><i class="fas fa-user mr-1"></i>' + escapeHtml(f.uploaded_by || '-') + '</span>' +
          '<span class="ml-2"><i class="fas fa-clock mr-1"></i>' + escapeHtml(f.uploaded_at || '-') + '</span>' +
          '</div>' +
          '</div>' +
          '<div class="file-actions-col">' +
          (previewable ?
            '<button class="btn btn-xs btn-outline-primary btn-file-view" data-id="' + f.id + '" data-name="' + escapeHtml(f.original_name) + '" title="View">' +
            '<i class="fas fa-eye"></i>' +
            '</button>' : '') +
          '<a class="btn btn-xs btn-outline-success" href="' + dlUrl + '" title="Download">' +
          '<i class="fas fa-download"></i>' +
          '</a>' +
          '<button class="btn btn-xs btn-outline-danger btn-file-delete" data-id="' + f.id + '" data-name="' + escapeHtml(f.original_name) + '" title="Delete">' +
          '<i class="fas fa-trash"></i>' +
          '</button>' +
          '</div>' +
          '<div class="file-confirm-inline">' +
          '<span class="file-confirm-text"><i class="fas fa-exclamation-triangle mr-1"></i>Delete this file?</span>' +
          '<button type="button" class="btn btn-secondary btn-file-delete-cancel" data-id="' + f.id + '">Cancel</button>' +
          '<button type="button" class="btn btn-danger btn-file-delete-confirm" data-id="' + f.id + '" data-name="' + escapeHtml(f.original_name) + '">Delete</button>' +
          '</div>' +
          '</div>';
      });
      html += '</div>';

      $('#filesList').html(html);
      updateFileBadge(currentCommId, files.length);
    }

    function updateFileBadge(commId, count) {
      const $badge = $('.file-count-badge[data-id="' + commId + '"]');
      if (!$badge.length) return;
      if (count > 0) {
        $badge.text(count).show();
      } else {
        $badge.text('').hide();
      }
    }

    function uploadFiles(files) {
      if (!currentCommId || !files || !files.length) return;

      const fd = new FormData();
      fd.append('comm_id', currentCommId);
      for (let i = 0; i < files.length; i++) {
        fd.append('files[]', files[i]);
      }

      const $progress = $('#uploadProgress');
      const $bar = $progress.find('.progress-bar');
      const $status = $progress.find('.upload-status-text');

      $progress.show();
      $bar.css('width', '0%').text('0%');
      $status.removeClass('text-danger text-success').text('Uploading ' + files.length + ' file(s)...');

      $.ajax({
        url: FILE_API.upload,
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        xhr: function() {
          const xhr = new window.XMLHttpRequest();
          xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
              const pct = Math.round((e.loaded / e.total) * 100);
              $bar.css('width', pct + '%').text(pct + '%');
            }
          }, false);
          return xhr;
        },
        success: function(resp) {
          if (resp.success) {
            $bar.css('width', '100%').text('100%');
            $status.addClass('text-success').text('Upload complete.');
            loadFiles(currentCommId);
            setTimeout(() => $progress.hide(), 1200);
            if (typeof window.showToast === 'function') {
              window.showToast('success', 'File(s) uploaded successfully!');
            }
          } else {
            $status.addClass('text-danger').text(resp.error || 'Upload failed.');
            if (typeof window.showToast === 'function') {
              window.showToast('error', resp.error || 'Upload failed.');
            }
          }
        },
        error: function(xhr) {
          let msg = 'Upload failed.';
          try {
            const r = JSON.parse(xhr.responseText);
            if (r.error) msg = r.error;
          } catch (e) {}
          $status.addClass('text-danger').text(msg);
          if (typeof window.showToast === 'function') {
            window.showToast('error', msg);
          }
        },
        complete: function() {
          $('#fileUploadInput').val('');
        }
      });
    }

    function showInlineDeleteConfirm(fileId) {
      // Revert any other confirm state first
      revertAllInlineConfirms();
      const $card = $('.file-card[data-file-id="' + fileId + '"]');
      if (!$card.length) return;
      $card.addClass('file-card-confirm');
    }

    function revertInlineDeleteConfirm(fileId) {
      const $card = $('.file-card[data-file-id="' + fileId + '"]');
      if (!$card.length) return;
      $card.removeClass('file-card-confirm');
    }

    function revertAllInlineConfirms(exceptId) {
      $('.file-card.file-card-confirm').each(function() {
        const id = String($(this).data('file-id'));
        if (exceptId != null && id === String(exceptId)) return;
        $(this).removeClass('file-card-confirm');
      });
    }

    function performDelete(fileId) {
      const $card = $('.file-card[data-file-id="' + fileId + '"]');
      const $confirmBtns = $card.find('.btn-file-delete-confirm, .btn-file-delete-cancel');
      const $delBtn = $card.find('.btn-file-delete-confirm');
      const originalHtml = $delBtn.html();

      // Show loading on the confirm button, disable both while the request runs
      $delBtn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
      $confirmBtns.prop('disabled', true);

      $.ajax({
        url: FILE_API.delete,
        type: 'POST',
        data: {
          file_id: fileId
        },
        dataType: 'json',
        success: function(resp) {
          if (resp.success) {
            if (typeof window.showToast === 'function') {
              window.showToast('success', 'File deleted successfully.');
            }
            loadFiles(currentCommId);
          } else {
            if (typeof window.showToast === 'function') {
              window.showToast('error', resp.error || 'Delete failed.');
            }
            $delBtn.html(originalHtml).prop('disabled', false);
            $confirmBtns.prop('disabled', false);
            revertInlineDeleteConfirm(fileId);
          }
        },
        error: function() {
          if (typeof window.showToast === 'function') {
            window.showToast('error', 'Delete failed.');
          }
          $delBtn.html(originalHtml).prop('disabled', false);
          $confirmBtns.prop('disabled', false);
          revertInlineDeleteConfirm(fileId);
        }
      });
    }

    // ---------- Wire table buttons ----------
    $(document).on('click', '.btn-files', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id');
      const row = $(this).closest('tr')[0];
      openFilesModal(id, row);
    });

    // ---------- Modal wiring ----------
    $('#filesModalCloseBtn, #filesModalCancelBtn').on('click', function(e) {
      e.preventDefault();
      closeFilesModal();
    });

    $('#refreshFilesBtn').on('click', function(e) {
      e.preventDefault();
      if (currentCommId) loadFiles(currentCommId);
    });

    // Dropzone
    const dropzone = document.getElementById('uploadDropzone');
    const fileInput = document.getElementById('fileUploadInput');

    if (dropzone && fileInput) {
      dropzone.addEventListener('click', function(e) {
        // Ignore clicks on progress area
        if (e.target.closest('#uploadProgress')) return;
        fileInput.click();
      });

      fileInput.addEventListener('change', function() {
        if (this.files && this.files.length) {
          uploadFiles(this.files);
        }
      });

      ['dragenter', 'dragover'].forEach(function(evt) {
        dropzone.addEventListener(evt, function(e) {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.add('dragover');
        });
      });
      ['dragleave', 'drop'].forEach(function(evt) {
        dropzone.addEventListener(evt, function(e) {
          e.preventDefault();
          e.stopPropagation();
          dropzone.classList.remove('dragover');
        });
      });
      dropzone.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length) {
          uploadFiles(dt.files);
        }
      });
    }

    // View file (image/pdf) in a new tab
    $(document).on('click', '.btn-file-view', function(e) {
      e.preventDefault();
      const id = $(this).data('id');
      const url = FILE_API.serve + '?file_id=' + encodeURIComponent(id) + '&mode=inline';
      window.open(url, '_blank');
    });

    // Clicking the trash icon enters inline-confirm mode
    $(document).on('click', '.btn-file-delete', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id');
      showInlineDeleteConfirm(id);
    });

    // Cancel the inline delete confirmation
    $(document).on('click', '.btn-file-delete-cancel', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id');
      revertInlineDeleteConfirm(id);
    });

    // Confirm the inline delete
    $(document).on('click', '.btn-file-delete-confirm', function(e) {
      e.preventDefault();
      e.stopPropagation();
      const id = $(this).data('id');
      performDelete(id);
    });

    $(document).on('keydown', function(e) {
      if (e.key === 'Escape') {
        revertAllInlineConfirms();
      }
    });

    // ---------- Load file counts for current page ----------
    function refreshFileCounts() {
      const ids = [];
      $('#communicationTableBody tr').each(function() {
        const id = $(this).data('id');
        if (id) ids.push(id);
      });
      if (!ids.length) return;
      $.ajax({
        url: FILE_API.count,
        type: 'GET',
        data: {
          comm_ids: ids.join(',')
        },
        dataType: 'json',
        success: function(resp) {
          if (!resp.success) return;
          const counts = resp.counts || {};
          $('#communicationTableBody tr').each(function() {
            const id = $(this).data('id');
            if (!id) return;
            updateFileBadge(id, counts[id] || counts[String(id)] || 0);
          });
        }
      });
    }

    // Initial load
    $(document).ready(refreshFileCounts);

    // After pagination AJAX re-renders the table, counts need refreshing.
    const tbodyEl = document.getElementById('communicationTableBody');
    if (tbodyEl && window.MutationObserver) {
      let t;
      new MutationObserver(function() {
        clearTimeout(t);
        t = setTimeout(refreshFileCounts, 200);
      }).observe(tbodyEl, {
        childList: true
      });
    }
  })();
</script>

</html>