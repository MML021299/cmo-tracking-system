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

  /* ========== HEADER ========== */
  .um-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
  }

  .um-search {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .um-search label {
    margin-bottom: 0;
    font-weight: 600;
    color: #495057;
  }

  .um-search input {
    width: 280px;
    border: 1px solid #e1e5eb;
    border-radius: 5px;
    padding: 8px 12px;
  }

  .um-search input:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  .um-summary .badge {
    font-size: 0.8rem;
    padding: 6px 10px;
  }

  /* ========== TABLE ========== */
  .table th {
    background-color: var(--primary-blue);
    color: white;
    border: none;
    padding: 8px 5px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle !important;
    font-size: 0.75rem;
    line-height: 1.3;
    min-height: 60px;
    white-space: normal;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  }

  .table tbody tr {
    transition: all 0.2s ease;
    background-color: white;
    border-bottom: 1px solid #e9ecef;
  }

  .table tbody tr:hover {
    background-color: rgba(44, 128, 255, 0.08);
  }

  .table td {
    padding: 12px 8px;
    vertical-align: middle;
    border-color: #e9ecef;
    text-align: center;
    border-top: none;
    font-size: 0.85rem;
  }

  .table td.user-fullname {
    text-align: left;
  }

  .table-bordered {
    border: 1px solid #e9ecef;
  }

  .table td {
    border-right: 1px solid #f8f9fa;
  }

  .table td:last-child {
    border-right: none;
  }

  /* Row fade animation (same feel as the other modules) */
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

  /* Highlight flash on the row that was just edited */
  .row-updated {
    animation: rowFlash 1.2s ease;
  }

  @keyframes rowFlash {
    0% {
      background-color: rgba(40, 167, 69, 0.25);
    }

    100% {
      background-color: white;
    }
  }

  /* ========== BUTTONS ========== */
  .action-buttons {
    display: flex;
    gap: 6px;
    justify-content: center;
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

  .btn-transition {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
  }

  .btn-transition:hover {
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
  }

  .btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: white;
  }

  .btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
  }

  .btn-loading .btn-text {
    display: none;
  }

  .btn-loading .spinner-border {
    display: inline-block;
  }

  .btn-primary:disabled {
    opacity: 0.65;
  }

  /* ========== MODAL ========== */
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

  .modal-footer {
    border-top: 1px solid #e9ecef;
    padding: 20px 25px;
  }

  .form-group label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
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

  .required::after {
    content: " *";
    color: #dc3545;
  }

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

  /* Password show/hide */
  .password-wrapper {
    position: relative;
  }

  .password-wrapper .form-control {
    padding-right: 45px;
  }

  .password-toggle {
    position: absolute;
    right: 12px;
    top: 19px;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    padding: 4px;
    z-index: 2;
  }

  .password-toggle:hover {
    color: var(--primary-blue);
  }

  .password-toggle:focus {
    outline: none;
  }

  /* ========== TOAST ========== */
  .desktop-alert {
    font-size: 0.9rem;
    background: white;
    color: #155724;
    border: 1px solid #c3e6cb;
  }

  .desktop-alert i {
    color: #28a745;
  }

  .desktop-alert.alert-danger {
    color: #721c24;
  }

  .desktop-alert.alert-danger i {
    color: #dc3545;
  }

  @keyframes fadeInRight {
    from {
      opacity: 0;
      transform: translateX(100px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  /* ========== RESPONSIVE ========== */
  @media (max-width: 768px) {
    .um-header {
      flex-direction: column;
      align-items: stretch;
    }

    .um-search {
      width: 100%;
    }

    .um-search input {
      width: 100%;
    }

    .table th {
      font-size: 0.65rem;
    }

    .table td {
      font-size: 0.75rem;
      padding: 8px 4px;
    }

    .modal-dialog {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    .modal-body {
      padding: 20px 15px;
    }
  }

  @media (max-width: 576px) {
    .main-content {
      padding: 15px;
      margin-left: 0 !important;
    }
  }
</style>