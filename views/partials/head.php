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

  <!-- Disable modal forms during AJAX submission -->
  <?php if (($currentPage ?? '') !== 'incoming-communication'): ?>
    <script>
      (function($) {
        let submittingModalForm = null;

        const formRequests = new WeakMap();
        const requestForms = new WeakMap();
        const originalStates = new WeakMap();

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
        $(document).ajaxSend(function(event, jqXHR) {
          if (!submittingModalForm) return;

          const form = submittingModalForm;

          requestForms.set(jqXHR, form);

          const currentCount = formRequests.get(form) || 0;
          formRequests.set(form, currentCount + 1);

          disableModalForm(form);
        });

        // Restore controls after all associated AJAX requests finish.
        $(document).ajaxComplete(function(event, jqXHR) {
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