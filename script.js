$(function () {
  // Reveal the registration card when the page opens.
  $('.form-wrap').hide().fadeIn(500);

  $('#resume').on('change', function () {
    const file = this.files[0];
    $('#fileName').text(file ? file.name : 'PDF file, maximum size 2 MB');
  });

  function updateOtherRole() {
    const selected = $('input[name="roles[]"][value="Other"]').is(':checked');
    if (selected) {
      $('#otherRoleWrap').slideDown(150);
      $('#other_role').prop('required', true);
    } else {
      $('#otherRoleWrap').slideUp(150);
      $('#other_role').prop('required', false).val('').removeClass('is-invalid');
    }
  }
  $('input[name="roles[]"]').on('change', updateOtherRole);

  $('#placementForm').on('submit', function (event) {
    let valid = true;
    const form = this;
    const phone = $('#phone').val().trim();
    const resume = $('#resume')[0].files[0];
    updateOtherRole();

    // Check normal required fields and number/email input types.
    if (!form.checkValidity()) {
      valid = false;
      $(form).find(':invalid').first().trigger('focus');
    }

    if (phone && !/^[0-9+()\-\s]{8,15}$/.test(phone)) {
      $('#phone').addClass('is-invalid');
      valid = false;
    } else {
      $('#phone').removeClass('is-invalid');
    }

    if ($('input[name="roles[]"]:checked').length === 0) {
      $('#rolesError').slideDown(150);
      valid = false;
    } else {
      $('#rolesError').slideUp(150);
    }

    if (resume && (resume.size > 2 * 1024 * 1024 || !/\.pdf$/i.test(resume.name))) {
      $('#resumeError').show();
      valid = false;
    } else {
      $('#resumeError').hide();
    }

    if (!valid) {
      event.preventDefault();
      $(form).addClass('was-validated');
    }
  });

  $('input[name="roles[]"]').on('change', function () {
    if ($('input[name="roles[]"]:checked').length > 0) $('#rolesError').slideUp(150);
  });
});
