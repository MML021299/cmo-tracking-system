<?php
// views/admin/legislations/ordinance/appropriation.view.php
$currentPage = 'appropriation';
$pageTitle = 'APPROPRIATION ORDINANCE';
$pageIcon = 'fas fa-money-bill-wave';

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/legislations/ordinance/appropriation/styles.php');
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
        <button
          class="btn btn-create btn-sm"
          id="createNewOrdinance"
          data-toggle="modal"
          data-target="#createOrdinanceModal">
          <i class="fas fa-plus"></i>
          <span>CREATE NEW ORDINANCE</span>
        </button>
      </div>
    </div>

    <div class="table-responsive" style="position: relative;">
      <!-- Loading Overlay - Only covers the table -->
      <div class="table-loading-overlay" style="display: none;">
        <div class="table-loading-spinner"></div>
        <div class="table-loading-text">Loading appropriation ordinances...</div>
      </div>

      <table
        id="ordinanceTable"
        class="table table-bordered"
        style="width: 100%">
        <thead>
          <tr>
            <th>ORDINANCE NO.</th>
            <th>PARTICULAR(S)</th>
            <th>DATE RECEIVED</th>
            <th>COMMENTS</th>
            <th>ACTIONS</th>
          </tr>
        </thead>
        <tbody id="ordinanceTableBody">
          <?php foreach ($ordinances as $item): ?>
            <?php
            // Format date from YYYY-MM-DD to MM/DD/YYYY for display
            $displayDate = 'N/A';
            if (!empty($item['date_received'])) {
              $dateObj = DateTime::createFromFormat('Y-m-d', $item['date_received']);
              if ($dateObj) {
                $displayDate = $dateObj->format('m/d/Y');
              } else {
                // Try alternative format if needed
                $displayDate = date('m/d/Y', strtotime($item['date_received']));
              }
            }
            ?>
            <tr class="table-fade-in"
              data-id="<?php echo $item['id']; ?>"
              data-file="<?php echo !empty($item['document_file']) ? file_url('appropriation', $item['document_file']) : ''; ?>"
              data-filename="<?php echo htmlspecialchars($item['document_file'] ?? ''); ?>"
              data-date-received="<?php echo htmlspecialchars($item['date_received'] ?? ''); ?>"
              data-order-number="<?php echo htmlspecialchars($item['order_number']); ?>"
              data-particular="<?php echo htmlspecialchars($item['particular']); ?>"
              data-comments="<?php echo htmlspecialchars($item['comments'] ?? ''); ?>">
              <td>
                <?php echo htmlspecialchars($item['order_number']); ?>
              </td>
              <td><?php echo htmlspecialchars($item['particular']); ?></td>
              <td><?php echo htmlspecialchars($displayDate); ?></td>
              <td><?php echo htmlspecialchars($item['comments'] ?? ''); ?></td>
              <td>
                <div class="action-buttons">
                  <button class="btn btn-edit btn-sm btn-transition" data-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                  </button>
                  <!-- disable delete for now -->
                  <!-- <button class="btn btn-delete btn-sm" data-id="<?php echo $item['id']; ?>">
                    <i class="fas fa-trash"></i> Delete
                  </button> -->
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
        <nav aria-label="Appropriation ordinance table pagination">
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

  <!-- Create Ordinance Modal -->
  <div
    class="modal fade"
    id="createOrdinanceModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="createOrdinanceModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createOrdinanceModalLabel">
            <i class="fas fa-plus-circle mr-2"></i>Create New Appropriation Ordinance
          </h5>
          <button
            type="button"
            class="close"
            id="createModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="createOrdinanceForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="ordinanceNo" class="required">Ordinance No.</label>
                  <input
                    type="text"
                    class="form-control"
                    id="ordinanceNo"
                    name="order_number"
                    placeholder="Enter Ordinance number"
                    required />
                  <div class="invalid-feedback">Please enter an Ordinance number.</div>
                </div>
              </div>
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
              <label for="comments">Comments</label>
              <textarea
                class="form-control"
                id="comments"
                name="comments"
                rows="2"
                placeholder="Enter comments (optional)"></textarea>
              <div class="invalid-feedback">
                Please enter valid comments.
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
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              id="createModalCancelBtn">
              <i class="fas fa-times mr-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-primary" id="submitOrdinanceBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Save Ordinance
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

  <!-- Edit Ordinance Modal -->
  <div
    class="modal fade"
    id="editOrdinanceModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="editOrdinanceModalLabel"
    aria-hidden="true"
    data-backdrop="static"
    data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editOrdinanceModalLabel">
            <i class="fas fa-edit mr-2"></i>Edit Appropriation Ordinance
          </h5>
          <button
            type="button"
            class="close"
            id="editModalCloseBtn"
            aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form id="editOrdinanceForm" method="POST" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" id="editOrdinanceId" name="id">
          <div class="modal-body">
            <div class="form-row">
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editOrdinanceNo" class="required">Ordinance No.</label>
                  <input
                    type="text"
                    class="form-control"
                    id="editOrdinanceNo"
                    name="order_number"
                    placeholder="Enter Ordinance number"
                    required />
                  <div class="invalid-feedback">Please enter an Ordinance number.</div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <label for="editDateReceived" class="required">Date Received</label>
                  <div class="input-group">
                    <input
                      type="text"
                      class="form-control fc-datepicker-edit"
                      id="editDateReceived"
                      name="date_received"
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
              <label for="editComments">Comments</label>
              <textarea
                class="form-control"
                id="editComments"
                name="comments"
                rows="2"
                placeholder="Enter comments (optional)"></textarea>
              <div class="invalid-feedback">
                Please enter valid comments.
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
            <button type="submit" class="btn btn-primary" id="updateOrdinanceBtn">
              <span class="btn-text">
                <i class="fas fa-save mr-1"></i> Update Ordinance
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
</body>

<?php require base_path('views/user/legislations/ordinance/appropriation/footer.php'); ?>