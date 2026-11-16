<?php
// /views/legislations/endorsement-to-sp.view.php
$currentPage = 'endorsement-to-sp';
$pageTitle = 'ENDORSEMENT TO SP';
$pageIcon = 'fas fa-share-square';

// Pass variables from controller
$showDeleted = $showDeleted ?? false;
$isAdmin = $isAdmin ?? 0;

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/legislations/endorsement-to-sp/styles.php');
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
        <div class="year-filter-container">
          <label class="year-filter-label">YEAR FILTER:</label>
          <select class="year-filter-select" id="yearFilter">
            <option value="">All Years</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
          </select>
        </div>
      </div>
      <div class="dataTables_header_right">
        <?php if ($isAdmin == 1): ?>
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
          id="createNewEndorsement"
          data-toggle="modal"
          data-target="#createEndorsementModal">
          <i class="fas fa-plus"></i>
          <span>CREATE NEW ENDORSEMENT</span>
        </button>
        <!-- Export Dropdown -->
        <div class="export-dropdown-container">
          <div class="dropdown export-dropdown">
            <button class="btn btn-export btn-sm" type="button" id="exportDropdown" aria-haspopup="true" aria-expanded="false">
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
      <!-- Loading Overlay - Only covers the table -->
      <div class="table-loading-overlay" style="display: none;">
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading endorsements...</div>
      </div>

      <table
        id="endorsementTable"
        class="table table-bordered"
        style="width: 100%">
        <thead>
          <tr>
            <th>DATE</th>
            <th>PARTICULAR(S)</th>
            <th>DATE RECEIVED</th>
            <th>REMARKS</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody id="endorsementTableBody">
          <?php foreach ($endorsements as $item): ?>
            <?php
            $isDeleted = isset($item['is_deleted']) && $item['is_deleted'] == 1;
            $rowClass = $isDeleted ? 'deleted-row' : '';

            // Format dates for display (MM/DD/YYYY)
            $displayDate = !empty($item['date']) ? date('m/d/Y', strtotime($item['date'])) : '';
            $displayDateReceived = !empty($item['date_received']) ? date('m/d/Y', strtotime($item['date_received'])) : '';
            ?>
            <tr class="<?php echo $rowClass; ?> table-fade-in"
              data-id="<?php echo $item['id']; ?>"
              data-file="<?php echo !empty($item['document_file']) ? file_url('endorsement_to_sp', $item['document_file']) : ''; ?>"
              data-filename="<?php echo htmlspecialchars($item['document_file'] ?? ''); ?>"
              data-deleted="<?php echo $isDeleted ? '1' : '0'; ?>"
              data-date="<?php echo !empty($item['date']) ? htmlspecialchars($item['date']) : ''; ?>"
              data-date-received="<?php echo !empty($item['date_received']) ? htmlspecialchars($item['date_received']) : ''; ?>"
              data-particular="<?php echo htmlspecialchars($item['particular']); ?>"
              data-remarks="<?php echo htmlspecialchars($item['remarks'] ?? ''); ?>">
              <td data-order="<?php echo !empty($item['date']) ? htmlspecialchars($item['date']) : ''; ?>"><?php echo htmlspecialchars($displayDate); ?></td>
              <td class="particular-cell"><?php echo htmlspecialchars($item['particular']); ?></td>
              <td data-order="<?php echo !empty($item['date_received']) ? htmlspecialchars($item['date_received']) : ''; ?>"><?php echo htmlspecialchars($displayDateReceived); ?></td>
              <td class="remarks-cell"><?php echo htmlspecialchars($item['remarks'] ?? ''); ?></td>
              <td>
                <div class="action-buttons">
                  <?php if (!$isDeleted): ?>
                    <button class="btn btn-edit btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                  <?php endif; ?>
                  <button class="btn btn-delete btn-sm btn-transition"
                    data-id="<?php echo $item['id']; ?>"
                    data-deleted="<?php echo $isDeleted ? '1' : '0'; ?>">
                    <i class="fas <?php echo $isDeleted ? 'fa-trash-restore' : 'fa-trash'; ?>"></i>
                    <?php echo $isDeleted ? ' Restore' : ' Delete'; ?>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- Pagination Controls -->
      <div class="pagination-container" id="paginationContainer">
        <div class="pagination-info">
          Showing <?php echo $pagination['total_records'] > 0 ? $pagination['offset'] + 1 : 0; ?> to
          <?php echo min($pagination['offset'] + $pagination['per_page'], $pagination['total_records']); ?>
          of <?php echo $pagination['total_records']; ?> entries
          <?php if (!empty($pagination['search'])): ?>
            (filtered from <?php echo $pagination['total_records']; ?> total entries)
          <?php endif; ?>
        </div>
        <nav aria-label="Endorsement to SP table pagination">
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

  <!-- Create Endorsement Modal -->
  <div
    class="modal fade"
    id="createEndorsementModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createEndorsementModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createEndorsementModalLabel">
            <i class="fas fa-plus-circle mr-2"></i>Create New Endorsement
          </h5>
          <button
            type="button"
            class="close"
            id="createModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createEndorsementForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="date" class="required">Date</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker"
                      id="date"
                      name="date"
                      placeholder="MM/DD/YYYY"
                      required
                      readonly />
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
                  <label for="dateReceived">Date Received</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker-received"
                      id="dateReceived"
                      name="date_received"
                      placeholder="MM/DD/YYYY"
                      readonly />
                    <div class="input-group-append">
                      <span class="input-group-text" id="dateReceivedPickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select a date.</div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="particular" class="required">Particular(s)</label>
              <textarea
                class="form-control"
                id="particular"
                name="particular"
                rows="3"
                placeholder="Enter particulars"
                required></textarea>
              <div class="invalid-feedback">
                Please enter particulars.
              </div>
            </div>

            <div class="form-group">
              <label for="remarks">Remarks</label>
              <textarea
                class="form-control"
                id="remarks"
                name="remarks"
                rows="2"
                placeholder="Enter remarks"></textarea>
              <div class="invalid-feedback">
                Please enter remarks.
              </div>
            </div>

            <div class="form-group">
              <label for="fileUpload">File Upload</label>
              <div class="custom-file">
                <input
                  type="file"
                  class="custom-file-input"
                  id="fileUpload"
                  name="docFileCreate"
                  accept=".pdf">
                <label class="custom-file-label" for="fileUpload" id="fileLabel">
                  Choose PDF file
                </label>
              </div>
              <small class="form-text text-muted">Upload PDF files only</small>
              <div class="invalid-feedback">Please upload a PDF file.</div>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="createModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitEndorsementBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Endorsement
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

  <!-- Edit Endorsement Modal -->
  <div
    class="modal fade"
    id="editEndorsementModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editEndorsementModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editEndorsementModalLabel">
            <i class="fas fa-edit mr-2"></i>Edit Endorsement
          </h5>
          <button
            type="button"
            class="close"
            id="editModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editEndorsementForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" id="editEndorsementId" name="id">
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editDate" class="required">Date</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker-edit"
                      id="editDate"
                      name="date"
                      placeholder="MM/DD/YYYY"
                      required
                      readonly />
                    <div class="input-group-append">
                      <span class="input-group-text" id="editDatePickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select a date.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editDateReceived">Date Received</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker-received-edit"
                      id="editDateReceived"
                      name="date_received"
                      placeholder="MM/DD/YYYY"
                      readonly />
                    <div class="input-group-append">
                      <span class="input-group-text" id="editDateReceivedPickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                  <div class="invalid-feedback">Please select a date.</div>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="editParticular" class="required">Particular(s)</label>
              <textarea
                class="form-control"
                id="editParticular"
                name="particular"
                rows="3"
                placeholder="Enter particulars"
                required></textarea>
              <div class="invalid-feedback">
                Please enter particulars.
              </div>
            </div>

            <div class="form-group">
              <label for="editRemarks">Remarks</label>
              <textarea
                class="form-control"
                id="editRemarks"
                name="remarks"
                rows="2"
                placeholder="Enter remarks"></textarea>
              <div class="invalid-feedback">
                Please enter remarks.
              </div>
            </div>

            <div class="form-group">
              <label for="editFileUpload">File Upload</label>
              <div class="custom-file">
                <input
                  type="file"
                  class="custom-file-input"
                  id="editFileUpload"
                  name="docFileUpdate"
                  accept=".pdf">
                <label class="custom-file-label" for="editFileUpload" id="editFileLabel">
                  Choose PDF file (leave empty to keep current)
                </label>
              </div>
              <div id="currentFileContainer" class="mt-2"></div>
              <small class="form-text text-muted">Upload PDF files only (optional).</small>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="editModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="updateEndorsementBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Update Endorsement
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

  <!-- Delete/Restore Confirmation Modal -->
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
            <span class="modal-title-text" id="modalActionTitle">Confirm Delete</span>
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
            <div class="action-icon mb-3" id="modalActionIcon">
              <i class="fas fa-trash-alt fa-3x text-danger"></i>
            </div>
            <h5 class="mb-3 action-text" id="modalActionText">
              Are you sure you want to delete this endorsement?
            </h5>
            <p class="text-muted mb-2" id="deleteItemDetails">
              This action cannot be undone.
            </p>
            <div class="item-details mt-3" id="modalItemDetails">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-calendar mr-1"></i>Date:</small><br />
                    <strong id="deleteDate" class="date-field">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-file-alt mr-1"></i>Particulars:</small><br />
                    <span
                      id="deleteItemParticular"
                      class="item-particular">-</span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <div class="w-100 d-flex flex-column flex-md-row justify-content-between gap-3">
            <button
              type="button"
              class="btn btn-outline-secondary btn-cancel flex-fill"
              id="deleteModalCancelBtn">
              <i class="fas fa-times mr-2"></i>
              <span class="btn-text">Cancel</span>
            </button>
            <button
              type="button"
              class="btn btn-danger btn-confirm-action flex-fill"
              id="confirmDeleteBtn">
              <span class="btn-text">
                <i class="fas fa-trash mr-2"></i>
                <span id="confirmButtonText">Delete</span>
              </span>
              <span
                class="spinner-border spinner-border-sm mr-2"
                role="status"
                aria-hidden="true"
                style="display: none"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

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
            <i class="fas fa-file-export mr-2"></i>Export Endorsement Records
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
                  class="form-control fc-datepicker-export-from"
                  id="exportDateFrom"
                  name="date_from"
                  placeholder="MM/DD/YYYY" />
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
                  class="form-control fc-datepicker-export-to"
                  id="exportDateTo"
                  name="date_to"
                  placeholder="MM/DD/YYYY" />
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
</body>

<?php require base_path('views/user/legislations/endorsement-to-sp/footer.php'); ?>