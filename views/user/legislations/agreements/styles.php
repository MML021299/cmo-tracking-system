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

  /* ========== UPPERCASE STYLES FOR AGREEMENTS PAGE ========== */
  /* Uppercase all text in the Agreements page */
  .content-area,
  .content-area * {
    text-transform: uppercase !important;
  }

  /* Allow text inputs and textareas to show uppercase text */
  .content-area input[type="text"],
  .content-area input[type="search"],
  .content-area textarea,
  .content-area .form-control:not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  /* Keep placeholder text normal case */
  .content-area input::placeholder,
  .content-area textarea::placeholder,
  .content-area .form-control::placeholder {
    text-transform: none !important;
  }

  /* Keep button text normal case */
  .content-area .btn {
    text-transform: none !important;
  }

  /* Keep file upload label normal case */
  .content-area .custom-file-label {
    text-transform: none !important;
  }

  /* Ensure modal content is also uppercase */
  .modal-body,
  .modal-header,
  .modal-footer,
  .modal-title,
  .modal-body *:not(.btn):not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  /* Allow modal inputs to show uppercase text */
  .modal-body input[type="text"],
  .modal-body textarea,
  .modal-body .form-control:not(.custom-file-label) {
    text-transform: uppercase !important;
  }

  /* Keep modal placeholder text normal case */
  .modal-body input::placeholder,
  .modal-body textarea::placeholder,
  .modal-body .form-control::placeholder {
    text-transform: none !important;
  }

  /* DataTable specific uppercase */
  #agreementsTable th,
  #agreementsTable td {
    text-transform: uppercase !important;
  }

  #agreementsTable_info,
  #agreementsTable_paginate {
    display: none;
  }

  /* Make sure delete confirmation modal text is uppercase */
  #deleteConfirmModal .modal-body *:not(.btn) {
    text-transform: uppercase !important;
  }

  /* Exclude file links from uppercase (keep PDF filenames as is) */
  .content-area a[href*=".pdf"],
  .modal-body a[href*=".pdf"] {
    text-transform: none !important;
    font-family: monospace !important;
  }

  /* Keep validation messages normal case */
  .invalid-feedback {
    text-transform: none !important;
  }

  /* Keep the search input placeholder normal case */
  .dataTables_filter input::placeholder {
    text-transform: none !important;
  }

  /* Keep year filter select options normal case */
  .year-filter-select,
  .year-filter-select option,
  .category-filter-select,
  .category-filter-select option {
    text-transform: none !important;
  }

  /* Keep action button text normal case */
  .action-buttons .btn {
    text-transform: none !important;
  }

  /* Ensure DataTable pagination and info text are uppercase */
  .dataTables_info,
  .dataTables_paginate .paginate_button {
    text-transform: uppercase !important;
  }

  /* Keep select dropdown options normal case */
  select option {
    text-transform: none !important;
  }

  /* Ensure toast notifications are uppercase */
  .alert[style*="position: fixed"] {
    text-transform: uppercase !important;
  }

  /* Keep small helper text normal case */
  small,
  .form-text {
    text-transform: none !important;
  }

  /* For readonly datepicker inputs - also uppercase */
  input[readonly].fc-datepicker,
  input[readonly].fc-datepicker-edit {
    text-transform: uppercase !important;
  }

  /* Keep dropdown button text normal case */
  .dropdown-toggle {
    text-transform: none !important;
  }

  /* Keep modal close button (×) normal case */
  .close {
    text-transform: none !important;
  }

  /* Ensure datepicker calendar text is normal case */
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

  /* ========== TOGGLE SWITCH ========== */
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
    height: 20px;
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
  }

  .toggle-slider:before {
    position: absolute;
    content: "";
    height: 14px;
    width: 14px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
  }

  input:checked+.toggle-slider {
    background-color: var(--primary-green);
    box-shadow: 0 0 6px rgba(40, 167, 69, 0.4);
  }

  input:checked+.toggle-slider:before {
    transform: translateX(16px);
    background-color: white;
  }

  .toggle-slider:hover {
    background-color: #b0b0b0;
  }

  input:checked+.toggle-slider:hover {
    background-color: var(--primary-dark-green);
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

  /* ========== DELETE/RESTORE MODAL STYLES ========== */
  .action-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
  }

  /* Delete action styles */
  .delete-action-icon {
    background: rgba(220, 53, 69, 0.1);
    animation: pulseWarning 2s infinite;
  }

  .delete-action-icon i {
    color: #dc3545;
  }

  /* Restore action styles */
  .restore-action-icon {
    background: rgba(40, 167, 69, 0.1);
    animation: pulseSuccess 2s infinite;
  }

  .restore-action-icon i {
    color: var(--primary-green);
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

  /* Restore icon animation keyframes */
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

  /* Action text styles */
  .action-text {
    font-size: 1.25rem;
    font-weight: 600;
  }

  .delete-action-text {
    color: #dc3545;
  }

  .restore-action-text {
    color: var(--primary-green);
  }

  /* Item details styles */
  .item-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    margin-top: 20px;
  }

  .delete-item-details {
    border-left: 3px solid #dc3545;
  }

  .restore-item-details {
    border-left: 3px solid var(--primary-green);
  }

  /* FIXED: Ensure these classes are NOT hidden */
  .agreement-detail {
    font-size: 1.1rem;
    word-break: break-word;
    color: #495057;
    font-weight: 600;
    display: block !important;
    /* Force display */
    display: -webkit-box !important;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .item-comments {
    font-size: 1rem;
    line-height: 1.4;
    color: #495057;
    display: block !important;
    /* Force display */
    display: -webkit-box !important;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Comments preview styling */
  .comments-preview {
    cursor: help;
    display: inline-block;
    max-width: 100%;
  }

  .comments-preview:hover {
    text-decoration: underline dotted;
  }

  /* Deleted row styles */
  .table tbody tr.deleted-row {
    background-color: rgba(220, 53, 69, 0.05);
    opacity: 0.8;
  }

  .table tbody tr.deleted-row:hover {
    background-color: rgba(220, 53, 69, 0.1);
    opacity: 1;
  }

  /* Update existing delete modal styles to use new classes */
  #deleteConfirmModal .btn-danger,
  #deleteConfirmModal .btn-success {
    border: none;
    color: white;
  }

  #deleteConfirmModal .btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
  }

  #deleteConfirmModal .btn-success {
    background: linear-gradient(135deg, var(--primary-green), var(--primary-dark-green));
  }

  #deleteConfirmModal .btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #bd2130);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
  }

  #deleteConfirmModal .btn-success:hover {
    background: linear-gradient(135deg, var(--primary-dark-green), #155724);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
  }

  /* Button active states */
  #deleteConfirmModal .btn:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  }

  /* Button disabled states */
  #deleteConfirmModal .btn:disabled {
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

  /* ========== FIX FOR DATATABLE ALIGNMENT ========== */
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
  #agreementsTable {
    table-layout: fixed !important;
    width: 100% !important;
    border-collapse: separate;
    border-spacing: 0;
  }

  #agreementsTable thead th,
  #agreementsTable tbody td {
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  /* Fixed column widths for better alignment - UPDATED FOR 2-LINE HEADERS */
  #agreementsTable th:nth-child(1),
  #agreementsTable td:nth-child(1) {
    width: 250px !important;
    min-width: 250px !important;
    max-width: 250px !important;
  }

  #agreementsTable th:nth-child(2),
  #agreementsTable td:nth-child(2) {
    width: 200px !important;
    min-width: 200px !important;
    max-width: 200px !important;
  }

  #agreementsTable th:nth-child(3),
  #agreementsTable td:nth-child(3) {
    width: 120px !important;
    min-width: 120px !important;
    max-width: 120px !important;
  }

  #agreementsTable th:nth-child(4),
  #agreementsTable td:nth-child(4) {
    width: 200px !important;
    min-width: 200px !important;
    max-width: 200px !important;
  }

  /* ========== UPDATED DATATABLE STYLES ========== */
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

  .table th.sorting,
  .table th.sorting_asc,
  .table th.sorting_desc,
  .table th.sorting_disabled {
    background-image: none !important;
    cursor: default !important;
    padding-right: 0 !important;
  }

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

  .table-striped tbody tr:nth-of-type(odd) {
    background-color: white;
  }

  /* FIX: Center all table cells */
  .table td {
    padding: 12px 5px;
    vertical-align: middle;
    border-color: #e9ecef;
    text-align: center !important;
    /* FORCE center alignment */
    border-top: none;
    font-size: 0.85rem;
    box-sizing: border-box;
  }

  /* Ensure all cells in the agreements table are centered */
  #agreementsTable td {
    text-align: center !important;
    vertical-align: middle !important;
  }

  /* Ensure the action buttons container is also centered */
  #agreementsTable td .action-buttons {
    display: flex;
    justify-content: center !important;
    align-items: center !important;
    margin: 0 auto;
  }

  .table th {
    text-align: center;
    vertical-align: middle !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
  }

  /* Ensure DataTable scroll works properly */
  .dataTables_scrollHead {
    overflow: hidden !important;
    position: sticky;
    top: 0;
    z-index: 10;
  }

  .dataTables_scrollHeadInner {
    width: 100% !important;
  }

  .dataTables_scrollHeadInner table {
    width: 100% !important;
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

  /* Year Filter Dropdown Styles */
  .year-filter-container,
  .category-filter-container {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .year-filter-label,
  .category-filter-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0;
    white-space: nowrap;
  }

  .year-filter-select,
  .category-filter-select {
    min-width: 150px;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    padding: 8px 12px;
    background-color: white;
    transition: all 0.15s ease-in-out;
  }

  .year-filter-select:focus,
  .category-filter-select:focus {
    border-color: var(--primary-blue);
    box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    outline: none;
  }

  /* Action buttons styling - Center aligned */
  .action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    justify-content: center !important;
    /* Force center */
    align-items: center !important;
    /* Force center */
    min-width: 120px;
    margin: 0 auto;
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

  /* Delete button (red for normal delete) */
  .btn-delete {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
  }

  .btn-delete:hover {
    background-color: #c82333;
    border-color: #bd2130;
  }

  /* UPDATED: Restore button in table - using same green as other buttons */
  .btn-delete[data-deleted="1"] {
    background-color: var(--primary-green);
    border-color: var(--primary-green);
    color: white;
  }

  .btn-delete[data-deleted="1"]:hover {
    background-color: var(--primary-dark-green);
    border-color: var(--primary-dark-green);
  }

  .btn-delete[data-deleted="1"] i {
    color: white;
  }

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
    flex-wrap: wrap;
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

  /* Delete Confirmation Modal Styles - UPDATED with animation */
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

  /* Increase gap between buttons */
  #deleteConfirmModal .modal-footer .d-flex {
    gap: 12px;
  }

  /* Reduce icon size slightly */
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

  #deleteConfirmModal .btn-danger:disabled {
    background: #dc3545;
    opacity: 0.65;
    transform: none;
    box-shadow: none;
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

  #agreementsTable_length,
  #agreementsTable_filter {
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

  /* ========== MODAL LAYOUT UPDATES ========== */
  /* Make modal wider for better horizontal alignment */
  .modal-xl-custom {
    max-width: 900px;
    /* Reduced from 1200px to fit screen better */
    width: 95%;
    /* Use percentage for responsiveness */
  }

  /* Adjust form row spacing for better alignment */
  .modal-body .form-row {
    margin-bottom: 1rem;
  }

  /* Ensure labels and inputs align properly */
  .modal-body .col-md-6,
  .modal-body .col-sm-12 {
    margin-bottom: 0.5rem;
  }

  /* Make sure all form groups have consistent height */
  .modal-body .form-group {
    display: flex;
    flex-direction: column;
    height: 100%;
  }

  /* Adjust textarea height to match other inputs */
  .modal-body textarea.form-control {
    min-height: 38px;
    resize: vertical;
  }

  /* Status input specific styling */
  .status-input {
    text-transform: uppercase;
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

    .year-filter-select,
    .category-filter-select {
      min-width: 140px;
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

    .year-filter-select,
    .category-filter-select {
      min-width: 130px;
    }

    .year-filter-label,
    .category-filter-label {
      font-size: 0.9rem;
    }

    /* Adjust column widths for medium screens */
    #agreementsTable th:nth-child(1),
    #agreementsTable td:nth-child(1) {
      width: 200px !important;
      min-width: 200px !important;
      max-width: 200px !important;
    }

    #agreementsTable th:nth-child(2),
    #agreementsTable td:nth-child(2) {
      width: 180px !important;
      min-width: 180px !important;
      max-width: 180px !important;
    }

    #agreementsTable th:nth-child(4),
    #agreementsTable td:nth-child(4) {
      width: 180px !important;
      min-width: 180px !important;
      max-width: 180px !important;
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
      min-width: 100px;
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
    #agreementsTable th:nth-child(1),
    #agreementsTable td:nth-child(1) {
      width: 180px !important;
      min-width: 180px !important;
      max-width: 180px !important;
    }

    #agreementsTable th:nth-child(2),
    #agreementsTable td:nth-child(2) {
      width: 160px !important;
      min-width: 160px !important;
      max-width: 160px !important;
    }

    #agreementsTable th:nth-child(3),
    #agreementsTable td:nth-child(3) {
      width: 100px !important;
      min-width: 100px !important;
      max-width: 100px !important;
    }

    #agreementsTable th:nth-child(4),
    #agreementsTable td:nth-child(4) {
      width: 160px !important;
      min-width: 160px !important;
      max-width: 160px !important;
    }

    /* Mobile responsive adjustments for filters */
    .year-filter-container,
    .category-filter-container {
      width: 100%;
      justify-content: space-between;
      margin-bottom: 10px;
    }

    .year-filter-select,
    .category-filter-select {
      min-width: 180px;
      flex-grow: 1;
      max-width: 200px;
    }

    .year-filter-label,
    .category-filter-label {
      min-width: 100px;
      text-align: left;
    }

    /* Mobile responsive adjustments for toggle */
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

    .deleted-toggle-container {
      margin-left: 0 !important;
      margin-top: 10px;
      order: 3;
      width: 100%;
    }

    .deleted-toggle-container .form-check {
      justify-content: center;
    }

    .dataTables_header_left {
      flex-wrap: wrap;
      width: 100%;
    }

    .dataTables_filter {
      width: 100%;
      margin-bottom: 15px !important;
    }

    .dataTables_filter input {
      width: 100%;
      max-width: 300px;
    }

    /* Responsive adjustments for modal buttons */
    #deleteConfirmModal .modal-footer .d-flex {
      flex-direction: column;
      gap: 12px;
    }

    #deleteConfirmModal .btn {
      width: 100%;
      padding: 14px 20px;
    }

    .action-icon {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .action-icon i {
      font-size: 2rem;
    }

    .action-text {
      font-size: 1.1rem;
    }

    .agreement-detail {
      font-size: 1rem;
    }

    .item-comments {
      font-size: 0.9rem;
    }

    /* Mobile responsive adjustments for uppercase */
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

    /* Adjust modal for mobile */
    .modal-dialog.modal-lg,
    .modal-dialog.modal-xl-custom {
      margin: 10px;
      max-width: calc(100% - 20px);
    }

    /* Adjust animations for mobile */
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

    @keyframes pulseSuccess {
      0% {
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
      }

      70% {
        box-shadow: 0 0 0 8px rgba(40, 167, 69, 0);
      }

      100% {
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
      }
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

    .table th,
    .table td {
      padding: 8px 5px;
      font-size: 0.8rem;
    }

    .btn-sm {
      padding: 3px 6px;
      font-size: 0.7rem;
      margin: 1px;
    }

    /* Stack buttons vertically on very small screens */
    .action-buttons {
      flex-direction: column;
      gap: 4px;
      min-width: 90px;
    }

    .action-buttons .btn {
      width: 100%;
      min-width: 0;
      justify-content: center;
      padding: 4px 6px;
      font-size: 0.75rem;
    }

    .action-buttons .btn i {
      font-size: 0.65rem;
    }

    /* Further adjust column widths for small screens */
    #agreementsTable th:nth-child(1),
    #agreementsTable td:nth-child(1) {
      width: 150px !important;
      min-width: 150px !important;
      max-width: 150px !important;
    }

    #agreementsTable th:nth-child(2),
    #agreementsTable td:nth-child(2) {
      width: 140px !important;
      min-width: 140px !important;
      max-width: 140px !important;
    }

    #agreementsTable th:nth-child(3),
    #agreementsTable td:nth-child(3) {
      width: 90px !important;
      min-width: 90px !important;
      max-width: 90px !important;
    }

    #agreementsTable th:nth-child(4),
    #agreementsTable td:nth-child(4) {
      width: 140px !important;
      min-width: 140px !important;
      max-width: 140px !important;
    }

    .year-filter-select,
    .category-filter-select {
      width: 100%;
      max-width: none;
      min-width: auto;
    }

    .year-filter-container,
    .category-filter-container {
      flex-direction: column;
      align-items: flex-start;
      gap: 5px;
    }

    .year-filter-label,
    .category-filter-label {
      min-width: auto;
      width: 100%;
    }

    .file-indicator {
      font-size: 0.7rem;
    }

    .file-indicator i {
      font-size: 0.6rem;
    }

    /* Mobile responsive styles for delete modal */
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

    .action-text {
      font-size: 1.1rem;
    }

    .agreement-detail {
      font-size: 1rem;
    }

    .item-comments {
      font-size: 0.9rem;
    }

    /* Mobile adjustments for delete icon */
    .action-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 12px;
    }

    .action-icon i {
      font-size: 1.5rem;
    }

    /* Mobile responsive adjustments for uppercase */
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

    /* Stack form rows on mobile */
    .modal-body .col-md-6 {
      margin-bottom: 1rem;
    }
  }

  /* Adjust for landscape orientation on mobile */
  @media (max-height: 500px) and (orientation: landscape) {
    .action-icon {
      width: 50px;
      height: 50px;
      margin-bottom: 10px;
    }

    .action-icon i {
      font-size: 1.5rem;
    }
  }

  /* Edit Modal Height Control */
  #editAgreementModal .modal-body {
    max-height: calc(90vh - 150px);
    /* Adjust based on screen height */
    overflow-y: auto;
    padding: 15px 20px;
  }

  /* Reduce spacing in edit modal */
  #editAgreementModal .form-group {
    margin-bottom: 0.75rem;
  }

  #editAgreementModal .form-row {
    margin-bottom: 0.5rem;
  }

  /* Make file upload section more compact */
  #editAgreementModal .custom-file {
    margin-bottom: 0.5rem;
  }

  /* Current file container styling */
  #currentFileContainer .alert {
    padding: 8px 12px;
    margin-bottom: 8px;
    font-size: 0.85rem;
  }

  /* Smaller modal footer */
  #editAgreementModal .modal-footer {
    padding: 10px 15px;
  }

  /* Smaller buttons in edit modal */
  #editAgreementModal .btn {
    padding: 6px 12px;
    font-size: 0.875rem;
  }

  /* Adjust textarea height */
  #editAgreementModal textarea.form-control {
    min-height: 50px;
    resize: vertical;
  }

  /* Mobile adjustments for edit modal */
  @media (max-width: 768px) {
    #editAgreementModal .modal-body {
      max-height: calc(85vh - 120px);
      padding: 12px 15px;
    }

    #editAgreementModal .form-group {
      margin-bottom: 0.5rem;
    }

    #editAgreementModal .form-row {
      margin-bottom: 0.25rem;
    }
  }
</style>