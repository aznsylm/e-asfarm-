// Function for Tambah Admin
function tambahAdmin() {
    $('#formPengguna')[0].reset();
    $('#penggunaId').val('');
    $('#penggunaAuthProvider').val('manual');
    $('#titlePengguna').text('Tambah Admin Padukuhan');

    $('#fullNameInput').val('');
    $('#usernameInput').val('');
    $('#emailInput').val('').prop('readonly', false).removeClass('bg-light');
    $('#phone_number').val('');
    $('#password').val('');
    $('#padukuhan_id').val('');
    $('#genderInput').val('');
    $('#birthDateInput').val('');
    $('#addressInput').val('');
    $('#activeInput').val('1');
    $('#activeFieldWrap').hide();
    $('#googleAccountNotice').hide();

    if ($('#roleInput').length) {
        $('#roleInput').val('admin').prop('disabled', false);
        $('#roleFieldWrap').show();
    }
    $('#padReqMark').show();
    $('#phoneReqMark').show();

    $('#passwordFieldAdd').show();
    $('#password').attr('disabled', false).attr('required', 'required');

    $('#passwordFieldEdit').hide();
    $('#password_edit').attr('disabled', true).removeAttr('required').val('');
    $('#resetPasswordCheck').prop('checked', false);
    $('#passwordResetField').hide();

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();

    $('#modalPengguna').modal('show');
}

// Handle tab switching from sidebar
function showTab(tabId) {
    // Remove active class from all tabs
    document.querySelectorAll('.nav-link').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelectorAll('.tab-pane').forEach(pane => {
        pane.classList.remove('show', 'active');
    });
    
    // Activate the target tab
    const targetTab = document.getElementById(tabId + '-tab');
    const targetPane = document.getElementById(tabId);
    
    if (targetTab && targetPane) {
        targetTab.classList.add('active');
        targetPane.classList.add('show', 'active');
    }
    
    return false;
}

// Handle hash on page load
document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash.substring(1);
    if (hash) {
        showTab(hash);
    }
});
