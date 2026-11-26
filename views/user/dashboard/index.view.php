<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
$pageIcon = 'tachometer-alt';

// Pass variables from controller
$processedDocuments = $processedDocuments ?? [];
$startDate = $startDate ?? '';
$endDate = $endDate ?? '';
$dateFilterError = $dateFilterError ?? '';

// Map module keys to icons + accent colors for visual variety
$moduleMeta = [
  'incoming_communication'     => ['icon' => 'fa-inbox',          'color' => '#2c80ff'],
  'executive_orders'           => ['icon' => 'fa-file-signature', 'color' => '#8b5cf6'],
  'office_orders'              => ['icon' => 'fa-clipboard-list', 'color' => '#0ea5e9'],
  'resolutions'                => ['icon' => 'fa-gavel',          'color' => '#f59e0b'],
  'general'                    => ['icon' => 'fa-folder-open',    'color' => '#10b981'],
  'appropriation'              => ['icon' => 'fa-coins',          'color' => '#eab308'],
  'tax'                        => ['icon' => 'fa-receipt',        'color' => '#ef4444'],
  'incoming_received_documents' => ['icon' => 'fa-file-import',    'color' => '#06b6d4'],
  'endorsement_to_sp'          => ['icon' => 'fa-share-square',   'color' => '#a855f7'],
  'agreements'                 => ['icon' => 'fa-handshake',      'color' => '#14b8a6'],
  'outgoing_documents'         => ['icon' => 'fa-paper-plane',    'color' => '#f97316'],
];

$totalProcessed = 0;
foreach ($processedDocuments as $m) {
  $totalProcessed += (int) ($m['count'] ?? 0);
}

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
require base_path('views/user/dashboard/styles.php');
?>

<!-- jQuery UI (loaded after head partial; safe to include here) -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.min.js"></script>

<body>
  <!-- Content Area -->
  <div class="content-area">
    <div class="processed-documents-section">
      <div class="dashboard">
        <div class="dashboard-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="dashboard-text">
          <h4 class="processed-documents-heading">Documents Received/Processed</h4>
          <p class="processed-documents-description">
            Document count for each module.
            <?php if ($startDate !== '' || $endDate !== ''): ?>
              <span class="filter-active-badge">
                <i class="fas fa-filter"></i>
                Filtered
              </span>
            <?php endif; ?>
          </p>
        </div>
        <div class="dashboard-total">
          <span class="total-label">Total</span>
          <span class="total-value"><?= number_format($totalProcessed) ?></span>
        </div>
      </div>

      <!-- Date Range Filter -->
      <div class="date-filter-card">
        <form method="GET" action="/dashboard" id="dateFilterForm">
          <div class="row align-items-end g-3">
            <div class="col-md-4 col-sm-6">
              <label for="start_date">
                <i class="far fa-calendar-alt"></i>
                Start Date
              </label>
              <div class="datepicker-field">
                <input
                  type="text"
                  class="form-control datepicker-input"
                  id="start_date"
                  name="start_date"
                  placeholder="Select start date"
                  autocomplete="off"
                  value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>"
                  data-default="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>">
                <button type="button" class="datepicker-clear" data-target="start_date" aria-label="Clear start date" title="Clear">
                  <i class="fas fa-times"></i>
                </button>
                <span class="datepicker-trigger" aria-hidden="true">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
            </div>

            <div class="col-md-4 col-sm-6">
              <label for="end_date">
                <i class="far fa-calendar-check"></i>
                End Date
              </label>
              <div class="datepicker-field">
                <input
                  type="text"
                  class="form-control datepicker-input"
                  id="end_date"
                  name="end_date"
                  placeholder="Select end date"
                  autocomplete="off"
                  value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>"
                  data-default="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>">
                <button type="button" class="datepicker-clear" data-target="end_date" aria-label="Clear end date" title="Clear">
                  <i class="fas fa-times"></i>
                </button>
                <span class="datepicker-trigger" aria-hidden="true">
                  <i class="far fa-calendar-alt"></i>
                </span>
              </div>
            </div>

            <div class="col-md-4 col-sm-12">
              <div class="date-filter-actions">
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-filter mr-1"></i>
                  Apply Filter
                </button>
                <a href="/dashboard" class="btn btn-outline-secondary">
                  <i class="fas fa-undo mr-1"></i>
                  Reset
                </a>
              </div>
            </div>
          </div>
        </form>

        <?php if ($dateFilterError !== ''): ?>
          <div class="alert alert-danger mt-3 mb-0 py-2">
            <i class="fas fa-exclamation-circle mr-1"></i>
            <?= htmlspecialchars($dateFilterError, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Individual Module Counts -->
      <div class="row g-4">
        <?php if (empty($processedDocuments)): ?>
          <div class="col-12">
            <div class="empty-state">
              <i class="fas fa-inbox"></i>
              <p>No document modules available.</p>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($processedDocuments as $key => $module):
            $meta = $moduleMeta[$key] ?? ['icon' => 'fa-file-alt', 'color' => '#2c80ff'];
          ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
              <div class="processed-document-card" style="--accent: <?= $meta['color'] ?>;">
                <div class="card-accent-bar"></div>
                <div class="card-icon">
                  <i class="fas <?= htmlspecialchars($meta['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                </div>
                <div class="module-name">
                  <?= htmlspecialchars($module['label'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div class="module-count">
                  <?= number_format((int) $module['count']) ?>
                </div>
                <div class="module-caption">
                  <i class="fas fa-check-circle"></i>
                  Documents Received/Processed
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>

</html>

<?php require base_path('views/user/dashboard/footer.php'); ?>