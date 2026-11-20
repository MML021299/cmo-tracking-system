<script>
  (function() {
    // Guard: if jQuery or jQuery UI failed to load, restore native date inputs
    if (!window.jQuery || !jQuery.fn.datepicker) {
      document.querySelectorAll('.datepicker-input').forEach(function(el) {
        el.type = 'date';
        el.placeholder = '';
        el.removeAttribute('readonly');
      });
      document.querySelectorAll('.datepicker-trigger, .datepicker-clear').forEach(function(el) {
        el.style.display = 'none';
      });
      return;
    }

    var dateFormat = 'yy-mm-dd';

    function parseDate(value) {
      if (!value) return null;
      var d = new Date(value + 'T00:00:00');
      return isNaN(d.getTime()) ? null : d;
    }

    // Shared theme options
    var baseOptions = {
      dateFormat: dateFormat,
      changeMonth: true,
      changeYear: true,
      yearRange: '2000:2100',
      showButtonPanel: true,
      showAnim: 'fadeIn',
      showSpeed: 180,
      numberOfMonths: 1,
      prevText: '<i class="fas fa-chevron-left"></i>',
      nextText: '<i class="fas fa-chevron-right"></i>',
      beforeShow: function(input) {
        // Position dropdown under the field wrapper, not the input
        var $wrap = jQuery(input).closest('.datepicker-field');
        jQuery('#ui-datepicker-div').addClass('dash-datepicker');
        if ($wrap.length) {
          var offset = $wrap.offset();
          var inputHeight = $wrap.outerHeight();
          jQuery(input).data('ui-datepicker-position', {
            my: 'left top',
            at: 'left top+' + inputHeight
          });
        }
      }
    };

    var $start = jQuery('#start_date');
    var $end = jQuery('#end_date');

    // Start date
    $start.datepicker(jQuery.extend({}, baseOptions, {
      defaultDate: parseDate($start.data('default')),
      onSelect: function(dateStr) {
        var d = parseDate(dateStr);
        if (d) {
          $end.datepicker('option', 'minDate', d);
        }
        $start.trigger('change');
      },
      onClose: function() {
        // Re-sync minDate for the end picker in case start was cleared
        var val = $start.val();
        $end.datepicker('option', 'minDate', val ? parseDate(val) : null);
      }
    }));

    // End date
    $end.datepicker(jQuery.extend({}, baseOptions, {
      defaultDate: parseDate($end.data('default')),
      onSelect: function(dateStr) {
        var d = parseDate(dateStr);
        if (d) {
          $start.datepicker('option', 'maxDate', d);
        }
        $end.trigger('change');
      },
      onClose: function() {
        var val = $end.val();
        $start.datepicker('option', 'maxDate', val ? parseDate(val) : null);
      }
    }));

    // Set initial bounds based on pre-filled values
    var initialStart = parseDate($start.val());
    var initialEnd = parseDate($end.val());
    if (initialStart) $end.datepicker('option', 'minDate', initialStart);
    if (initialEnd) $start.datepicker('option', 'maxDate', initialEnd);

    // Clicking the field opens the picker
    jQuery('.datepicker-field').on('click', function(e) {
      if (jQuery(e.target).closest('.datepicker-clear').length) return;
      jQuery(this).find('.datepicker-input').datepicker('show');
    });

    // Trigger icon opens the picker
    jQuery('.datepicker-trigger').on('click', function(e) {
      e.stopPropagation();
      jQuery(this).siblings('.datepicker-input').datepicker('show');
    });

    // Clear button
    jQuery('.datepicker-clear').on('click', function(e) {
      e.stopPropagation();
      var target = jQuery(this).data('target');
      var $input = jQuery('#' + target);
      $input.val('');
      if (target === 'start_date') {
        $end.datepicker('option', 'minDate', null);
      } else {
        $start.datepicker('option', 'maxDate', null);
      }
      $input.trigger('change');
      $input.trigger('focus');
    });

    // Toggle clear button visibility
    function syncClearButtons() {
      jQuery('.datepicker-input').each(function() {
        var $input = jQuery(this);
        var $clear = $input.siblings('.datepicker-clear');
        if ($input.val()) {
          $clear.addClass('is-visible');
        } else {
          $clear.removeClass('is-visible');
        }
      });
    }

    jQuery('.datepicker-input').on('change input', syncClearButtons);
    syncClearButtons();
  })();
</script>