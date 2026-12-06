(function () {
  'use strict';

  var form = document.querySelector('.a30-registration');

  if (!form) {
    return;
  }

  form.classList.add('is-js');

  var steps = Array.prototype.slice.call(form.querySelectorAll('.a30-step'));
  var progressItems = Array.prototype.slice.call(form.querySelectorAll('.a30-progress li'));
  var clubSelect = form.querySelector('#a30_club');
  var courseSelect = form.querySelector('#a30_course');
  var priceDisplay = form.querySelector('[data-price-display]');
  var birthdate = form.querySelector('#a30_birthdate');
  var guardian = form.querySelector('[data-guardian]');
  var offlineChoice = form.querySelector('[data-offline-choice]');
  var onlineOption = form.querySelector('[data-online-option]');
  var summaryClub = form.querySelector('[data-summary="club"]');
  var summaryCourse = form.querySelector('[data-summary="course"]');
  var summaryAmount = form.querySelector('[data-summary="amount"]');
  var summaryName = form.querySelector('[data-summary="name"]');
  var firstName = form.querySelector('#a30_first_name');
  var lastName = form.querySelector('#a30_last_name');
  var errorBox = document.querySelector('.a30-form-error');
  var currentStep = parseInt(form.getAttribute('data-start-step') || '1', 10);

  if (isNaN(currentStep) || currentStep < 1 || currentStep > steps.length) {
    currentStep = 1;
  }

  function selectedCourse() {
    if (!courseSelect || courseSelect.selectedIndex < 0) {
      return null;
    }

    var option = courseSelect.options[courseSelect.selectedIndex];

    return option && option.value !== '' ? option : null;
  }

  function updateSummary() {
    var option = selectedCourse();
    var clubText = clubSelect ? clubSelect.options[clubSelect.selectedIndex].text : '';

    if (summaryClub) {
      summaryClub.textContent = clubText;
    }

    if (summaryCourse) {
      summaryCourse.textContent = option ? (option.getAttribute('data-label') || option.text) : 'À choisir';
    }

    if (priceDisplay) {
      priceDisplay.textContent = option
        ? (option.getAttribute('data-price-label') || 'Sur devis')
        : 'Sélectionnez un cours';
    }

    if (summaryAmount) {
      summaryAmount.textContent = option
        ? (option.getAttribute('data-price-label') || 'Sur devis')
        : 'À choisir';
    }

    if (summaryName) {
      var name = [firstName ? firstName.value : '', lastName ? lastName.value : ''].join(' ').trim();
      summaryName.textContent = name;
    }
  }

  function updatePaymentAvailability() {
    if (!onlineOption) {
      return;
    }

    var option = selectedCourse();
    var available = option && option.getAttribute('data-online') === '1';

    onlineOption.hidden = !available;

    if (!available) {
      var onlineInput = onlineOption.querySelector('input[type="radio"]');
      var offlineInput = form.querySelector('input[name="a30_payment_method"][value="offline"]');

      if (onlineInput && onlineInput.checked && offlineInput) {
        offlineInput.checked = true;
      }
    }

    togglePaymentChoice();
  }

  function togglePaymentChoice() {
    if (!offlineChoice) {
      return;
    }

    var method = form.querySelector('input[name="a30_payment_method"]:checked');
    var isOffline = !method || method.value !== 'online';
    var choice = form.querySelector('#a30_payment_choice');

    offlineChoice.hidden = !isOffline;

    if (choice) {
      if (isOffline) {
        choice.setAttribute('required', 'required');
      } else {
        choice.removeAttribute('required');
      }
    }
  }

  function filterCourses() {
    if (!clubSelect || !courseSelect) {
      return;
    }

    var club = clubSelect.value;

    Array.prototype.forEach.call(courseSelect.querySelectorAll('optgroup'), function (group) {
      var visible = group.getAttribute('data-club') === club;
      group.hidden = !visible;

      Array.prototype.forEach.call(group.querySelectorAll('option'), function (option) {
        option.hidden = !visible;
        option.disabled = !visible;
      });
    });

    var selected = courseSelect.options[courseSelect.selectedIndex];

    if (selected && selected.value !== '' && selected.disabled) {
      courseSelect.value = '';
    }

    updateSummary();
    updatePaymentAvailability();
  }

  function toggleGuardian() {
    if (!guardian || !birthdate || birthdate.value === '') {
      if (guardian) {
        guardian.hidden = true;
      }
      return;
    }

    var date = new Date(birthdate.value + 'T00:00:00');

    if (isNaN(date.getTime())) {
      guardian.hidden = true;
      return;
    }

    var today = new Date();
    var age = today.getFullYear() - date.getFullYear();
    var month = today.getMonth() - date.getMonth();

    if (month < 0 || (month === 0 && today.getDate() < date.getDate())) {
      age -= 1;
    }

    var isMinor = age < 18;
    guardian.hidden = !isMinor;

    Array.prototype.forEach.call(guardian.querySelectorAll('input, select, textarea'), function (field) {
      if (isMinor) {
        field.setAttribute('required', 'required');
      } else {
        field.removeAttribute('required');
      }
    });
  }

  function showStep(stepNumber, focus) {
    currentStep = Math.max(1, Math.min(steps.length, stepNumber));

    steps.forEach(function (step) {
      step.classList.toggle('is-active', parseInt(step.getAttribute('data-step'), 10) === currentStep);
    });

    progressItems.forEach(function (item) {
      var itemStep = parseInt(item.getAttribute('data-progress'), 10);
      item.classList.toggle('is-active', itemStep === currentStep);
      item.classList.toggle('is-done', itemStep < currentStep);
    });

    if (focus) {
      var active = steps[currentStep - 1];
      var target = active ? active.querySelector('input:not([type="hidden"]), select, textarea') : null;

      if (target) {
        target.focus();
      } else if (active) {
        active.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  }

  function validateStep(step) {
    var fields = Array.prototype.slice.call(step.querySelectorAll('input, select, textarea'));

    for (var i = 0; i < fields.length; i += 1) {
      var field = fields[i];

      if (field.disabled || field.type === 'hidden' || field.offsetParent === null) {
        continue;
      }

      if (!field.checkValidity()) {
        field.reportValidity();
        field.focus();
        return false;
      }
    }

    return true;
  }

  Array.prototype.forEach.call(form.querySelectorAll('.a30-next'), function (button) {
    button.addEventListener('click', function () {
      var step = button.closest('.a30-step');

      if (step && validateStep(step)) {
        showStep(parseInt(step.getAttribute('data-step'), 10) + 1, true);
      }
    });
  });

  Array.prototype.forEach.call(form.querySelectorAll('.a30-prev'), function (button) {
    button.addEventListener('click', function () {
      showStep(currentStep - 1, true);
    });
  });

  if (clubSelect) {
    clubSelect.addEventListener('change', filterCourses);
  }

  if (courseSelect) {
    courseSelect.addEventListener('change', function () {
      updateSummary();
      updatePaymentAvailability();
    });
  }

  if (birthdate) {
    birthdate.addEventListener('change', toggleGuardian);
  }

  Array.prototype.forEach.call(form.querySelectorAll('input[name="a30_payment_method"]'), function (input) {
    input.addEventListener('change', togglePaymentChoice);
  });

  if (firstName) {
    firstName.addEventListener('input', updateSummary);
  }

  if (lastName) {
    lastName.addEventListener('input', updateSummary);
  }

  form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
      event.preventDefault();

      var invalid = form.querySelector(':invalid');

      if (invalid) {
        var step = invalid.closest('.a30-step');

        if (step) {
          showStep(parseInt(step.getAttribute('data-step'), 10), false);
        }

        invalid.reportValidity();
      }
    }
  });

  filterCourses();
  toggleGuardian();
  togglePaymentChoice();
  updateSummary();
  showStep(currentStep, false);

  if (errorBox) {
    errorBox.focus();
  }
})();
