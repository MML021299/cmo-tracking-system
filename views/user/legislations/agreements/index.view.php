<?php
// agreements.view.php
$currentPage = 'agreements';
$pageTitle = 'AGREEMENTS';
$pageIcon = 'fas fa-handshake';

// Pass variables from controller
$showDeleted = $showDeleted ?? false;
$isAdmin = $isAdmin ?? 0;

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/legislations/agreements/styles.php');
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
        <div class="category-filter-container">
          <label class="category-filter-label">CATEGORY FILTER:</label>
          <select class="category-filter-select" id="categoryFilter">
            <option value="">All Categories</option>
            <option value="MOA / MOU">MOA / MOU</option>
            <option value="Contract of Service">Contract of Service</option>
            <option value="Contract to Buy and Sell">Contract to Buy and Sell</option>
            <option value="Deed of Absolute Sale">Deed of Absolute Sale</option>
            <option value="Deed of Usufruct">Deed of Usufruct</option>
            <option value="Deed of Donation">Deed of Donation</option>
            <option value="Contract of Lease">Contract of Lease</option>
            <option value="Non-Disclosure Agreement">Non-Disclosure Agreement</option>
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
          id="createNewAgreement"
          data-toggle="modal"
          data-target="#createAgreementModal">
          <i class="fas fa-plus"></i>
          <span>CREATE NEW AGREEMENT</span>
        </button>
      </div>
    </div>

    <div class="table-responsive" style="position: relative;">
      <!-- Loading Overlay - Only covers the table -->
      <div class="table-loading-overlay" style="display: none;">
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading agreements...</div>
      </div>

      <!-- Static thead now that pagination is server-side -->
      <table
        id="agreementsTable"
        class="table table-bordered"
        style="width: 100%">
        <thead>
          <tr>
            <th>AGREEMENTS</th>
            <th>CATEGORY</th>
            <th>DATE SIGNED</th>
            <th>COMMENTS</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody id="agreementsTableBody">
          <?php foreach ($agreements as $item): ?>
            <?php
            $isDeleted = isset($item['is_deleted']) && $item['is_deleted'] == 1;
            $rowClass = $isDeleted ? 'deleted-row' : '';

            // Format date for display (MM/DD/YYYY)
            $displayDate = '';
            if (!empty($item['date_signed'])) {
              try {
                $date = DateTime::createFromFormat('Y-m-d', $item['date_signed']);
                if ($date) {
                  $displayDate = $date->format('m/d/Y');
                } else {
                  $displayDate = $item['date_signed'];
                }
              } catch (Exception $e) {
                $displayDate = $item['date_signed'];
              }
            }
            ?>
            <tr class="<?php echo $rowClass; ?> table-fade-in"
              data-id="<?php echo $item['id']; ?>"
              data-file="<?php echo !empty($item['document_file']) ? file_url('agreements', $item['document_file']) : ''; ?>"
              data-filename="<?php echo htmlspecialchars($item['document_file'] ?? ''); ?>"
              data-deleted="<?php echo $isDeleted ? '1' : '0'; ?>"
              data-date-signed="<?php echo htmlspecialchars($item['date_signed'] ?? ''); ?>"
              data-agreement="<?php echo htmlspecialchars($item['agreements'] ?? ''); ?>"
              data-category="<?php echo htmlspecialchars($item['category'] ?? ''); ?>"
              data-comments="<?php echo htmlspecialchars($item['comments'] ?? ''); ?>">
              <td><?php echo htmlspecialchars($item['agreements']); ?></td>
              <td><?php echo htmlspecialchars($item['category'] ?? ''); ?></td>
              <td data-order="<?php echo htmlspecialchars($item['date_signed'] ?? ''); ?>"><?php echo htmlspecialchars($displayDate); ?></td>
              <td><?php echo htmlspecialchars($item['comments'] ?? ''); ?></td>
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
        <nav aria-label="Agreements table pagination">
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

  <!-- Create Agreement Modal -->
  <div
    class="modal fade"
    id="createAgreementModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createAgreementModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-xl-custom modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createAgreementModalLabel">
            <i class="fas fa-plus-circle mr-2"></i>Create New Agreement
          </h5>
          <button
            type="button"
            class="close"
            id="createModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createAgreementForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="agreements">Agreements</label>
                  <input
                    type="text"
                    class="form-control"
                    id="agreements"
                    name="agreements"
                    placeholder="Enter agreement details" />
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="category">Category</label>
                  <select class="form-control" id="category" name="category">
                    <option value="">Select Category</option>
                    <option value="MOA / MOU">MOA / MOU</option>
                    <option value="Contract of Service">Contract of Service</option>
                    <option value="Contract to Buy and Sell">Contract to Buy and Sell</option>
                    <option value="Deed of Absolute Sale">Deed of Absolute Sale</option>
                    <option value="Deed of Usufruct">Deed of Usufruct</option>
                    <option value="Deed of Donation">Deed of Donation</option>
                    <option value="Contract of Lease">Contract of Lease</option>
                    <option value="Non-Disclosure Agreement">Non-Disclosure Agreement</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="dateSigned">Date Signed</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker"
                      id="dateSigned"
                      name="date_signed"
                      placeholder="MM/DD/YYYY"
                      readonly />
                    <div class="input-group-append">
                      <span class="input-group-text" id="datePickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="comments">Comments</label>
                  <textarea
                    class="form-control"
                    id="comments"
                    name="comments"
                    rows="3"
                    placeholder="Enter comments"></textarea>
                </div>
              </div>
            </div>

            <div class="form-row">
              <div class="col-12">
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
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="createModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitAgreementBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Agreement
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

  <!-- Edit Agreement Modal -->
  <div
    class="modal fade"
    id="editAgreementModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editAgreementModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editAgreementModalLabel">
            <i class="fas fa-edit mr-2"></i>Edit Agreement
          </h5>
          <button
            type="button"
            class="close"
            id="editModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editAgreementForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" id="editAgreementId" name="id">
          <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding: 20px;">
            <div class="form-row mb-2">
              <div class="col-md-6 col-sm-12">
                <div class="form-group mb-2">
                  <label for="editAgreements">Agreements</label>
                  <input
                    type="text"
                    class="form-control"
                    id="editAgreements"
                    name="agreements"
                    placeholder="Enter agreement details" />
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group mb-2">
                  <label for="editCategory">Category</label>
                  <select class="form-control" id="editCategory" name="category">
                    <option value="">Select Category</option>
                    <option value="MOA / MOU">MOA / MOU</option>
                    <option value="Contract of Service">Contract of Service</option>
                    <option value="Contract to Buy and Sell">Contract to Buy and Sell</option>
                    <option value="Deed of Absolute Sale">Deed of Absolute Sale</option>
                    <option value="Deed of Usufruct">Deed of Usufruct</option>
                    <option value="Deed of Donation">Deed of Donation</option>
                    <option value="Contract of Lease">Contract of Lease</option>
                    <option value="Non-Disclosure Agreement">Non-Disclosure Agreement</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="form-row mb-2">
              <div class="col-md-6 col-sm-12">
                <div class="form-group mb-2">
                  <label for="editDateSigned">Date Signed</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker-edit"
                      id="editDateSigned"
                      name="date_signed"
                      placeholder="MM/DD/YYYY"
                      readonly />
                    <div class="input-group-append">
                      <span class="input-group-text" id="editDatePickerIcon">
                        <i class="fas fa-calendar-alt"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group mb-2">
                  <label for="editComments">Comments</label>
                  <textarea
                    class="form-control"
                    id="editComments"
                    name="comments"
                    rows="3"
                    placeholder="Enter comments"
                    style="min-height: 60px;"></textarea>
                </div>
              </div>
            </div>

            <div class="form-row mb-2">
              <div class="col-12">
                <div class="form-group mb-2">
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
                  <div id="currentFileContainer" class="mt-1"></div>
                  <small class="form-text text-muted">Upload PDF files only (optional).</small>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer py-2">
            <button
              type="button"
              class="btn btn-secondary btn-sm"
              id="editModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm" id="updateAgreementBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Update Agreement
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
              Are you sure you want to delete this agreement?
            </h5>
            <p class="text-muted mb-2" id="deleteItemDetails">
              This action cannot be undone.
            </p>
            <div class="item-details mt-3" id="modalItemDetails">
              <div class="row">
                <div class="col-md-6 mb-2 mb-md-0">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-hashtag mr-1"></i>Agreement:</small><br />
                    <strong id="deleteAgreement" class="agreement-detail">-</strong>
                  </p>
                </div>
                <div class="col-md-6">
                  <p class="text-muted mb-1">
                    <small><i class="fas fa-comment mr-1"></i>Comments:</small><br />
                    <span
                      id="deleteItemComments"
                      class="item-comments">-</span>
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
</body>

<?php require base_path('views/user/legislations/agreements/footer.php'); ?>