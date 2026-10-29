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

  /* Sidebar Styles */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: var(--sidebar-width);
    background: linear-gradient(180deg,
        var(--primary-blue),
        var(--primary-dark-blue));
    color: white;
    z-index: 1000;
    transition: all 0.3s ease;
    transform: translateX(0);
  }

  .sidebar-header {
    padding: 20px 15px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    min-height: 100px;
    position: relative;
  }

  .sidebar-close {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
  }

  .sidebar-close:hover {
    background: rgba(255, 255, 255, 0.3);
  }

  .logo-container {
    display: flex;
    align-items: center;
  }

  .logo {
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    flex-shrink: 0;
  }

  .logo img {
    width: 30px;
    height: 30px;
    filter: brightness(0) invert(1);
  }

  .office-title {
    text-align: left;
  }

  .office-title h1 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 2px;
    line-height: 1.2;
  }

  .office-title h2 {
    font-size: 0.75rem;
    font-weight: 400;
    opacity: 0.9;
    margin: 0;
    line-height: 1.2;
  }

  .sidebar-menu {
    padding: 20px 0;
  }

  .sidebar-menu .nav-link {
    color: rgba(255, 255, 255, 0.8);
    padding: 12px 20px;
    border-left: 3px solid transparent;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    font-size: 0.9rem;
  }

  .sidebar-menu .nav-link:hover,
  .sidebar-menu .nav-link.active {
    color: white;
    background: rgba(255, 255, 255, 0.1);
    border-left-color: white;
  }

  .sidebar-menu .nav-link i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
    flex-shrink: 0;
    font-size: 1rem;
  }

  /* Sidebar Overlay for Mobile */
  .sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
  }

  .sidebar-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  /* Main Content Styles */
  .main-content {
    margin-left: var(--sidebar-width);
    padding: 20px;
    transition: all 0.3s ease;
    min-height: 100vh;
  }

  .navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    min-height: 60px;
    position: relative;
    z-index: 998;
  }

  /* Fix navbar for mobile */
  .navbar-toggler {
    border: none;
    background: transparent;
    font-size: 1.2rem;
    color: var(--primary-blue);
    padding: 8px 12px;
    border-radius: 5px;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .navbar-toggler:hover {
    background: #f8f9fa;
  }

  .navbar-toggler:focus {
    outline: none;
    box-shadow: none;
  }

  /* DataTable Custom Styles */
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

  /* Remove sort arrows from all table headers */
  .table th.sorting,
  .table th.sorting_asc,
  .table th.sorting_desc,
  .table th.sorting_disabled {
    background-image: none !important;
    cursor: default !important;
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
  }

  /* Subject cell specific styles */
  .table td.subject-cell {
    cursor: pointer;
    text-align: left;
    position: relative;
  }

  .table td.subject-cell:hover {
    background-color: rgba(44, 128, 255, 0.05);
  }

  .subject-content {
    display: flex;
    align-items: center;
    min-height: 40px;
  }

  .subject-text {
    flex: 1;
    text-align: left;
    word-break: break-word;
  }

  .table th {
    text-align: center;
    vertical-align: middle !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  }

  /* Center the buttons in DOC INFO column */
  .doc-info-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center;
    min-width: 120px;
  }

  /* Center delete button */
  .table td:last-child {
    text-align: center;
  }

  .btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
    margin: 1px;
  }

  .btn-view {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
  }

  .btn-view:hover {
    background-color: #218838;
    border-color: #1e7e34;
  }

  .btn-update {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
  }

  .btn-update:hover {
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

  /* PDF Export Button Styling */
  .btn-export {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
  }

  .btn-export:hover {
    background-color: #c82333;
    border-color: #bd2130;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
  }

  .btn-export:disabled {
    opacity: 0.65;
    transform: none;
    box-shadow: none;
  }

  .doc-info-buttons .btn {
    min-width: 65px;
    padding: 5px 8px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: all 0.2s ease;
    border-radius: 4px;
    flex: 1;
  }

  .doc-info-buttons .btn i {
    font-size: 0.7rem;
  }

  /* Modal Custom Styles with Smooth Animations */
  /* Center modals on desktop */
  @media (min-width: 576px) {

    #createDocumentModal .modal-dialog,
    #updateDocumentModal .modal-dialog,
    #editSubjectModal .modal-dialog {
      display: flex;
      align-items: center;
      min-height: calc(100% - 1rem);
      margin: 0.5rem auto;
    }
  }

  @media (min-width: 768px) {

    #createDocumentModal .modal-dialog,
    #updateDocumentModal .modal-dialog,
    #editSubjectModal .modal-dialog {
      min-height: calc(100% - 3.5rem);
      margin: 1.75rem auto;
    }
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

  /* Add closing animation class */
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

  #editSubject {
    text-transform: uppercase;
  }

  .form-control:focus,
  .input-group .form-control:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  .input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
    color: #495057;
    transition: all 0.15s ease-in-out;
    cursor: pointer;
  }

  .input-group-text:hover {
    background-color: #e9ecef;
  }

  .input-group:focus-within .input-group-text {
    border-color: var(--primary-blue);
    background-color: #e9f2ff;
  }

  .form-row {
    margin-left: -7.5px;
    margin-right: -7.5px;
  }

  .form-row .col {
    padding-left: 7.5px;
    padding-right: 7.5px;
  }

  .modal-footer {
    border-top: 1px solid #e9ecef;
    padding: 20px 25px;
  }

  /* jQuery UI Datepicker Custom Styles */
  .ui-datepicker {
    background: white;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    padding: 10px;
    font-family: inherit;
    z-index: 1060 !important;
  }

  .ui-datepicker-header {
    background: var(--primary-blue);
    color: white;
    border: none;
    border-radius: 0.25rem 0.25rem 0 0;
    padding: 8px 0;
  }

  .ui-datepicker-title {
    font-weight: 600;
  }

  .ui-datepicker-prev,
  .ui-datepicker-next {
    cursor: pointer;
    top: 8px;
  }

  .ui-datepicker-prev:hover,
  .ui-datepicker-next:hover {
    background: transparent;
    border: none;
  }

  .ui-datepicker-prev span,
  .ui-datepicker-next span {
    border-color: white;
  }

  .ui-datepicker-calendar {
    margin: 0;
  }

  .ui-datepicker-calendar th {
    color: var(--primary-blue);
    font-weight: 600;
    padding: 5px;
    background: #f8f9fa;
  }

  .ui-datepicker-calendar td {
    padding: 2px;
  }

  .ui-datepicker-calendar td a {
    border: 1px solid transparent;
    border-radius: 0.25rem;
    text-align: center;
    padding: 5px;
    color: #495057;
    transition: all 0.2s ease;
  }

  .ui-datepicker-calendar td a:hover {
    background: #e9f2ff;
    color: var(--primary-blue);
    border-color: #e9f2ff;
  }

  .ui-datepicker-calendar td.ui-datepicker-today a {
    background: var(--primary-blue);
    color: white;
    border-color: var(--primary-blue);
  }

  .ui-datepicker-calendar td.ui-datepicker-current-day a {
    background: var(--primary-dark-blue);
    color: white;
    border-color: var(--primary-dark-blue);
  }

  .ui-datepicker-calendar td.ui-datepicker-other-month a {
    color: #adb5bd;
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

  .delete-document-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 20px;
    border-left: 3px solid #dc3545;
  }

  .delete-ref-no {
    font-size: 1.1rem;
    word-break: break-word;
    color: #495057;
  }

  .delete-document-subject {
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

  /* Desktop-specific button spacing for delete modal */
  @media (min-width: 768px) {
    .modal-footer .gap-3 {
      gap: 24px !important;
    }

    .modal-footer .btn {
      padding: 12px 20px;
      font-size: 1rem;
      font-weight: 500;
      border-radius: 6px;
      transition: all 0.2s ease;
    }

    .modal-footer .btn i {
      font-size: 0.9rem;
    }

    .delete-document-details {
      padding: 20px;
      margin-top: 25px;
    }

    .delete-confirm-text {
      font-size: 1.35rem;
    }

    .delete-icon {
      width: 90px;
      height: 90px;
      margin-bottom: 25px;
    }

    .delete-icon i {
      font-size: 2.5rem;
    }
  }

  /* Desktop large screens for delete modal */
  @media (min-width: 992px) {
    #deleteConfirmModal .modal-dialog {
      max-width: 500px;
    }

    .modal-footer .gap-3 {
      gap: 30px !important;
    }

    .modal-footer .btn {
      padding: 14px 24px;
      font-size: 1.05rem;
    }
  }

  /* Mobile Responsive Styles for Delete Modal */
  @media (max-width: 767.98px) {
    #deleteConfirmModal .modal-dialog {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    #deleteConfirmModal .modal-content {
      border-radius: 12px;
    }

    #deleteConfirmModal .modal-header {
      padding: 15px;
    }

    #deleteConfirmModal .modal-body {
      padding: 20px 15px;
    }

    #deleteConfirmModal .modal-footer {
      padding: 15px;
    }

    .delete-icon {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .delete-icon i {
      font-size: 2rem;
    }

    .delete-confirm-text {
      font-size: 1.1rem;
      margin-bottom: 10px;
    }

    .delete-document-details {
      padding: 12px;
      margin-top: 15px;
    }

    .delete-ref-no {
      font-size: 0.95rem;
    }

    .delete-document-subject {
      font-size: 0.9rem;
      -webkit-line-clamp: 2;
    }

    .modal-title-text {
      font-size: 0.95rem;
    }

    /* Stack buttons vertically on mobile */
    #deleteConfirmModal .modal-footer .d-flex {
      flex-direction: column;
      gap: 10px !important;
    }

    #deleteConfirmModal .modal-footer .btn {
      width: 100%;
      margin: 0;
      padding: 12px;
    }
  }

  @media (max-width: 575.98px) {
    #deleteConfirmModal .modal-dialog {
      margin: 5px;
      max-width: calc(100% - 10px);
    }

    #deleteConfirmModal .modal-header {
      padding: 12px 15px;
    }

    #deleteConfirmModal .modal-body {
      padding: 15px 12px;
    }

    #deleteConfirmModal .modal-footer {
      padding: 12px;
    }

    .delete-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 12px;
    }

    .delete-icon i {
      font-size: 1.5rem;
    }

    .delete-confirm-text {
      font-size: 1rem;
      line-height: 1.3;
    }

    .delete-document-details {
      padding: 10px;
      margin-top: 12px;
      border-left-width: 2px;
    }

    .delete-ref-no {
      font-size: 0.9rem;
    }

    .delete-document-subject {
      font-size: 0.85rem;
      -webkit-line-clamp: 2;
    }

    /* Adjust button text size */
    #deleteConfirmModal .modal-footer .btn .btn-text {
      font-size: 0.95rem;
    }

    #deleteConfirmModal .modal-footer .btn i {
      font-size: 0.85rem;
    }
  }

  /* Touch-friendly delete button in table */
  @media (max-width: 768px) {
    .btn-delete {
      padding: 8px 12px !important;
      min-width: 44px !important;
      min-height: 44px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    .btn-delete i {
      margin: 0 !important;
    }
  }

  /* Mobile Responsive DataTable and Modal */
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

    /* Modal adjustments for mobile */
    .modal-dialog {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    .modal-body {
      padding: 20px 15px;
    }

    .form-row {
      margin-left: 0;
      margin-right: 0;
    }

    .form-row .col {
      padding-left: 0;
      padding-right: 0;
      margin-bottom: 15px;
    }

    .form-row .col:last-child {
      margin-bottom: 0;
    }

    /* Datepicker and Timepicker mobile adjustments */
    .ui-datepicker {
      position: fixed !important;
      top: 50% !important;
      left: 50% !important;
      transform: translate(-50%, -50%) !important;
      width: 90% !important;
      max-width: 300px !important;
    }
  }

  @media (max-width: 576px) {
    .main-content {
      padding: 15px;
      margin-left: 0 !important;
    }

    .sidebar {
      transform: translateX(-100%);
      width: 280px;
      z-index: 1000;
    }

    .sidebar.mobile-open {
      transform: translateX(0);
    }

    .sidebar-close {
      display: flex;
    }

    .office-title {
      display: block !important;
    }

    .sidebar-menu .nav-link span {
      display: inline-block !important;
    }

    .sidebar-menu .nav-link {
      text-align: left;
      padding: 12px 20px;
      justify-content: flex-start;
      font-size: 0.9rem;
    }

    .sidebar-menu .nav-link i {
      margin-right: 10px;
      font-size: 1rem;
    }

    .navbar {
      margin-bottom: 15px;
      padding: 0 15px;
    }

    .navbar .container-fluid {
      min-height: 60px;
    }

    /* Mobile table styles */
    .table-responsive {
      border: none;
    }

    .dataTables_wrapper .dataTables_length select {
      width: 100% !important;
      margin: 5px 0;
    }

    .table th {
      font-size: 0.65rem;
      padding: 6px 3px;
      min-height: 45px;
    }

    .table td {
      padding: 8px 3px;
      font-size: 0.75rem;
    }

    /* Subject cell mobile adjustments */
    .subject-content {
      min-height: 35px;
    }

    .btn-sm {
      padding: 3px 6px;
      font-size: 0.7rem;
      margin: 1px;
    }

    /* On smaller screens, stack buttons vertically */
    .doc-info-buttons {
      flex-direction: column;
      gap: 4px;
    }

    .doc-info-buttons .btn {
      width: 100%;
      min-width: 0;
      justify-content: flex-start;
    }

    /* For very small screens, make buttons smaller */
    .doc-info-buttons {
      min-width: 100px;
    }

    .doc-info-buttons .btn {
      padding: 4px 6px;
      font-size: 0.7rem;
    }

    .doc-info-buttons .btn i {
      font-size: 0.65rem;
    }

    /* Mobile modal styles */
    .modal-dialog {
      margin: 5px;
      max-width: calc(100% - 10px);
    }

    .modal-body {
      padding: 15px 10px;
    }

    .modal-header {
      padding: 15px;
    }

    .modal-footer {
      padding: 15px;
    }

    .modal-title {
      font-size: 1rem;
    }

    .form-group label {
      font-size: 0.9rem;
      margin-bottom: 6px;
    }

    .form-control,
    .input-group .form-control {
      padding: 0.4rem 0.6rem;
      font-size: 0.9rem;
    }

    .input-group-text {
      padding: 0.4rem 0.75rem;
      font-size: 0.9rem;
    }
  }

  /* Export button styling */
  .dt-buttons {
    margin-bottom: 15px;
  }

  .dt-buttons .btn {
    margin-right: 5px;
  }

  /* Hide default DataTables PDF button since we have custom one */
  .dt-buttons .buttons-pdf {
    display: none !important;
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

  /* Sidebar Toggle Styles */
  .sidebar-toggle {
    position: fixed;
    top: 70px;
    left: var(--sidebar-width);
    z-index: 1001;
    background: var(--primary-blue);
    color: white;
    border: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    transform: translateX(-50%);
  }

  .sidebar-toggle:hover {
    background: var(--primary-dark-blue);
    transform: translateX(-50%) scale(1.1);
  }

  .sidebar-toggle i {
    font-size: 12px;
    transition: transform 0.3s ease;
  }

  /* When sidebar is collapsed */
  .sidebar.collapsed~.main-content {
    margin-left: 0;
  }

  .sidebar.collapsed {
    transform: translateX(-100%);
  }

  .sidebar.collapsed~.sidebar-toggle {
    left: 0;
    transform: translateX(0);
  }

  .sidebar.collapsed~.sidebar-toggle i {
    transform: rotate(180deg);
  }

  .sidebar.collapsed~.sidebar-toggle:hover {
    transform: translateX(0) scale(1.1);
  }

  /* Mobile adjustments for sidebar toggle */
  @media (max-width: 576px) {
    .sidebar-toggle {
      display: none;
      /* Hide toggle button on mobile */
    }

    .sidebar:not(.mobile-open) {
      transform: translateX(-100%);
    }

    .sidebar:not(.mobile-open)~.main-content {
      margin-left: 0 !important;
    }
  }

  /* Ensure smooth transitions */
  .sidebar,
  .main-content,
  .sidebar-toggle {
    transition: all 0.3s ease;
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

  /* Button hover effects */
  .btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
  }

  .btn-danger:hover {
    background-color: #c82333;
    border-color: #bd2130;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
  }

  .btn-danger:disabled {
    background-color: #dc3545;
    border-color: #dc3545;
    opacity: 0.65;
    transform: none;
    box-shadow: none;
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

  /* Prevent backdrop click from closing modal */
  .modal-backdrop {
    pointer-events: none;
  }

  .modal-backdrop.show {
    pointer-events: auto;
  }

  /* Mobile alert animation */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translate(-50%, -20px);
    }

    to {
      opacity: 1;
      transform: translate(-50%, 0);
    }
  }

  /* Desktop alert animation */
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

  .mobile-alert {
    font-size: 0.9rem;
  }

  .desktop-alert {
    font-size: 0.9rem;
    background: white;
    color: #155724;
    border: 1px solid #c3e6cb;
  }

  .desktop-alert i {
    color: #28a745;
  }

  #incomingDocumentsTable_length,
  #incomingDocumentsTable_filter {
    display: none;
  }

  #incomingDocumentsTable_info,
  #incomingDocumentsTable_paginate {
    display: none;
  }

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

  /* Hide sorting button */
  th.sorting::after,
  th.sorting::before,
  th.sorting_asc::before,
  th.sorting_desc::before,
  th.sorting_asc::after,
  th.sorting_desc::after {
    display: none !important;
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

    .doc-info-buttons .btn {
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

    .doc-info-buttons {
      min-width: 100px;
    }

    .doc-info-buttons .btn {
      min-width: 55px;
      padding: 3px 5px;
      font-size: 0.65rem;
    }

    .doc-info-buttons .btn i {
      font-size: 0.6rem;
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

    .doc-info-buttons {
      flex-direction: column;
      gap: 3px;
      min-width: 80px;
    }

    .doc-info-buttons .btn {
      width: 100%;
      min-width: 0;
      padding: 3px 4px;
      font-size: 0.6rem;
    }
  }

  /* Column width adjustments for better content display */
  .table th:nth-child(1) {
    /* DATE RECEIVED */
    min-width: 90px;
  }

  .table th:nth-child(2) {
    /* REFERENCE NO. INCOMING */
    min-width: 120px;
  }

  .table th:nth-child(3) {
    /* OFFICE OF ORIGIN */
    min-width: 120px;
  }

  .table th:nth-child(4) {
    /* SUBJECT */
    min-width: 150px;
  }

  .table th:nth-child(5) {
    /* ACTION TAKEN */
    min-width: 100px;
  }

  .table th:nth-child(6) {
    /* REFERENCE NO. OUTGOING */
    min-width: 120px;
  }

  .table th:nth-child(7) {
    /* REMARKS/FINAL ACTION TAKEN */
    min-width: 140px;
  }

  .table th:nth-child(8) {
    /* DOC INFO */
    min-width: 100px;
  }

  .table th:nth-child(9) {
    /* Delete button column */
    min-width: 40px;
  }

  /* Ensure DataTable scroll works properly */
  .dataTables_scrollHead {
    overflow: hidden !important;
  }

  .dataTables_scrollHeadInner {
    width: 100% !important;
  }

  .dataTables_scrollHeadInner table {
    width: 100% !important;
  }

  /* Make sure the sticky header works */
  .dataTables_scrollHead {
    position: sticky;
    top: 0;
    z-index: 10;
  }

  /* Add file upload styles */
  .custom-file-label {
    text-transform: none !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .custom-file-input:focus~.custom-file-label {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
  }

  .custom-file-input.is-invalid~.custom-file-label {
    border-color: #dc3545;
  }

  /* Current file display */
  #currentFileContainer a {
    text-decoration: none;
    color: var(--primary-blue);
    font-weight: 500;
  }

  #currentFileContainer a:hover {
    text-decoration: underline;
    color: var(--primary-dark-blue);
  }

  /* File icon in alerts */
  .alert-info .fa-paperclip {
    color: var(--primary-blue);
  }

  /* Responsive adjustments for file upload */
  @media (max-width: 768px) {
    .custom-file-label {
      font-size: 0.85rem;
    }

    .custom-file-input {
      height: calc(1.5em + 0.75rem + 2px);
    }
  }

  @media (max-width: 576px) {
    .custom-file-label {
      font-size: 0.8rem;
    }

    #currentFileContainer .alert {
      font-size: 0.8rem;
      padding: 8px 12px;
    }
  }

  /* Edit Subject Modal specific styles */
  #editSubjectModal .modal-dialog {
    max-width: 500px;
  }

  #editSubjectModal textarea {
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
  }

  /* Make subject text uppercase in edit modal */
  #editSubject {
    text-transform: uppercase;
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