<?php
// views/admin/settings/styles.php
?>

<style>
  :root {
    --primary-blue: #2c80ff;
    --primary-dark-blue: #1e6fd9;
    --primary-green: #28a745;
    --primary-dark-green: #1e7e34;
    --sidebar-width: 250px;
  }

  body {
    background-color: #f8f9fa;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
  }

  /* ========== UPPERCASE STYLES FOR ADMIN SETTINGS PAGE ========== */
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

  /* Modal uppercase styles */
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

  /* Table uppercase */
  #usersTable th,
  #usersTable td {
    text-transform: uppercase !important;
  }

  /* Status badge styles */
  .status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
  }

  .status-online {
    background-color: rgba(40, 167, 69, 0.1);
    color: var(--primary-green);
    border: 1px solid rgba(40, 167, 69, 0.3);
  }

  .status-offline {
    background-color: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border: 1px solid rgba(108, 117, 125, 0.3);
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

  /* ========== TABLE ROW ANIMATIONS ========== */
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

  /* Smooth table refresh animation */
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

  /* ========== TABS STYLES ========== */
  .admin-tabs {
    border-bottom: 2px solid #dee2e6;
    margin-bottom: 20px;
    padding: 0 20px;
  }

  .admin-tabs .nav-tabs {
    border: none;
    display: flex;
    gap: 5px;
  }

  .admin-tabs .nav-link {
    border: none;
    border-radius: 8px 8px 0 0;
    padding: 12px 24px;
    font-weight: 600;
    color: #6c757d;
    background: none;
    transition: all 0.3s ease;
    position: relative;
    text-transform: uppercase;
  }

  .admin-tabs .nav-link:hover {
    color: var(--primary-blue);
    background-color: rgba(44, 128, 255, 0.05);
  }

  .admin-tabs .nav-link.active {
    color: var(--primary-blue);
    background-color: white;
    border: 2px solid #dee2e6;
    border-bottom: 2px solid white;
    margin-bottom: -2px;
  }

  .admin-tabs .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: white;
  }

  .tab-content {
    background: white;
    border-radius: 0 8px 8px 8px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  }

  /* ========== DATA TABLE STYLES ========== */
  .dataTables_wrapper {
    padding: 0;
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
    line-height: 1.2;
    height: auto;
    min-height: 60px;
    word-break: break-word;
    white-space: normal;
    text-transform: uppercase;
  }

  /* Remove sort arrows */
  .table th.sorting,
  .table th.sorting_asc,
  .table th.sorting_desc,
  .table th.sorting_disabled {
    background-image: none !important;
    cursor: default !important;
  }

  /* Table row styles */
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

  /* Table cells */
  .table td {
    padding: 12px 5px;
    vertical-align: middle;
    border-color: #e9ecef;
    text-align: center;
    border-top: none;
    font-size: 0.85rem;
  }

  .table th {
    text-align: center;
    vertical-align: middle !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  }

  /* ========== ACTION BUTTONS ========== */
  .action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
    min-width: 140px;
  }

  .btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
    margin: 1px;
    transition: all 0.3s ease;
  }

  .btn-sm:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .btn-view {
    background-color: var(--primary-blue);
    border-color: var(--primary-blue);
    color: white;
  }

  .btn-view:hover {
    background-color: var(--primary-dark-blue);
    border-color: var(--primary-dark-blue);
    color: white;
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

  /* Create new user button */
  .btn-create {
    background-color: var(--primary-green);
    border-color: var(--primary-green);
    color: white;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
  }

  .btn-create:hover {
    background-color: var(--primary-dark-green);
    border-color: var(--primary-dark-green);
    color: white;
    transform: translateY(-1px);
  }

  /* ========== DATA TABLE HEADER ========== */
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

  /* ========== MODAL STYLES ========== */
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

  .form-group label.required::after {
    content: " *";
    color: #dc3545;
  }

  .form-control {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 0.5rem 0.75rem;
    transition: all 0.15s ease-in-out;
  }

  .form-control:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  /* Form validation */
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

  /* Loading state for buttons */
  .btn-loading .btn-text {
    display: none;
  }

  .btn-loading .spinner-border {
    display: inline-block;
  }

  /* Modal animations */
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

  /* Hide default DataTable elements */
  #usersTable_length,
  #usersTable_filter {
    display: none;
  }

  /* Table border */
  .table-bordered {
    border: 1px solid #e9ecef;
  }

  .table td {
    border-right: 1px solid #f8f9fa;
  }

  .table td:last-child {
    border-right: none;
  }

  /* Column width adjustments */
  .table th:nth-child(1) {
    /* FIRST NAME */
    min-width: 120px;
  }

  .table th:nth-child(2) {
    /* LAST NAME */
    min-width: 120px;
  }

  .table th:nth-child(3) {
    /* USERNAME */
    min-width: 100px;
  }

  .table th:nth-child(4) {
    /* STATUS */
    min-width: 80px;
  }

  .table th:nth-child(5) {
    /* ACTIONS */
    min-width: 160px;
  }

  /* Responsive styles */
  @media (max-width: 768px) {
    .admin-tabs {
      padding: 0 10px;
    }

    .admin-tabs .nav-link {
      padding: 10px 15px;
      font-size: 0.85rem;
    }

    .tab-content {
      padding: 15px;
      border-radius: 0 0 8px 8px;
    }

    .dataTables_header {
      flex-direction: column;
      align-items: stretch;
    }

    .dataTables_header_left,
    .dataTables_header_right {
      flex-direction: column;
      width: 100%;
    }

    .dataTables_filter input {
      width: 100% !important;
      margin-left: 0;
      margin-top: 5px;
    }

    .dataTables_filter label {
      flex-direction: column;
      align-items: flex-start;
    }

    .table th {
      font-size: 0.7rem;
      padding: 6px 3px;
      min-height: 50px;
    }

    .table td {
      padding: 10px 3px;
      font-size: 0.8rem;
    }

    .action-buttons {
      min-width: 120px;
    }

    .action-buttons .btn {
      min-width: 60px;
      padding: 4px 6px;
      font-size: 0.7rem;
    }
  }

  @media (max-width: 576px) {
    .admin-tabs .nav-tabs {
      flex-direction: column;
      gap: 2px;
    }

    .admin-tabs .nav-link {
      border-radius: 8px;
      margin-bottom: 5px;
    }

    .admin-tabs .nav-link.active {
      border: 2px solid var(--primary-blue);
      margin-bottom: 5px;
    }

    .tab-content {
      border-radius: 8px;
    }

    .table th {
      font-size: 0.65rem;
      padding: 5px 2px;
      min-height: 45px;
    }

    .table td {
      padding: 8px 2px;
      font-size: 0.75rem;
    }

    .action-buttons {
      flex-direction: column;
      gap: 3px;
      min-width: 80px;
    }

    .action-buttons .btn {
      width: 100%;
      min-width: 0;
      padding: 3px 4px;
      font-size: 0.65rem;
    }

    .status-badge {
      font-size: 0.7rem;
      padding: 3px 8px;
    }
  }

  /* Toast notification */
  .alert {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 350px;
    padding: 12px 16px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    animation: fadeInRight 0.3s ease;
    border-left-width: 4px;
    border-left-style: solid;
  }

  .alert-success {
    border-left-color: #28a745;
  }

  .alert-danger {
    border-left-color: #dc3545;
  }

  @keyframes fadeInRight {
    from {
      opacity: 0;
      transform: translateX(100%);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }
</style>