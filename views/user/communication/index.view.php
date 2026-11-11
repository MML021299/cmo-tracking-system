<?php
$currentPage = 'incoming-communication';
$pageTitle = 'INCOMING COMMUNICATION';
$pageIcon = 'fas fa-envelope';

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/communication/styles.php');
?>

<body>
  <!-- Content Area -->
  <div class="content-area">
    <!-- Custom DataTable Header -->
    <div class="dataTables_header">
      <div class="dataTables_header_left">
        <div class="dataTables_filter">
          <label>
            SEARCH:
            <input type="search" id="globalSearchInput" placeholder="SEARCH RECORDS..." value="<?php echo htmlspecialchars($pagination['search']); ?>" />
          </label>
        </div>
      </div>
      <div class="dataTables_header_right">
        <?php if ($isAdmin): ?>
          <!-- Toggle for showing deleted items (Admin only) -->
          <div class="deleted-toggle-container">
            <label class="toggle-switch">
              <input type="checkbox" id="showDeletedToggle" <?php echo $showDeleted ? 'checked' : ''; ?>>
              <span class="toggle-slider"></span>
            </label>
            <span class="toggle-label">SHOW DELETED</span>
          </div>
        <?php endif; ?>
        <button
          class="btn btn-create btn-sm"
          id="createNewItem"
          data-toggle="modal"
          data-target="#createItemModal">
          <i class="fas fa-plus"></i>
          <span>CREATE NEW ITEM</span>
        </button>
        <!-- Export Dropdown - Added wrapper for better positioning -->
        <div class="export-dropdown-container">
          <div class="dropdown export-dropdown">
            <button class="btn btn-export btn-sm" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fas fa-file-export"></i>
              <span>EXPORT</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="exportDropdown">
              <a class="dropdown-item export-option" href="#" data-type="pdf">
                <i class="fas fa-file-pdf text-danger mr-2"></i>PDF
              </a>
              <a class="dropdown-item export-option" href="#" data-type="excel">
                <i class="fas fa-file-excel text-success mr-2"></i>EXCEL
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="table-responsive" style="position: relative;">
      <div class="table-loading-overlay" style="display: none;">
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading communication data...</div>
      </div>

      <table
        id="incomingCommunicationTable"
        class="table"
        style="width: 100%">
        <!-- Table headers -->
        <thead>
          <tr>
            <th style="vertical-align: top !important;">DATE<br>RECEIVED</th>
            <th style="vertical-align: top !important;">TIME<br>RECEIVED/TRANSMITTED</th>
            <th style="vertical-align: top !important;">RECEIVED/<br>CREATED</th>
            <th style="vertical-align: top !important;">REFERENCE<br>CODE</th>
            <th style="vertical-align: top !important;">DOCUMENT<br>TYPE</th>
            <th style="vertical-align: top !important;">OFFICE</th>
            <th style="vertical-align: top !important;">PARTICULAR</th>
            <th style="vertical-align: top !important;">WITH FILE<br>COPY</th>
            <th style="vertical-align: top !important;">ACTION<br>TAKEN</th>
            <th style="vertical-align: top !important;">DOC<br>INFO</th>
            <th style="vertical-align: top !important;"></th>
          </tr>
        </thead>
        <tbody id="communicationTableBody">
          <?php foreach ($communication as $item): ?>
            <tr data-id="<?php echo $item['id']; ?>" data-deleted="<?php echo $item['is_deleted']; ?>" data-particular="<?php echo htmlspecialchars($item['particular']); ?>" class="table-fade-in clickable-row">
              <?php
              $dateReceived = substr($item['date_created'], 0, 10);
              $timeReceived = substr($item['date_created'], 11, 8);
              ?>
              <td class="date-received"><?php echo htmlspecialchars($dateReceived); ?></td>
              <td class="time-received"><?php echo htmlspecialchars($timeReceived); ?></td>
              <td class="receiver"><?php echo htmlspecialchars($item['receiver'] ?? 'Received'); ?></td>
              <td class="reference-code"><?php echo htmlspecialchars($item['reference_code']); ?></td>
              <td class="document-type"><?php echo htmlspecialchars($item['document_type']); ?></td>
              <td class="office"><?php echo htmlspecialchars($item['office']); ?></td>
              <td class="particular"><?php echo htmlspecialchars($item['particular']); ?></td>
              <td class="file-copy"><?php echo $item['file_copy'] ? 'YES' : 'NO'; ?></td>
              <td class="action-taken"><?php echo htmlspecialchars($item['action_taken'] ?? 'Pending'); ?></td>
              <td>
                <div class="doc-info-buttons">
                  <button class="btn btn-view btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-eye"></i> View
                  </button>
                  <?php if (!$item['is_deleted']): ?>
                    <button class="btn btn-update btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                      <i class="fas fa-edit"></i> Update
                    </button>
                  <?php endif; ?>
                  <button class="btn btn-files btn-sm btn-transition" data-id="<?php echo $item['id']; ?>" title="Manage Files">
                    <i class="fas fa-paperclip"></i> Files <span class="file-count-badge" data-id="<?php echo $item['id']; ?>"></span>
                  </button>
                </div>
              </td>
              <td>
                <?php if ($item['is_deleted']): ?>
                  <button class="btn btn-restore btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-undo"></i>
                  </button>
                <?php else: ?>
                  <button class="btn btn-delete btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-trash"></i>
                  </button>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Pagination Controls -->
      <div class="pagination-container" id="paginationContainer">
        <div class="pagination-info">
          Showing <?php echo $pagination['offset'] + 1; ?> to
          <?php echo min($pagination['offset'] + $pagination['per_page'], $pagination['total_records']); ?>
          of <?php echo $pagination['total_records']; ?> entries
          <?php if (!empty($pagination['search'])): ?>
            (filtered from <?php echo $pagination['total_records']; ?> total entries)
          <?php endif; ?>
        </div>
        <nav aria-label="Communication table pagination">
          <ul class="pagination" id="paginationList">
            <!-- Previous Button -->
            <li class="page-item <?php echo $pagination['current_page'] <= 1 ? 'disabled' : ''; ?>">
              <a class="page-link" href="#" data-page="<?php echo $pagination['current_page'] - 1; ?>" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
              </a>
            </li>

            <?php
            $currentPage = $pagination['current_page'];
            $totalPages = $pagination['total_pages'];
            $startPage = max(1, $currentPage - 2);
            $endPage = min($totalPages, $currentPage + 2);

            // Show first page if not in range
            if ($startPage > 1): ?>
              <li class="page-item">
                <a class="page-link" href="#" data-page="1">1</a>
              </li>
              <?php if ($startPage > 2): ?>
                <li class="page-item disabled">
                  <span class="page-link">...</span>
                </li>
              <?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
              <li class="page-item <?php echo $i == $currentPage ? 'active' : ''; ?>">
                <a class="page-link" href="#" data-page="<?php echo $i; ?>"><?php echo $i; ?></a>
              </li>
            <?php endfor; ?>

            <?php if ($endPage < $totalPages): ?>
              <?php if ($endPage < $totalPages - 1): ?>
                <li class="page-item disabled">
                  <span class="page-link">...</span>
                </li>
              <?php endif; ?>
              <li class="page-item">
                <a class="page-link" href="#" data-page="<?php echo $totalPages; ?>"><?php echo $totalPages; ?></a>
              </li>
            <?php endif; ?>

            <!-- Next Button -->
            <li class="page-item <?php echo $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
              <a class="page-link" href="#" data-page="<?php echo $pagination['current_page'] + 1; ?>" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </div>

  <!-- All the modals from the original file -->
  <!-- Create New Item Modal -->
  <div
    class="modal fade"
    id="createItemModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createItemModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createItemModalLabel">
            <i class="fas fa-plus-circle mr-2"></i>Create New Communication
            Item
          </h5>
          <button
            type="button"
            class="close"
            id="modalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createItemForm" action="/communication/create" method="POST">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="dateReceived" class="required">Date Received</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker"
                      id="dateReceived"
                      name="date_received"
                      placeholder="YYYY-MM-DD" />
                    <div class="input-group-append">
                      <span class="input-group-text" id="datePickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select a date.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="timeReceived">Time Received/Transmitted</label>
                  <div class="timepicker-wrapper">
                    <div class="time-input">
                      <input
                        type="text"
                        class="form-control"
                        id="timeReceived"
                        name="time_received"
                        placeholder="HH:MM AM/PM" />
                    </div>
                    <div class="timepicker-dropdown" id="timepickerDropdown">
                      <div class="timepicker-options" id="timepickerOptions">
                        <!-- Time options will be generated by JavaScript -->
                      </div>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select a time.</div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="receivedCreated">Received/Created</label>
                  <div class="custom-dropdown-wrapper">
                    <input
                      type="text"
                      class="form-control custom-dropdown-input"
                      id="receivedCreated"
                      name="receiver"
                      placeholder="Type or select from dropdown"
                      autocomplete="off" />
                    <!-- Custom dropdown options from database -->
                    <div class="custom-dropdown-options" id="receivedCreatedDropdown">
                      <?php if (!empty($receiverOptions)): ?>
                        <?php foreach ($receiverOptions as $option): ?>
                          <div class="custom-dropdown-option" data-value="<?php echo htmlspecialchars($option['receiver_name']); ?>">
                            <?php echo htmlspecialchars($option['receiver_name']); ?>
                          </div>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <div class="custom-dropdown-option" data-value="">No options available</div>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select or enter a receiver.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="referenceCode">Reference Code</label>
                  <input
                    type="text"
                    class="form-control"
                    id="referenceCode"
                    name="reference_code"
                    placeholder="Enter reference code (e.g., REF-001)" />
                  <div class="invalid-feedback">
                    Please enter a reference code.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="documentType">Document Type</label>
                  <input
                    type="text"
                    class="form-control"
                    id="documentType"
                    name="document_type"
                    placeholder="Enter document type (e.g., Memo, Letter, Report)" />
                  <div class="invalid-feedback">
                    Please enter a document type.
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="office">Office</label>
                  <input
                    type="text"
                    class="form-control"
                    id="office"
                    name="office"
                    placeholder="Enter office name" />
                  <div class="invalid-feedback">
                    Please enter an office name.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="particular" class="required">Particular</label>
              <textarea
                class="form-control"
                id="particular"
                name="particular"
                rows="3"
                placeholder="Enter particular details"></textarea>
              <div class="invalid-feedback">
                Please enter particular details.
              </div>
            </div>

            <div class="form-group">
              <label for="comment">Comment</label>
              <input
                type="text"
                class="form-control"
                id="comment"
                name="comment"
                placeholder="Enter any comments (optional)" />
              <small class="form-text text-muted">Optional: Add any additional comments or notes.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="modalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitItemBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Item
              </span>
              <span
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div
    class="modal fade"
    id="deleteConfirmModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="deleteConfirmModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteConfirmModalLabel">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span class="modal-title-text">Confirm Delete</span>
          </h5>
          <button
            type="button"
            class="close"
            id="deleteModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3">
            <div class="delete-icon mb-3">
              <i class="fas fa-trash-alt fa-3x text-danger"></i>
            </div>
            <h5 class="mb-3 delete-confirm-text">
              Are you sure you want to delete this item?
            </h5>
            <p class="text-muted mb-2" id="deleteItemDetails">
              This action cannot be undone.
            </p>
            <div class="delete-item-details mt-3">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-hashtag mr-1"></i>Reference:</small><br />
                    <strong id="deleteReferenceCode" class="delete-ref-code">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-file-alt mr-1"></i>Particulars:</small><br />
                    <span
                      id="deleteItemParticular"
                      class="delete-item-particular">-</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100 d-flex flex-column flex-md-row gap-3 gap-md-4">
            <button
              type="button"
              class="btn btn-secondary btn-cancel flex-fill"
              id="deleteModalCancelBtn">
              <i class="fas fa-times mr-1"></i>
              <span class="btn-text">Cancel</span>
            </button>
            <button
              type="button"
              class="btn btn-danger btn-confirm-delete flex-fill"
              id="confirmDeleteBtn">
              <span class="btn-text">
                <i class="fas fa-trash mr-1"></i>
                <span>Delete Item</span>
              </span>
              <span
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Restore Confirmation Modal -->
  <div
    class="modal fade"
    id="restoreConfirmModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="restoreConfirmModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="restoreConfirmModalLabel">
            <i class="fas fa-undo mr-2"></i>
            <span class="modal-title-text">Confirm Restore</span>
          </h5>
          <button
            type="button"
            class="close"
            id="restoreModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="text-center mb-3">
            <div class="restore-icon mb-3">
              <i class="fas fa-undo fa-3x text-success"></i>
            </div>
            <h5 class="mb-3 restore-confirm-text">
              Are you sure you want to restore this item?
            </h5>
            <p class="text-muted mb-2" id="restoreItemDetails">
              This item will be restored and will appear in the regular list.
            </p>
            <div class="restore-item-details mt-3">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-hashtag mr-1"></i>Reference:</small><br />
                    <strong id="restoreReferenceCode" class="restore-ref-code">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-file-alt mr-1"></i>Description:</small><br />
                    <span
                      id="restoreItemParticular"
                      class="restore-item-particular">-</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100 d-flex flex-column flex-md-row gap-3 gap-md-4">
            <button
              type="button"
              class="btn btn-secondary btn-cancel flex-fill"
              id="restoreModalCancelBtn">
              <i class="fas fa-times mr-1"></i>
              <span class="btn-text">Cancel</span>
            </button>
            <button
              type="button"
              class="btn btn-success btn-confirm-restore flex-fill"
              id="confirmRestoreBtn">
              <span class="btn-text">
                <i class="fas fa-undo mr-1"></i>
                <span>Restore Item</span>
              </span>
              <span
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Update Item Modal -->
  <div
    class="modal fade"
    id="updateItemModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="updateItemModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateItemModalLabel">
            <i class="fas fa-edit mr-2"></i>Update Communication Item
          </h5>
          <button
            type="button"
            class="close"
            id="updateModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="updateItemForm" method="POST">
          <?= csrf_field() ?>
          <div class="modal-body p-4">
            <!-- Hidden field to store row ID -->
            <input type="hidden" id="updateRowId" name="id" />
            <input type="hidden" id="updateUserId" name="user_id" value="<?php echo $_SESSION['user']['id'] ?? ''; ?>" />

            <!-- Compact form layout -->
            <div class="form-row mb-3">
              <div class="col-12">
                <div class="form-group mb-2">
                  <label for="updateParticular" class="mb-1 font-weight-bold">Particular</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateParticular"
                    name="particular"
                    readonly
                    style="background-color: #f8f9fa; cursor: not-allowed" />
                </div>
              </div>
            </div>

            <div class="form-row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateDateReceived"
                    class="mb-1 font-weight-bold required">Date Received</label>
                  <div class="input-group input-group-sm">
                    <input
                      type="text"
                      class="form-control form-control-sm fc-datepicker-update"
                      id="updateDateReceived"
                      name="date_received"
                      placeholder="YYYY-MM-DD" />
                    <div class="input-group-append">
                      <span
                        class="input-group-text"
                        id="updateDatePickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                  <div class="invalid-feedback" style="font-size: 0.75rem">
                    Please select a date.
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateTimeReceived"
                    class="mb-1 font-weight-bold">Time Received/Transmitted</label>
                  <div class="timepicker-wrapper">
                    <div class="time-input">
                      <input
                        type="text"
                        class="form-control form-control-sm"
                        id="updateTimeReceived"
                        name="time_received"
                        placeholder="HH:MM AM/PM" />
                    </div>
                    <div
                      class="timepicker-dropdown"
                      id="updateTimepickerDropdown">
                      <div
                        class="timepicker-options"
                        id="updateTimepickerOptions">
                        <!-- Time options will be generated by JavaScript -->
                      </div>
                    </div>
                  </div>
                  <div class="invalid-feedback" style="font-size: 0.75rem">
                    Please select a time.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row mb-3">
              <div class="col-md-6">
                <div class="form-group">
                  <label
                    for="updateReceivedCreated"
                    class="mb-1 font-weight-bold">Received/Created</label>
                  <div class="custom-dropdown-wrapper">
                    <input
                      type="text"
                      class="form-control form-control-sm custom-dropdown-input"
                      id="updateReceivedCreated"
                      name="receiver"
                      placeholder="Type or select from dropdown"
                      autocomplete="off" />
                    <!-- Custom dropdown options from database -->
                    <div class="custom-dropdown-options" id="updateReceivedCreatedDropdown">
                      <?php if (!empty($receiverOptions)): ?>
                        <?php foreach ($receiverOptions as $option): ?>
                          <div class="custom-dropdown-option" data-value="<?php echo htmlspecialchars($option['receiver_name']); ?>">
                            <?php echo htmlspecialchars($option['receiver_name']); ?>
                          </div>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <div class="custom-dropdown-option" data-value="">No options available</div>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="invalid-feedback" style="font-size: 0.75rem">
                    Please select or enter a receiver.
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateReferenceCode"
                    class="mb-1 font-weight-bold">Reference Code</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateReferenceCode"
                    name="reference_code"
                    placeholder="Enter reference code" />
                </div>
              </div>
            </div>

            <div class="form-row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateDocumentType"
                    class="mb-1 font-weight-bold">Document Type</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateDocumentType"
                    name="document_type"
                    placeholder="Enter document type" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateOffice"
                    class="mb-1 font-weight-bold">Office</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateOffice"
                    name="office"
                    placeholder="Enter office name" />
                </div>
              </div>
            </div>

            <div class="form-row mb-3">
              <div class="col-12">
                <div class="form-group mb-2">
                  <label for="updateActionTaken" class="mb-1 font-weight-bold">Action Taken</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateActionTaken"
                    name="action_taken"
                    placeholder="Enter action taken" />
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-12">
                <div class="form-group mb-0">
                  <label for="updateComment" class="mb-1 font-weight-bold">Comment</label>
                  <textarea
                    class="form-control form-control-sm"
                    id="updateComment"
                    name="comment"
                    rows="2"
                    placeholder="Enter any comments (optional)"></textarea>
                  <small
                    class="form-text text-muted"
                    style="font-size: 0.75rem">Optional: Add any additional comments or notes.</small>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer py-3">
            <button
              type="button"
              class="btn btn-secondary btn-sm"
              id="updateModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button
              type="submit"
              class="btn btn-primary btn-sm"
              id="updateSubmitBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Update Item
              </span>
              <span
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Edit Particular Modal -->
  <div
    class="modal fade"
    id="editParticularModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editParticularModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editParticularModalLabel">
            <i class="fas fa-edit mr-2"></i>Edit Particular
          </h5>
          <button
            type="button"
            class="close"
            id="editParticularModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="editParticularForm">
            <?= csrf_field() ?>
            <!-- IMPORTANT: Make sure the hidden inputs have the correct names -->
            <input type="hidden" id="editParticularCommId" name="commId" value="">
            <input type="hidden" id="editParticularHistoryId" name="id" value="">

            <div class="form-group">
              <label for="editParticularText" class="font-weight-bold">Particular</label>
              <textarea
                class="form-control"
                id="editParticularText"
                name="value"
                rows="4"
                placeholder="Enter particular details"></textarea>
              <div class="invalid-feedback">Please enter particular details.</div>
              <small class="form-text text-muted">Edit the particular details for this communication item.</small>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            id="editParticularCancelBtn">
            <i class="fas fa-times mr-1"></i> Cancel
          </button>
          <button
            type="button"
            class="btn btn-primary"
            id="saveParticularBtn">
            <span class="btn-text">
              <i class="fas fa-save mr-1"></i> Save Changes
            </span>
            <span
              class="spinner-border spinner-border-sm"
              role="status"
              aria-hidden="true"
              style="display: none"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit File Copy Modal -->
  <div
    class="modal fade"
    id="editFileCopyModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editFileCopyModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editFileCopyModalLabel">
            <i class="fas fa-copy mr-2"></i>Edit File Copy
          </h5>
          <button
            type="button"
            class="close"
            id="editFileCopyModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="editFileCopyForm">
            <?= csrf_field() ?>
            <input type="hidden" id="editFileCopyCommId" name="commId" value="">

            <div class="form-group">
              <label for="editFileCopyValue" class="font-weight-bold">Item has file copy?</label>
              <select class="form-control" id="editFileCopyValue" name="value">
                <option value="0">NO</option>
                <option value="1">YES</option>
              </select>
              <div class="invalid-feedback">Please select an option.</div>
              <small class="form-text text-muted">Select whether this communication item has a file copy.</small>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            id="editFileCopyCancelBtn">
            <i class="fas fa-times mr-1"></i> Cancel
          </button>
          <button
            type="button"
            class="btn btn-primary"
            id="saveFileCopyBtn">
            <span class="btn-text">
              <i class="fas fa-save mr-1"></i> Save Changes
            </span>
            <span
              class="spinner-border spinner-border-sm"
              role="status"
              aria-hidden="true"
              style="display: none"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Communication History Modal (loaded dynamically) -->
  <div id="historyModalContainer"></div>

  <!-- Export Modal -->
  <div
    class="modal fade"
    id="exportModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="exportModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exportModalLabel">
            <i class="fas fa-file-export mr-2"></i>Export Communication Records
          </h5>
          <button
            type="button"
            class="close"
            id="exportModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="exportForm">
            <div class="form-group">
              <label for="exportDateFrom">Date Received (From)</label>
              <div class="input-group">
                <input
                  type="text"
                  class="form-control fc-datepicker-export"
                  id="exportDateFrom"
                  name="date_from"
                  placeholder="YYYY-MM-DD" />
                <div class="input-group-append">
                  <span class="input-group-text" id="exportDateFromIcon">
                    <i class="fas fa-calendar-alt"></i>
                  </span>
                </div>
              </div>
              <small class="form-text text-muted">Leave empty to include all records</small>
            </div>

            <div class="form-group">
              <label for="exportDateTo">Date Received (To)</label>
              <div class="input-group">
                <input
                  type="text"
                  class="form-control fc-datepicker-export"
                  id="exportDateTo"
                  name="date_to"
                  placeholder="YYYY-MM-DD" />
                <div class="input-group-append">
                  <span class="input-group-text" id="exportDateToIcon">
                    <i class="fas fa-calendar-alt"></i>
                  </span>
                </div>
              </div>
              <small class="form-text text-muted">Leave empty to include all records</small>
            </div>

            <div class="form-group">
              <label for="exportType" class="required">Export Type</label>
              <select class="form-control" id="exportType" name="export_type" required>
                <option value="">Select export type...</option>
                <option value="excel">Microsoft Excel (.xlsx)</option>
                <option value="pdf">PDF Document (.pdf)</option>
              </select>
              <div class="invalid-feedback">Please select an export type.</div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button
            type="button"
            class="btn btn-secondary"
            id="exportModalCancelBtn">
            <i class="fas fa-times mr-1"></i> Cancel
          </button>
          <button
            type="button"
            class="btn btn-primary"
            id="confirmExportBtn">
            <span class="btn-text">
              <i class="fas fa-download mr-1"></i> Export
            </span>
            <span
              class="spinner-border spinner-border-sm"
              role="status"
              aria-hidden="true"
              style="display: none"></span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Communication Files Modal -->
  <div
    class="modal fade"
    id="filesModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="filesModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="filesModalLabel">
            <i class="fas fa-paperclip mr-2"></i>Communication Files
          </h5>
          <button type="button" class="close" id="filesModalCloseBtn" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <!-- Item Info Summary -->
          <div class="files-item-summary mb-3">
            <div class="row">
              <div class="col-md-6 mb-1">
                <small class="text-muted"><i class="fas fa-hashtag mr-1"></i>Reference:</small>
                <strong id="filesItemReference">-</strong>
              </div>
              <div class="col-md-6 mb-1">
                <small class="text-muted"><i class="fas fa-calendar mr-1"></i>Date:</small>
                <strong id="filesItemDate">-</strong>
              </div>
              <div class="col-12">
                <small class="text-muted"><i class="fas fa-file-alt mr-1"></i>Particular:</small>
                <span id="filesItemParticular" class="d-block">-</span>
              </div>
            </div>
          </div>

          <!-- Upload Section -->
          <div class="upload-section mb-3">
            <label class="font-weight-bold mb-2">
              <i class="fas fa-cloud-upload-alt mr-1"></i>Upload New File
            </label>
            <div class="upload-dropzone" id="uploadDropzone">
              <input type="file" id="fileUploadInput" multiple style="display: none;" />
              <div class="upload-dropzone-content">
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                <p class="mb-1"><strong>Click to upload</strong> or drag & drop files here</p>
                <small class="text-muted">Max 20MB per file. All file types accepted.</small>
              </div>
              <div class="upload-progress" id="uploadProgress" style="display:none;">
                <div class="progress">
                  <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                </div>
                <small class="upload-status-text mt-1 d-block"></small>
              </div>
            </div>
          </div>

          <!-- Files List -->
          <div class="files-list-section">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="font-weight-bold mb-0">
                <i class="fas fa-folder-open mr-1"></i>Uploaded Files
                <span class="badge badge-primary ml-1" id="filesCountBadge">0</span>
              </label>
              <button class="btn btn-sm btn-outline-secondary" id="refreshFilesBtn" title="Refresh">
                <i class="fas fa-sync-alt"></i>
              </button>
            </div>
            <div class="files-list" id="filesList">
              <div class="files-empty-state text-center py-4 text-muted">
                <i class="fas fa-inbox fa-2x mb-2"></i>
                <p class="mb-0">No files uploaded yet.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="filesModalCancelBtn">
            <i class="fas fa-times mr-1"></i> Close
          </button>
        </div>
      </div>
    </div>
  </div>
</body>

<?php require base_path('views/user/communication/footer.php'); ?>