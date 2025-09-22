// jQuery-based simple AJAX for state/district
// Expects #stateSelect (name="state") and #districtSelect (name="city")

(function ($) {
  var stateMap = []; // array of {key,name}

  function fillSelect($sel, items, placeholder, useNameAsValue, withDataKey) {
    $sel.empty();
    $sel.append($('<option>', { value: '', text: placeholder }));
    items.forEach(function (it) {
      var $opt = $('<option>', { value: useNameAsValue ? it.name : it.key, text: it.name });
      if (withDataKey) { $opt.attr('data-key', it.key); }
      $sel.append($opt);
    });
  }

  function loadStates() {
    $.get('/admin/geo/states')
      .done(function (data) {
        stateMap = data || [];
        fillSelect($('#stateSelect'), stateMap, 'Select State', true, true); // value = state name, data-key = key
      })
      .fail(function () {
        fillSelect($('#stateSelect'), [], 'Failed to load states', true, false);
      });
  }

  function loadDistricts(stateKey) {
    $('#districtSelect').prop('disabled', true);
    fillSelect($('#districtSelect'), [], 'Loading districts...', true, false);
    $.get('/admin/geo/districts', { state_key: stateKey })
      .done(function (data) {
        fillSelect($('#districtSelect'), data, 'Select District', true, false); // value = district name
      })
      .fail(function () {
        fillSelect($('#districtSelect'), [], 'Failed to load districts', true, false);
      })
      .always(function () {
        $('#districtSelect').prop('disabled', false);
      });
  }

  $(function () {
    if (!$('#stateSelect').length || !$('#districtSelect').length) return;
    loadStates();
    $('#stateSelect').on('change', function () {
      var key = $(this).find('option:selected').data('key');
      if (!key) return;
      loadDistricts(key);
    });
  });
})(jQuery);


