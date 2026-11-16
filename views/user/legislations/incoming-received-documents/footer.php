<!-- Incoming Received Documents Specific JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.min.js"></script>

<script>
  // Pass PHP data to JavaScript
  const paginationData = <?php echo json_encode($pagination); ?>;

  // Make it globally available
  window.paginationData = paginationData;

  // ============================================
  // DATE HELPERS
  // ============================================
  function formatDateMMDDYYYY(dateString) {
    if (!dateString || dateString.trim() === '') return '';

    const date = new Date(dateString);
    if (isNaN(date.getTime())) {
      const parts = dateString.split(/[-/]/);
      if (parts.length === 3) {
        if (parts[0].length === 2 && parts[1].length === 2 && parts[2].length === 4) {
          return dateString;
        }
        if (parts[0].length === 4 && parts[1].length === 2 && parts[2].length === 2) {
          return `${parts[1]}/${parts[2]}/${parts[0]}`;
        }
      }
      return dateString;
    }

    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const year = date.getFullYear();

    return `${month}/${day}/${year}`;
  }

  function parseDateMMDDYYYYtoYYYYMMDD(dateString) {
    if (!dateString || dateString.trim() === '') return '';

    const parts = dateString.split('/');
    if (parts.length === 3) {
      const month = parts[0].padStart(2, '0');
      const day = parts[1].padStart(2, '0');
      const year = parts[2];

      const date = new Date(`${year}-${month}-${day}`);
      if (!isNaN(date.getTime())) {
        return `${year}-${month}-${day}`;
      }
    }

    const date = new Date(dateString);
    if (!isNaN(date.getTime())) {
      return date.toISOString().split('T')[0];
    }

    return dateString;
  }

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
    $('#incomingDocumentsTableBody tr').each(function(index) {
      $(this).addClass('table-fade-in');
      $(this).css('animation-delay', `${index * 0.05}s`);
    });
  }

  // ============================================
  // PAGINATION FUNCTIONALITY
  // ============================================
  function loadPage(page, search = '') {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    if (search) {
      url.searchParams.set('search', search);
    } else {
      url.searchParams.delete('search');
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

        const newTableBody = doc.querySelector('#incomingDocumentsTableBody');
        if (newTableBody) {
          $('#incomingDocumentsTableBody').html(newTableBody.innerHTML);
        }

        const newPaginationInfo = doc.querySelector('.pagination-info');
        if (newPaginationInfo) {
          $('.pagination-info').html(newPaginationInfo.innerHTML);
        }

        const newPaginationList = doc.querySelector('#paginationList');
        if (newPaginationList) {
          $('#paginationList').html(newPaginationList.innerHTML);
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
      loadPage(page, search);
    }
  });

  let searchTimeout;
  $('#globalSearchInput').on('input', function() {
    clearTimeout(searchTimeout);
    const searchValue = $(this).val().trim();

    searchTimeout = setTimeout(() => {
      loadPage(1, searchValue);
    }, 500);
  });

  $('#globalSearchInput').on('keypress', function(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      clearTimeout(searchTimeout);
      const searchValue = $(this).val().trim();
      loadPage(1, searchValue);
    }
  });

  // ============================================
  // ROW EVENT HANDLERS
  // ============================================
  function attachRowEventHandlers() {
    // View button handler - ALWAYS opens history modal
    $("#incomingDocumentsTable").off('click', '.btn-view').on("click", ".btn-view", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const documentId = $(this).data('id');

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

      $.ajax({
        url: '/incoming-received-documents-history',
        type: 'GET',
        data: {
          id: documentId
        },
        success: function(response) {
          loadingOverlay.remove();

          $('#historyModalContainer').html(response);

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
      e.stopPropagation();

      const documentId = $(this).data('id');
      const row = $(this).closest("tr");
      const originalDate = row.attr('data-original-date') || '';

      const rowData = {
        id: documentId,
        date_received: originalDate,
        reference_code_incoming: row.find(".ref-no-incoming").text().trim(),
        office: row.find(".office-origin").text().trim(),
        subject: row.find(".subject-text").text().trim(),
        action_taken: row.find(".action-taken").text().trim(),
        reference_code_outgoing: row.find(".ref-no-outgoing").text().trim(),
        remarks: row.find(".remarks").text().trim()
      };

      openUpdateModal(rowData, row[0]);
    });

    // Delete button handler
    $("#incomingDocumentsTable").off('click', '.btn-delete').on("click", ".btn-delete", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const documentId = $(this).data('id');
      const row = $(this).closest("tr");
      const referenceNo = row.find(".ref-no-incoming").text();
      const subject = row.find(".subject-text").text();

      deleteRowElement = row[0];

      openDeleteConfirmModal(documentId, referenceNo, subject);
    });

    // Row click to open file
    $("#incomingDocumentsTable tbody").off('click', 'tr').on("click", "tr", function(e) {
      if ($(e.target).closest('.doc-info-buttons').length > 0 ||
        $(e.target).hasClass('btn') ||
        $(e.target).closest('.btn').length > 0 ||
        $(e.target).is('i') ||
        $(e.target).hasClass('subject-cell') ||
        $(e.target).closest('.subject-cell').length > 0 ||
        $(e.target).hasClass('subject-text') ||
        $(e.target).closest('.subject-content').length > 0) {
        return;
      }

      const fileUrl = $(this).attr('data-file');

      if (fileUrl && fileUrl.trim() !== '') {
        window.open(fileUrl, '_blank');
      }
    });

    // Subject cell click handlers
    $("#incomingDocumentsTable").off('click', '.subject-cell').on("click", ".subject-cell", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const documentId = $(this).data('id');
      const subject = $(this).data('subject');
      const row = $(this).closest('tr');

      openEditSubjectModal(documentId, subject, row);
    });

    $("#incomingDocumentsTable").off('click', '.subject-content').on("click", ".subject-content", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const cell = $(this).closest('.subject-cell');
      const documentId = cell.data('id');
      const subject = cell.data('subject');
      const row = cell.closest('tr');

      openEditSubjectModal(documentId, subject, row);
    });

    $("#incomingDocumentsTable").off('click', '.subject-text').on("click", ".subject-text", function(e) {
      e.preventDefault();
      e.stopPropagation();

      const cell = $(this).closest('.subject-cell');
      const documentId = cell.data('id');
      const subject = cell.data('subject');
      const row = cell.closest('tr');

      openEditSubjectModal(documentId, subject, row);
    });
  }

  // ============================================
  // EDIT SUBJECT MODAL
  // ============================================
  function openEditSubjectModal(documentId, subject, rowElement) {
    window.currentEditSubjectRow = {
      id: documentId,
      element: rowElement,
      originalSubject: subject,
    };

    $("#editSubjectId").val(documentId);
    $("#editSubject").val(subject || "");

    $("#editSubjectModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  function closeEditSubjectModalWithAnimation() {
    const modal = $("#editSubjectModal");
    const backdrop = $(".modal-backdrop");

    modal.addClass("closing");
    backdrop.addClass("closing");

    setTimeout(() => {
      modal.modal("hide");

      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");
        window.currentEditSubjectRow = null;
      }, 300);
    }, 200);
  }

  $("#editSubjectModal").on("show.bs.modal", function() {
    $("#editSubjectForm").find(".form-control").removeClass("is-invalid");

    const submitBtn = $("#editSubjectSubmitBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  $("#editSubjectModal").on("hidden.bs.modal", function() {
    $("#editSubjectForm")[0].reset();
  });

  $("#editSubjectModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeEditSubjectModalWithAnimation();
  });

  $("#editSubjectModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeEditSubjectModalWithAnimation();
  });

  $("#editSubjectForm").on("submit", function(e) {
    e.preventDefault();

    let isValid = true;
    const subjectField = $("#editSubject");

    if (!subjectField.val() || subjectField.val().trim() === "") {
      subjectField.addClass("is-invalid");
      isValid = false;
    } else {
      subjectField.removeClass("is-invalid");
    }

    if (!isValid) return;

    const submitBtn = $("#editSubjectSubmitBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    const formData = new FormData();
    formData.append('id', $("#editSubjectId").val());
    formData.append('subject', $("#editSubject").val().toUpperCase());
    formData.append('user_id', $("#editSubjectUserId").val());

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
          responseData = {
            success: false,
            message: 'Invalid response from server.'
          };
        }

        if (responseData.success) {
          closeEditSubjectModalWithAnimation();
          showToast('success', responseData.message || 'Subject updated successfully!');

          if (window.currentEditSubjectRow && window.currentEditSubjectRow.element) {
            const row = $(window.currentEditSubjectRow.element);
            const newSubject = $("#editSubject").val().toUpperCase();

            row.find('.subject-text').text(newSubject);
            row.find('.subject-cell').attr('data-subject', newSubject);
            row.find('.subject-cell').data('subject', newSubject);
          }
        } else {
          showToast('error', responseData.message || 'Error updating subject.');
        }

        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr) {
        let errorMsg = 'Error updating subject. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) errorMsg = response.message;
        } catch (e) {}

        showToast('error', errorMsg);

        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  $("#editSubject").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  // ============================================
  // UPDATE MODAL
  // ============================================
  function openUpdateModal(rowData, rowElement) {
    window.currentUpdateRow = {
      id: rowData.id,
      element: rowElement,
      originalData: rowData,
    };

    $("#updateRowId").val(rowData.id);
    $("#updateSubject").val(rowData.subject || "");

    const formattedDate = formatDateMMDDYYYY(rowData.date_received || "");

    $("#updateDateReceived").val(formattedDate || "");
    $("#updateReferenceNoIncoming").val(rowData.reference_code_incoming || "");
    $("#updateOfficeOrigin").val(rowData.office || "");
    $("#updateReferenceNoOutgoing").val(rowData.reference_code_outgoing || "");
    $("#updateActionTaken").val(rowData.action_taken || "");
    $("#updateRemarks").val(rowData.remarks || "");

    const currentFileContainer = $('#currentFileContainer');
    currentFileContainer.empty();
    const fileUrl = $(rowElement).attr('data-file');
    const fileName = $(rowElement).attr('data-filename') || 'View file';

    if (fileUrl) {
      currentFileContainer.html(`
        <div class="alert alert-info py-2" style="font-size: 0.75rem;">
          <i class="fas fa-paperclip mr-1"></i>
          Current file: 
          <a href="${fileUrl}" target="_blank" class="ml-1">${fileName}</a>
        </div>
      `);
    }

    $("#updateDateReceived")
      .datepicker({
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
      })
      .datepicker("setDate", new Date());

    $("#updateDocumentModal input[type='text']:not(#updateDateReceived), #updateDocumentModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;
      $(this).val(currentValue.toUpperCase());
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    $("#updateDocumentModal").modal({
      backdrop: "static",
      keyboard: false,
    });
  }

  function closeUpdateModalWithAnimation() {
    const modal = $("#updateDocumentModal");
    const backdrop = $(".modal-backdrop");

    modal.addClass("closing");
    backdrop.addClass("closing");

    setTimeout(() => {
      modal.modal("hide");

      setTimeout(() => {
        modal.removeClass("closing");
        backdrop.removeClass("closing");
        window.currentUpdateRow = null;
      }, 300);
    }, 200);
  }

  $("#updateDocumentModal").on("show.bs.modal", function() {
    $("#updateDocumentForm").find(".form-control").removeClass("is-invalid");

    const submitBtn = $("#updateSubmitBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
  });

  $("#updateDocumentModal").on("hidden.bs.modal", function() {
    $("#updateDateReceived").datepicker("destroy");
    $("#updateDocumentModal input[type='text'], #updateDocumentModal textarea").off('input');

    $("#updateFileUpload").val('');
    $("#updateFileLabel").text('Choose new file (optional - leave empty to keep current)');
    $("#currentFileContainer").empty();
  });

  $("#updateModalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  $("#updateModalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeUpdateModalWithAnimation();
  });

  $("#updateDocumentForm").on("submit", function(e) {
    e.preventDefault();

    let isValid = true;
    const requiredFields = [
      "#updateDateReceived",
      "#updateReferenceNoIncoming",
      "#updateSubject"
    ];

    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    const dateField = $("#updateDateReceived");
    const datePattern = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) return;

    const submitBtn = $("#updateSubmitBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    const formData = new FormData(this);

    const dateReceived = $("#updateDateReceived").val();
    if (dateReceived) {
      const convertedDate = parseDateMMDDYYYYtoYYYYMMDD(dateReceived);
      formData.set('date_received', convertedDate);
    }

    formData.append('user_id', $("#updateUserId").val());
    formData.append('user', '<?php echo ($_SESSION["user"]["first_name"] ?? "") . " " . ($_SESSION["user"]["last_name"] ?? ""); ?>');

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
          responseData = {
            success: false,
            message: 'Invalid response from server.'
          };
        }

        if (responseData.success) {
          closeUpdateModalWithAnimation();
          showToast('success', responseData.message || 'Document updated successfully!');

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

            if (responseData.data && responseData.data.file_url) {
              updatedData.file_url = responseData.data.file_url;
            }

            updateTableRow(window.currentUpdateRow.element, updatedData);
          }
        } else {
          showToast('error', responseData.message || 'Error updating document.');
        }

        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr) {
        let errorMsg = 'Error updating document. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) errorMsg = response.message;
        } catch (e) {}

        showToast('error', errorMsg);

        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      }
    });
  });

  $("#updateDocumentForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  function updateTableRow(rowElement, updatedData) {
    const row = $(rowElement);
    const formattedDate = formatDateMMDDYYYY(updatedData.date_received);

    row.find('.date-received').text(formattedDate || '');
    row.find('.ref-no-incoming').text(updatedData.reference_code_incoming || '');
    row.find('.office-origin').text(updatedData.office || '');
    row.find('.subject-text').text(updatedData.subject || '');
    row.find('.subject-cell').attr('data-subject', updatedData.subject || '');
    row.find('.action-taken').text(updatedData.action_taken || 'Pending');
    row.find('.ref-no-outgoing').text(updatedData.reference_code_outgoing || '');
    row.find('.remarks').text(updatedData.remarks || '');

    if (updatedData.date_received) {
      row.attr('data-original-date', updatedData.date_received);
    }

    if (updatedData.file_url) {
      row.attr('data-file', updatedData.file_url);
    }
  }

  // ============================================
  // DELETE MODAL
  // ============================================
  let documentToDelete = null;
  let deleteRowElement = null;

  function openDeleteConfirmModal(documentId, referenceNo, subject) {
    documentToDelete = {
      id: documentId,
      referenceNo: referenceNo,
      subject: subject,
    };

    $("#deleteReferenceNo").text(referenceNo);
    $("#deleteDocumentSubject").text(
      subject || "No subject available"
    );
    $("#deleteDocumentDetails").html(
      `You are about to delete this document. This action cannot be undone.`
    );

    $("#deleteConfirmModal").modal({
      backdrop: "static",
      keyboard: false,
    });

    if (window.innerWidth <= 768) {
      $("body").css("overflow", "hidden");
    }
  }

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
        documentToDelete = null;
        deleteRowElement = null;
      }, 300);
    }, 200);
  }

  // ============================================
  // CREATE MODAL
  // ============================================
  $("#createDocumentModal").on("show.bs.modal", function() {
    $("#createDocumentForm")[0].reset();
    $("#createDocumentForm").find(".form-control").removeClass("is-invalid");

    const submitBtn = $("#submitDocumentBtn");
    submitBtn.removeClass("btn-loading");
    submitBtn.prop("disabled", false);
    submitBtn.find(".btn-text").show();
    submitBtn.find(".spinner-border").hide();

    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    const today = new Date();
    const formattedDate = (today.getMonth() + 1).toString().padStart(2, '0') + '/' +
      today.getDate().toString().padStart(2, '0') + '/' +
      today.getFullYear();
    $("#dateReceived").val(formattedDate);

    $("#dateReceived")
      .datepicker({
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
      })
      .datepicker("setDate", new Date());

    $("#createDocumentModal input[type='text']:not(#dateReceived), #createDocumentModal textarea").on('input', function() {
      const currentValue = $(this).val();
      const cursorPosition = this.selectionStart;
      $(this).val(currentValue.toUpperCase());
      this.setSelectionRange(cursorPosition, cursorPosition);
    });

    $("#fileLabelCreate").text("Choose file (optional - PDF, DOC, JPG, PNG)");
  });

  $("#createDocumentModal").on("hidden.bs.modal", function() {
    $("#dateReceived").datepicker("destroy");
    $("#createDocumentModal input[type='text'], #createDocumentModal textarea").off('input');
  });

  $("#deleteConfirmModal").on("show.bs.modal", function() {
    const confirmDeleteBtn = $("#confirmDeleteBtn");
    confirmDeleteBtn.removeClass("btn-loading");
    confirmDeleteBtn.prop("disabled", false);
    confirmDeleteBtn.find(".btn-text").show();
    confirmDeleteBtn.find(".spinner-border").hide();

    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");

    if (window.innerWidth <= 576) {
      $(this).find(".modal-dialog").css({
        "margin-top": "20px",
        "margin-bottom": "20px",
      });
    }

    $(this).data("bs.modal")._config.backdrop = "static";
    $(this).data("bs.modal")._config.keyboard = false;
  });

  $("#deleteConfirmModal").on("hidden.bs.modal", function() {
    $(this).removeClass("closing");
    $(".modal-backdrop").removeClass("closing");
    $("body").css("overflow", "");

    $(this).find(".modal-dialog").css({
      "margin-top": "",
      "margin-bottom": "",
    });

    const modalContent = $(this).find(".modal-content");
    modalContent.css("max-height", "");
    modalContent.css("overflow-y", "");

    $(".modal-backdrop").off("click");
  });

  function closeModalWithAnimation() {
    const modal = $("#createDocumentModal");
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

  $("#modalCloseBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

  $("#modalCancelBtn").on("click", function(e) {
    e.preventDefault();
    closeModalWithAnimation();
  });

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

  // Create form submission
  $("#createDocumentForm").on("submit", function(e) {
    e.preventDefault();

    let isValid = true;
    const requiredFields = [
      "#dateReceived",
      "#referenceNoIncoming",
      "#officeOrigin",
      "#subject"
    ];

    requiredFields.forEach((fieldId) => {
      const field = $(fieldId);
      if (!field.val() || field.val().trim() === "") {
        field.addClass("is-invalid");
        isValid = false;
      } else {
        field.removeClass("is-invalid");
      }
    });

    const dateField = $("#dateReceived");
    const datePattern = /^(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}$/;
    if (dateField.val() && !datePattern.test(dateField.val())) {
      dateField.addClass("is-invalid");
      isValid = false;
    }

    if (!isValid) return;

    const submitBtn = $("#submitDocumentBtn");
    submitBtn.addClass("btn-loading");
    submitBtn.prop("disabled", true);
    submitBtn.find(".btn-text").hide();
    submitBtn.find(".spinner-border").show();

    const formData = new FormData(this);

    const dateReceived = $("#dateReceived").val();
    if (dateReceived) {
      const convertedDate = parseDateMMDDYYYYtoYYYYMMDD(dateReceived);
      formData.set('date_received', convertedDate);
    }

    formData.append('user_id', '<?php echo $_SESSION["user"]["user_id"] ?? ""; ?>');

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
          responseData = {
            success: false,
            message: 'Invalid response from server.'
          };
        }

        if (responseData.success) {
          closeModalWithAnimation();
          showToast('success', responseData.message || 'Document created successfully!');

          // Refresh the table - go to page 1 to show newest items
          const search = $('#globalSearchInput').val().trim();
          loadPage(1, search);
        } else {
          showToast('error', responseData.message || 'Error creating document.');
        }

        submitBtn.removeClass("btn-loading");
        submitBtn.prop("disabled", false);
        submitBtn.find(".btn-text").show();
        submitBtn.find(".spinner-border").hide();
      },
      error: function(xhr) {
        let errorMessage = 'Error creating document. Please try again.';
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

  $("#createDocumentForm .form-control").on("input change", function() {
    if ($(this).val() && $(this).val().trim() !== "") {
      $(this).removeClass("is-invalid");
    }
  });

  $(document).on("keydown", function(e) {
    if (e.key === "Escape" && $("#deleteConfirmModal").hasClass("show")) {
      e.preventDefault();
    }
  });

  $(window).on("resize", function() {
    if ($("#deleteConfirmModal").hasClass("show")) {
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

      if (window.innerWidth <= 768 && window.innerHeight <= 500) {
        const modalContent = $("#deleteConfirmModal").find(".modal-content");
        const maxHeight = window.innerHeight * 0.8;
        modalContent.css("max-height", maxHeight + "px");
        modalContent.css("overflow-y", "auto");
      } else {
        const modalContent = $("#deleteConfirmModal").find(".modal-content");
        modalContent.css("max-height", "");
        modalContent.css("overflow-y", "");
      }
    }
  });

  // Delete confirmation
  $("#confirmDeleteBtn").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();

    if (!documentToDelete) {
      closeDeleteModalWithAnimation();
      return;
    }

    const confirmDeleteBtn = $(this);
    confirmDeleteBtn.addClass("btn-loading");
    confirmDeleteBtn.prop("disabled", true);
    confirmDeleteBtn.find(".btn-text").hide();
    confirmDeleteBtn.find(".spinner-border").show();

    $.ajax({
      url: '/incoming-received-document/delete',
      type: 'POST',
      data: {
        document_id: documentToDelete.id
      },
      dataType: 'json',
      success: function(response) {
        closeDeleteModalWithAnimation();
        showToast('success', 'Document deleted successfully!');

        // Refresh the current page
        const search = $('#globalSearchInput').val().trim();
        const currentPage = window.paginationData ? window.paginationData.current_page : 1;
        loadPage(currentPage, search);
      },
      error: function(xhr) {
        let errorMessage = 'Error deleting document. Please try again.';
        try {
          const response = JSON.parse(xhr.responseText);
          if (response.message) {
            errorMessage = response.message;
          } else if (response.error) {
            errorMessage = response.error;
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

  // File input labels
  $('#fileUploadCreate').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    $('#fileLabelCreate').text(fileName || 'Choose file (optional - PDF, DOC, JPG, PNG)');
  });

  $('#updateFileUpload').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    $('#updateFileLabel').text(fileName || 'Choose new file (optional - leave empty to keep current)');
  });

  // ============================================
  // EXPORT TO PDF - Now fetches ALL records from server
  // ============================================
  $(document).on("click", "#exportToPdf", function() {
    const exportBtn = $(this);
    const originalHtml = exportBtn.html();
    exportBtn.html('<i class="fas fa-spinner fa-spin"></i> Generating PDF...');
    exportBtn.prop("disabled", true);

    $.ajax({
        url: window.location.pathname,
        type: 'GET',
        data: {
          export_data: '1'
        },
        dataType: 'json'
      })
      .done(function(response) {
        if (!response.success || !response.documents || response.documents.length === 0) {
          showToast('warning', 'No data to export.');
          return;
        }

        const items = response.documents;

        const headers = [
          "DATE RECEIVED",
          "REFERENCE NO. INCOMING",
          "OFFICE OF ORIGIN",
          "SUBJECT",
          "ACTION TAKEN",
          "REFERENCE NO. OUTGOING",
          "REMARKS/FINAL ACTION TAKEN"
        ];

        const formattedHeaders = headers.map(header => ({
          text: header,
          style: "tableHeader",
          alignment: "center",
          bold: true,
          fontSize: 8
        }));

        const tableBody = [formattedHeaders];

        items.forEach(function(doc) {
          const displayDate = formatDateMMDDYYYY(doc.date_received || '');
          const rowData = [
            displayDate || '-',
            doc.reference_code_incoming || '-',
            doc.office || '-',
            doc.subject || '-',
            doc.action_taken || 'Pending',
            doc.reference_code_outgoing || '-',
            doc.remarks || '-'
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

        const columnWidths = [
          '12%', // DATE RECEIVED
          '15%', // REFERENCE NO. INCOMING
          '15%', // OFFICE OF ORIGIN
          '20%', // SUBJECT
          '12%', // ACTION TAKEN
          '15%', // REFERENCE NO. OUTGOING
          '11%' // REMARKS/FINAL ACTION TAKEN
        ];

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
              paddingLeft: function() {
                return 2;
              },
              paddingRight: function() {
                return 2;
              },
              paddingTop: function() {
                return 2;
              },
              paddingBottom: function() {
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

        pdfMake
          .createPdf(docDefinition)
          .download(`incoming_received_documents_${new Date().toISOString().split("T")[0]}.pdf`);

        setTimeout(function() {
          showToast('success', 'PDF generated successfully!');
        }, 500);
      })
      .fail(function(xhr, status, error) {
        console.error("PDF generation error:", error);
        showToast('error', 'Failed to generate PDF. Please try again.');
      })
      .always(function() {
        setTimeout(function() {
          exportBtn.html(originalHtml);
          exportBtn.prop("disabled", false);
        }, 1500);
      });
  });

  // ============================================
  // HISTORY MODAL
  // ============================================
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
          $('#historyModalContainer').empty();
        }, 300);
      }, 200);
    }
  }

  $(document).on('click', '#historyModalCloseBtn, #historyModalCancelBtn', function(e) {
    e.preventDefault();
    closeHistoryModalWithAnimation();
  });

  // ============================================
  // MAIN INITIALIZATION
  // ============================================
  $(document).ready(function() {
    // Clean up URL params on fresh load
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

    // Animate initial rows
    setTimeout(() => {
      animateTableRows();
    }, 100);

    // Attach initial event handlers
    attachRowEventHandlers();

    // Browser back/forward
    window.addEventListener('popstate', function() {
      const url = new URL(window.location.href);
      const page = url.searchParams.get('page') || 1;
      const search = url.searchParams.get('search') || '';
      loadPage(page, search);
    });
  });
</script>

</html>