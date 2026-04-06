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
            Search:
            <input type="search" placeholder="Search records..." />
          </label>
        </div>
        <div class="year-filter-container">
          <label class="year-filter-label">Year Filter:</label>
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
          <span>Create new ordinance</span>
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
        <tbody>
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
              data-file="<?php echo !empty($item['document_file']) ? '/uploads/legislations/ordinances/appropriation/' . htmlspecialchars($item['document_file']) : ''; ?>"
              data-date-received="<?php echo htmlspecialchars($item['date_received'] ?? ''); ?>">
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