<style>
  :root {
    --dash-primary: #2c80ff;
    --dash-primary-dark: #1a6ae0;
    --dash-text: #343a40;
    --dash-muted: #6c757d;
    --dash-subtle: #adb5bd;
    --dash-border: #e9ecef;
    --dash-bg-soft: #f8f9fa;
    --dash-radius: 14px;
    --dash-shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.05);
    --dash-shadow-md: 0 6px 20px rgba(0, 0, 0, 0.08);
    --dash-shadow-lg: 0 14px 34px rgba(44, 128, 255, 0.18);
  }

  .page-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: var(--dash-shadow-sm);
    margin-bottom: 20px;
  }

  .page-header h3 {
    color: var(--primary-blue);
    margin: 0;
    font-weight: 600;
  }

  .content-area {
    background: linear-gradient(180deg, #ffffff 0%, #fbfcfe 100%);
    padding: 24px;
    border-radius: var(--dash-radius);
    box-shadow: var(--dash-shadow-sm);
    min-height: 400px;
  }

  .processed-documents-section {
    margin-top: 4px;
  }

  .dashboard {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 22px 24px;
    margin-bottom: 22px;
    border-radius: var(--dash-radius);
    background:
      radial-gradient(circle at 100% 0%, rgba(44, 128, 255, 0.16), transparent 55%),
      linear-gradient(135deg, #f0f6ff 0%, #ffffff 60%);
    border: 1px solid rgba(44, 128, 255, 0.12);
    box-shadow: 0 4px 18px rgba(44, 128, 255, 0.07);
  }

  .dashboard-icon {
    flex: 0 0 auto;
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: grid;
    place-items: center;
    color: #fff;
    font-size: 22px;
    background: linear-gradient(135deg, var(--dash-primary) 0%, #6aa8ff 100%);
    box-shadow: 0 8px 20px rgba(44, 128, 255, 0.35);
    animation: dashPulse 3.5s ease-in-out infinite;
  }

  @keyframes dashPulse {

    0%,
    100% {
      transform: translateY(0) scale(1);
    }

    50% {
      transform: translateY(-2px) scale(1.03);
    }
  }

  .dashboard-text {
    flex: 1 1 auto;
    min-width: 0;
  }

  .processed-documents-heading {
    color: var(--dash-text);
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 4px;
    letter-spacing: -0.2px;
  }

  .processed-documents-description {
    color: var(--dash-muted);
    font-size: 13px;
    margin: 0;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
  }

  .filter-active-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
    color: var(--dash-primary-dark);
    background: rgba(44, 128, 255, 0.12);
    border: 1px solid rgba(44, 128, 255, 0.22);
  }

  .filter-active-badge i {
    font-size: 9px;
  }

  .dashboard-total {
    flex: 0 0 auto;
    text-align: right;
    padding-left: 18px;
    border-left: 1px solid var(--dash-border);
    display: flex;
    flex-direction: column;
    align-items: flex-end;
  }

  .dashboard-total .total-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--dash-subtle);
  }

  .dashboard-total .total-value {
    font-size: 26px;
    font-weight: 800;
    line-height: 1.1;
    color: var(--dash-primary);
    font-variant-numeric: tabular-nums;
  }

  .date-filter-card {
    background: var(--dash-bg-soft);
    border: 1px solid var(--dash-border);
    border-radius: 12px;
    padding: 20px 22px;
    margin-bottom: 28px;
    box-shadow: inset 0 1px 0 #fff;
  }

  .date-filter-card label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #495057;
    margin-bottom: 8px;
  }

  .date-filter-card label i {
    color: var(--dash-primary);
    font-size: 12px;
  }

  /* --- Datepicker field wrapper --- */
  .datepicker-field {
    position: relative;
    cursor: pointer;
  }

  .datepicker-field .form-control {
    height: 42px;
    font-size: 13px;
    border-radius: 9px;
    border: 1px solid #dfe3e8;
    background: #fff;
    color: #343a40;
    padding-right: 72px;
    cursor: pointer;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }

  .datepicker-field .form-control:focus {
    border-color: var(--dash-primary);
    box-shadow: 0 0 0 3px rgba(44, 128, 255, 0.15);
    outline: none;
  }

  .datepicker-field .form-control::placeholder {
    color: #b6bcc4;
  }

  .datepicker-trigger {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    border-radius: 7px;
    display: grid;
    place-items: center;
    font-size: 13px;
    color: var(--dash-primary);
    background: rgba(44, 128, 255, 0.1);
    pointer-events: none;
    transition: background 0.18s ease, transform 0.18s ease;
  }

  .datepicker-field:hover .datepicker-trigger {
    background: rgba(44, 128, 255, 0.18);
  }

  .datepicker-clear {
    position: absolute;
    top: 50%;
    right: 44px;
    transform: translateY(-50%) scale(0.8);
    width: 22px;
    height: 22px;
    border: none;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 9px;
    color: #6c757d;
    background: #eef1f4;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.15s ease, visibility 0.15s ease, background 0.15s ease, transform 0.15s ease;
    z-index: 2;
    padding: 0;
  }

  .datepicker-clear.is-visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(-50%) scale(1);
  }

  .datepicker-clear:hover {
    background: #e2e6ea;
    color: #212529;
  }

  .date-filter-actions {
    display: flex;
    align-items: flex-end;
    gap: 8px;
  }

  .date-filter-actions .btn {
    height: 42px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
    padding: 0 18px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.18s ease;
  }

  .date-filter-actions .btn-primary {
    background: linear-gradient(135deg, var(--dash-primary) 0%, #5a9bff 100%);
    border: none;
    box-shadow: 0 4px 12px rgba(44, 128, 255, 0.3);
  }

  .date-filter-actions .btn-primary:hover {
    background: linear-gradient(135deg, var(--dash-primary-dark) 0%, var(--dash-primary) 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(44, 128, 255, 0.4);
  }

  .date-filter-actions .btn-outline-secondary {
    border: 1px solid #ced4da;
    color: #495057;
    background: #fff;
  }

  .date-filter-actions .btn-outline-secondary:hover {
    background: #f1f3f5;
    border-color: #adb5bd;
    color: #212529;
  }

  #ui-datepicker-div.dash-datepicker {
    background: #ffffff;
    border: 1px solid var(--dash-border);
    border-radius: 12px;
    box-shadow: var(--dash-shadow-lg), 0 2px 6px rgba(0, 0, 0, 0.04);
    padding: 12px;
    font-family: inherit;
    z-index: 2000 !important;
    overflow: hidden;
  }

  /* Hide the default arrow/triangle */
  #ui-datepicker-div.dash-datepicker::before,
  #ui-datepicker-div.dash-datepicker::after {
    display: none;
  }

  .dash-datepicker .ui-datepicker-header {
    background: transparent;
    border: none;
    padding: 0 0 10px;
    margin-bottom: 6px;
    border-bottom: 1px solid #f0f2f5;
    position: relative;
  }

  .dash-datepicker .ui-datepicker-title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin: 0 34px;
  }

  .dash-datepicker .ui-datepicker-title select {
    appearance: none;
    -webkit-appearance: none;
    background: #f6f8fa url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'><path fill='%236c757d' d='M0 0l5 6 5-6z'/></svg>") no-repeat right 9px center;
    background-size: 8px;
    border: 1px solid #e2e6ea;
    border-radius: 7px;
    color: #343a40;
    font-size: 12px;
    font-weight: 600;
    padding: 6px 26px 6px 10px;
    margin: 0 2px;
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
    max-width: 110px;
  }

  .dash-datepicker .ui-datepicker-title select:hover {
    border-color: var(--dash-primary);
    background-color: #eef5ff;
  }

  .dash-datepicker .ui-datepicker-title select:focus {
    outline: none;
    border-color: var(--dash-primary);
    box-shadow: 0 0 0 2px rgba(44, 128, 255, 0.18);
  }

  .dash-datepicker .ui-datepicker-prev,
  .dash-datepicker .ui-datepicker-next {
    top: 2px;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: 1px solid transparent;
    background: transparent;
    cursor: pointer;
    display: grid;
    place-items: center;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
  }

  .dash-datepicker .ui-datepicker-prev {
    left: 0;
  }

  .dash-datepicker .ui-datepicker-next {
    right: 0;
  }

  .dash-datepicker .ui-datepicker-prev,
  .dash-datepicker .ui-datepicker-next {
    color: #495057;
  }

  .dash-datepicker .ui-datepicker-prev span,
  .dash-datepicker .ui-datepicker-next span {
    display: none;
  }

  .dash-datepicker .ui-datepicker-prev i,
  .dash-datepicker .ui-datepicker-next i {
    font-size: 11px;
    color: inherit;
  }

  .dash-datepicker .ui-datepicker-prev:hover,
  .dash-datepicker .ui-datepicker-next:hover {
    background: rgba(44, 128, 255, 0.1);
    border-color: rgba(44, 128, 255, 0.2);
    color: var(--dash-primary);
  }

  .dash-datepicker .ui-datepicker-prev.ui-state-disabled,
  .dash-datepicker .ui-datepicker-next.ui-state-disabled {
    opacity: 0.35;
    cursor: not-allowed;
    background: transparent;
    border-color: transparent;
  }

  .dash-datepicker table.ui-datepicker-calendar {
    border-collapse: separate;
    border-spacing: 2px;
    width: 100%;
    margin: 0;
  }

  .dash-datepicker .ui-datepicker-calendar thead th {
    background: transparent;
    border: none;
    color: var(--dash-subtle);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    padding: 6px 0;
    width: 34px;
  }

  .dash-datepicker .ui-datepicker-calendar tbody td {
    border: none;
    padding: 0;
    background: transparent;
  }

  .dash-datepicker .ui-datepicker-calendar tbody td a,
  .dash-datepicker .ui-datepicker-calendar tbody td span {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid transparent;
    color: #343a40;
    font-size: 12px;
    font-weight: 600;
    text-align: center;
    padding: 0;
    margin: 0 auto;
    transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.1s ease;
  }

  .dash-datepicker .ui-datepicker-calendar tbody td a:hover {
    background: rgba(44, 128, 255, 0.1);
    border-color: rgba(44, 128, 255, 0.25);
    color: var(--dash-primary-dark);
    transform: translateY(-1px);
  }

  .dash-datepicker .ui-datepicker-calendar tbody td.ui-state-disabled span {
    color: #c3c9d0;
    background: transparent;
  }

  .dash-datepicker .ui-datepicker-calendar tbody td.ui-datepicker-today a {
    background: rgba(44, 128, 255, 0.14);
    border-color: rgba(44, 128, 255, 0.35);
    color: var(--dash-primary-dark);
  }

  .dash-datepicker .ui-datepicker-calendar tbody td.ui-datepicker-today a:hover {
    background: rgba(44, 128, 255, 0.22);
  }

  .dash-datepicker .ui-datepicker-calendar tbody td.ui-datepicker-current-day a,
  .dash-datepicker .ui-datepicker-calendar tbody td a.ui-state-active {
    background: linear-gradient(135deg, var(--dash-primary) 0%, #5a9bff 100%);
    border-color: transparent;
    color: #fff !important;
    box-shadow: 0 4px 10px rgba(44, 128, 255, 0.35);
  }

  .dash-datepicker .ui-datepicker-buttonpane {
    margin: 10px -12px -12px;
    padding: 10px 12px;
    border: none;
    border-top: 1px solid #f0f2f5;
    background: #fafbfc;
    display: flex;
    justify-content: flex-end;
    gap: 6px;
  }

  .dash-datepicker .ui-datepicker-buttonpane button {
    margin: 0;
    padding: 6px 14px;
    border-radius: 8px;
    border: 1px solid #dfe3e8;
    background: #fff;
    color: #495057;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
  }

  .dash-datepicker .ui-datepicker-buttonpane button:hover {
    background: #f1f3f5;
    border-color: #adb5bd;
    color: #212529;
  }

  .dash-datepicker .ui-datepicker-buttonpane button.ui-datepicker-current {
    background: rgba(44, 128, 255, 0.1);
    border-color: rgba(44, 128, 255, 0.25);
    color: var(--dash-primary-dark);
  }

  .dash-datepicker .ui-datepicker-buttonpane button.ui-datepicker-current:hover {
    background: rgba(44, 128, 255, 0.18);
  }

  .processed-documents-section .row {
    --bs-gutter-x: 1.5rem;
    --bs-gutter-y: 1.5rem;
    row-gap: 1.5rem;
  }

  .processed-documents-section .row>[class*="col-"] {
    margin-top: 0;
    margin-bottom: 0;
  }

  /* Fallback vertical spacing if Bootstrap gutters are not applied */
  .processed-documents-section .row>[class*="col-"] {
    padding-bottom: 0;
    margin-bottom: 0;
  }

  .processed-documents-section .row>[class*="col-"]:not(:last-child) {
    /* spacing handled by row-gap above; no extra margin needed */
  }

  .processed-document-card {
    position: relative;
    height: 100%;
    min-height: 165px;
    background: #ffffff;
    border: 1px solid var(--dash-border);
    border-radius: var(--dash-radius);
    padding: 22px 20px 18px;
    margin: 0;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    transition: transform 0.25s cubic-bezier(0.22, 0.61, 0.36, 1),
      box-shadow 0.25s ease,
      border-color 0.25s ease;
  }

  .processed-document-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 100% 0%,
        color-mix(in srgb, var(--accent) 8%, transparent),
        transparent 60%);
    opacity: 0;
    transition: opacity 0.3s ease;
    pointer-events: none;
  }

  .processed-document-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--dash-shadow-md);
    border-color: color-mix(in srgb, var(--accent) 35%, var(--dash-border));
  }

  .processed-document-card:hover::before {
    opacity: 1;
  }

  .card-accent-bar {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--accent) 0%, transparent 100%);
  }

  .card-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 16px;
    color: var(--accent);
    background: color-mix(in srgb, var(--accent) 12%, transparent);
    margin-bottom: 14px;
    transition: transform 0.25s ease, background 0.25s ease;
  }

  .processed-document-card:hover .card-icon {
    transform: scale(1.08) rotate(-3deg);
    background: color-mix(in srgb, var(--accent) 20%, transparent);
  }

  .processed-document-card .module-name {
    color: var(--dash-muted);
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    line-height: 1.45;
    min-height: 34px;
    margin-bottom: 10px;
  }

  .processed-document-card .module-count {
    color: var(--dash-text);
    font-size: 32px;
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.8px;
    font-variant-numeric: tabular-nums;
    margin-bottom: 6px;
  }

  .processed-document-card .module-caption {
    color: var(--dash-subtle);
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  .processed-document-card .module-caption i {
    color: var(--accent);
    font-size: 10px;
    opacity: 0.8;
  }

  .empty-state {
    padding: 60px 20px;
    text-align: center;
    color: var(--dash-subtle);
    border: 1.5px dashed #dee2e6;
    border-radius: var(--dash-radius);
    background: #fafbfc;
  }

  .empty-state i {
    font-size: 42px;
    color: #ced4da;
    margin-bottom: 12px;
    display: block;
  }

  .empty-state p {
    margin: 0;
    font-size: 13px;
    font-weight: 500;
  }

  @media (max-width: 768px) {
    .dashboard {
      flex-wrap: wrap;
      padding: 18px 18px;
    }

    .dashboard-total {
      border-left: none;
      border-top: 1px solid var(--dash-border);
      padding-left: 0;
      padding-top: 12px;
      margin-top: 4px;
      width: 100%;
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
    }

    .dashboard-total .total-value {
      font-size: 22px;
    }
  }

  @media (max-width: 576px) {
    .content-area {
      padding: 15px;
    }

    .date-filter-card {
      padding: 16px;
    }

    .date-filter-actions {
      margin-top: 4px;
    }

    .date-filter-actions .btn {
      flex: 1;
    }

    .processed-documents-section .row {
      --bs-gutter-y: 1rem;
      row-gap: 1rem;
    }

    .processed-document-card {
      min-height: 150px;
      padding: 18px 16px 16px;
    }

    .processed-document-card .module-count {
      font-size: 28px;
    }

    /* Keep the calendar usable on small screens */
    #ui-datepicker-div.dash-datepicker {
      max-width: calc(100vw - 24px);
    }
  }

  @media (prefers-reduced-motion: reduce) {
    .dashboard-icon,
    .processed-document-card,
    .processed-document-card .card-icon,
    .date-filter-actions .btn,
    .dash-datepicker .ui-datepicker-calendar tbody td a {
      animation: none !important;
      transition: none !important;
    }
  }
</style>