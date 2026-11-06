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

  .content-area input[type="search"] {
    text-transform: uppercase !important;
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

  /* Fix navbar for mobile - SIMPLIFIED VERSION */
  /* All dropdown styling has been moved to navbar.php */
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

  /* Style for deleted rows */
  .table tbody tr[data-deleted="1"] {
    background-color: rgba(220, 53, 69, 0.05);
    opacity: 0.7;
    transition: all 0.4s ease;
  }

  .table tbody tr[data-deleted="1"]:hover {
    background-color: rgba(220, 53, 69, 0.08);
  }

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

  #incomingCommunicationTable_info,
  #incomingCommunicationTable_paginate {
    display: none;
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

  .btn-restore {
    background-color: #20c997;
    border-color: #20c997;
    color: white;
  }

  .btn-restore:hover {
    background-color: #1ba87e;
    border-color: #199d76;
  }

  /* Export Dropdown Container and Styling */
  .export-dropdown-container {
    position: relative;
    display: inline-block;
  }

  .export-dropdown {
    display: inline-block;
  }

  .btn-export {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    padding: 6px 12px;
    font-size: 0.875rem;
    height: 32px;
    border-radius: 4px;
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

  .export-dropdown .dropdown-menu {
    position: absolute;
    top: 100%;
    left: auto;
    right: 0;
    min-width: 120px;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 4px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.175);
    padding: 5px 0;
    margin-top: 2px;
    z-index: 1000;
    display: none;
    animation: fadeIn 0.15s ease-out;
  }

  .export-dropdown .dropdown-menu.show {
    display: block;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-5px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .export-dropdown .dropdown-item {
    padding: 8px 15px;
    font-size: 0.875rem;
    color: #495057;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    clear: both;
    white-space: nowrap;
    background-color: transparent;
    border: 0;
    width: 100%;
  }

  .export-dropdown .dropdown-item:hover {
    background-color: #f8f9fa;
    color: #212529;
    text-decoration: none;
  }

  .export-dropdown .dropdown-item i {
    width: 20px;
    text-align: center;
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

  /* UPDATED: Toggle Switch Styles - SMALLER VERSION */
  .deleted-toggle-container {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-right: 10px;
    padding: 6px 10px;
    background-color: #f8f9fa;
    border-radius: 4px;
    border: 1px solid #dee2e6;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    height: 32px;
    /* Match button height */
    box-sizing: border-box;
  }

  .deleted-toggle-container:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  .deleted-toggle-container.loading {
    background-color: #e9ecef;
    border-color: #adb5bd;
  }

  .toggle-switch {
    position: relative;
    display: inline-block;
    width: 36px;
    /* Reduced from 50px */
    height: 20px;
    /* Reduced from 24px */
  }

  .toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
  }

  .toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 20px;
    /* Reduced from 34px */
  }

  .toggle-slider:before {
    position: absolute;
    content: "";
    height: 14px;
    /* Reduced from 16px */
    width: 14px;
    /* Reduced from 16px */
    left: 3px;
    /* Reduced from 4px */
    bottom: 3px;
    /* Reduced from 4px */
    background-color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
  }

  input:checked+.toggle-slider {
    background-color: #28a745;
    box-shadow: 0 0 6px rgba(40, 167, 69, 0.4);
  }

  input:checked+.toggle-slider:before {
    transform: translateX(16px);
    /* Adjusted for smaller width */
    background-color: white;
  }

  .toggle-slider:hover {
    background-color: #b0b0b0;
  }

  input:checked+.toggle-slider:hover {
    background-color: #1e7e34;
  }

  /* Toggle Loading State */
  .toggle-switch.loading .toggle-slider {
    background-color: #6c757d;
    animation: togglePulse 1.5s infinite;
  }

  .toggle-switch.loading .toggle-slider:before {
    opacity: 0.7;
  }

  @keyframes togglePulse {
    0% {
      box-shadow: 0 0 0 0 rgba(108, 117, 125, 0.4);
    }

    70% {
      box-shadow: 0 0 0 4px rgba(108, 117, 125, 0);
    }

    100% {
      box-shadow: 0 0 0 0 rgba(108, 117, 125, 0);
    }
  }

  .toggle-label {
    font-size: 0.8rem;
    /* Reduced from 0.875rem */
    color: #495057;
    font-weight: 500;
    transition: color 0.3s ease;
    white-space: nowrap;
  }

  .deleted-toggle-container:hover .toggle-label {
    color: var(--primary-blue);
  }

  .deleted-toggle-container.loading .toggle-label {
    color: #6c757d;
  }

  /* Modal Custom Styles with Smooth Animations */
  /* Center modals on desktop */
  @media (min-width: 576px) {

    #createItemModal .modal-dialog,
    #updateItemModal .modal-dialog {
      display: flex;
      align-items: center;
      min-height: calc(100% - 1rem);
      margin: 0.5rem auto;
    }
  }

  @media (min-width: 768px) {

    #createItemModal .modal-dialog,
    #updateItemModal .modal-dialog {
      min-height: calc(100% - 3.5rem);
      margin: 1.75rem 1;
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

  /* Timepicker Custom Styles - FIXED */
  .timepicker-wrapper {
    position: relative;
    width: 100%;
  }

  .time-input {
    position: relative;
    width: 100%;
  }

  .timepicker-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: white;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    z-index: 1050;
    margin-top: -1px;
    display: none;
    max-height: 200px;
    overflow-y: auto;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
  }

  .timepicker-dropdown.show {
    display: block;
    animation: fadeIn 0.2s ease-out;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-5px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .timepicker-options {
    padding: 5px 0;
  }

  .timepicker-option {
    padding: 8px 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f8f9fa;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .timepicker-option:hover {
    background-color: #e9f2ff;
    color: var(--primary-blue);
  }

  .timepicker-option:last-child {
    border-bottom: none;
  }

  .timepicker-option.active {
    background-color: var(--primary-blue);
    color: white;
  }

  /* Time input with dropdown arrow */
  .time-input .form-control {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23495057' class='bi bi-clock' viewBox='0 0 16 16'%3E%3Cpath d='M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z'/%3E%3Cpath d='M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 16px;
    padding-right: 2.5rem;
    cursor: pointer;
  }

  /* Custom dropdown for Received/Created field */
  .custom-dropdown-wrapper {
    position: relative;
    width: 100%;
  }

  .custom-dropdown-input {
    width: 100%;
    padding-right: 2.5rem;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23495057' class='bi bi-chevron-down' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 16px 12px;
  }

  .custom-dropdown-options {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    background: white;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    z-index: 1050;
    margin-top: -1px;
    display: none;
    max-height: 200px;
    overflow-y: auto;
    border-top-left-radius: 0;
    border-top-right-radius: 0;
  }

  .custom-dropdown-options.show {
    display: block;
    animation: fadeIn 0.2s ease-out;
  }

  .custom-dropdown-option {
    padding: 8px 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f8f9fa;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .custom-dropdown-option:hover {
    background-color: #e9f2ff;
    color: var(--primary-blue);
  }

  .custom-dropdown-option:last-child {
    border-bottom: none;
  }

  .custom-dropdown-option.active {
    background-color: var(--primary-blue);
    color: white;
  }

  /* Animation keyframes */
  @keyframes fadeInDown {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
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

  .delete-item-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 20px;
    border-left: 3px solid #dc3545;
  }

  .delete-ref-code {
    font-size: 1.1rem;
    word-break: break-word;
    color: #495057;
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

  /* Restore Confirmation Modal Styles */
  .restore-icon {
    width: 80px;
    height: 80px;
    background: rgba(40, 167, 69, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    animation: pulseSuccess 2s infinite;
  }

  @keyframes pulseSuccess {
    0% {
      box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
    }

    70% {
      box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
    }

    100% {
      box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
  }

  .restore-item-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 20px;
    border-left: 3px solid #28a745;
  }

  .restore-ref-code {
    font-size: 1.1rem;
    word-break: break-word;
    color: #495057;
  }

  .restore-item-particular {
    font-size: 1rem;
    line-height: 1.4;
    color: #495057;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .restore-confirm-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #28a745;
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

    .delete-item-details,
    .restore-item-details {
      padding: 20px;
      margin-top: 25px;
    }

    .delete-confirm-text,
    .restore-confirm-text {
      font-size: 1.35rem;
    }

    .delete-icon,
    .restore-icon {
      width: 90px;
      height: 90px;
      margin-bottom: 25px;
    }

    .delete-icon i,
    .restore-icon i {
      font-size: 2.5rem;
    }
  }

  /* Desktop large screens for delete modal */
  @media (min-width: 992px) {

    #deleteConfirmModal .modal-dialog,
    #restoreConfirmModal .modal-dialog {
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

    #deleteConfirmModal .modal-dialog,
    #restoreConfirmModal .modal-dialog {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    #deleteConfirmModal .modal-content,
    #restoreConfirmModal .modal-content {
      border-radius: 12px;
    }

    #deleteConfirmModal .modal-header,
    #restoreConfirmModal .modal-header {
      padding: 15px;
    }

    #deleteConfirmModal .modal-body,
    #restoreConfirmModal .modal-body {
      padding: 20px 15px;
    }

    #deleteConfirmModal .modal-footer,
    #restoreConfirmModal .modal-footer {
      padding: 15px;
    }

    .delete-icon,
    .restore-icon {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .delete-icon i,
    .restore-icon i {
      font-size: 2rem;
    }

    .delete-confirm-text,
    .restore-confirm-text {
      font-size: 1.1rem;
      margin-bottom: 10px;
    }

    .delete-item-details,
    .restore-item-details {
      padding: 12px;
      margin-top: 15px;
    }

    .delete-ref-code,
    .restore-ref-code {
      font-size: 0.95rem;
    }

    .delete-item-particular,
    .restore-item-particular {
      font-size: 0.9rem;
      -webkit-line-clamp: 2;
    }

    .modal-title-text {
      font-size: 0.95rem;
    }

    /* Stack buttons vertically on mobile */
    #deleteConfirmModal .modal-footer .d-flex,
    #restoreConfirmModal .modal-footer .d-flex {
      flex-direction: column;
      gap: 10px !important;
    }

    #deleteConfirmModal .modal-footer .btn,
    #restoreConfirmModal .modal-footer .btn {
      width: 100%;
      margin: 0;
      padding: 12px;
    }
  }

  @media (max-width: 575.98px) {

    #deleteConfirmModal .modal-dialog,
    #restoreConfirmModal .modal-dialog {
      margin: 5px;
      max-width: calc(100% - 10px);
    }

    #deleteConfirmModal .modal-header,
    #restoreConfirmModal .modal-header {
      padding: 12px 15px;
    }

    #deleteConfirmModal .modal-body,
    #restoreConfirmModal .modal-body {
      padding: 15px 12px;
    }

    #deleteConfirmModal .modal-footer,
    #restoreConfirmModal .modal-footer {
      padding: 12px;
    }

    .delete-icon,
    .restore-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 12px;
    }

    .delete-icon i,
    .restore-icon i {
      font-size: 1.5rem;
    }

    .delete-confirm-text,
    .restore-confirm-text {
      font-size: 1rem;
      line-height: 1.3;
    }

    .delete-item-details,
    .restore-item-details {
      padding: 10px;
      margin-top: 12px;
      border-left-width: 2px;
    }

    .delete-ref-code,
    .restore-ref-code {
      font-size: 0.9rem;
    }

    .delete-item-particular,
    .restore-item-particular {
      font-size: 0.85rem;
      -webkit-line-clamp: 2;
    }

    /* Adjust button text size */
    #deleteConfirmModal .modal-footer .btn .btn-text,
    #restoreConfirmModal .modal-footer .btn .btn-text {
      font-size: 0.95rem;
    }

    #deleteConfirmModal .modal-footer .btn i,
    #restoreConfirmModal .modal-footer .btn i {
      font-size: 0.85rem;
    }
  }

  /* Adjust for landscape orientation on mobile */
  @media (max-height: 500px) and (orientation: landscape) {

    #deleteConfirmModal .modal-dialog,
    #restoreConfirmModal .modal-dialog {
      max-height: 90vh;
      overflow-y: auto;
    }

    .delete-icon,
    .restore-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 10px;
    }

    .delete-icon i,
    .restore-icon i {
      font-size: 1.5rem;
    }

    .delete-confirm-text,
    .restore-confirm-text {
      font-size: 1rem;
      margin-bottom: 10px;
    }

    .delete-item-details,
    .restore-item-details {
      margin-top: 15px;
      padding: 10px;
    }

    .modal-body {
      padding: 15px !important;
    }
  }

  /* Touch-friendly delete button in table */
  @media (max-width: 768px) {

    .btn-delete,
    .btn-restore {
      padding: 8px 12px !important;
      min-width: 44px !important;
      min-height: 44px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    .btn-delete i,
    .btn-restore i {
      margin: 0 !important;
    }
  }

  /* Scrollbar styling for timepicker */
  .timepicker-dropdown::-webkit-scrollbar {
    width: 6px;
  }

  .timepicker-dropdown::-webkit-scrollbar-track {
    background: #f8f9fa;
    border-radius: 3px;
  }

  .timepicker-dropdown::-webkit-scrollbar-thumb {
    background: #ced4da;
    border-radius: 3px;
  }

  .timepicker-dropdown::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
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

    /* Export dropdown mobile adjustments */
    .export-dropdown-container {
      width: 100%;
      margin-top: 10px;
    }

    .btn-export {
      width: 100%;
      justify-content: center;
    }

    .export-dropdown .dropdown-menu {
      position: absolute;
      left: 0;
      right: auto;
      width: 100%;
      margin-top: 2px;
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

    /* Toggle switch mobile adjustments - UPDATED */
    .deleted-toggle-container {
      order: -1;
      margin-bottom: 10px;
      width: auto;
      justify-content: flex-start;
      padding: 4px 8px;
      height: 30px;
    }

    .toggle-switch {
      width: 32px;
      height: 18px;
    }

    .toggle-slider:before {
      height: 12px;
      width: 12px;
      left: 3px;
      bottom: 3px;
    }

    input:checked+.toggle-slider:before {
      transform: translateX(14px);
    }

    .toggle-label {
      font-size: 0.75rem;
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

    .timepicker-dropdown {
      position: fixed !important;
      top: 50% !important;
      left: 50% !important;
      transform: translate(-50%, -50%) !important;
      width: 90% !important;
      max-width: 250px !important;
      max-height: 300px !important;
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

    /* Export dropdown mobile styles */
    .dataTables_header_right {
      flex-direction: column;
      width: 100%;
    }

    .export-dropdown .dropdown-menu {
      position: static !important;
      transform: none !important;
      width: 100%;
      margin-top: 5px;
      box-shadow: none;
      border: 1px solid #dee2e6;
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
    gap: 10px;
  }

  .dataTables_header_left {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .dataTables_header_right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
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
    padding: 6px 12px;
    font-size: 0.875rem;
    height: 32px;
    border-radius: 4px;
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

  .btn-success {
    background-color: #28a745;
    border-color: #28a745;
    color: white;
  }

  .btn-success:hover {
    background-color: #218838;
    border-color: #1e7e34;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
  }

  .btn-success:disabled {
    background-color: #28a745;
    border-color: #28a745;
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

  #incomingCommunicationTable_length,
  #incomingCommunicationTable_filter {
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

  /* Comment modal styles */
  #commentModal .modal-dialog {
    max-width: 500px;
  }

  #fullCommentText {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.5;
  }

  /* Uppercase input styles for update modal */
  #updateItemModal input.form-control,
  #updateItemModal textarea.form-control {
    text-transform: uppercase;
  }

  /* Make date and time fields exempt from uppercase */
  #updateDateReceived,
  #updateTimeReceived,
  #updateReceivedCreated {
    text-transform: uppercase;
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

  /* Table Loading Overlay */
  .table-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.85);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    border-radius: 8px;
  }

  .table-loading-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  .table-loading-spinner {
    width: 40px;
    height: 40px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid var(--primary-blue);
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-bottom: 15px;
  }

  @keyframes spin {
    0% {
      transform: rotate(0deg);
    }

    100% {
      transform: rotate(360deg);
    }
  }

  .table-loading-text {
    font-size: 14px;
    color: #495057;
    font-weight: 500;
    margin-top: 10px;
  }

  /* Table Row Animations */
  .table-fade-in {
    animation: fadeInRow 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    opacity: 0;
    transform: translateY(10px);
  }

  @keyframes fadeInRow {
    from {
      opacity: 0;
      transform: translateY(10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .table-fade-out {
    animation: fadeOutRow 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
  }

  @keyframes fadeOutRow {
    from {
      opacity: 1;
      transform: translateY(0);
    }

    to {
      opacity: 0;
      transform: translateY(-10px);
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
        rgba(44, 128, 255, 0.1) 0%,
        rgba(44, 128, 255, 0.2) 50%,
        rgba(44, 128, 255, 0.1) 100%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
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
    /* TIME RECEIVED/TRANSMITTED */
    min-width: 150px;
  }

  .table th:nth-child(3) {
    /* RECEIVED/CREATED */
    min-width: 120px;
  }

  .table th:nth-child(4) {
    /* REFERENCE CODE */
    min-width: 100px;
  }

  .table th:nth-child(5) {
    /* DOCUMENT TYPE */
    min-width: 80px;
  }

  .table th:nth-child(6) {
    /* OFFICE */
    min-width: 80px;
  }

  .table th:nth-child(7) {
    /* PARTICULAR */
    min-width: 150px;
  }

  .table td:nth-child(7) {
    /* PARTICULAR */
    text-align: left;
  }

  .table th:nth-child(8) {
    /* FILE COPY */
    min-width: 60px;
  }

  .table th:nth-child(9) {
    /* ACTION TAKEN */
    min-width: 100px;
  }

  .table th:nth-child(10) {
    /* DOC INFO */
    min-width: 100px;
  }

  .table th:nth-child(11) {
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

  /* Ensure DataTable doesn't break the layout */
  .dataTables_wrapper .dataTables_scrollHead .dataTables_scrollHeadInner,
  .dataTables_wrapper .dataTables_scrollHead .dataTables_scrollHeadInner table {
    width: 100% !important;
  }

  /* Fix for DataTable header alignment */
  table.dataTable thead th,
  table.dataTable thead td {
    position: relative;
    border: none;
  }

  /* DataTable processing animation */
  .dataTables_wrapper .dataTables_processing {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    margin-left: -50%;
    margin-top: -25px;
    padding-top: 20px;
    text-align: center;
    font-size: 1.2em;
    background-color: rgba(255, 255, 255, 0.9);
    z-index: 100;
    border-radius: 8px;
    display: none;
  }

  /* Export Modal Styles */
  #exportModal .modal-dialog {
    max-width: 450px;
  }

  #exportModal .modal-header {
    background: linear-gradient(135deg, #007bff);
  }

  #exportModal .modal-header .close {
    color: white;
  }

  #exportModal .alert-info {
    background-color: #e7f3ff;
    border-color: #b8daff;
    color: #004085;
    font-size: 0.85rem;
    padding: 10px 12px;
    border-radius: 6px;
  }

  #exportModal .alert-info i {
    color: #007bff;
  }

  #exportModal select.form-control {
    cursor: pointer;
  }

  #exportModal select.form-control.is-invalid {
    border-color: #dc3545;
  }

  #exportModal .invalid-feedback {
    display: none;
    font-size: 0.75rem;
  }

  #exportModal select.is-invalid~.invalid-feedback {
    display: block;
  }

  /* Export modal closing animation */
  #exportModal.fade.closing .modal-dialog {
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1),
      opacity 0.2s ease-out;
  }

  /* Datepicker for export modal */
  .fc-datepicker-export {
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

  /* ============================================ */
  /* COMMUNICATION FILES MODAL */
  /* ============================================ */
  .btn-files {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white;
  }

  .btn-files:hover {
    background-color: #138496;
    border-color: #117a8b;
    color: white;
  }

  .file-count-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.35);
    color: #fff;
    font-size: 0.65rem;
    padding: 0 5px;
    border-radius: 8px;
    margin-left: 3px;
    line-height: 1.4;
  }

  .file-count-badge:empty {
    display: none;
  }

  .files-item-summary {
    background: #f8f9fa;
    border-left: 3px solid var(--primary-blue);
    border-radius: 6px;
    padding: 12px 15px;
  }

  .upload-dropzone {
    border: 2px dashed #c9d3df;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #fafbfc;
  }

  .upload-dropzone:hover,
  .upload-dropzone.dragover {
    border-color: var(--primary-blue);
    background: #eef5ff;
  }

  .upload-dropzone.dragover {
    transform: scale(1.01);
  }

  .upload-progress {
    margin-top: 12px;
  }

  .upload-progress .progress {
    height: 10px;
    border-radius: 5px;
    background: #e9ecef;
  }

  .upload-progress .progress-bar {
    font-size: 0.7rem;
    line-height: 10px;
  }

  .upload-status-text {
    font-size: 0.8rem;
  }

  .files-list {
    max-height: 420px;
    overflow-y: auto;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 8px;
    background: #fff;
  }

  .files-grid {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .file-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    background: #fff;
    transition: all 0.15s ease;
  }

  .file-card:hover {
    background: #f8fbff;
    border-color: #cfe1ff;
    box-shadow: 0 2px 6px rgba(44, 128, 255, 0.08);
  }

  .file-icon-col {
    flex: 0 0 40px;
    text-align: center;
  }

  .file-info-col {
    flex: 1 1 auto;
    min-width: 0;
  }

  .file-name {
    font-weight: 600;
    font-size: 0.9rem;
    color: #212529;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .file-meta {
    font-size: 0.72rem;
    color: #6c757d;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .file-actions-col {
    flex: 0 0 auto;
    display: flex;
    gap: 4px;
  }

  .btn-xs {
    padding: 3px 7px;
    font-size: 0.75rem;
    border-radius: 4px;
    line-height: 1.2;
  }

  .files-empty-state i {
    color: #adb5bd;
  }

  /* Scrollbar for files list */
  .files-list::-webkit-scrollbar {
    width: 8px;
  }

  .files-list::-webkit-scrollbar-track {
    background: #f1f3f5;
    border-radius: 4px;
  }

  .files-list::-webkit-scrollbar-thumb {
    background: #c9d3df;
    border-radius: 4px;
  }

  .files-list::-webkit-scrollbar-thumb:hover {
    background: #a8b4c2;
  }

  /* Files modal mobile */
  @media (max-width: 576px) {
    .file-card {
      flex-wrap: wrap;
      padding: 8px 10px;
    }

    .file-meta {
      white-space: normal;
    }

    .file-actions-col {
      width: 100%;
      justify-content: flex-end;
      margin-top: 4px;
    }

    .file-name {
      font-size: 0.85rem;
    }
  }

  /* Files modal closing animation */
  #filesModal.fade.closing .modal-dialog {
    transform: translateY(-50px) scale(0.95);
    opacity: 0;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1),
      opacity 0.2s ease-out;
  }

  #filesModal .modal-dialog {
    display: flex;
    align-items: center;
    max-height: calc(100dvh - 2rem);
    margin: 1rem auto;
  }

  #filesModal .modal-content {
    display: flex;
    flex-direction: column;
    max-height: calc(100dvh - 2rem);
    overflow: hidden;
  }

  #filesModal .modal-header,
  #filesModal .modal-footer {
    flex: 0 0 auto;
  }

  #filesModal .modal-body {
    flex: 1 1 auto;
    overflow-y: auto;
    overflow-x: hidden;
    -webkit-overflow-scrolling: touch;
    min-height: 0;
  }

  #filesModal .modal-body::-webkit-scrollbar {
    width: 8px;
  }

  #filesModal .modal-body::-webkit-scrollbar-track {
    background: #f1f3f5;
    border-radius: 4px;
  }

  #filesModal .modal-body::-webkit-scrollbar-thumb {
    background: #c9d3df;
    border-radius: 4px;
  }

  #filesModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: #a8b4c2;
  }

  #filesModal .files-list {
    max-height: none;
    overflow-y: visible;
  }

  @media (max-width: 992px) {
    #filesModal .modal-dialog,
    #filesModal .modal-content {
      max-height: calc(100dvh - 1.5rem);
    }

    #filesModal .modal-dialog {
      margin: 0.75rem auto;
    }
  }

  @media (max-width: 576px) {
    #filesModal .modal-dialog {
      margin: 0.5rem;
      max-height: calc(100dvh - 1rem);
      max-width: calc(100% - 1rem);
    }

    #filesModal .modal-content {
      max-height: calc(100dvh - 1rem);
      border-radius: 10px;
    }

    #filesModal .modal-body {
      padding: 15px 12px;
    }

    #filesModal .modal-header,
    #filesModal .modal-footer {
      padding: 12px 15px;
    }
  }

  @media (max-height: 500px) and (orientation: landscape) {
    #filesModal .modal-dialog,
    #filesModal .modal-content {
      max-height: 95dvh;
    }

    #filesModal .modal-body {
      padding: 10px 12px;
    }
  }

  @supports not (max-height: 100dvh) {
    #filesModal .modal-dialog,
    #filesModal .modal-content {
      max-height: calc(100vh - 2rem);
    }

    @media (max-width: 576px) {

      #filesModal .modal-dialog,
      #filesModal .modal-content {
        max-height: calc(100vh - 1rem);
      }
    }
  }

  /* ============================================ */
  /* FILE CARD INLINE DELETE CONFIRMATION */
  /* ============================================ */
  .file-card.file-card-confirm {
    border-color: #f5c2c7;
    background: #fff5f5;
    box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.15);
    transition: all 0.2s ease;
  }

  .file-card.file-card-confirm .file-actions-col {
    display: none;
  }

  .file-confirm-inline {
    display: none;
    align-items: center;
    gap: 6px;
    flex: 0 0 auto;
    animation: fileConfirmFadeIn 0.2s ease-out;
  }

  .file-card.file-card-confirm .file-confirm-inline {
    display: flex;
  }

  .file-confirm-text {
    font-size: 0.78rem;
    color: #842029;
    font-weight: 600;
    white-space: nowrap;
    margin-right: 4px;
  }

  .file-confirm-inline .btn {
    padding: 3px 8px;
    font-size: 0.72rem;
    border-radius: 4px;
    line-height: 1.2;
    white-space: nowrap;
  }

  @keyframes fileConfirmFadeIn {
    from {
      opacity: 0;
      transform: translateX(6px);
    }

    to {
      opacity: 1;
      transform: translateX(0);
    }
  }

  @media (max-width: 576px) {
    .file-card.file-card-confirm {
      flex-wrap: wrap;
    }

    .file-card.file-card-confirm .file-confirm-inline {
      width: 100%;
      justify-content: flex-end;
      margin-top: 6px;
      flex-wrap: wrap;
    }

    .file-confirm-text {
      white-space: normal;
      flex: 1 1 auto;
      margin-right: 0;
    }
  }
</style>