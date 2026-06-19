<?php
$currentPage = 'incoming-communication-history';
$pageTitle = 'COMMUNICATION HISTORY';
$pageIcon = 'fas fa-history';
?>

<div class="modal fade" id="historyModal" tabindex="-1" role="dialog" aria-labelledby="historyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark-blue)); color: white;">
        <h5 class="modal-title" id="historyModalLabel">
          <i class="fas fa-history mr-2"></i>Communication History
        </h5>
        <button type="button" class="close text-white" id="historyModalCloseBtn" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <!-- Communication Details Header -->
        <div class="communication-details mb-4">
          <div class="row">
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
                <h6 class="detail-label mb-1 text-primary">
                  <i class="fas fa-file-alt mr-1"></i>Particular(s)
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historyParticular" style="font-size: 1rem; line-height: 1.3;">
                  <?php echo htmlspecialchars($particular ?? 'Not specified'); ?>
                </p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
                <h6 class="detail-label mb-1 text-success">
                  <i class="fas fa-building mr-1"></i>Office/Agency
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historyOffice" style="font-size: 1rem; line-height: 1.3;">
                  <?php echo htmlspecialchars($office ?? 'Not specified'); ?>
                </p>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="detail-box p-3 border rounded" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
                <h6 class="detail-label mb-1 text-warning">
                  <i class="fas fa-calendar-alt mr-1"></i>Date Received
                </h6>
                <p class="detail-value font-weight-bold text-dark" id="historyDateReceived" style="font-size: 1rem; line-height: 1.3;">
                  <?php
                  if (!empty($date_created)) {
                    $dateOnly = explode(' ', $date_created)[0];
                    echo htmlspecialchars(date('F j, Y', strtotime($dateOnly)));
                  } else {
                    echo 'Not specified';
                  }
                  ?>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Hidden field to store communication ID for updating main table -->
        <input type="hidden" id="communicationId" value="<?php echo $_GET['id'] ?? ''; ?>">

        <!-- Communication Info for updating main table -->
        <input type="hidden" id="communicationOffice" value="<?php echo htmlspecialchars($office ?? ''); ?>">
        <input type="hidden" id="communicationParticular" value="<?php echo htmlspecialchars($particular ?? ''); ?>">
        <input type="hidden" id="communicationDocumentType" value="<?php echo !empty($history[0]['document_type'] ?? '') ? htmlspecialchars($history[0]['document_type']) : ''; ?>">

        <!-- History Table with Vertical Scroll -->
        <div class="table-responsive history-table-container">
          <table id="historyTable" class="table table-striped table-bordered" style="width: 100%">
            <thead>
              <tr>
                <th>DATE PROCESSED</th>
                <th>PROCESSED TIME</th>
                <th>RECEIVED/CREATED</th>
                <th>REFERENCE CODE</th>
                <th>OFFICE</th>
                <th>DOCUMENT TYPE</th>
                <th>ACTION TAKEN</th>
                <th>COMMENT</th>
                <th style="width: 100px; min-width: 100px;">ACTION</th> <!-- Fixed width column -->
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($history)): ?>
                <?php
                // Sort history by date_processed in descending order to get latest first
                usort($history, function ($a, $b) {
                  return strtotime($a['date_processed'] ?? '') - strtotime($b['date_processed'] ?? '');
                });

                // Get the total count of history records
                $historyCount = count($history);
                ?>
                <?php foreach ($history as $index => $record): ?>
                  <?php
                  $dateProcessed = !empty($record['date_processed']) ? date('Y-m-d', strtotime($record['date_processed'])) : '';
                  $timeProcessed = !empty($record['time_processed']) ? date('g:i A', strtotime($record['time_processed'])) : '';
                  // Last index is now the latest (oldest to newest display)
                  $multipleHistory = $historyCount > 1;
                  $isLatest = $index === ($historyCount - 1); // Last record is the latest
                  $isFirst = $index === 0; // Record is the first
                  ?>
                  <tr
                    data-id="<?php echo $record['id']; ?>" data-multiple-history="<?= $multipleHistory ? true : false; ?>"
                    data-is-first="<?= $isFirst ? true : false; ?>" data-is-latest="<?= $isLatest ? true : false; ?>" data-communication-id="<?php echo $record['communication_id']; ?>"
                    data-date-processed="<?= htmlspecialchars($record['date_processed']) ?>" data-history-office="<?php echo htmlspecialchars($record['office'] ?? ''); ?>"
                    data-history-doc-type="<?php echo htmlspecialchars($record['document_type'] ?? ''); ?>" data-history-ref-code="<?php echo htmlspecialchars($record['reference_code'] ?? ''); ?>"
                    data-history-receiver="<?php echo htmlspecialchars($record['received_by'] ?? ''); ?>">
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="date_processed" data-original-value="<?= htmlspecialchars($record['date_processed'] ?? ''); ?>">
                      <div class="cell-content">
                        <div style="font-weight: 500;"><?php echo !empty($dateProcessed) ? htmlspecialchars($dateProcessed) : ''; ?></div>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <input type="text" class="form-control form-control-sm date-input fc-datepicker-history" value="<?php echo htmlspecialchars($record['date_processed'] ?? ''); ?>" placeholder="YYYY-MM-DD">
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="cell-content">
                        <?php
                        // Display processing time
                        $processingTime = $record['processing_time'] ?? '-----';
                        echo htmlspecialchars($processingTime);
                        ?>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle; position: relative;" class="editable-cell" data-column="received_by" data-original-value="<?php echo htmlspecialchars($record['received_by'] ?? ''); ?>">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['received_by'] ?? ''); ?>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <div class="dropdown-container">
                          <input type="text" class="form-control form-control-sm dropdown-input-history" value="<?php echo htmlspecialchars($record['received_by'] ?? ''); ?>" placeholder="Type or select option">
                          <!-- Dropdown options will be appended to body by JavaScript -->
                        </div>
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="reference_code" data-original-value="<?php echo htmlspecialchars($record['reference_code'] ?? ''); ?>">
                      <div class="cell-content">
                        <span class="badge badge-info" style="font-size: 0.85rem; padding: 4px 8px;">
                          <?php echo htmlspecialchars($record['reference_code'] ?? ''); ?>
                        </span>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <input type="text" class="form-control form-control-sm text-input" value="<?php echo htmlspecialchars($record['reference_code'] ?? ''); ?>">
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="office" data-original-value="<?php echo htmlspecialchars($record['office'] ?? ''); ?>">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['office'] ?? ''); ?>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <input type="text" class="form-control form-control-sm text-input" value="<?php echo htmlspecialchars($record['office'] ?? ''); ?>">
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="document_type" data-original-value="<?php echo htmlspecialchars($record['document_type'] ?? ''); ?>">
                      <div class="cell-content">
                        <?php echo htmlspecialchars($record['document_type'] ?? ''); ?>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <input type="text" class="form-control form-control-sm text-input" value="<?php echo htmlspecialchars($record['document_type'] ?? ''); ?>">
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="action_taken" data-original-value="<?php echo htmlspecialchars($record['action_taken'] ?? ''); ?>">
                      <div class="cell-content">
                        <?php if (!empty($record['action_taken'])): ?>
                          <?php echo htmlspecialchars($record['action_taken']); ?>
                        <?php else: ?>
                          <!-- <span class="text-muted">Not specified</span> -->
                          <span></span>
                        <?php endif; ?>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <input type="text" class="form-control form-control-sm text-input" value="<?php echo htmlspecialchars($record['action_taken'] ?? ''); ?>">
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;" class="editable-cell" data-column="comment" data-original-value="<?php echo htmlspecialchars($record['comment'] ?? ''); ?>">
                      <div class="cell-content">
                        <?php if (!empty($record['comment'])): ?>
                          <div class="comment-container">
                            <div class="comment-preview" style="max-width: 200px; margin: 0 auto;">
                              <?php
                              $comment = htmlspecialchars($record['comment']);
                              if (strlen($comment) > 40): ?>
                                <span class="comment-text"><?php echo substr($comment, 0, 40) . '...'; ?></span>
                                <button class="btn btn-link btn-sm view-comment-btn p-0 ml-1"
                                  data-comment="<?php echo htmlspecialchars($record['comment']); ?>"
                                  style="font-size: 0.8rem; text-decoration: none;">
                                  View
                                </button>
                              <?php else: ?>
                                <span class="comment-text"><?php echo $comment; ?></span>
                              <?php endif; ?>
                            </div>
                          </div>
                        <?php else: ?>
                          <span class="text-muted" style="font-size: 0.9rem;">-</span>
                        <?php endif; ?>
                        <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
                          <i class="fas fa-edit fa-xs"></i>
                        </div>
                      </div>
                      <div class="edit-input" style="display: none;">
                        <textarea class="form-control form-control-sm textarea-input" rows="2"><?php echo htmlspecialchars($record['comment'] ?? ''); ?></textarea>
                        <div class="edit-controls mt-1">
                          <button class="btn btn-success btn-sm save-btn" style="padding: 2px 8px; font-size: 0.75rem;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-danger btn-sm cancel-btn" style="padding: 2px 8px; font-size: 0.75rem; margin-left: 5px;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">
                      <div class="action-container" style="display: flex; align-items: center; justify-content: center; height: 100%;">
                        <!-- Regular delete button (shown by default) -->
                        <button class="btn btn-danger btn-sm btn-delete-history"
                          data-id="<?php echo $record['id']; ?>"
                          data-communication-id="<?php echo $record['communication_id']; ?>"
                          data-is-latest="<?= $isLatest ? 'true' : 'false'; ?>"
                          title="Delete history record"
                          style="padding: 4px 8px; font-size: 0.8rem; min-width: 32px; min-height: 32px; display: flex; align-items: center; justify-content: center;">
                          <i class="fas fa-trash"></i>
                        </button>

                        <!-- Confirmation buttons (hidden by default) -->
                        <div class="delete-confirmation-buttons" style="display: none; align-items: center; justify-content: center;">
                          <button class="btn btn-success btn-sm btn-confirm-delete"
                            data-id="<?php echo $record['id']; ?>"
                            title="Confirm delete"
                            style="margin-right: 4px; padding: 4px 8px; font-size: 0.8rem; min-width: 32px; min-height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check"></i>
                          </button>
                          <button class="btn btn-secondary btn-sm btn-cancel-delete"
                            title="Cancel delete"
                            style="padding: 4px 8px; font-size: 0.8rem; min-width: 32px; min-height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-times"></i>
                          </button>
                        </div>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9" class="text-center py-4" style="text-align: center;">
                    <div class="text-muted py-4">
                      <i class="fas fa-inbox fa-3x mb-3" style="color: #dee2e6;"></i>
                      <p class="mb-0">No history records found for this communication.</p>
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

<!-- Comment View Modal -->
<div class="modal fade" id="commentModal" tabindex="-1" role="dialog" aria-labelledby="commentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark-blue)); color: white;">
        <h5 class="modal-title" id="commentModalLabel">
          <i class="fas fa-comment-dots mr-2"></i>Full Comment
        </h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group mb-0">
          <textarea class="form-control" id="fullCommentText" rows="6" readonly style="resize: none; font-size: 0.95rem; background-color: #f8f9fa; border: 1px solid #e9ecef;"></textarea>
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
    --delete-red: #dc3545;
    /* Red color from Communication page */
    --delete-red-light: rgba(220, 53, 69, 0.1);
    /* Light red for background */
    --delete-red-border: rgba(220, 53, 69, 0.3);
    /* Border color */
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

  /* Vertical scrolling table container - SPECIFIC TO HISTORY MODAL */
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

  /* Table styling to match communication.view.php */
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
    /* Added for edit icon positioning */
  }

  /* Editable cell styles */
  #historyModal #historyTable td.editable-cell {
    cursor: pointer;
    transition: background-color 0.2s;
  }

  #historyModal #historyTable td.editable-cell:hover {
    background-color: rgba(44, 128, 255, 0.05);
  }

  #historyModal #historyTable td.editable-cell:hover .edit-icon {
    display: block !important;
  }

  #historyModal #historyTable td.editable-cell .cell-content {
    position: relative;
  }

  #historyModal #historyTable td.editable-cell .edit-input {
    position: relative;
    z-index: 20;
  }

  #historyModal #historyTable td.editable-cell .edit-input input,
  #historyModal #historyTable td.editable-cell .edit-input textarea {
    font-size: 0.85rem;
    padding: 4px 8px;
    text-transform: uppercase;
  }

  /* Action column container - FIXED FOR CENTERING */
  #historyModal #historyTable td .action-container {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    width: 100%;
  }

  /* Delete button styling in history table */
  #historyModal #historyTable .btn-delete-history {
    padding: 4px 8px;
    font-size: 0.8rem;
    min-width: 32px;
    min-height: 32px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  #historyModal #historyTable .btn-delete-history:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
  }

  /* Confirmation buttons styling */
  #historyModal #historyTable .delete-confirmation-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.2s ease-out;
  }

  #historyModal #historyTable .btn-confirm-delete,
  #historyModal #historyTable .btn-cancel-delete {
    padding: 4px 8px;
    font-size: 0.8rem;
    min-width: 32px;
    min-height: 32px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  #historyModal #historyTable .btn-confirm-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
  }

  #historyModal #historyTable .btn-cancel-delete:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
  }

  /* Delete confirmation warning style - USING RED FROM COMMUNICATION PAGE */
  .delete-warning {
    background-color: var(--delete-red-light) !important;
    border-left: 3px solid var(--delete-red) !important;
    transition: all 0.3s ease;
    position: relative;
  }

  /* Add a subtle animation for the warning state */
  /* Disable for now */
  /* .delete-warning::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg,
        rgba(220, 53, 69, 0.05) 0%,
        rgba(220, 53, 69, 0.1) 50%,
        rgba(220, 53, 69, 0.05) 100%);
    background-size: 200% 100%;
    animation: deleteWarningShimmer 2s infinite;
    z-index: -1;
    pointer-events: none;
  } */

  @keyframes deleteWarningShimmer {
    0% {
      background-position: -200% 0;
    }

    100% {
      background-position: 200% 0;
    }
  }

  /* Custom dropdown styles - EXACTLY LIKE communication.view.php */
  #historyModal .dropdown-container {
    position: relative;
    width: 100%;
  }

  #historyModal .dropdown-input-history {
    width: 100%;
    padding-right: 2.5rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23495057' class='bi bi-chevron-down' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
  }

  /* GLOBAL DROPDOWN OPTIONS (appended to body) */
  .history-dropdown-options {
    position: absolute;
    background: white;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    z-index: 1060;
    /* Higher than modal */
    margin-top: -1px;
    display: none;
    max-height: 200px;
    overflow-y: auto;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
  }

  .history-dropdown-options.show {
    display: block;
    animation: fadeIn 0.2s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-5px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .history-dropdown-option {
    padding: 8px 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f8f9fa;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .history-dropdown-option:hover {
    background-color: #e9f2ff;
    color: var(--primary-blue);
  }

  .history-dropdown-option:last-child {
    border-bottom: none;
  }

  .history-dropdown-option.active {
    background-color: var(--primary-blue);
    color: white;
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

  .comment-container .view-comment-btn {
    color: var(--primary-blue);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
  }

  .comment-container .view-comment-btn:hover {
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

  /* Scrollbar styling for dropdown */
  .history-dropdown-options::-webkit-scrollbar {
    width: 6px;
  }

  .history-dropdown-options::-webkit-scrollbar-track {
    background: #f8f9fa;
    border-radius: 3px;
  }

  .history-dropdown-options::-webkit-scrollbar-thumb {
    background: #ced4da;
    border-radius: 3px;
  }

  .history-dropdown-options::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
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

    .communication-details .detail-box {
      margin-bottom: 10px;
    }

    #historyModal #historyTable th,
    #historyModal #historyTable td {
      padding: 8px 5px;
      font-size: 0.85rem;
    }

    #historyModal #historyTable td.editable-cell .edit-input input,
    #historyModal #historyTable td.editable-cell .edit-input textarea {
      font-size: 0.8rem;
      padding: 3px 6px;
    }

    #historyModal #historyTable td.editable-cell .edit-input .edit-controls .btn-sm {
      padding: 1px 6px;
      font-size: 0.7rem;
    }

    /* Adjust action column for mobile */
    #historyModal #historyTable th:nth-child(9),
    #historyModal #historyTable td:nth-child(9) {
      min-width: 90px;
      width: 90px;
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

    #historyModal #historyTable td.editable-cell .edit-icon {
      right: 2px !important;
      top: 2px !important;
    }

    /* Further adjust action column for small screens */
    #historyModal #historyTable th:nth-child(9),
    #historyModal #historyTable td:nth-child(9) {
      min-width: 80px;
      width: 80px;
    }

    #historyModal #historyTable .btn-delete-history,
    #historyModal #historyTable .btn-confirm-delete,
    #historyModal #historyTable .btn-cancel-delete {
      min-width: 28px;
      min-height: 28px;
      padding: 3px 6px;
      font-size: 0.75rem;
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

  /* Comment modal styling */
  #commentModal .modal-dialog {
    max-width: 500px;
  }

  #commentModal .modal-body {
    padding: 20px;
  }

  #fullCommentText {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.5;
    color: #495057;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 0.25rem;
  }

  /* Loading overlay for saving */
  .saving-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 30;
    border-radius: 0.25rem;
  }

  .saving-overlay .spinner-border {
    width: 1.5rem;
    height: 1.5rem;
  }

  /* Delete loading spinner */
  .btn-delete-loading .spinner-border {
    display: inline-block !important;
    vertical-align: middle;
  }

  .btn-delete-loading .btn-text {
    display: none !important;
  }

  /* Animation for row fade out */
  .table-fade-out {
    opacity: 0;
    transition: opacity 0.3s ease-out;
  }
</style>

<script>
  $(document).ready(function() {
    // Initialize DataTable WITHOUT any controls - SPECIFIC TO HISTORY MODAL
    if ($('#historyTable').length) {
      // Use a different variable name to avoid conflict
      window.historyDataTable = $('#historyTable').DataTable({
        destroy: true,
        dom: 't', // Only show the table, no other elements
        ordering: false,
        paging: false, // Disable pagination
        searching: false, // Disable search
        info: false, // Disable info display
        lengthChange: false, // Disable length change
        language: {
          emptyTable: "No history records found"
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

    // Variable to track which row is currently in delete confirmation mode
    let currentDeleteRow = null;

    // Variable to track which cell is currently in edit mode
    let currentEditCell = null;

    // Function to cancel any currently editing cell
    function cancelCurrentEdit() {
      if (currentEditCell) {
        // Check if the cell is still in the DOM
        if (currentEditCell.closest('tr').length > 0) {
          cancelCellEdit(currentEditCell);
        }
        currentEditCell = null;
      }
    }

    // Handle view comment button
    $(document).on('click', '.view-comment-btn', function() {
      const comment = $(this).data('comment');
      $('#fullCommentText').val(comment);
      $('#commentModal').modal('show');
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
      // Remove any dropdowns that might still be open
      $('.history-dropdown-options').remove();
      // Reset delete tracking
      currentDeleteRow = null;
      // Reset edit tracking
      currentEditCell = null;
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
            // Remove any dropdowns that might still be open
            $('.history-dropdown-options').remove();
            // Reset delete tracking
            currentDeleteRow = null;
            // Reset edit tracking
            currentEditCell = null;
          }, 300);
        }, 200);
      }
    }

    // Cell editing functionality
    $(document).on('click', '.editable-cell', function(e) {
      // Don't trigger if clicking on edit icon or buttons
      if ($(e.target).closest('.edit-icon, .save-btn, .cancel-btn, .view-comment-btn, .btn-delete-history, .btn-confirm-delete, .btn-cancel-delete').length) {
        return;
      }

      const cell = $(this);
      const cellContent = cell.find('.cell-content');
      const editInput = cell.find('.edit-input');

      // If already in edit mode, don't do anything
      if (cellContent.is(':hidden')) {
        return;
      }

      // CANCEL ANY PREVIOUSLY EDITING CELL
      cancelCurrentEdit();

      // Set this as the current edit cell
      currentEditCell = cell;

      // Enter edit mode
      cellContent.hide();
      editInput.show();

      // Focus on the input
      const input = editInput.find('input, textarea').first();
      if (input.length) {
        input.focus();
        if (input.is('input[type="text"]')) {
          input.select();
        }
      }

      // Initialize datepicker for DATE PROCESSED column
      if (cell.data('column') === 'date_processed') {
        initializeDatepicker(cell);
      }
      // Initialize dropdown for Received/Created column
      else if (cell.data('column') === 'received_by') {
        initializeCustomDropdown(cell);
      }
    });

    // Handle edit icon click
    $(document).on('click', '.edit-icon', function(e) {
      e.stopPropagation();
      const cell = $(this).closest('.editable-cell');
      const cellContent = cell.find('.cell-content');
      const editInput = cell.find('.edit-input');

      // CANCEL ANY PREVIOUSLY EDITING CELL
      cancelCurrentEdit();

      // Set this as the current edit cell
      currentEditCell = cell;

      cellContent.hide();
      editInput.show();

      // Focus on the input
      const input = editInput.find('input, textarea').first();
      if (input.length) {
        input.focus();
        if (input.is('input[type="text"]')) {
          input.select();
        }
      }

      // Initialize datepicker for DATE PROCESSED column
      if (cell.data('column') === 'date_processed') {
        initializeDatepicker(cell);
      }
      // Initialize dropdown for Received/Created column
      else if (cell.data('column') === 'received_by') {
        initializeCustomDropdown(cell);
      }
    });

    // Handle save button
    $(document).on('click', '.save-btn', function(e) {
      e.stopPropagation();
      saveCellEdit($(this).closest('.editable-cell'));
      // Clear current edit cell after save
      currentEditCell = null;
    });

    // Handle cancel button
    $(document).on('click', '.cancel-btn', function(e) {
      e.stopPropagation();
      cancelCellEdit($(this).closest('.editable-cell'));
      // Clear current edit cell after cancel
      currentEditCell = null;
    });

    // Handle Enter key in edit mode
    $(document).on('keydown', '.edit-input input, .edit-input textarea', function(e) {
      if (e.key === 'Enter' && !$(this).is('textarea')) {
        e.preventDefault();
        saveCellEdit($(this).closest('.editable-cell'));
        // Clear current edit cell after save
        currentEditCell = null;
      } else if (e.key === 'Escape') {
        e.preventDefault();
        cancelCellEdit($(this).closest('.editable-cell'));
        // Clear current edit cell after cancel
        currentEditCell = null;
      }
    });

    // Handle delete history button click - Show confirmation
    $(document).on('click', '.btn-delete-history', function(e) {
      e.stopPropagation();

      // Cancel any active cell edit
      cancelCurrentEdit();

      const button = $(this);
      const row = button.closest('tr');
      const actionCell = row.find('td:last-child .action-container');

      // If there's another row currently in delete confirmation mode, cancel it first
      if (currentDeleteRow && currentDeleteRow[0] !== row[0]) {
        cancelDeleteConfirmation(currentDeleteRow);
      }

      // Highlight the row with RED warning color (from Communication page)
      row.addClass('delete-warning');

      // Hide delete button, show confirmation buttons
      button.hide();
      actionCell.find('.delete-confirmation-buttons').show();

      // Update current delete row tracking
      currentDeleteRow = row;
    });

    // Handle confirm delete button click
    $(document).on('click', '.btn-confirm-delete', function(e) {
      e.stopPropagation();

      const button = $(this);
      const row = button.closest('tr');
      const actionCell = row.find('td:last-child .action-container');
      const historyId = button.data('id');

      // Get data attributes
      const communicationId = row.data('communication-id');
      const isLatest = row.attr('data-is-latest');

      // Show loading state on confirmation buttons
      actionCell.find('.btn-confirm-delete, .btn-cancel-delete').prop('disabled', true);
      button.addClass('btn-delete-loading');
      button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

      // Send delete request
      $.ajax({
        url: '/communication-history/delete',
        type: 'POST',
        data: {
          history_id: historyId,
          communication_id: communicationId,
          is_latest: isLatest
        },
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            // Remove warning class
            row.removeClass('delete-warning');

            // Reset current delete row tracking
            currentDeleteRow = null;

            // Show success message
            showToast('success', 'History record deleted successfully!');

            // Remove row from history table with animation
            row.addClass('table-fade-out');

            setTimeout(() => {
              // Remove row from DataTable
              if (window.historyDataTable) {
                window.historyDataTable.row(row).remove().draw(false);
              } else {
                row.remove();
              }

              // If this was the latest history record and we deleted it,
              // update the main table's Action Taken
              if (isLatest && response.newLatestAction) {
                updateMainTableActionTaken(communicationId, response.newLatestAction);
              }

              // If no more history records remain, show empty state
              const remainingRows = $('#historyTable tbody tr').length;
              if (remainingRows === 0) {
                $('#historyTable tbody').html(`
                  <tr>
                    <td colspan="9" class="text-center py-4" style="text-align: center;">
                      <div class="text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3" style="color: #dee2e6;"></i>
                        <p class="mb-0">No history records found for this communication.</p>
                        <small>Start tracking actions to see history here.</small>
                      </div>
                    </td>
                  </tr>
                `);
              }
            }, 300);
          } else {
            // Show error message
            showToast('error', response.message || 'Failed to delete history record.');

            // Reset button state
            resetDeleteButtons(row);
          }
        },
        error: function(xhr, status, error) {
          console.error('Delete history error:', error);
          showToast('error', 'Error deleting history record. Please try again.');

          // Reset button state
          resetDeleteButtons(row);
        }
      });
    });

    // Handle cancel delete button click
    $(document).on('click', '.btn-cancel-delete', function(e) {
      e.stopPropagation();
      const row = $(this).closest('tr');
      cancelDeleteConfirmation(row);
    });

    // Function to cancel delete confirmation
    function cancelDeleteConfirmation(row) {
      // Remove warning class
      row.removeClass('delete-warning');

      // Reset buttons
      resetDeleteButtons(row);

      // Reset current delete row tracking
      if (currentDeleteRow && currentDeleteRow[0] === row[0]) {
        currentDeleteRow = null;
      }
    }

    // Function to reset delete buttons to initial state
    function resetDeleteButtons(row) {
      const actionCell = row.find('td:last-child .action-container');

      // Reset confirmation buttons
      const confirmBtn = actionCell.find('.btn-confirm-delete');
      confirmBtn.removeClass('btn-delete-loading');
      confirmBtn.html('<i class="fas fa-check"></i>');
      actionCell.find('.btn-confirm-delete, .btn-cancel-delete').prop('disabled', false);

      // Hide confirmation, show regular delete button
      actionCell.find('.delete-confirmation-buttons').hide();
      actionCell.find('.btn-delete-history').show();
    }

    // Initialize datepicker for DATE PROCESSED column - EXACTLY LIKE communication.view.php
    function initializeDatepicker(cell) {
      const dateInput = cell.find('.fc-datepicker-history');

      // Initialize datepicker with same settings as communication.view.php
      dateInput.datepicker({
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

      // If there's a value, set it
      if (dateInput.val()) {
        dateInput.datepicker("setDate", dateInput.val());
      } else {
        dateInput.datepicker("setDate", new Date());
      }

      dateInput.focus();
    }

    // Initialize custom dropdown for Received/Created column - WITH DYNAMIC OPTIONS FROM PHP
    function initializeCustomDropdown(cell) {
      const inputField = cell.find('.dropdown-input-history');
      const dropdownContainer = cell.find('.dropdown-container');

      // Remove any existing dropdown
      $('.history-dropdown-options').remove();

      // Create dropdown options (dynamically from PHP)
      const dropdownOptions = $('<div class="history-dropdown-options"></div>');

      // Get options from PHP (passed to the view)
      const options = <?php echo json_encode(array_column($receiverOptions ?? [], 'receiver_name')); ?>;

      if (options && options.length > 0) {
        options.forEach(option => {
          const optionElement = $('<div class="history-dropdown-option"></div>')
            .text(option)
            .data('value', option);
          dropdownOptions.append(optionElement);
        });
      } else {
        const optionElement = $('<div class="history-dropdown-option"></div>')
          .text('No options available')
          .data('value', '');
        dropdownOptions.append(optionElement);
      }

      // Append dropdown to body (like datepicker does)
      $('body').append(dropdownOptions);

      // Position dropdown below input field
      const inputOffset = inputField.offset();
      const inputWidth = inputField.outerWidth();

      dropdownOptions.css({
        position: 'absolute',
        top: inputOffset.top + inputField.outerHeight() + 'px',
        left: inputOffset.left + 'px',
        width: inputWidth + 'px',
        zIndex: 1060
      });

      // Show dropdown
      dropdownOptions.addClass('show');

      // Store reference to current dropdown
      inputField.data('dropdown', dropdownOptions);

      // Handle option selection - ONLY UPDATE INPUT FIELD, DON'T SAVE
      dropdownOptions.on('click', '.history-dropdown-option', function(e) {
        e.stopPropagation();
        const selectedValue = $(this).data('value');
        inputField.val(selectedValue);
        dropdownOptions.removeClass('show');
        inputField.removeClass('is-invalid');
        inputField.focus(); // Focus back on input field after selection
      });

      // Filter options based on input
      inputField.on('input', function() {
        const searchValue = this.value.toLowerCase();
        const allOptions = dropdownOptions.find('.history-dropdown-option');

        allOptions.each(function() {
          const optionText = $(this).text().toLowerCase();
          if (optionText.includes(searchValue)) {
            $(this).show();
          } else {
            $(this).hide();
          }
        });

        // Show dropdown if there are matching options
        const visibleOptions = allOptions.filter(':visible');
        if (visibleOptions.length > 0) {
          dropdownOptions.addClass('show');
        } else {
          dropdownOptions.removeClass('show');
        }
      });

      // Handle keyboard navigation
      inputField.on('keydown', function(e) {
        const allOptions = dropdownOptions.find('.history-dropdown-option:visible');
        const currentActive = dropdownOptions.find('.history-dropdown-option.active');
        let currentIndex = currentActive.index();

        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (allOptions.length === 0) return;

          currentActive.removeClass('active');
          if (currentIndex < allOptions.length - 1) {
            currentIndex++;
          } else {
            currentIndex = 0;
          }

          const nextOption = allOptions.eq(currentIndex);
          nextOption.addClass('active');
          nextOption[0].scrollIntoView({
            block: 'nearest'
          });
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          if (allOptions.length === 0) return;

          currentActive.removeClass('active');
          if (currentIndex > 0) {
            currentIndex--;
          } else {
            currentIndex = allOptions.length - 1;
          }

          const prevOption = allOptions.eq(currentIndex);
          prevOption.addClass('active');
          prevOption[0].scrollIntoView({
            block: 'nearest'
          });
        } else if (e.key === 'Enter') {
          e.preventDefault();
          if (currentActive.length > 0) {
            const selectedValue = currentActive.data('value');
            inputField.val(selectedValue);
            dropdownOptions.removeClass('show');
            inputField.removeClass('is-invalid');
          }
        } else if (e.key === 'Escape') {
          dropdownOptions.removeClass('show');
        }
      });

      // Close dropdown when clicking outside (but don't save)
      $(document).on('click.historyDropdown', function(e) {
        if (!$(e.target).closest('.history-dropdown-options').length &&
          !$(e.target).closest('.dropdown-input-history').length) {
          dropdownOptions.removeClass('show');
        }
      });

      // Make input uppercase as user types
      inputField.on('input', function() {
        this.value = this.value.toUpperCase();
      });

      // Focus the input
      inputField.focus();
    }

    // Save cell edit - UPDATED to ensure proper data attribute updates
    function saveCellEdit(cell) {
      const originalValue = cell.data('original-value').toString() || '';
      let newValue = '';
      const column = cell.data('column');

      // Get the new value based on input type
      if (column === 'comment') {
        newValue = cell.find('.textarea-input').val();
      } else if (column === 'date_processed') {
        newValue = cell.find('.fc-datepicker-history').val();
        // Destroy datepicker
        cell.find('.fc-datepicker-history').datepicker('destroy');
      } else if (column === 'received_by') {
        newValue = cell.find('.dropdown-input-history').val();
        // Remove dropdown
        const dropdown = cell.find('.dropdown-input-history').data('dropdown');
        if (dropdown) {
          dropdown.remove();
          cell.find('.dropdown-input-history').removeData('dropdown');
        }
        // Remove the global click handler for dropdown
        $(document).off('click.historyDropdown');
      } else {
        newValue = cell.find('.text-input').val();
      }

      // Trim and convert to uppercase
      newValue = newValue.trim().toUpperCase();

      // Check if value has changed
      if (newValue === originalValue.toUpperCase()) {
        cancelCellEdit(cell);
        return;
      }

      // Show saving overlay
      const savingOverlay = $('<div class="saving-overlay">')
        .html('<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="sr-only">Saving...</span></div>')
        .appendTo(cell);

      // Disable all inputs while saving
      cell.find('input, textarea, button').prop('disabled', true);

      const row = cell.closest('tr');
      const historyId = row.data('id');
      const historyReceiver = row.attr('data-history-receiver');
      const historyRefCode = row.attr('data-history-ref-code');
      const historyOffice = row.attr('data-history-office');
      const historyDocType = row.attr('data-history-doc-type');
      const historyDateProcessed = row.attr('data-date-processed');
      const multipleHistory = row.attr('data-multiple-history');
      const isFirst = row.attr('data-is-first');
      const isLatest = row.attr('data-is-latest');
      const communicationId = row.data('communication-id');

      // Handle action_taken formatting
      if (column === 'action_taken' && newValue !== '' && !newValue.startsWith('FORWARDED') && newValue !== 'RECORDED' && newValue !== 'ROUTED' && newValue !== 'FILE COPY' && newValue !== 'FOR APPROPRIATE ACTION') {
        newValue = newValue + ' ' + historyOffice;
      }

      // Update data attributes immediately for subsequent edits
      if (column === 'office' && multipleHistory) {
        row.attr('data-history-office', newValue);
      }

      if (column === 'date_processed' && multipleHistory) {
        row.attr('data-date-processed', newValue);
      }

      // Prepare data for history table update
      const historyData = {
        column: column,
        value: newValue,
        id: historyId
      };

      // Update history table via AJAX using /communication/edit-table route
      $.ajax({
        url: '/communication/edit-table',
        type: 'POST',
        data: historyData,
        dataType: 'json', // Changed from 'text' to 'json'
        success: function(response) {
          // Check if response indicates success
          if (!response || !response.success) {
            throw new Error(response?.message || 'Update failed');
          }

          // Remove saving overlay
          savingOverlay.remove();
          cell.find('input, textarea, button').prop('disabled', false);

          // IMPORTANT: Update the data-original-value attribute BEFORE updating display
          cell.attr('data-original-value', newValue);
          cell.data('original-value', newValue);

          // Update cell display using the value from response
          updateCellDisplay(cell, column, response.value || newValue);

          // If this is the latest record, also update the main communication table
          if (isLatest || isFirst) {
            updateMainCommunicationTable(column, response.value || newValue, communicationId, historyId, historyReceiver, historyOffice, historyDocType, historyRefCode, row, isFirst, multipleHistory);
          }

          // Exit edit mode
          cell.find('.cell-content').show();
          cell.find('.edit-input').hide();

          // Clear current edit cell
          currentEditCell = null;

          // Show success toast
          showToast('success', response.message || 'Updated successfully!');
        },
        error: function(xhr, status, error) {
          // Remove saving overlay
          savingOverlay.remove();
          cell.find('input, textarea, button').prop('disabled', false);

          // Show error message
          showToast('error', 'Error updating cell. Please try again.');
          console.error('Update error:', error);

          // Revert to original value
          cancelCellEdit(cell);
          // Clear current edit cell
          currentEditCell = null;
        }
      });
    }

    // Cancel cell edit - UPDATED to ensure proper cleanup
    function cancelCellEdit(cell) {
      const originalValue = cell.data('original-value') || '';
      const column = cell.data('column');

      // Restore original value in input
      if (column === 'comment') {
        cell.find('.textarea-input').val(originalValue);
      } else if (column === 'date_processed') {
        cell.find('.fc-datepicker-history').val(originalValue);
        // Destroy datepicker
        cell.find('.fc-datepicker-history').datepicker('destroy');
      } else if (column === 'received_by') {
        cell.find('.dropdown-input-history').val(originalValue);
        // Remove dropdown
        const dropdown = cell.find('.dropdown-input-history').data('dropdown');
        if (dropdown) {
          dropdown.remove();
          cell.find('.dropdown-input-history').removeData('dropdown');
        }
        // Remove the global click handler for dropdown
        $(document).off('click.historyDropdown');
      } else {
        cell.find('.text-input').val(originalValue);
      }

      // Exit edit mode
      cell.find('.cell-content').show();
      cell.find('.edit-input').hide();

      // Clear current edit cell
      currentEditCell = null;
    }

    // Update cell display after successful save - FIXED VERSION
    function updateCellDisplay(cell, column, newValue) {
      const cellContent = cell.find('.cell-content');
      let displayHtml = '';

      if (column === 'date_processed') {
        if (newValue) {
          // Format date for display
          // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!
          const dateObj = new Date(newValue);
          let formattedDate = '';
          if (!isNaN(dateObj.getTime())) {
            formattedDate = dateObj.toISOString().split('T')[0]; // YYYY-MM-DD
          }
          displayHtml = `
            <div style="font-weight: 500;">${formattedDate}</div>
            <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
              <i class="fas fa-edit fa-xs"></i>
            </div>
          `;
        } else {
          displayHtml = `
            <div style="font-weight: 500;">N/A</div>
            <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
              <i class="fas fa-edit fa-xs"></i>
            </div>
          `;
        }
      } else if (column === 'received_by') {
        displayHtml = `
          ${newValue || ''}
          <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
            <i class="fas fa-edit fa-xs"></i>
          </div>
        `;
      } else if (column === 'reference_code') {
        displayHtml = `
          <span class="badge badge-info" style="font-size: 0.85rem; padding: 4px 8px;">
            ${newValue || ''}
          </span>
          <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
            <i class="fas fa-edit fa-xs"></i>
          </div>
        `;
      } else if (column === 'office' || column === 'document_type') {
        displayHtml = `
          ${newValue || ''}
          <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
            <i class="fas fa-edit fa-xs"></i>
          </div>
        `;
      } else if (column === 'action_taken') {
        // Extract just the action (remove office suffix if present)
        let displayValue = newValue;

        //Disable for now
        // if (displayValue) {
        //   // Split by space and remove the last word (which is the office)
        //   const parts = displayValue.split(' ');
        //   if (parts.length > 1) {
        //     // Check if last part is an office name (contains comma or is uppercase)
        //     const lastPart = parts[parts.length - 1];
        //     if (lastPart.includes(',') || lastPart === lastPart.toUpperCase()) {
        //       parts.pop(); // Remove the office part
        //       displayValue = parts.join(' ');
        //     }
        //   }
        // }

        displayHtml = `
          ${displayValue || 'Not specified'}
          <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
            <i class="fas fa-edit fa-xs"></i>
          </div>
        `;
      } else if (column === 'comment') {
        if (newValue) {
          const truncatedComment = newValue.length > 40 ? newValue.substring(0, 40) + '...' : newValue;
          displayHtml = `
            <div class="comment-container">
              <div class="comment-preview" style="max-width: 200px; margin: 0 auto;">
                <span class="comment-text">${truncatedComment}</span>
                ${newValue.length > 40 ? '<button class="btn btn-link btn-sm view-comment-btn p-0 ml-1" data-comment="' + newValue.replace(/"/g, '&quot;') + '" style="font-size: 0.8rem; text-decoration: none;">View</button>' : ''}
              </div>
            </div>
            <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
              <i class="fas fa-edit fa-xs"></i>
            </div>
          `;
        } else {
          displayHtml = `
            <span class="text-muted" style="font-size: 0.9rem;">-</span>
            <div class="edit-icon" style="display: none; position: absolute; right: 5px; top: 5px; color: var(--primary-blue); cursor: pointer;">
              <i class="fas fa-edit fa-xs"></i>
            </div>
          `;
        }
      }

      // Update the cell content
      cellContent.html(displayHtml);

      // IMPORTANT: Ensure the data attribute is updated on the cell itself
      cell.attr('data-original-value', newValue);
    }

    // Update main communication table when latest history is edited
    function updateMainCommunicationTable(column, value, communicationId, historyId, historyReceiver, historyOffice, historyDocType, historyRefCode, row, isFirst, multipleHistory) {
      // Map history columns to communication table columns
      const columnMap = {
        'date_processed': 'date_processed',
        'received_by': 'received_by',
        'reference_code': 'reference_code',
        'office': 'office',
        'document_type': 'document_type',
        'action_taken': 'action_taken',
        'comment': 'comment'
      };

      const commColumn = columnMap[column];
      if (!commColumn) return; // Only update mapped columns

      // Prepare data for main table update
      const commData = {
        isFirst: isFirst,
        multipleHistory: multipleHistory,
        column: commColumn,
        value: value,
        id: historyId,
        commId: communicationId, // Required by edit.php
        historyReceiver: historyReceiver,
        historyRefCode: historyRefCode,
        historyOffice: historyOffice,
        historyDocType: historyDocType
      };

      sendMainTableUpdate(commData, column, value, isFirst);
    }

    // Helper function to send main table update
    function sendMainTableUpdate(commData, column, originalValue, isFirst) {
      // Update main communication table via AJAX using /communication/edit route
      $.ajax({
        url: '/communication/edit',
        type: 'POST',
        data: commData,
        dataType: 'json',
        success: function(response) {
          console.log('Main table updated:', response);

          // Update the main page table if it's open
          updateMainPageTable(response.id, response.column, response.value);

          // ADD THIS: Also update the Office/Agency detail box in the history modal
          // This ensures the detail box is updated even if the column is 'office'
          if (column === 'office') {
            $('#historyOffice').text(response.value || 'Not specified');
            $('#communicationOffice').val(response.value);
          }

          // ADD THIS: Update the Date Received detail box when date_processed is edited
          if (column === 'date_processed' && response.value) {
            // Format the date from YYYY-MM-DD to "Month Day, Year" format
            const date = new Date(response.value);
            const formattedDate = date.toLocaleDateString('en-US', {
              year: 'numeric',
              month: 'long',
              day: 'numeric'
            });
            $('#historyDateReceived').text(formattedDate || 'Not specified');
          }
        },
        error: function(xhr, status, error) {
          console.error('Main table update error:', xhr);
        }
      });
    }

    // Update the main page table without refresh
    function updateMainPageTable(commId, column, value) {
      // Map the column names from history to main table
      const columnMap = {
        'date_processed': 'date_processed',
        'received_by': 'receiver',
        'reference_code': 'reference_code',
        'office': 'office',
        'document_type': 'document_type',
        'action_taken': 'action_taken',
        'comment': 'comment',
        'particular': 'particular'
      };

      const mainColumn = columnMap[column];
      if (!mainColumn) return;

      // Find the row in the main table and update it
      const mainTable = $('#incomingCommunicationTable');
      if (mainTable.length) {
        // Find the row with the matching communication ID
        mainTable.find('tbody tr').each(function() {
          const viewBtn = $(this).find('.btn-view');
          if (viewBtn.length && viewBtn.data('id') == commId) {
            // Update the specific cell based on column
            const colIndexMap = {
              'date_processed': 0,
              'receiver': 2, // 3rd column (0-indexed: 2)
              'reference_code': 3, // 4th column
              'document_type': 4, // 5th column
              'office': 5, // 6th column
              'particular': 6, // 7th column
              'file_copy': 7, // 8th column
              'action_taken': 8 // 9th column
            };

            const colIndex = colIndexMap[mainColumn];
            if (colIndex !== undefined) {
              const cell = $(this).find(`td:eq(${colIndex})`);
              if (cell.length) {
                // For date_processed, format it as YYYY-MM-DD in the table
                if (mainColumn === 'date_processed' && value) {
                  const date = new Date(value);
                  const formattedDate = date.toISOString().split('T')[0];
                  cell.text(formattedDate);
                } else {
                  // Update cell content - plain text for other columns
                  cell.text(value);
                }
              }
            }
            return false; // Break the loop
          }
        });
      }

      // ADD THIS: Update the Office/Agency detail box in the history modal
      if (column === 'office') {
        // Update the Office/Agency detail box text
        $('#historyOffice').text(value || 'Not specified');

        // Also update the hidden input value for future reference
        $('#communicationOffice').val(value);
      }

      // ADD THIS: Update the Date Received detail box in the history modal
      if (column === 'date_processed' && value) {
        // Format the date from YYYY-MM-DD to "Month Day, Year" format
        const date = new Date(value);
        const formattedDate = date.toLocaleDateString('en-US', {
          year: 'numeric',
          month: 'long',
          day: 'numeric'
        });
        $('#historyDateReceived').text(formattedDate || 'Not specified');
      }
    }

    // Function to update main table's Action Taken after deleting latest history
    function updateMainTableActionTaken(communicationId, newActionTaken) {
      // Find the row in the main table and update the Action Taken column
      const mainTable = $('#incomingCommunicationTable');
      if (mainTable.length) {
        mainTable.find('tbody tr').each(function() {
          const viewBtn = $(this).find('.btn-view');
          if (viewBtn.length && viewBtn.data('id') == communicationId) {
            // Update Action Taken cell (8th column, index 7)
            const actionTakenCell = $(this).find('td:eq(7)');
            if (actionTakenCell.length) {
              actionTakenCell.text(newActionTaken || 'Pending');

              // Add animation effect
              actionTakenCell.addClass('updating');
              setTimeout(() => {
                actionTakenCell.removeClass('updating');
              }, 300);
            }
            return false; // Break the loop
          }
        });
      }
    }

    // Toast notification function (reuse from communication.view.php)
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

    // Make all text inputs uppercase as user types
    $(document).on('input', '.text-input, .dropdown-input-history', function() {
      this.value = this.value.toUpperCase();
    });

    // Make textarea uppercase as user types
    $(document).on('input', '.textarea-input', function() {
      // For textareas, we want to preserve line breaks but make text uppercase
      const cursorPosition = this.selectionStart;
      this.value = this.value.toUpperCase();
      this.setSelectionRange(cursorPosition, cursorPosition);
    });
  });
</script>