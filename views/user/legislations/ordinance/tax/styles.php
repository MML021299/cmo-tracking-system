<style>
  :root {
    --primary-blue: #2c80ff;
    --primary-dark-blue: #1e6fd9;
    --sidebar-width: 250px;
  }

  body {
    background-color: #f8f9fa;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
  }

  /* ========== UPPERCASE STYLES FOR TAX ORDINANCE PAGE ========== */
  .content-area,
  .content-area * {
    text-transform: uppercase !important;
  }

  .content-area input[type="text"],
  .content-area input[type="search"],
  .content-area textarea,
  .content-area .form-control:not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  .content-area input::placeholder,
  .content-area textarea::placeholder,
  .content-area .form-control::placeholder {
    text-transform: none !important;
  }

  .content-area .btn {
    text-transform: none !important;
  }

  .content-area .custom-file-label {
    text-transform: none !important;
  }

  .modal-body,
  .modal-header,
  .modal-footer,
  .modal-title,
  .modal-body *:not(.btn):not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  .modal-body input[type="text"],
  .modal-body textarea,
  .modal-body .form-control:not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  .modal-body input::placeholder,
  .modal-body textarea::placeholder,
  .modal-body .form-control::placeholder {
    text-transform: none !important;
  }

  #taxOrdinanceTable th,
  #taxOrdinanceTable td {
    text-transform: uppercase !important;
  }

  #taxOrdinanceTable_info,
  #taxOrdinanceTable_paginate {
    display: none;
  }

  #deleteConfirmModal .modal-body *:not(.btn) {
    text-transform: uppercase !important;
  }

  .content-area a[href*=".pdf"],
  .modal-body a[href*=".pdf"] {
    text-transform: none !important;
    font-family: monospace !important;
  }

  .invalid-feedback {
    text-transform: none !important;
  }

  .dataTables_filter input::placeholder {
    text-transform: none !important;
  }

  .year-filter-select,
  .year-filter-select option {
    text-transform: none !important;
  }

  .action-buttons .btn {
    text-transform: none !important;
  }

  .dataTables_info,
  .dataTables_paginate .paginate_button {
    text-transform: uppercase !important;
  }

  select option {
    text-transform: none !important;
  }

  .alert[style*="position: fixed"] {
    text-transform: uppercase !important;
  }

  small,
  .form-text {
    text-transform: none !important;
  }

  input[readonly].fc-datepicker,
  input[readonly].fc-datepicker-edit {
    text-transform: uppercase !important;
  }

  .dropdown-toggle {
    text-transform: none !important;
  }

  .close {
    text-transform: none !important;
  }

  .ui-datepicker,
  .ui-datepicker * {
    text-transform: none !important;
  }

  /* ========== TABLE LOADING OVERLAY STYLES ========== */
  .table-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.92);
    z-index: 1000;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    backdrop-filter: blur(2px);
    opacity: 0;
    transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .table-loading-overlay.active {
    opacity: 1;
  }

  .table-loading-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid rgba(44, 128, 255, 0.1);
    border-top: 4px solid var(--primary-blue);
    border-radius: 50%;
    animation: spin 1.2s linear infinite;
    margin-bottom: 20px;
  }

  .table-loading-text {
    font-size: 15px;
    color: #495057;
    font-weight: 500;
    letter-spacing: 0.5px;
    animation: pulse 1.5s infinite;
  }

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  @keyframes pulse {
    0% {
      opacity: 0.6;
    }

    50% {
      opacity: 1;
    }

    100% {
      opacity: 0.6;
    }
  }

  /* ========== TABLE ROW ANIMATIONS (Communication-style) ========== */
  .table-fade-in {
    animation: fadeInRow 0.7s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    opacity: 0;
    transform: translateY(15px);
  }

  @keyframes fadeInRow {
    from {
      opacity: 0;
      transform: translateY(15px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .table-fade-out {
    animation: fadeOutRow 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards;
  }

  @keyframes fadeOutRow {
    from {
      opacity: 1;
      transform: translateY(0);
    }

    to {
      opacity: 0;
      transform: translateY(-15px);
    }
  }

  /* Smooth table refresh animation (shimmer effect) */
  .table-refreshing {
    position: relative;
  }

  .table-refreshing::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg,
        rgba(44, 128, 255, 0.08) 0%,
        rgba(44, 128, 255, 0.15) 50%,
        rgba(44, 128, 255, 0.08) 100%);
    background-size: 200% 100%;
    animation: shimmer 2s infinite;
    z-index: 1;
    pointer-events: none;
    border-radius: 4px;
  }

  @keyframes shimmer {
    0% {
      background-position: -200% 0;
    }

    100% {
      background-position: 200% 0;
    }
  }

  /* Smooth button transition animation */
  .btn-transition {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
  }

  .btn-transition:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
  }

  /* Delete icon animation keyframes */
  @keyframes pulseWarning {
    0% {
      box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4);
    }

    70% {
      box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
    }

    100% {
      box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
    }
  }

  /* FIX FOR DATATABLE ALIGNMENT */
  .dataTables_scroll {
    position: relative;
    clear: both;
  }

  .dataTables_scrollHead {
    position: relative;
    overflow: hidden;
    border: none !important;
  }

  .dataTables_scrollHeadInner {
    width: 100% !important;
    padding-right: 0 !important;
  }

  .dataTables_scrollHeadInner table {
    margin-bottom: 0 !important;
    width: 100% !important;
    table-layout: fixed !important;
  }

  .dataTables_scrollBody {
    overflow: auto;
    position: relative;
    -webkit-overflow-scrolling: touch;
  }

  .dataTables_scrollBody table {
    margin-top: 0 !important;
    border-top: none;
    width: 100% !important;
    table-layout: fixed !important;
  }

  /* Ensure table has fixed layout for proper header-body alignment */
  #taxOrdinanceTable {
    table-layout: fixed !important;
    width: 100% !important;
    border-spacing: 0;
  }

  #taxOrdinanceTable thead th,
  #taxOrdinanceTable tbody td {
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  /* Fixed column widths for better alignment - UPDATED: Actions column narrower than Comments */
  #taxOrdinanceTable th:nth-child(1),
  #taxOrdinanceTable td:nth-child(1) {
    /* ORDINANCE NO. */
    width: 140px !important;
    min-width: 140px !important;
    max-width: 140px !important;
  }

  #taxOrdinanceTable th:nth-child(2),
  #taxOrdinanceTable td:nth-child(2) {
    /* PARTICULAR(S) - takes remaining space */
    width: calc(100% - 570px) !important;
    min-width: 200px !important;
  }

  #taxOrdinanceTable th:nth-child(3),
  #taxOrdinanceTable td:nth-child(3) {
    /* DATE RECEIVED */
    width: 120px !important;
    min-width: 120px !important;
    max-width: 120px !important;
  }

  #taxOrdinanceTable th:nth-child(4),
  #taxOrdinanceTable td:nth-child(4) {
    /* COMMENTS - wider than Actions */
    width: 200px !important;
    min-width: 200px !important;
    max-width: 200px !important;
  }

  #taxOrdinanceTable th:nth-child(5),
  #taxOrdinanceTable td:nth-child(5) {
    /* ACTIONS - only contains Edit button, so narrower */
    width: 110px !important;
    min-width: 110px !important;
    max-width: 110px !important;
  }

  /* DataTable Custom Styles - UPDATED FOR 2-LINE HEADERS */
  .dataTables_wrapper {
    padding: 0;
    position: relative;
  }

  .dataTables_length,
  .dataTables_filter {
    margin-bottom: 15px;
  }

  .dataTables_length label,
  .dataTables_filter label {
    margin-bottom: 0;
  }

  .table th {
    background-color: var(--primary-blue);
    color: white;
    border: none;
    padding: 8px 5px;
    font-weight: 600;
    position: relative;
    cursor: default;
    text-align: center;
    vertical-align: middle;
    font-size: 0.75rem;
    line-height: 1.3;
    height: auto;
    min-height: 60px;
    word-break: break-word;
    white-space: normal;
    text-transform: uppercase;
    box-sizing: border-box;
  }

  /* Remove sort arrows from all table headers */
  .table th.sorting,
  .table th.sorting_asc,
  .table th.sorting_desc,
  .table th.sorting_disabled {
    background-image: none !important;
    cursor: default !important;
    padding-right: 0 !important;
  }

  /* Table row styles for uniform colors */
  .table tbody tr {
    cursor: pointer;
    transition: all 0.2s ease;
    background-color: white;
    border-bottom: 1px solid #e9ecef;
  }

  .table tbody tr:hover {
    background-color: rgba(44, 128, 255, 0.08);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  /* Remove striped effect */
  .table-striped tbody tr:nth-of-type(odd) {
    background-color: white;
  }

  /* Table cells */
  .table td {
    padding: 12px 5px;
    vertical-align: middle;
    border-color: #e9ecef;
    text-align: center;
    border-top: none;
    font-size: 0.85rem;
    box-sizing: border-box;
  }

  .table th {
    text-align: center;
    vertical-align: middle !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  }

  /* Year Filter Dropdown Styles */
  .year-filter-container {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .year-filter-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0;
  }

  .year-filter-select {
    min-width: 150px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 8px 12px;
    background-color: white;
    transition: all 0.15s ease-in-out;
  }

  .year-filter-select:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  /* Action buttons styling - Center aligned */
  .action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
    min-width: 80px;
  }

  .btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
    margin: 1px;
  }

  .btn-edit {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
  }

  .btn-edit:hover {
    background-color: #e0a800;
    border-color: #d39e00;
  }

  .btn-delete {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
  }

  .btn-delete:hover {
    background-color: #c82333;
    border-color: #bd2130;
  }

  .btn-create {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
  }

  .btn-create:hover {
    background-color: #218838;
    border-color: #1e7e34;
    color: white;
    transform: translateY(-1px);
  }

  /* Custom DataTable Header Styles */
  .dataTables_header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 15px;
  }

  .dataTables_header_left {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .dataTables_header_right {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .dataTables_filter {
    margin-bottom: 0 !important;
  }

  .dataTables_filter label {
    margin-bottom: 0 !important;
    display: flex;
    align-items: center;
  }

  .dataTables_filter input {
    margin-left: 10px;
    border: 1px solid #e1e5eb;
    border-radius: 5px;
    padding: 8px 12px;
    width: 250px;
  }

  .dataTables_filter input:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  /* File indicator in table rows */
  .file-indicator {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.8rem;
    color: var(--primary-blue);
    margin-top: 3px;
  }

  .file-indicator i {
    font-size: 0.7rem;
  }

  /* Prevent row click when clicking on action buttons */
  .action-buttons {
    cursor: default;
    pointer-events: auto;
  }

  .action-buttons .btn {
    pointer-events: auto;
  }

  /* Delete Confirmation Modal Styles */
  .delete-icon {
    width: 80px;
    height: 80px;
    background: rgba(220, 53, 69, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    animation: pulseWarning 2s infinite;
  }

  .delete-item-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 20px;
    border-left: 3px solid #dc3545;
  }

  .delete-order-no {
    font-size: 1.1rem;
    word-break: break-word;
    color: #495057;
    font-weight: 600;
  }

  .delete-item-particular {
    font-size: 1rem;
    line-height: 1.4;
    color: #495057;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .delete-confirm-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #dc3545;
  }

  /* Delete Modal Button Styles */
  #deleteConfirmModal .modal-footer {
    padding: 16px 20px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
    border-radius: 0 0 0.3rem 0.3rem;
  }

  #deleteConfirmModal .btn {
    padding: 10px 16px;
    font-weight: 600;
    border-radius: 6px;
    transition: all 0.2s ease;
    border: 2px solid transparent;
    font-size: 0.95rem;
    min-height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  #deleteConfirmModal .modal-footer .d-flex {
    gap: 12px;
  }

  #deleteConfirmModal .btn i {
    font-size: 0.9rem;
  }

  #deleteConfirmModal .btn-outline-secondary {
    background-color: white;
    color: #6c757d;
    border-color: #dee2e6;
  }

  #deleteConfirmModal .btn-outline-secondary:hover {
    background-color: #f8f9fa;
    border-color: #adb5bd;
    color: #495057;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  }

  #deleteConfirmModal .btn-outline-secondary:active {
    transform: translateY(0);
  }

  #deleteConfirmModal .btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border: none;
    color: white;
  }

  #deleteConfirmModal .btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #bd2130);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
  }

  #deleteConfirmModal .btn-danger:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(220, 53, 69, 0.2);
  }

  #deleteConfirmModal .btn-danger:disabled {
    background: #dc3545;
    opacity: 0.65;
    transform: none;
    box-shadow: none;
  }

  /* Button loading state */
  #deleteConfirmModal .btn-loading {
    position: relative;
  }

  #deleteConfirmModal .btn-loading .btn-text {
    visibility: hidden;
  }

  #deleteConfirmModal .btn-loading .spinner-border {
    visibility: visible;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
  }

  /* Loading overlay */
  .loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.9);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(2px);
  }

  .loading-overlay .spinner-border {
    width: 3rem;
    height: 3rem;
  }

  /* Modal animation classes */
  .modal.fade .modal-dialog {
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1),
      opacity 0.3s ease-out;
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
  }

  .modal.show .modal-dialog {
    transform: translateY(0) scale(1);
    opacity: 1;
  }

  .modal.fade.closing .modal-dialog {
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1),
      opacity 0.2s ease-out;
  }

  .modal-backdrop.fade {
    opacity: 0;
    transition: opacity 0.3s ease-out;
  }

  .modal-backdrop.show {
    opacity: 0.5;
  }

  .modal-backdrop.fade.closing {
    opacity: 0;
    transition: opacity 0.2s ease-out;
  }

  .modal-header {
    background: linear-gradient(135deg,
        var(--primary-blue),
        var(--primary-dark-blue));
    color: white;
    border-bottom: none;
    border-radius: 0.3rem 0.3rem 0 0;
  }

  .modal-title {
    font-weight: 600;
    font-size: 1.2rem;
  }

  .modal-header .close {
    color: white;
    opacity: 0.9;
    text-shadow: none;
    transition: opacity 0.2s ease;
  }

  .modal-header .close:hover {
    opacity: 1;
  }

  .modal-body {
    padding: 25px;
  }

  .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
  }

  .form-control,
  .input-group .form-control {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.5rem 0.75rem;
    transition: all 0.15s ease-in-out;
  }

  .form-control:focus,
  .input-group .form-control:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  /* Form validation styles */
  .is-invalid {
    border-color: #dc3545 !important;
  }

  .invalid-feedback {
    display: none;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 80%;
    color: #dc3545;
  }

  .is-invalid~.invalid-feedback {
    display: block;
  }

  /* Loading state for submit button */
  .btn-loading .btn-text {
    display: none;
  }

  .btn-loading .spinner-border {
    display: inline-block;
  }

  .btn-primary:disabled {
    opacity: 0.65;
  }

  /* Required field indicator */
  .required::after {
    content: " *";
    color: #dc3545;
  }

  #taxOrdinanceTable_length,
  #taxOrdinanceTable_filter {
    display: none;
  }

  /* Add table border for better separation */
  .table-bordered {
    border: 1px solid #e9ecef;
  }

  /* Add subtle border to table cells */
  .table td {
    border-right: 1px solid #f8f9fa;
  }

  .table td:last-child {
    border-right: none;
  }

  /* Responsive adjustments for table headers */
  @media (max-width: 1200px) {
    .table th {
      font-size: 0.7rem;
      min-height: 50px;
      padding: 6px 3px;
    }

    .table td {
      padding: 10px 3px;
      font-size: 0.8rem;
    }
  }

  @media (max-width: 992px) {
    .table th {
      font-size: 0.65rem;
      min-height: 45px;
      padding: 5px 2px;
    }

    .table td {
      padding: 8px 2px;
      font-size: 0.75rem;
    }

    .action-buttons .btn {
      min-width: 60px;
      padding: 4px 6px;
      font-size: 0.7rem;
    }
  }

  @media (max-width: 768px) {
    .table th {
      font-size: 0.6rem;
      min-height: 40px;
      padding: 4px 1px;
    }

    .table td {
      padding: 6px 1px;
      font-size: 0.7rem;
    }

    .action-buttons {
      min-width: 70px;
    }

    .action-buttons .btn {
      min-width: 55px;
      padding: 3px 5px;
      font-size: 0.65rem;
    }

    .action-buttons .btn i {
      font-size: 0.6rem;
    }

    /* Adjust column widths for mobile */
    #taxOrdinanceTable th:nth-child(1),
    #taxOrdinanceTable td:nth-child(1) {
      /* ORDINANCE NO. */
      width: 100px !important;
      min-width: 100px !important;
      max-width: 100px !important;
    }

    #taxOrdinanceTable th:nth-child(2),
    #taxOrdinanceTable td:nth-child(2) {
      /* PARTICULAR(S) */
      width: calc(100% - 420px) !important;
      min-width: 120px !important;
    }

    #taxOrdinanceTable th:nth-child(3),
    #taxOrdinanceTable td:nth-child(3) {
      /* DATE RECEIVED */
      width: 90px !important;
      min-width: 90px !important;
      max-width: 90px !important;
    }

    #taxOrdinanceTable th:nth-child(4),
    #taxOrdinanceTable td:nth-child(4) {
      /* COMMENTS - wider than Actions */
      width: 140px !important;
      min-width: 140px !important;
      max-width: 140px !important;
    }

    #taxOrdinanceTable th:nth-child(5),
    #taxOrdinanceTable td:nth-child(5) {
      /* ACTIONS - only contains Edit button */
      width: 80px !important;
      min-width: 80px !important;
      max-width: 80px !important;
    }
  }

  @media (max-width: 576px) {
    .table th {
      font-size: 0.55rem;
      min-height: 35px;
      padding: 3px 1px;
    }

    .table td {
      padding: 4px 1px;
      font-size: 0.65rem;
    }

    .action-buttons {
      flex-direction: column;
      gap: 3px;
      min-width: 60px;
    }

    .action-buttons .btn {
      width: 100%;
      min-width: 0;
      padding: 3px 4px;
      font-size: 0.6rem;
    }

    /* Further adjust column widths for small screens */
    #taxOrdinanceTable th:nth-child(1),
    #taxOrdinanceTable td:nth-child(1) {
      /* ORDINANCE NO. */
      width: 80px !important;
      min-width: 80px !important;
      max-width: 80px !important;
    }

    #taxOrdinanceTable th:nth-child(2),
    #taxOrdinanceTable td:nth-child(2) {
      /* PARTICULAR(S) */
      width: calc(100% - 335px) !important;
      min-width: 100px !important;
    }

    #taxOrdinanceTable th:nth-child(3),
    #taxOrdinanceTable td:nth-child(3) {
      /* DATE RECEIVED */
      width: 75px !important;
      min-width: 75px !important;
      max-width: 75px !important;
    }

    #taxOrdinanceTable th:nth-child(4),
    #taxOrdinanceTable td:nth-child(4) {
      /* COMMENTS - wider than Actions */
      width: 110px !important;
      min-width: 110px !important;
      max-width: 110px !important;
    }

    #taxOrdinanceTable th:nth-child(5),
    #taxOrdinanceTable td:nth-child(5) {
      /* ACTIONS - only contains Edit button */
      width: 70px !important;
      min-width: 70px !important;
      max-width: 70px !important;
    }
  }

  /* Ensure PARTICULAR(S) column is left-aligned */
  .table td:nth-child(2) {
    text-align: left;
  }

  /* Ensure COMMENTS column is left-aligned */
  .table td:nth-child(4) {
    text-align: left;
  }

  /* Mobile Responsive Styles */
  @media (max-width: 768px) {

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
      text-align: center;
      float: none !important;
    }

    .dataTables_wrapper .dataTables_filter input {
      width: 100% !important;
      margin: 5px 0;
    }

    .dt-buttons {
      text-align: center;
      margin-bottom: 10px;
    }

    .dt-buttons .btn {
      margin: 2px;
      width: 100%;
    }

    .dataTables_header {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }

    .dataTables_header_left,
    .dataTables_header_right {
      flex-direction: column;
      gap: 10px;
    }

    .year-filter-container {
      justify-content: center;
    }

    #deleteConfirmModal .modal-dialog {
      margin: 20px;
    }

    #deleteConfirmModal .modal-footer {
      padding: 12px 15px;
    }

    #deleteConfirmModal .btn {
      padding: 8px 12px;
      font-size: 0.9rem;
      min-height: 38px;
    }

    #deleteConfirmModal .modal-footer .d-flex {
      flex-direction: column;
      gap: 8px;
    }

    #deleteConfirmModal .btn i {
      margin-right: 8px;
    }

    .delete-icon {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .delete-icon i {
      font-size: 2rem;
    }

    .content-area,
    .content-area * {
      text-transform: uppercase !important;
    }

    .content-area input[type="text"],
    .content-area input[type="search"],
    .content-area textarea,
    .content-area .form-control:not(.custom-file-label) {
      text-transform: uppercase !important;
    }

    .content-area input::placeholder,
    .content-area textarea::placeholder,
    .content-area .form-control::placeholder {
      text-transform: none !important;
    }
  }

  @media (max-width: 576px) {
    .main-content {
      padding: 15px;
      margin-left: 0 !important;
    }

    .table-responsive {
      border: none;
    }

    .dataTables_wrapper .dataTables_length select {
      width: 100% !important;
      margin: 5px 0;
    }

    .year-filter-select {
      width: 100%;
    }

    .file-indicator {
      font-size: 0.7rem;
    }

    .file-indicator i {
      font-size: 0.6rem;
    }

    #deleteConfirmModal .modal-dialog {
      margin: 10px;
    }

    #deleteConfirmModal .modal-body {
      padding: 20px 15px;
    }

    #deleteConfirmModal .modal-footer {
      padding: 12px 15px;
    }

    #deleteConfirmModal .btn {
      padding: 8px 10px;
      font-size: 0.85rem;
      min-height: 36px;
    }

    .delete-confirm-text {
      font-size: 1.1rem;
    }

    .delete-order-no {
      font-size: 1rem;
    }

    .delete-item-particular {
      font-size: 0.9rem;
    }

    .delete-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 12px;
    }

    .delete-icon i {
      font-size: 1.5rem;
    }

    @keyframes pulseWarning {
      0% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4);
      }

      70% {
        box-shadow: 0 0 0 8px rgba(220, 53, 69, 0);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
      }
    }

    .content-area,
    .content-area * {
      text-transform: uppercase !important;
    }

    .content-area input[type="text"],
    .content-area input[type="search"],
    .content-area textarea,
    .content-area .form-control:not(.custom-file-label) {
      text-transform: uppercase !important;
    }

    .content-area input::placeholder,
    .content-area textarea::placeholder,
    .content-area .form-control::placeholder {
      text-transform: none !important;
    }
  }

  /* Adjust for landscape orientation on mobile */
  @media (max-height: 500px) and (orientation: landscape) {
    .delete-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 10px;
    }

    .delete-icon i {
      font-size: 1.5rem;
    }
  }

  /* Hide sorting button */
  th.sorting::after,
  th.sorting::before,
  th.sorting_asc::before,
  th.sorting_desc::before,
  th.sorting_asc::after,
  th.sorting_desc::after {
    display: none !important;
  }

  /* ============================================ */
  /* PAGINATION STYLES */
  /* ============================================ */
  .pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 15px 0;
    border-top: 1px solid #e9ecef;
    margin-top: 10px;
  }

  .pagination-info {
    font-size: 0.85rem;
    color: #6c757d;
  }

  .pagination {
    margin-bottom: 0;
    gap: 4px;
  }

  .pagination .page-link {
    color: #495057;
    border: 1px solid #dee2e6;
    border-radius: 4px !important;
    padding: 6px 12px;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    cursor: pointer;
    min-width: 36px;
    text-align: center;
  }

  .pagination .page-link:hover {
    background-color: #e9f2ff;
    border-color: var(--primary-blue);
    color: var(--primary-blue);
    transform: translateY(-1px);
  }

  .pagination .page-item.active .page-link {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
    color: white;
    box-shadow: 0 2px 6px rgba(44, 128, 255, 0.3);
  }

  .pagination .page-item.disabled .page-link {
    color: #adb5bd;
    pointer-events: none;
    background-color: #f8f9fa;
    border-color: #dee2e6;
    opacity: 0.6;
  }

  .pagination .page-item:first-child .page-link,
  .pagination .page-item:last-child .page-link {
    font-size: 0.75rem;
  }

  /* Mobile pagination */
  @media (max-width: 768px) {
    .pagination-container {
      flex-direction: column;
      text-align: center;
      gap: 10px;
      padding: 10px 0;
    }

    .pagination-info {
      font-size: 0.75rem;
      order: 1;
    }

    .pagination {
      order: 0;
      flex-wrap: wrap;
      justify-content: center;
    }

    .pagination .page-link {
      padding: 5px 9px;
      font-size: 0.75rem;
      min-width: 32px;
    }
  }

  @media (max-width: 576px) {
    .pagination .page-link {
      padding: 4px 7px;
      font-size: 0.7rem;
      min-width: 28px;
    }
  }
</style>