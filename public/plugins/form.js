(function($) {
  $.fn.trackChanges = function(options) {
    const settings = $.extend({
      statusSelector: null,  // element to show status
      saveButton: null       // button to enable/disable
    }, options);

    return this.each(function() {
      const form = this;
      const fields = form.querySelectorAll("input, select");
      let originalValues = {};
      const saveBtn = settings.saveButton ? $(settings.saveButton) : null;

      function storeOriginalValues() {
        originalValues = {};
        fields.forEach(field => {
          if (field.name) {
            originalValues[field.name] = field.value;
          }
        });
        if (saveBtn) saveBtn.prop("disabled", true);
      }

      function checkChanges() {
        let changed = false;

        fields.forEach(field => {
          console.log(field.value + ' ? ' + originalValues[field.name])
          if (field.name && field.value !== originalValues[field.name]) {
            changed = true;
          }
        });

        // fields.forEach(field => {
        //   field.addEventListener("input", checkChanges);
        //   field.addEventListener("change", checkChanges);
        
        //   // Detect if field is datepicker and hook the plugin's events
        //   const $field = $(field);
        
        //   if ($field.hasClass('fc-datepicker-edit')) {
        //     // jQuery UI datepicker
        //     $field.on("change", checkChanges);
        
        //     // Bootstrap 4 datepicker (changeDate event)
        //     $field.on("changeDate", checkChanges);
        //   }
        // }); 

        if (changed) {
          if (saveBtn) saveBtn.prop("disabled", false);
        } else {
          if (saveBtn) saveBtn.prop("disabled", true);
        }
      }

      // Attach listeners
      fields.forEach(field => {
        field.addEventListener("input", checkChanges);
        field.addEventListener("change", checkChanges);
      });

      // Public method: reset values (e.g., when modal opens)
      $(form).data("resetTracking", storeOriginalValues);

      // Store initial values
      storeOriginalValues();
    });
  };
})(jQuery);