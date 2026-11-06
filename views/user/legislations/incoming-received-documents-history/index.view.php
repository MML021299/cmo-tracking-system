<?php
$currentPage = 'incoming-received-documents-history';
$pageTitle = 'DOCUMENT HISTORY';
$pageIcon = 'fas fa-history';
?>

<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark-blue)); color: white;">
        <h5 class="modal-title" id="historyModalLabel">
          <i class="fas fa-history mr-2"></i>Document History
        </h5>
        <button type="button" class="close text-white" id="historyModalCloseBtn" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <!-- Document Details Header -->
        <div class="document-details mb-4">
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                <h6 class="detail-label mb-1 text-primary">
                  <i class="fas fa-file-alt mr-1"></i>Subject
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historySubject" style="font-size: 1rem; line-height: 1.3;">
                  <?php echo htmlspecialchars($subject ?? 'Not specified'); ?>
                </p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                <h6 class="detail-label mb-1 text-success">
                  <i class="fas fa-building mr-1"></i>Office of Origin
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historyOfficeOrigin" style="font-size: 1rem; line-height: 1.3;">
                  <?php echo htmlspecialchars($office ?? 'Not specified'); ?>
                </p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
                <h6 class="detail-label mb-1 text-warning">
                  <i class="fas fa-hashtag mr-1"></i>Reference No. Incoming
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historyRefNoIncoming" style="font-size: 1rem; line-height: 1.3;">
                  <?php echo htmlspecialchars($reference_code_incoming ?? 'Not specified'); ?>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- History Table with Vertical Scroll -->
        <div class="table-responsive history-table-container">
          <table id="historyTable" class="table table-striped table-bordered" style="width: 100%">
            <thead>
              <tr>
                <th>DATE MODIFIED</th>
                <th>REFERENCE NO. INCOMING</th>
                <th>OFFICE OF ORIGIN</th>
                <th>SUBJECT</th>
                <th>ACTION TAKEN</th>
                <th>REFERENCE NO. OUTGOING</th>
                <th>REMARKS/FINAL ACTION TAKEN</th>
                <!-- <th>MODIFIED BY</th> -->
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($history)): ?>
                <?php
                // Sort history by date_processed in ASCENDING order (oldest first)
                usort($history, function ($a, $b) {
                  return strtotime($a['date_processed'] ?? '') - strtotime($b['date_processed'] ?? '');
                });
                ?>
                <?php foreach ($history as $record): ?>
                  <?php
                  // Format date_processed to MM/DD/YYYY
                  $dateModified = '';
                  if (!empty($record['date_processed'])) {
                    $date = DateTime::createFromFormat('Y-m-d H:i:s', $record['date_processed']);
                    if ($date) {
                      $dateModified = $date->format('m/d/Y');
                    } else {
                      $date = DateTime::createFromFormat('Y-m-d', $record['date_processed']);
                      if ($date) {
                        $dateModified = $date->format('m/d/Y');
                      } else {
                        // Try different format if needed
                        $dateModified = date('m/d/Y', strtotime($record['date_processed']));
                      }
                    }
                  }
                  ?>
                  <tr>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <div style="font-weight: 500;"><?php echo !empty($dateModified) ? htmlspecialchars($dateModified) : 'N/A'; ?></div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <span class="badge badge-info" style="font-size: 0.85rem; padding: 4px 8px;">
                          <?php echo htmlspecialchars($record['reference_code_incoming'] ?? 'N/A'); ?>
                        </span>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['office'] ?? 'N/A'); ?>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['subject'] ?? 'N/A'); ?>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php if (!empty($record['action_taken'])): ?>
                          <?php echo htmlspecialchars($record['action_taken']); ?>
                        <?php else: ?>
                          <span class="text-muted">Not specified</span>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php if (!empty($record['reference_code_outgoing'])): ?>
                          <span class="badge badge-secondary" style="font-size: 0.85rem; padding: 4px 8px;">
                            <?php echo htmlspecialchars($record['reference_code_outgoing']); ?>
                          </span>
                        <?php else: ?>
                          <span class="text-muted">-</span>
                        <?php endif; ?>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php if (!empty($record['remarks'])): ?>
                          <div class="comment-container">
                            <div class="comment-preview" style="max-width: 200px; margin: 0 auto;">
                              <?php
                              $remarks = htmlspecialchars($record['remarks']);
                              if (strlen($remarks) > 40): ?>
                                <span class="remarks-text"><?php echo substr($remarks, 0, 40) . '...'; ?></span>
                                <button class="btn btn-link btn-sm view-remarks-btn p-0 ml-1"
                                  data-remarks="<?php echo htmlspecialchars($record['remarks']); ?>"
                                  style="font-size: 0.8rem; text-decoration: none;">
                                  View
                                </button>
                              <?php else: ?>
                                <span class="remarks-text"><?php echo $remarks; ?></span>
                              <?php endif; ?>
                            </div>
                          </div>
                        <?php else: ?>
                          <span class="text-muted" style="font-size: 0.9rem;">-</span>
                        <?php endif; ?>
                      </div>
                    </td>
                    <!-- <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['modified_by'] ?? 'N/A'); ?>
                      </div>
                    </td> -->
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center py-4" style="text-align: center;">
                    <div class="text-muted py-4">
                      <i class="fas fa-inbox fa-3x mb-3" style="color: #dee2e6;"></i>
                      <p class="mb-0">No history records found for this document.</p>
                      <small>Start tracking actions to see history here.</small>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="historyModalCancelBtn">
          <i class="fas fa-times mr-1"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Remarks View Modal -->
<div class="modal fade" id="remarksModal" tabindex="-1" role="dialog" aria-labelledby="remarksModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark-blue)); color: white;">
        <h5 class="modal-title" id="remarksModalLabel">
          <i class="fas fa-comment-dots mr-2"></i>Full Remarks
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group mb-0">
          <textarea class="form-control" id="fullRemarksText" rows="6" readonly style="resize: none; font-size: 0.95rem; background-color: #f8f9fa; border: 1px solid #e9ecef;"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          <i class="fas fa-times mr-1"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  :root {
    --primary-blue: #2c80ff;
    --primary-dark-blue: #1e6fd9;
  }

  #historyModal .modal-dialog {
    max-width: 95%;
  }

  #historyModal .modal-body {
    padding: 20px;
    max-height: 70vh;
    display: flex;
    flex-direction: column;
  }

  /* Vertical scrolling table container */
  #historyModal .history-table-container {
    flex: 1;
    overflow-y: auto;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    background-color: white;
  }

  #historyModal .history-table-container thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
  }

  /* Table styling */
  #historyModal #historyTable {
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0 !important;
  }

  #historyModal #historyTable th {
    background-color: var(--primary-blue);
    color: white;
    border: none;
    padding: 12px 10px;
    font-weight: 600;
    position: relative;
    cursor: default;
    text-align: center;
    vertical-align: middle !important;
  }

  #historyModal #historyTable th.sorting,
  #historyModal #historyTable th.sorting_asc,
  #historyModal #historyTable th.sorting_desc,
  #historyModal #historyTable th.sorting_disabled {
    background-image: none !important;
    cursor: default !important;
  }

  #historyModal #historyTable td {
    padding: 10px 8px;
    vertical-align: middle;
    border-color: #e9ecef;
    text-align: center;
    position: relative;
  }

  /* Hide DataTable controls ONLY within history modal */
  #historyModal .dataTables_wrapper .dataTables_length,
  #historyModal .dataTables_wrapper .dataTables_filter,
  #historyModal .dataTables_wrapper .dataTables_info,
  #historyModal .dataTables_wrapper .dataTables_paginate {
    display: none !important;
  }

  .detail-box {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid rgba(0, 0, 0, 0.1) !important;
  }

  .detail-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  .detail-label {
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .detail-value {
    margin-bottom: 0;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  .comment-container .view-remarks-btn {
    color: var(--primary-blue);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
  }

  .comment-container .view-remarks-btn:hover {
    color: var(--primary-dark-blue);
    text-decoration: underline;
  }

  /* Badge styling */
  .badge {
    font-weight: 500;
    letter-spacing: 0.3px;
  }

  /* Custom scrollbar for the table container */
  #historyModal .history-table-container::-webkit-scrollbar {
    width: 8px;
  }

  #historyModal .history-table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
  }

  #historyModal .history-table-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
  }

  #historyModal .history-table-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
  }

  /* Mobile responsive adjustments */
  @media (max-width: 768px) {
    #historyModal .modal-dialog {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    #historyModal .modal-body {
      padding: 15px;
      max-height: 80vh;
    }

    .document-details .detail-box {
      margin-bottom: 10px;
    }

    #historyModal #historyTable th,
    #historyModal #historyTable td {
      padding: 8px 5px;
      font-size: 0.85rem;
    }

    .detail-label {
      font-size: 0.8rem;
    }

    .detail-value {
      font-size: 0.9rem;
    }
  }

  @media (max-width: 576px) {
    #historyModal .modal-dialog {
      margin: 5px;
      max-width: calc(100% - 10px);
    }

    #historyModal .modal-body {
      padding: 10px;
    }

    .detail-box {
      padding: 15px !important;
    }

    #historyModal .history-table-container {
      border: none;
    }
  }

  /* Animation for modal */
  #historyModal.fade .modal-dialog {
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
      opacity 0.3s ease-out;
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
  }

  #historyModal.show .modal-dialog {
    transform: translateY(0) scale(1);
    opacity: 1;
  }

  #historyModal.fade.closing .modal-dialog {
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1),
      opacity 0.2s ease-out;
  }

  .modal-backdrop.fade.closing {
    opacity: 0;
    transition: opacity 0.2s ease-out;
  }

  /* Remarks modal styling */
  #remarksModal .modal-dialog {
    max-width: 500px;
  }

  #remarksModal .modal-body {
    padding: 20px;
  }

  #fullRemarksText {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.5;
    color: #495057;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 0.25rem;
  }
</style>

<script>
  $(document).ready(function() {
    // Date formatting function for MM/DD/YYYY (reuse from main page)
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

    // Initialize DataTable WITHOUT any controls - BUT WITH REVERSE ORDERING
    if ($('#historyTable').length) {
      window.historyDataTable = $('#historyTable').DataTable({
        destroy: true,
        dom: 't', // Only show the table, no other elements
        ordering: false, // Disable manual sorting
        paging: false, // Disable pagination
        searching: false, // Disable search
        info: false, // Disable info display
        lengthChange: false, // Disable length change
        order: [], // No default ordering - we'll use the PHP-sorted data
        language: {
          emptyTable: "No history records found"
        },
        // Use DataTables to reverse the order of rows (oldest to newest)
        createdRow: function(row, data, dataIndex) {
          // This ensures the table displays rows in the order they appear in HTML
          // Since we sorted them in PHP as ascending (oldest first), they display that way
        },
        initComplete: function() {
          // Remove DataTable controls specifically from this table
          const wrapper = this.closest('.dataTables_wrapper');
          if (wrapper) {
            $(wrapper).find('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').remove();
          }
        },
        drawCallback: function() {
          // Ensure no DataTable controls appear
          const api = this.api();
          const wrapper = $(api.table().container()).closest('.dataTables_wrapper');
          wrapper.find('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').remove();
        }
      });
    }

    // Handle view remarks button
    $(document).on('click', '.view-remarks-btn', function() {
      const remarks = $(this).data('remarks');
      $('#fullRemarksText').val(remarks);
      $('#remarksModal').modal('show');
    });

    // Close history modal handlers
    $('#historyModalCloseBtn, #historyModalCancelBtn').on('click', function() {
      closeHistoryModalWithAnimation();
    });

    // Handle ESC key
    $(document).on('keydown', function(e) {
      if (e.key === 'Escape' && $('#historyModal').hasClass('show')) {
        closeHistoryModalWithAnimation();
      }
    });

    // When modal is hidden, destroy the DataTable to prevent conflicts
    $('#historyModal').on('hidden.bs.modal', function() {
      if (window.historyDataTable) {
        window.historyDataTable.destroy();
        window.historyDataTable = null;
      }
    });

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

            // Destroy the DataTable instance
            if (window.historyDataTable) {
              window.historyDataTable.destroy();
              window.historyDataTable = null;
            }
          }, 300);
        }, 200);
      }
    }

    // Toast notification function (reuse from main page)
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
  });
</script>