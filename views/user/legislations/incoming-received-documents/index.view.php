<?php
$currentPage = 'incoming-received-documents';
$pageTitle = 'INCOMING RECEIVED DOCUMENTS';
$pageIcon = 'fas fa-file-import';

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/legislations/incoming-received-documents/styles.php');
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
        <button
          class="btn btn-create btn-sm"
          id="createNewDocument"
          data-toggle="modal"
          data-target="#createDocumentModal">
          <i class="fas fa-plus"></i>
          <span>CREATE NEW DOCUMENT</span>
        </button>
        <button class="btn btn-export btn-sm" id="exportToPdf">
          <i class="fas fa-file-pdf"></i>
          <span>EXPORT TO PDF</span>
        </button>
      </div>
    </div>

    <div class="table-responsive" style="position: relative;">
      <!-- Loading Overlay - Only covers the table -->
      <div class="table-loading-overlay" style="display: none;">
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading documents...</div>
      </div>

      <table
        id="incomingDocumentsTable"
        class="table"
        style="width: 100%">
        <thead>
          <tr>
            <th><span class="column-header">DATE<br>RECEIVED</span></th>
            <th><span class="column-header">REFERENCE NO.<br>INCOMING</span></th>
            <th><span class="column-header">OFFICE OF<br>ORIGIN</span></th>
            <th><span class="column-header">SUBJECT</span></th>
            <th><span class="column-header">ACTION<br>TAKEN</span></th>
            <th><span class="column-header">REFERENCE NO.<br>OUTGOING</span></th>
            <th><span class="column-header">REMARKS/FINAL<br>ACTION TAKEN</span></th>
            <th><span class="column-header">DOC<br>INFO</span></th>
            <th></th>
          </tr>
        </thead>
        <tbody id="incomingDocumentsTableBody">
          <?php foreach ($documents as $document): ?>
            <?php
            // Format date_received to MM/DD/YYYY
            $date_received = '';
            if (!empty($document['date_received'])) {
              $date = DateTime::createFromFormat('Y-m-d', $document['date_received']);
              if ($date) {
                $date_received = $date->format('m/d/Y');
              } else {
                $date_received = date('m/d/Y', strtotime($document['date_received']));
              }
            }
            ?>
            <tr class="table-fade-in"
              data-id="<?php echo $document['id']; ?>"
              data-file="<?php echo !empty($document['document_file']) ? file_url('incoming_received_documents', $document['document_file']) : ''; ?>"
              data-filename="<?php echo htmlspecialchars($document['document_file'] ?? ''); ?>"
              data-original-date="<?php echo htmlspecialchars($document['date_received'] ?? ''); ?>">
              <td class="date-received"><?php echo htmlspecialchars($date_received); ?></td>
              <td class="ref-no-incoming"><?php echo htmlspecialchars($document['reference_code_incoming'] ?? ''); ?></td>
              <td class="office-origin"><?php echo htmlspecialchars($document['office'] ?? ''); ?></td>
              <td class="subject-cell" data-id="<?php echo $document['id']; ?>" data-subject="<?php echo htmlspecialchars($document['subject'] ?? ''); ?>">
                <div class="subject-content">
                  <span class="subject-text"><?php echo htmlspecialchars($document['subject'] ?? ''); ?></span>
                </div>
              </td>
              <td class="action-taken"><?php echo htmlspecialchars($document['action_taken'] ?? 'Pending'); ?></td>
              <td class="ref-no-outgoing"><?php echo htmlspecialchars($document['reference_code_outgoing'] ?? ''); ?></td>
              <td class="remarks"><?php echo htmlspecialchars($document['remarks'] ?? ''); ?></td>
              <td>
                <div class="doc-info-buttons">
                  <button class="btn btn-view btn-sm" data-id="<?php echo $document['id']; ?>">
                    <i class="fas fa-eye"></i> View
                  </button>
                  <button class="btn btn-update btn-sm" data-id="<?php echo $document['id']; ?>">
                    <i class="fas fa-edit"></i> Update
                  </button>
                </div>
              </td>
              <td>
                <button class="btn btn-delete btn-sm" data-id="<?php echo $document['id']; ?>">
                  <i class="fas fa-trash"></i>
                </button>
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
        <nav aria-label="Incoming documents table pagination">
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

  <!-- Create New Document Modal -->
  <div
    class="modal fade"
    id="createDocumentModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createDocumentModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createDocumentModalLabel">
            <i class="fas fa-plus-circle mr-2"></i>Create New Incoming Document
          </h5>
          <button
            type="button"
            class="close"
            id="modalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createDocumentForm" action="/incoming-received-document/create" method="POST" enctype="multipart/form-data">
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
                  <label for="referenceNoIncoming" class="required">Reference No. Incoming</label>
                  <input
                    type="text"
                    class="form-control"
                    id="referenceNoIncoming"
                    name="reference_code_incoming"
                    placeholder="Enter reference number (e.g., INC-001)"
                    required />
                  <div class="invalid-feedback">
                    Please enter a reference number.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="officeOrigin" class="required">Office of Origin</label>
                  <input
                    type="text"
                    class="form-control"
                    id="officeOrigin"
                    name="office"
                    placeholder="Enter office name"
                    required />
                  <div class="invalid-feedback">
                    Please enter an office name.
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="subject" class="required">Subject</label>
                  <input
                    type="text"
                    class="form-control"
                    id="subject"
                    name="subject"
                    placeholder="Enter document subject"
                    required />
                  <div class="invalid-feedback">
                    Please enter a subject.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="actionTaken">Action Taken</label>
                  <input
                    type="text"
                    class="form-control"
                    id="actionTaken"
                    name="action_taken"
                    placeholder="Enter action taken" />
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="referenceNoOutgoing">Reference No. Outgoing</label>
                  <input
                    type="text"
                    class="form-control"
                    id="referenceNoOutgoing"
                    name="reference_code_outgoing"
                    placeholder="Enter outgoing reference number" />
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="remarks">Remarks/Final Action Taken</label>
              <textarea
                class="form-control"
                id="remarks"
                name="remarks"
                rows="3"
                placeholder="Enter any remarks or final action taken (optional)"></textarea>
              <small class="form-text text-muted">Optional: Add any additional remarks or final action taken.</small>
            </div>

            <!-- File Upload Field - NOT REQUIRED -->
            <div class="form-group">
              <label for="fileUploadCreate">Document File</label>
              <div class="custom-file">
                <input
                  type="file"
                  class="custom-file-input"
                  id="fileUploadCreate"
                  name="docFileCreate"
                  accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <label class="custom-file-label" for="fileUploadCreate" id="fileLabelCreate">
                  Choose file (optional - PDF, DOC, JPG, PNG)
                </label>
              </div>
              <small class="form-text text-muted">Upload document files (optional - PDF, DOC, DOCX, JPG, PNG)</small>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="modalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitDocumentBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Document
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

  <!-- Update Document Modal -->
  <div
    class="modal fade"
    id="updateDocumentModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="updateDocumentModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateDocumentModalLabel">
            <i class="fas fa-edit mr-2"></i>Update Incoming Document
          </h5>
          <button
            type="button"
            class="close"
            id="updateModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="updateDocumentForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="modal-body p-4">
            <!-- Hidden field to store row ID -->
            <input type="hidden" id="updateRowId" name="id" />
            <input type="hidden" id="updateUserId" name="user_id" value="<?php echo $_SESSION['user']['id'] ?? ''; ?>" />

            <!-- Only Subject field is pre-filled and readonly -->
            <div class="form-row mb-3">
              <div class="col-12">
                <div class="form-group mb-2">
                  <label for="updateSubject" class="mb-1 font-weight-bold">Subject</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateSubject"
                    name="subject"
                    readonly
                    style="background-color: #f8f9fa; cursor: not-allowed" />
                </div>
              </div>
            </div>

            <!-- All other fields are empty initially -->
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
                      placeholder="MM/DD/YYYY"
                      required
                      readonly />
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
                    for="updateReferenceNoIncoming"
                    class="mb-1 font-weight-bold required">Reference No. Incoming</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateReferenceNoIncoming"
                    name="reference_code_incoming"
                    placeholder="Enter reference number"
                    required />
                  <div class="invalid-feedback" style="font-size: 0.75rem">
                    Please enter a reference number.
                  </div>
                </div>
              </div>
            </div>

            <div class="form-row mb-3">
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateOfficeOrigin"
                    class="mb-1 font-weight-bold">Office of Origin</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateOfficeOrigin"
                    name="office"
                    placeholder="Enter office name" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group mb-2">
                  <label
                    for="updateReferenceNoOutgoing"
                    class="mb-1 font-weight-bold">Reference No. Outgoing</label>
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    id="updateReferenceNoOutgoing"
                    name="reference_code_outgoing"
                    placeholder="Enter outgoing reference number" />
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
                  <label for="updateRemarks" class="mb-1 font-weight-bold">Remarks/Final Action Taken</label>
                  <textarea
                    class="form-control form-control-sm"
                    id="updateRemarks"
                    name="remarks"
                    rows="2"
                    placeholder="Enter any remarks or final action taken (optional)"></textarea>
                  <small
                    class="form-text text-muted"
                    style="font-size: 0.75rem">Optional: Add any additional remarks or final action taken.</small>
                </div>
              </div>
            </div>

            <!-- File Upload Field for Update - OPTIONAL -->
            <div class="form-row">
              <div class="col-12">
                <div class="form-group mb-0">
                  <label for="updateFileUpload" class="mb-1 font-weight-bold">Document File</label>
                  <div class="custom-file">
                    <input
                      type="file"
                      class="custom-file-input"
                      id="updateFileUpload"
                      name="docFileUpdate"
                      accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <label class="custom-file-label" for="updateFileUpload" id="updateFileLabel">
                      Choose new file (optional - leave empty to keep current)
                    </label>
                  </div>
                  <div id="currentFileContainer" class="mt-2"></div>
                  <small class="form-text text-muted" style="font-size: 0.75rem">Upload new file (optional). Allowed: PDF, DOC, DOCX, JPG, PNG</small>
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
                <i class="fas fa-save mr-1"></i> Update Document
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
              Are you sure you want to delete this document?
            </h5>
            <p class="text-muted mb-2" id="deleteDocumentDetails">
              This action cannot be undone.
            </p>
            <div class="delete-document-details mt-3">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-hashtag mr-1"></i>Reference:</small><br />
                    <strong id="deleteReferenceNo" class="delete-ref-no">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-file-alt mr-1"></i>Subject:</small><br />
                    <span
                      id="deleteDocumentSubject"
                      class="delete-document-subject">-</span>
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
                <span>Delete Document</span>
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

  <!-- Edit Subject Modal -->
  <div
    class="modal fade"
    id="editSubjectModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editSubjectModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editSubjectModalLabel">
            <i class="fas fa-edit mr-2"></i>Edit Subject
          </h5>
          <button
            type="button"
            class="close"
            id="editSubjectModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editSubjectForm">
          <?= csrf_field() ?>
          <div class="modal-body">
            <input type="hidden" id="editSubjectId" name="id" />
            <input type="hidden" id="editSubjectUserId" name="user_id" value="<?php echo $_SESSION['user']['id'] ?? ''; ?>" />

            <div class="form-group">
              <label for="editSubject">Subject</label>
              <textarea
                class="form-control"
                id="editSubject"
                name="subject"
                rows="4"
                placeholder="Enter document subject"
                style="resize: vertical;"></textarea>
              <div class="invalid-feedback">
                Please enter a subject.
              </div>
              <small class="form-text text-muted">Edit the subject details for this item.</small>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="editSubjectModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="editSubjectSubmitBtn">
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
        </form>
      </div>
    </div>
  </div>

  <!-- Document History Modal (loaded dynamically) -->
  <div id="historyModalContainer"></div>
</body>

<?php require base_path('views/user/legislations/incoming-received-documents/footer.php'); ?>