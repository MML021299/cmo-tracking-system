<!-- Incoming Received Documents Specific JavaScript -->
<script>
  // Date formatting function for MM/DD/YYYY
  function formatDateMMDDYYYY(dateString) {
    if (!dateString || dateString.trim() === '') return '';

    // Try to parse the date
    const date = new Date(dateString);
    if (isNaN(date.getTime())) {
      // If not a valid date, try different formats
      const parts = dateString.split(/[-/]/);
      if (parts.length === 3) {
        // Check if it's already in MM/DD/YYYY format
        if (parts[0].length === 2 && parts[1].length === 2 && parts[2].length === 4) {
          return dateString;
        }
        // If it's in YYYY-MM-DD format
        if (parts[0].length === 4 && parts[1].length === 2 && parts[2].length === 2) {
          return `${parts[1]}/${parts[2]}/${parts[0]}`;
        }
      }
      return dateString; // Return original if can't parse
    }

    // Format as MM/DD/YYYY
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const year = date.getFullYear();

    return `${month}/${day}/${year}`;
  }

  // Date parsing function to convert MM/DD/YYYY to YYYY-MM-DD for backend
  function parseDateMMDDYYYYtoYYYYMMDD(dateString) {
    if (!dateString || dateString.trim() === '') return '';

    const parts = dateString.split('/');
    if (parts.length === 3) {
      const month = parts[0].padStart(2, '0');
      const day = parts[1].padStart(2, '0');
      const year = parts[2];

      // Validate the date
      const date = new Date(`${year}-${month}-${day}`);
      if (!isNaN(date.getTime())) {
        return `${year}-${month}-${day}`;
      }
    }

    // Try to parse as is
    const date = new Date(dateString);
    if (!isNaN(date.getTime())) {
      return date.toISOString().split('T')[0];
    }

    return dateString; // Return original if can't parse
  }

  // Toast notification function
  function showToast(type, message) {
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

  // Function to add new row to DataTable without reloading
  function addNewRowToTable(newDocumentData) {
    if (!window.documentsDataTable) return;

    // Format date to MM/DD/YYYY
    const formattedDate = formatDateMMDDYYYY(newDocumentData.date_received);

    // Create the new row HTML
    const newRow = `
    <tr data-id="${newDocumentData.id}" data-file="${newDocumentData.file_url || ''}" data-original-date="${newDocumentData.date_received || ''}">
      <td class="date-received">${formattedDate || ''}</td>
      <td class="ref-no-incoming">${newDocumentData.reference_code_incoming || ''}</td>
      <td class="office-origin">${newDocumentData.office || ''}</td>
      <td class="subject-cell" data-id="${newDocumentData.id}" data-subject="${newDocumentData.subject || ''}">
        <div class="subject-content">
          <span class="subject-text">${newDocumentData.subject || ''}</span>
        </div>
      </td>
      <td class="action-taken">${newDocumentData.action_taken || 'Pending'}</td>
      <td class="ref-no-outgoing">${newDocumentData.reference_code_outgoing || ''}</td>
      <td class="remarks">${newDocumentData.remarks || ''}</td>
      <td>
        <div class="doc-info-buttons">
          <button class="btn btn-view btn-sm" data-id="${newDocumentData.id}">
            <i class="fas fa-eye"></i> View
          </button>
          <button class="btn btn-update btn-sm" data-id="${newDocumentData.id}">
            <i class="fas fa-edit"></i> Update
          </button>
        </div>
      </td>
      <td>
        <button class="btn btn-delete btn-sm" data-id="${newDocumentData.id}">
          <i class="fas fa-trash"></i>
        </button>
      </td>
    </tr>
  `;

    // Add the row to DataTable
    const rowNode = window.documentsDataTable.row.add($(newRow)).draw(false).node();

    // Set the data-file attribute on the row node
    $(rowNode).attr('data-file', newDocumentData.file_url || '');
    $(rowNode).attr('data-original-date', newDocumentData.date_received || '');

    // Re-attach event handlers to the new row
    attachRowEventHandlers();
  }

  // Function to attach event handlers to table rows
  function attachRowEventHandlers() {
    // View button handler - ALWAYS opens history modal
    $("#incomingDocumentsTable").off('click', '.btn-view').on("click", ".btn-view", function(e) {
      e.preventDefault();
      e.stopPropagation(); // Prevent event from bubbling to row click

      const documentId = $(this).data('id');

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
        url: '/incoming-received-documents-history',
        type: 'GET',
        data: {
          id: documentId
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
          showToast('error', 'Failed to load document history.');
        }
      });
    });

    // Update button handler
    $("#incomingDocumentsTable").off('click', '.btn-update').on("click", ".btn-update", function(e) {
      e.preventDefault();
      e.stopPropagation(); // Prevent event from bubbling to row click

      const documentId = $(this).data('id');
      const row = $(this).closest("tr");

      // Get original date from data attribute
      const originalDate = row.attr('data-original-date') || '';

      // Get the row data from table cells
      const rowData = {
        id: documentId,
        date_received: originalDate, // Use original YYYY-MM-DD format
        reference_code_incoming: row.find(".ref-no-incoming").text().trim(),
        office: row.find(".office-origin").text().trim(),
        subject: row.find(".subject-text").text().trim(),
        action_taken: row.find(".action-taken").text().trim(),
        reference_code_outgoing: row.find(".ref-no-outgoing").text().trim(),
        remarks: row.find(".remarks").text().trim()
      };

      // Open update modal with row data
      openUpdateModal(rowData, row[0]);
    });

    // Delete button handler
    $("#incomingDocumentsTable").off('click', '.btn-delete').on("click", ".btn-delete", function(e) {
      e.preventDefault();
      e.stopPropagation(); // Prevent event from bubbling to row click

      const documentId = $(this).data('id');
      const row = $(this).closest("tr");
      const referenceNo = row.find(".ref-no-incoming").text();
      const subject = row.find(".subject-text").text();

      // Store row element for removal
      deleteRowElement = row[0];

      // Open delete confirmation modal
      openDeleteConfirmModal(documentId, referenceNo, subject);
    });

    // Row click to open file - MODIFIED: Exclude Subject column and action buttons
    $("#incomingDocumentsTable tbody").off('click', 'tr').on("click", "tr", function(e) {
      // Check if click was on action buttons or inside the action buttons container
      if ($(e.target).closest('.doc-info-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0 ||
        $(e.target).is('i') ||
        $(e.target).hasClass('subject-cell') ||
        $(e.target).closest('.subject-cell').length > 0 ||
        $(e.target).hasClass('subject-text') ||
        $(e.target).closest('.subject-content').length > 0) {
        return; // Don't open file if clicking on Subject column or action buttons
      }

      const fileUrl = $(this).attr('data-file');

      if (fileUrl && fileUrl.trim() !== '') {
        window.open(fileUrl, '_blank');
      }
    });

    // Subject cell click handler - Open edit modal when clicking anywhere in subject cell
    $("#incomingDocumentsTable").off('click', '.subject-cell').on("click", ".subject-cell", function(e) {
      e.preventDefault();
      e.stopPropagation(); // Prevent event from bubbling to row click

      const documentId = $(this).data('id');
      const subject = $(this).data('subject');
      const row = $(this).closest('tr');

      // Open edit subject modal
      openEditSubjectModal(documentId, subject, row);
    });

    // Subject content click handler (for clicking on text)
    $("#incomingDocumentsTable").off('click', '.subject-content').on("click", ".subject-content", function(e) {
      e.preventDefault();
      e.stopPropagation(); // Prevent event from bubbling

      const cell = $(this).closest('.subject-cell');
      const documentId = cell.data('id');
      const subject = cell.data('subject');
      const row = cell.closest('tr');

      // Open edit subject modal
      openEditSubjectModal(documentId, subject, row);
    });

    // Subject text click handler
    $("#incomingDocumentsTable").off('click', '.subject-text').on("click", ".subject-text", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const cell = $(this).closest('.subject-cell');
      const documentId = cell.data('id');
      const subject = cell.data('subject');
      const row = cell.closest('tr');

      // Open edit subject modal
      openEditSubjectModal(documentId, subject, row);
    });
  }

  // Function to open edit subject modal
  function openEditSubjectModal(documentId, subject, rowElement) {
    // Store the row data for later use
    window.currentEditSubjectRow = {
      id: documentId,
      element: rowElement,
      originalSubject: subject,
    };

    // Populate the form
    $("#editSubjectId").val(documentId);
    $("#editSubject").val(subject || "");

    // Show the modal
    $("#editSubjectModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  // Function to close edit subject modal with animation
  function closeEditSubjectModalWithAnimation() {
    const modal = $("#editSubjectModal");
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
        window.currentEditSubjectRow = null;
      }, 300);
    }, 200);
  }

  // Initialize edit subject modal when shown
  $("#editSubjectModal").on("show.bs.modal", function() {
    // Reset validation classes
    $("#editSubjectForm").find(".form-control").removeClass("is-invalid");

    // Reset submit button
    const submitBtn = $("#editSubjectSubmitBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  // Handle edit subject modal hidden event
  $("#editSubjectModal").on("hidden.bs.modal", function() {
    // Clear form
    $("#editSubjectForm")[0].reset();
  });

  // Handle edit subject modal close button clicks
  $("#editSubjectModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeEditSubjectModalWithAnimation();
  });

  $("#editSubjectModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeEditSubjectModalWithAnimation();
  });

  // Edit subject form submission
  $("#editSubjectForm").on("submit", function(e) {
    e.preventDefault();

    // Validate form
    let isValid = true;
    const subjectField = $("#editSubject");

    if (!subjectField.val() || subjectField.val().trim() === "") {
      subjectField.addClass("is-invalid");
      isValid = false;
    } else {
      subjectField.removeClass("is-invalid");
    }

    if (!isValid) {
      return;
    }

    // Show loading state
    const submitBtn = $("#editSubjectSubmitBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    // Prepare form data
    const formData = new FormData();
    formData.append('id', $("#editSubjectId").val());
    formData.append('subject', $("#editSubject").val().toUpperCase());
    formData.append('user_id', $("#editSubjectUserId").val());

    // Submit the form via AJAX
    $.ajax({
      url: '/incoming-received-document/update-subject',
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
          // Close modal
          closeEditSubjectModalWithAnimation();

          // Show success message
          showToast('success', responseData.message || 'Subject updated successfully!');

          // Update the table row without reloading the page
          if (window.currentEditSubjectRow && window.currentEditSubjectRow.element) {
            const row = $(window.currentEditSubjectRow.element);
            const newSubject = $("#editSubject").val().toUpperCase();

            // Update subject cell
            row.find('.subject-text').text(newSubject);
            row.find('.subject-cell').attr('data-subject', newSubject);

            // Update data attribute
            row.find('.subject-cell').data('subject', newSubject);
          }
        } else {
          showToast('error', responseData.message || 'Error updating subject.');
        }

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr, status, error) {
        console.error('Update subject xhr:', xhr.responseText);
        console.error('Update subject error:', error);

        // Show error message
        let errorMsg = 'Error updating subject. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) errorMsg = response.message;
        } catch (e) {}

        showToast('error', errorMsg);

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  // Real-time validation for edit subject form field
  $("#editSubject").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // Function to open update modal with row data
  function openUpdateModal(rowData, rowElement) {
    // Store the row data for later use
    window.currentUpdateRow = {
      id: rowData.id,
      element: rowElement,
      originalData: rowData,
    };

    // Populate ONLY the Subject field (readonly)
    $("#updateRowId").val(rowData.id);
    $("#updateSubject").val(rowData.subject || "");

    // Format date to MM/DD/YYYY for display
    const formattedDate = formatDateMMDDYYYY(rowData.date_received || "");

    // ALL OTHER FIELDS ARE EMPTY INITIALLY
    $("#updateDateReceived").val(formattedDate || "");
    $("#updateReferenceNoIncoming").val(rowData.reference_code_incoming || "");
    $("#updateOfficeOrigin").val(rowData.office || "");
    $("#updateReferenceNoOutgoing").val(rowData.reference_code_outgoing || "");
    $("#updateActionTaken").val(rowData.action_taken || "");
    $("#updateRemarks").val(rowData.remarks || "");

    // Show current file if exists
    const currentFileContainer = $('#currentFileContainer');
    currentFileContainer.empty();
    const fileUrl = $(rowElement).attr('data-file');

    if (fileUrl) {
      currentFileContainer.html(`
        <div class="alert alert-info py-2" style="font-size: 0.75rem;">
          <i class="fas fa-paperclip mr-1"></i>
          Current file: 
          <a href="${fileUrl}" target="_blank" class="ml-1">
            ${fileUrl.split('/').pop()}
          </a>
        </div>
      `);
    }

    // Initialize datepicker with MM/DD/YYYY format
    $("#updateDateReceived")
      .datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "mm/dd/yy", // Changed to MM/DD/YYYY format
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

    // Convert all text inputs to uppercase as user types (except date)
    $("#updateDocumentModal input[type='text']:not(#updateDateReceived), #updateDocumentModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    // Show the modal
    $("#updateDocumentModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  // Function to close update modal with animation
  function closeUpdateModalWithAnimation() {
    const modal = $("#updateDocumentModal");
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

  // Initialize update modal when shown
  $("#updateDocumentModal").on("show.bs.modal", function() {
    // Reset validation classes
    $("#updateDocumentForm").find(".form-control").removeClass("is-invalid");

    // Reset submit button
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
  $("#updateDocumentModal").on("hidden.bs.modal", function() {
    // Destroy datepicker to prevent conflicts
    $("#updateDateReceived").datepicker("destroy");

    // Remove uppercase conversion handlers
    $("#updateDocumentModal input[type='text'], #updateDocumentModal textarea").off('input');

    // Clear file input
    $("#updateFileUpload").val('');
    $("#updateFileLabel").text('Choose new file (optional - leave empty to keep current)');
    $("#currentFileContainer").empty();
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

  // Update form submission
  $("#updateDocumentForm").on("submit", function(e) {
    e.preventDefault();

    // Validate form - only validate required fields
    let isValid = true;
    const requiredFields = [
      "#updateDateReceived",
      "#updateReferenceNoIncoming",
      "#updateSubject"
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

    // Validate date format (MM/DD/YYYY)
    const dateField = $("#updateDateReceived");
    const datePattern = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    // Show loading state
    const submitBtn = $("#updateSubmitBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    // Prepare form data using FormData to handle file upload
    const formData = new FormData(this);

    // Convert date from MM/DD/YYYY to YYYY-MM-DD for backend
    const dateReceived = $("#updateDateReceived").val();
    if (dateReceived) {
      const convertedDate = parseDateMMDDYYYYtoYYYYMMDD(dateReceived);
      formData.set('date_received', convertedDate);
    }

    // Add user info
    formData.append('user_id', $("#updateUserId").val());
    formData.append('user', '<?php echo ($_SESSION["user"]["first_name"] ?? "") . " " . ($_SESSION["user"]["last_name"] ?? ""); ?>');

    // Submit the form via AJAX
    $.ajax({
      url: '/incoming-received-document/update',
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
          // Close modal
          closeUpdateModalWithAnimation();

          // Show success message
          showToast('success', responseData.message || 'Document updated successfully!');

          // Update the table row without reloading the page
          if (window.currentUpdateRow && window.currentUpdateRow.element) {
            const updatedData = responseData.data || {
              date_received: parseDateMMDDYYYYtoYYYYMMDD($("#updateDateReceived").val()),
              reference_code_incoming: $("#updateReferenceNoIncoming").val().toUpperCase(),
              office: $("#updateOfficeOrigin").val().toUpperCase(),
              subject: $("#updateSubject").val().toUpperCase(),
              action_taken: $("#updateActionTaken").val().toUpperCase(),
              reference_code_outgoing: $("#updateReferenceNoOutgoing").val().toUpperCase(),
              remarks: $("#updateRemarks").val().toUpperCase()
            };

            // Add file URL if available
            if (responseData.data && responseData.data.file_url) {
              updatedData.file_url = responseData.data.file_url;
            }

            // Update the table row
            updateTableRow(window.currentUpdateRow.element, updatedData);
          }
        } else {
          showToast('error', responseData.message || 'Error updating document.');
        }

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr, status, error) {
        console.error('Update xhr:', xhr.responseText);
        console.error('Update error:', error);

        // Show error message
        let errorMsg = 'Error updating document. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) errorMsg = response.message;
        } catch (e) {}

        showToast('error', errorMsg);

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  // Real-time validation for update form fields
  $("#updateDocumentForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // Function to update table row
  function updateTableRow(rowElement, updatedData) {
    // Update the row with new data
    const row = $(rowElement);

    // Format date to MM/DD/YYYY for display
    const formattedDate = formatDateMMDDYYYY(updatedData.date_received);

    // Update all cells
    row.find('.date-received').text(formattedDate || '');
    row.find('.ref-no-incoming').text(updatedData.reference_code_incoming || '');
    row.find('.office-origin').text(updatedData.office || '');
    row.find('.subject-text').text(updatedData.subject || '');
    row.find('.subject-cell').attr('data-subject', updatedData.subject || '');
    row.find('.action-taken').text(updatedData.action_taken || 'Pending');
    row.find('.ref-no-outgoing').text(updatedData.reference_code_outgoing || '');
    row.find('.remarks').text(updatedData.remarks || '');

    // Update data attributes
    if (updatedData.date_received) {
      row.attr('data-original-date', updatedData.date_received);
    }

    if (updatedData.file_url) {
      row.attr('data-file', updatedData.file_url);
    }

    // If using DataTables, you might need to redraw
    if (window.documentsDataTable) {
      window.documentsDataTable.draw(false);
    }
  }

  // Delete Confirmation Modal Functions
  let documentToDelete = null;
  let deleteRowElement = null;

  // Function to open delete confirmation modal
  function openDeleteConfirmModal(documentId, referenceNo, subject) {
    documentToDelete = {
      id: documentId,
      referenceNo: referenceNo,
      subject: subject,
    };

    // Update modal content
    $("#deleteReferenceNo").text(referenceNo);
    $("#deleteDocumentSubject").text(
      subject || "No subject available"
    );
    $("#deleteDocumentDetails").html(
      `You are about to delete this document. This action cannot be undone.`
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

  // Function to close delete confirmation modal with animation
  function closeDeleteModalWithAnimation() {
    const deleteModal = $("#deleteConfirmModal");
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

      // Remove closing classes after hiding
      setTimeout(() => {
        deleteModal.removeClass("closing");
        deleteBackdrop.removeClass("closing");

        // Reset delete variables
        documentToDelete = null;
        deleteRowElement = null;
      }, 300);
    }, 200);
  }

  // Initialize create modal when shown
  $("#createDocumentModal").on("show.bs.modal", function() {
    // Reset form when modal is about to show
    $("#createDocumentForm")[0].reset();

    // Remove validation classes
    $("#createDocumentForm").find(".form-control").removeClass("is-invalid");

    // Reset submit button
    const submitBtn = $("#submitDocumentBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    // Remove closing classes if they exist
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    // Set today's date as default in MM/DD/YYYY format
    const today = new Date();
    const formattedDate = (today.getMonth() + 1).toString().padStart(2, '0') + '/' +
      today.getDate().toString().padStart(2, '0') + '/' +
      today.getFullYear();
    $("#dateReceived").val(formattedDate);

    // Initialize datepicker with MM/DD/YYYY format
    $("#dateReceived")
      .datepicker({
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: "mm/dd/yy", // Changed to MM/DD/YYYY format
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

    // Make all inputs uppercase as user types (except date field)
    $("#createDocumentModal input[type='text']:not(#dateReceived), #createDocumentModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;

      // Convert to uppercase
      $(this).val(currentValue.toUpperCase());

      // Restore cursor position
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    // Reset file label
    $("#fileLabelCreate").text("Choose file (optional - PDF, DOC, JPG, PNG)");
  });

  // Handle modal hidden event
  $("#createDocumentModal").on("hidden.bs.modal", function() {
    // Destroy datepicker to prevent conflicts
    $("#dateReceived").datepicker("destroy");

    // Remove uppercase conversion handlers
    $("#createDocumentModal input[type='text'], #createDocumentModal textarea").off('input');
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

  // Modal close with animation function
  function closeModalWithAnimation() {
    const modal = $("#createDocumentModal");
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
    }, 200);
  }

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

  // Create form submission - UPDATED: File is now optional
  $("#createDocumentForm").on("submit", function(e) {
    e.preventDefault();

    // Validate form (file is NOT required)
    let isValid = true;
    const requiredFields = [
      "#dateReceived",
      "#referenceNoIncoming",
      "#officeOrigin",
      "#subject"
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

    // Validate date format (MM/DD/YYYY)
    const dateField = $("#dateReceived");
    const datePattern = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) {
      return;
    }

    // Show loading state
    const submitBtn = $("#submitDocumentBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    // Prepare form data using FormData to handle file upload
    const formData = new FormData(this);

    // Convert date from MM/DD/YYYY to YYYY-MM-DD for backend
    const dateReceived = $("#dateReceived").val();
    if (dateReceived) {
      const convertedDate = parseDateMMDDYYYYtoYYYYMMDD(dateReceived);
      formData.set('date_received', convertedDate);
    }

    formData.append('user_id', '<?php echo $_SESSION["user"]["user_id"] ?? ""; ?>');

    // Submit form via AJAX
    $.ajax({
      url: '/incoming-received-document/create',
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
          // Close modal
          closeModalWithAnimation();

          // Show success message
          showToast('success', responseData.message || 'Document created successfully!');

          // Add the new document to the DataTable WITHOUT reloading the page
          if (responseData && responseData.id) {
            // Prepare the new document data for the table
            const newDocumentData = {
              id: responseData.id,
              date_received: responseData.data?.date_received || parseDateMMDDYYYYtoYYYYMMDD($("#dateReceived").val()),
              reference_code_incoming: responseData.data?.reference_code_incoming || $("#referenceNoIncoming").val().toUpperCase(),
              office: responseData.data?.office || $("#officeOrigin").val().toUpperCase(),
              subject: responseData.data?.subject || $("#subject").val().toUpperCase(),
              action_taken: responseData.data?.action_taken || $("#actionTaken").val().toUpperCase() || 'Pending',
              reference_code_outgoing: responseData.data?.reference_code_outgoing || $("#referenceNoOutgoing").val().toUpperCase(),
              remarks: responseData.data?.remarks || $("#remarks").val().toUpperCase()
            };

            // Get file URL from response data
            if (responseData.data && responseData.data.document_file) {
              newDocumentData.file_url = '/uploads/legislations/incoming_received_documents/' + responseData.data.document_file;
            } else if (responseData.data && responseData.data.file_url) {
              newDocumentData.file_url = responseData.data.file_url;
            }

            // Add the new row to the DataTable
            addNewRowToTable(newDocumentData);
          }
        } else {
          showToast('error', responseData.message || 'Error creating document.');
        }

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr, status, error) {
        console.error('Create error:', error, xhr.responseText);

        // Parse error message if available
        let errorMessage = 'Error creating document. Please try again.';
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

        // Reset button state
        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  // Real-time validation for form fields
  $("#createDocumentForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // Disable ESC key for delete modal
  $(document).on("keydown", function(e) {
    if (e.key === "Escape" && $("#deleteConfirmModal").hasClass("show")) {
      e.preventDefault();
      // Do nothing - modal won't close on ESC
    }
  });

  // Adjust modal on window resize
  $(window).on("resize", function() {
    if ($("#deleteConfirmModal").hasClass("show")) {
      // Re-adjust modal position for mobile
      if (window.innerWidth <= 576) {
        $("#deleteConfirmModal").find(".modal-dialog").css({
          "margin-top": "20px",
          "margin-bottom": "20px",
        });
      } else {
        $("#deleteConfirmModal").find(".modal-dialog").css({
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
      } else {
        const modalContent = $("#deleteConfirmModal").find(
          ".modal-content"
        );
        modalContent.css("max-height", "");
        modalContent.css("overflow-y", "");
      }
    }
  });

  // Store the row element when opening delete modal
  $("#incomingDocumentsTable").on("click", ".btn-delete", function(e) {
    e.preventDefault();
    e.stopPropagation();

    const documentId = $(this).data('id');
    const row = $(this).closest("tr");
    const referenceNo = row.find(".ref-no-incoming").text();
    const subject = row.find(".subject-text").text();

    // Store row element for removal
    deleteRowElement = row[0];

    // Open delete confirmation modal
    openDeleteConfirmModal(documentId, referenceNo, subject);
  });

  // Handle confirm delete button click
  $("#confirmDeleteBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!documentToDelete) {
      closeDeleteModalWithAnimation();
      return;
    }

    // Show loading state
    const confirmDeleteBtn = $(this);
    confirmDeleteBtn.addClass("btn-loading");
    confirmDeleteBtn.prop("disabled", true);
    confirmDeleteBtn.find(".btn-text").hide();
    confirmDeleteBtn.find(".spinner-border").show();

    // Send delete request via AJAX
    $.ajax({
      url: '/incoming-received-document/delete',
      type: 'POST',
      data: {
        document_id: documentToDelete.id
      },
      dataType: 'json',
      success: function(response) {
        // Close modal
        closeDeleteModalWithAnimation();

        // Show success message
        showToast('success', 'Document deleted successfully!');

        // Remove the row from DataTable
        if (window.documentsDataTable && deleteRowElement) {
          const row = window.documentsDataTable.row($(deleteRowElement));
          row.remove().draw();
        } else {
          // Fallback: reload the page after a short delay
          setTimeout(() => {
            location.reload();
          }, 1000);
        }
      },
      error: function(xhr, status, error) {
        console.error('Delete error:', error);
        console.error('Delete xhr.responseText:', xhr.responseText);

        // Parse error message if available
        let errorMessage = 'Error deleting document. Please try again.';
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

        closeDeleteModalWithAnimation();
      }
    });
  });

  // File input label update
  $('#fileUploadCreate').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    $('#fileLabelCreate').text(fileName || 'Choose file (optional - PDF, DOC, JPG, PNG)');
  });

  $('#updateFileUpload').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    $('#updateFileLabel').text(fileName || 'Choose new file (optional - leave empty to keep current)');
  });

  // DataTable Initialization with WORKING PDF EXPORT
  if (document.getElementById("incomingDocumentsTable")) {
    $(document).ready(function() {
      // Initialize DataTable with simple configuration
      const table = $("#incomingDocumentsTable").DataTable({
        destroy: true,
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
          '<"row"<"col-sm-12"tr>>' +
          '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        pageLength: -1,
        order: [
          [0, 'desc']
        ],
        columnDefs: [{
            targets: [7, 8], // DOC INFO and Delete columns
            orderable: false,
            searchable: false,
          },
          {
            targets: [0, 1, 2, 3, 4, 5, 6], // Other columns
            orderable: false,
          },
        ],
        scrollX: true,
        autoWidth: false,
        fixedHeader: true,
        responsive: true,
        createdRow: function(row, data, dataIndex) {
          // This ensures the row has proper event handlers when created
          $(row).attr('data-id', data[0]); // Assuming ID is in first column
        }
      });

      window.documentsDataTable = table;

      // Custom search functionality
      $(".dataTables_filter input").on("keyup", function() {
        table.search(this.value).draw();
      });

      // Attach event handlers to initial rows
      attachRowEventHandlers();

      // Export to PDF functionality - FIXED VERSION
      $("#exportToPdf").on("click", function() {
        // Show loading state
        const exportBtn = $(this);
        const originalHtml = exportBtn.html();
        exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating PDF...');
        exportBtn.prop("disabled", true);

        try {
          // Get ACTUAL table data from the HTML table, not DataTable cache
          const headers = [];
          const tableData = [];

          // Get headers from the actual table (only first 7 columns)
          $("#incomingDocumentsTable thead th").each(function(index) {
            if (index < 7) {
              // Get the actual text content, handling <br> tags
              const headerText = $(this).text().trim();
              headers.push(headerText);
            }
          });

          // Get data from the ACTUAL table rows (not DataTable cache)
          $("#incomingDocumentsTable tbody tr").each(function() {
            const row = [];
            const $row = $(this);

            // Get first 7 columns of the actual row
            $row.find("td").each(function(index) {
              if (index < 7) {
                let cellContent = $(this).text().trim();

                // For subject column, get the text content
                if (index === 3) {
                  cellContent = $(this).find('.subject-text').text().trim();
                }

                // Handle Action Taken column - if it's empty, show "Pending"
                if (index === 4 && (!cellContent || cellContent === '')) {
                  cellContent = 'Pending';
                }

                row.push(cellContent || '-');
              }
            });

            // Only add row if it has data (and is not filtered out by DataTable search)
            if ($row.is(':visible') && row.length > 0) {
              tableData.push(row);
            }
          });

          // Define column widths to fit on page
          const columnWidths = [
            '12%', // DATE RECEIVED
            '15%', // REFERENCE NO. INCOMING
            '15%', // OFFICE OF ORIGIN
            '20%', // SUBJECT
            '12%', // ACTION TAKEN
            '15%', // REFERENCE NO. OUTGOING
            '11%' // REMARKS/FINAL ACTION TAKEN
          ];

          // Format headers for better readability
          const formattedHeaders = headers.map(header => ({
            text: header,
            style: "tableHeader",
            alignment: "center",
            bold: true,
            fontSize: 8
          }));

          // Create PDF document definition
          const docDefinition = {
            pageSize: 'A4',
            pageOrientation: 'landscape',
            pageMargins: [20, 60, 20, 60],
            header: {
              text: "OFFICE OF THE CITY MAYOR - TRACKING OFFICE\nINCOMING RECEIVED DOCUMENTS",
              style: "header",
              alignment: "center",
              margin: [0, 10, 0, 10],
              fontSize: 10
            },
            footer: function(currentPage, pageCount) {
              return {
                columns: [{
                    text: `Generated on: ${new Date().toLocaleDateString('en-US', { 
                      year: 'numeric', 
                      month: 'long', 
                      day: 'numeric',
                      hour: '2-digit',
                      minute: '2-digit'
                    })}`,
                    alignment: "left",
                    fontSize: 7,
                    margin: [20, 0, 0, 20],
                  },
                  {
                    text: `Page ${currentPage} of ${pageCount}`,
                    alignment: "center",
                    fontSize: 8,
                    margin: [0, 0, 0, 20],
                  },
                ],
              };
            },
            content: [{
              table: {
                headerRows: 1,
                widths: columnWidths,
                body: [
                  formattedHeaders,
                  ...tableData.map(row =>
                    row.map(cell => ({
                      text: cell || '-',
                      fontSize: 7,
                      margin: [2, 2, 2, 2]
                    }))
                  ),
                ],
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
                fillColor: function(rowIndex) {
                  return rowIndex === 0 ? "#2c80ff" : null;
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
          pdfMake
            .createPdf(docDefinition)
            .download(`incoming_received_documents_${new Date().toISOString().split("T")[0]}.pdf`);

          // Show success message
          setTimeout(function() {
            const desktopAlert = $('<div class="desktop-alert alert alert-success">')
              .html('<i class="fas fa-check-circle mr-2"></i>PDF generated successfully!')
              .css({
                position: "fixed",
                top: "20px",
                right: "20px",
                "z-index": "9999",
                "max-width": "350px",
                padding: "12px 16px",
                "border-radius": "8px",
                "box-shadow": "0 4px 12px rgba(0,0,0,0.15)",
                animation: "fadeInRight 0.3s ease",
                "border-left": "4px solid #28a745",
              })
              .appendTo("body");

            setTimeout(() => {
              desktopAlert.fadeOut(300, function() {
                $(this).remove();
              });
            }, 3000);
          }, 1000);
        } catch (error) {
          console.error("PDF generation error:", error);

          // Show error message
          const errorAlert = $('<div class="desktop-alert alert alert-danger">')
            .html('<i class="fas fa-exclamation-circle mr-2"></i>Failed to generate PDF. Please try again.')
            .css({
              position: "fixed",
              top: "20px",
              right: "20px",
              "z-index": "9999",
              "max-width": "350px",
              padding: "12px 16px",
              "border-radius": "8px",
              "box-shadow": "0 4px 12px rgba(0,0,0,0.15)",
              animation: "fadeInRight 0.3s ease",
              "border-left": "4px solid #dc3545",
            })
            .appendTo("body");

          setTimeout(() => {
            errorAlert.fadeOut(300, function() {
              $(this).remove();
            });
          }, 3000);
        } finally {
          // Reset button after 2 seconds
          setTimeout(function() {
            exportBtn.html(originalHtml);
            exportBtn.prop("disabled", false);
          }, 2000);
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