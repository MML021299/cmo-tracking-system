<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>" />
  <title>
    <?php echo $pageTitle; ?> - OFFICE OF THE CITY MAYOR TRACKING SYSTEM
  </title>
  <!-- Bootstrap 4 CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" />
  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <!-- jQuery UI CSS for Datepicker -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" />
  <!-- DataTables CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css" />
  <link
    rel="stylesheet"
    href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap4.min.css" />

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
  <!-- jQuery UI for Datepicker -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap4.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.colVis.min.js"></script>
  <!-- PDFMake for PDF export -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>

  <!-- Sidebar JavaScript -->
  <script src="sidebar.js"></script>

  <!-- Global CSRF-aware AJAX setup -->
  <script>
    (function() {
      var token = document.querySelector('meta[name="csrf-token"]');
      if (!token) return;
      var csrfToken = token.getAttribute('content');

      // jQuery AJAX — automatically attach header to every non-GET request
      if (window.jQuery) {
        jQuery.ajaxSetup({
          headers: {
            'X-CSRF-Token': csrfToken
          }
        });
      }

      // Expose a getter for raw fetch() calls
      window.getCsrfToken = function() {
        return csrfToken;
      };
    })();
  </script>

  <!-- Global "Year Filter" dropdown (works on any module page that has #yearFilter) -->
  <script>
    (function($) {
      // Range of years offered in the dropdown: current year down to MIN_YEAR
      var MIN_YEAR = 2000;
      var currentYear = new Date().getFullYear();

      // Build the dropdown options and focus (select) the current year by default.
      // The selected year comes from the URL (?year=YYYY or ?year=all) when present.
      $(function() {
        var $select = $('#yearFilter');
        if (!$select.length) return;

        var param = new URL(window.location.href).searchParams.get('year');
        var selected = String(currentYear);

        if (param === 'all') {
          selected = '';
        } else if (param && /^\d{4}$/.test(param)) {
          selected = param;
        }

        // Make sure a year older than MIN_YEAR that came from the URL still appears in the list
        var lowestYear = (selected !== '' && Number(selected) < MIN_YEAR) ? Number(selected) : MIN_YEAR;

        $select.empty().append($('<option>').val('').text('All Years'));
        for (var y = currentYear; y >= lowestYear; y--) {
          $select.append($('<option>').val(String(y)).text(String(y)));
        }

        $select.val(selected);
      });

      // Reload the table (server-side, page 1) whenever the year changes.
      // loadPage() is defined by each module's footer.php.
      $(document).on('change', '#yearFilter', function() {
        if (typeof window.loadPage !== 'function') return;

        var search = ($('#globalSearchInput').val() || '').trim();
        var showDeleted = $('#showDeletedToggle').is(':checked');

        window.loadPage(1, search, showDeleted);
      });

      // Attach the selected year to every table page-load request made by loadPage()
      // (GET requests carrying a `page` param). Export requests are left untouched.
      $.ajaxPrefilter(function(options) {
        if (!$('#yearFilter').length) return;
        if ((options.type || 'GET').toUpperCase() !== 'GET') return;
        if (!/[?&]page=/.test(options.url) || /export_data=/.test(options.url)) return;

        var u = new URL(options.url, window.location.origin);
        u.searchParams.set('year', $('#yearFilter').val() || 'all');
        options.url = u.pathname + u.search;
      });
    })(jQuery);
  </script>

  <!-- Disable modal forms during AJAX submission + show upload progress bar -->
  <?php if (($currentPage ?? '') !== 'incoming-communication'): ?>
    <!-- Upload progress bar styles -->
    <style>
      .upload-progress-panel {
        padding: 12px 25px 14px;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        text-transform: none !important;
        animation: uploadPanelIn 0.25s ease-out;
      }

      .upload-progress-panel * {
        text-transform: none !important;
      }

      @keyframes uploadPanelIn {
        from {
          opacity: 0;
          transform: translateY(-6px);
        }

        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .upload-progress-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 6px;
        font-size: 0.8rem;
      }

      .upload-progress-file {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        color: #495057;
        font-weight: 600;
      }

      .upload-progress-file i {
        color: #2c80ff;
        flex-shrink: 0;
      }

      .upload-progress-file .upload-progress-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }

      .upload-progress-file .upload-progress-size {
        color: #6c757d;
        font-weight: 500;
        white-space: nowrap;
      }

      .upload-progress-percent {
        font-weight: 700;
        color: #2c80ff;
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
      }

      .upload-progress-track {
        height: 10px;
        background: #e9ecef;
        border-radius: 6px;
        overflow: hidden;
      }

      .upload-progress-bar {
        height: 100%;
        width: 0%;
        border-radius: 6px;
        background: linear-gradient(90deg, #2c80ff, #1e6fd9);
        transition: width 0.15s ease-out;
      }

      /* Animated stripes while the file is still being sent / processed */
      .upload-progress-bar.is-active {
        background-image: linear-gradient(45deg,
            rgba(255, 255, 255, 0.25) 25%,
            transparent 25%,
            transparent 50%,
            rgba(255, 255, 255, 0.25) 50%,
            rgba(255, 255, 255, 0.25) 75%,
            transparent 75%,
            transparent),
          linear-gradient(90deg, #2c80ff, #1e6fd9);
        background-size: 1rem 1rem, 100% 100%;
        animation: uploadStripes 1s linear infinite;
      }

      @keyframes uploadStripes {
        from {
          background-position: 1rem 0, 0 0;
        }

        to {
          background-position: 0 0, 0 0;
        }
      }

      .upload-progress-status {
        margin-top: 5px;
        font-size: 0.75rem;
        color: #6c757d;
      }

      @media (max-width: 576px) {
        .upload-progress-panel {
          padding: 10px 15px 12px;
        }

        .upload-progress-header {
          font-size: 0.75rem;
        }
      }
    </style>

    <script>
      (function($) {
        let submittingModalForm = null;

        const formRequests = new WeakMap();
        const requestForms = new WeakMap();
        const originalStates = new WeakMap();

        // ============================================
        // UPLOAD PROGRESS BAR HELPERS
        // ============================================

        // Readable file size
        function formatBytes(bytes) {
          bytes = Number(bytes) || 0;
          if (bytes >= 1073741824) return (bytes / 1073741824).toFixed(2) + ' GB';
          if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
          if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
          return bytes + ' B';
        }

        // Inspect the request body; returns info only when a real file is being uploaded
        function getUploadInfo(data) {
          if (typeof FormData === 'undefined' || !(data instanceof FormData)) return null;

          let count = 0;
          let total = 0;
          let firstName = '';

          data.forEach(function(value) {
            if (value instanceof File && value.size > 0) {
              count++;
              total += value.size;
              if (!firstName) firstName = value.name;
            }
          });

          return count > 0 ? {
            count: count,
            total: total,
            name: firstName
          } : null;
        }

        // Build the progress panel and insert it right above the modal footer
        function createProgressPanel(form, info) {
          const $panel = $(
            '<div class="upload-progress-panel" role="status" aria-live="polite">' +
            '<div class="upload-progress-header">' +
            '<div class="upload-progress-file">' +
            '<i class="fas fa-cloud-upload-alt"></i>' +
            '<span class="upload-progress-name"></span>' +
            '<span class="upload-progress-size"></span>' +
            '</div>' +
            '<span class="upload-progress-percent">0%</span>' +
            '</div>' +
            '<div class="upload-progress-track">' +
            '<div class="upload-progress-bar is-active"></div>' +
            '</div>' +
            '<div class="upload-progress-status">Uploading file...</div>' +
            '</div>'
          );

          // Use .text() so file names are never interpreted as HTML
          $panel.find('.upload-progress-name').text(
            info.count > 1 ? info.count + ' files' : info.name
          );
          $panel.find('.upload-progress-size').text('(' + formatBytes(info.total) + ')');

          const $footer = $(form).find('.modal-footer').first();
          if ($footer.length) {
            $footer.before($panel);
          } else {
            $(form).append($panel);
          }

          return $panel;
        }

        // Update bar width / labels
        function updateProgressPanel($panel, loaded, total) {
          if (!$panel || !$panel.length || !total) return;

          const percent = Math.min(100, Math.round((loaded / total) * 100));
          $panel.find('.upload-progress-bar').css('width', percent + '%');
          $panel.find('.upload-progress-percent').text(percent + '%');
          $panel.find('.upload-progress-status').text(
            'Uploading... ' + formatBytes(loaded) + ' of ' + formatBytes(total)
          );
        }

        // Upload finished sending; the server is now saving the file
        function markProgressProcessing($panel) {
          if (!$panel || !$panel.length) return;

          $panel.find('.upload-progress-bar').css('width', '100%');
          $panel.find('.upload-progress-percent').text('100%');
          $panel.find('.upload-progress-status').text('Upload complete. Processing, please wait...');
        }

        // Hook into jQuery's XHR to listen upload progress events.
        const originalXhrFactory = $.ajaxSettings.xhr;
        $.ajaxSetup({
          xhr: function() {
            const xhr = originalXhrFactory.call($.ajaxSettings);
            const $panel = this && this.__uploadPanel;

            if ($panel && xhr.upload) {
              xhr.upload.addEventListener('progress', function(e) {
                if (e.lengthComputable) {
                  updateProgressPanel($panel, e.loaded, e.total);
                }
              });

              xhr.upload.addEventListener('load', function() {
                markProgressProcessing($panel);
              });
            }

            return xhr;
          }
        });

        // Save the original disabled states BEFORE the module submit handler runs.
        function saveOriginalStates(form) {
          const controls = form.querySelectorAll(
            'input, select, textarea, button'
          );

          const states = [];

          controls.forEach(function(control) {
            states.push({
              element: control,
              disabled: control.disabled
            });
          });

          originalStates.set(form, states);
        }

        // Disable all controls inside the submitted modal form.
        function disableModalForm(form) {
          const controls = form.querySelectorAll(
            'input, select, textarea, button'
          );

          controls.forEach(function(control) {
            control.disabled = true;
          });
        }

        // Restore the original disabled states after submission.
        function enableModalForm(form) {
          const states = originalStates.get(form);

          if (!states) return;

          states.forEach(function(state) {
            state.element.disabled = state.disabled;
          });

          originalStates.delete(form);
        }

        // Capture the form submission before module-specific handlers execute.
        document.addEventListener('submit', function(event) {
          const form = event.target;

          if (!(form instanceof HTMLFormElement)) return;
          if (!form.closest('.modal')) return;

          submittingModalForm = form;

          // Save states before existing handlers disable their submit buttons.
          saveOriginalStates(form);

          // Clear the reference after all submit handlers have executed.
          setTimeout(function() {
            if (submittingModalForm === form) {
              submittingModalForm = null;
            }
          }, 0);
        }, true);

        // Associate AJAX requests with their submitted modal forms.
        $(document).ajaxSend(function(event, jqXHR, settings) {
          if (!submittingModalForm) return;

          const form = submittingModalForm;

          requestForms.set(jqXHR, form);

          const currentCount = formRequests.get(form) || 0;
          formRequests.set(form, currentCount + 1);

          disableModalForm(form);

          // Show the upload progress bar only when a file is actually being uploaded.
          const uploadInfo = getUploadInfo(settings.data);
          if (uploadInfo) {
            settings.__uploadPanel = createProgressPanel(form, uploadInfo);
          }
        });

        // Restore controls after all associated AJAX requests finish.
        $(document).ajaxComplete(function(event, jqXHR, settings) {
          // Remove the upload progress bar (success or failure)
          if (settings && settings.__uploadPanel) {
            const $panel = settings.__uploadPanel;
            settings.__uploadPanel = null;
            $panel.fadeOut(200, function() {
              $(this).remove();
            });
          }

          const form = requestForms.get(jqXHR);

          if (!form) return;

          requestForms.delete(jqXHR);

          const remainingRequests = Math.max(
            (formRequests.get(form) || 1) - 1,
            0
          );

          formRequests.set(form, remainingRequests);

          if (remainingRequests === 0) {
            enableModalForm(form);
            formRequests.delete(form);
          }
        });

      })(jQuery);
    </script>
  <?php endif; ?>
</head>