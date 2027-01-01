// MODUL
const modulBaseUrl = typeof baseUrl !== 'undefined' ? baseUrl : window.location.origin;

function tambahModul() {
    $('#formModul')[0].reset();
    $('#modulId').val('');
    $('#titleModul').text('Tambah Modul');
    $('#modulTitleInput').val('');
    $('.modul-category-checkbox').prop('checked', false);
    $('#modulLinkDriveInput').val('');
    $('#thumbnailModul').attr('required', 'required');
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    $('#modalModul').modal('show');
}

$('#formModul').on('submit', function(e) {
    e.preventDefault();
    const $form = $(this);
    if ($form.data('submitting')) return false;

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    let hasError = false;
    const id = $('#modulId').val();

    const title = $('#modulTitleInput').val().trim();
    if (!title) {
        $('#error-modul-title').text('Judul wajib diisi').show();
        $('#modulTitleInput').addClass('is-invalid');
        hasError = true;
    } else if (title.length < 5) {
        $('#error-modul-title').text('Judul minimal 5 karakter').show();
        $('#modulTitleInput').addClass('is-invalid');
        hasError = true;
    }

    const selectedCategories = $('.modul-category-checkbox:checked').length;
    if (selectedCategories === 0) {
        $('#error-modul-category').text('Kategori wajib dipilih (minimal 1)').show();
        hasError = true;
    }

    const linkDrive = $('#modulLinkDriveInput').val().trim();
    if (!linkDrive) {
        $('#error-modul-link_drive').text('Link Google Drive wajib diisi').show();
        $('#modulLinkDriveInput').addClass('is-invalid');
        hasError = true;
    } else if (!linkDrive.includes('drive.google.com')) {
        $('#error-modul-link_drive').text('Link harus dari Google Drive').show();
        $('#modulLinkDriveInput').addClass('is-invalid');
        hasError = true;
    }

    const thumbnailFile = $('#thumbnailModul')[0].files[0];
    if (!id && !thumbnailFile) {
        $('#error-modul-thumbnail').text('Thumbnail wajib diupload').show();
        $('#thumbnailModul').addClass('is-invalid');
        hasError = true;
    } else if (thumbnailFile) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(thumbnailFile.type)) {
            $('#error-modul-thumbnail').text('Format gambar harus JPG, PNG, atau WEBP').show();
            $('#thumbnailModul').addClass('is-invalid');
            hasError = true;
        } else if (thumbnailFile.size > 2 * 1024 * 1024) {
            $('#error-modul-thumbnail').text('Ukuran gambar maksimal 2MB').show();
            $('#thumbnailModul').addClass('is-invalid');
            hasError = true;
        }
    }

    if (hasError) return false;

    const $btn = $form.find('[type="submit"]');
    const origText = $btn.html();
    $form.data('submitting', true);
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

    const url = id ? `${modulBaseUrl}/admin/modul/ubah/${id}` : `${modulBaseUrl}/admin/modul/tambah`;

    $.ajax({
        url: url,
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.success) {
                alert(res.message);
                location.reload();
            } else {
                $form.data('submitting', false);
                $btn.prop('disabled', false).html(origText);
                if (res.errors) {
                    Object.keys(res.errors).forEach(field => {
                        const errorDiv = $(`#error-modul-${field}`);
                        if (errorDiv.length) {
                            errorDiv.text('' + res.errors[field]).show();
                            $(`[name="${field}"]`).addClass('is-invalid');
                        }
                    });
                } else {
                    alert(res.message || 'Gagal menyimpan modul.');
                }
            }
        },
        error: function() {
            $form.data('submitting', false);
            $btn.prop('disabled', false).html(origText);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    });
});

function editModul(id) {
    const modul = dataModuls.find(m => m.id == id);
    if (!modul) return;
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#titleModul').text('Edit Modul');
    $('#modulId').val(modul.id);
    $('#modulTitleInput').val(modul.title);
    $('.modul-category-checkbox').prop('checked', false);
    if (Array.isArray(modul.categories)) {
        modul.categories.forEach(cat => {
            $(`#modCat${cat.id}`).prop('checked', true);
        });
    }
    $('#modulLinkDriveInput').val(modul.link_drive);
    $('#thumbnailModul').removeAttr('required');
    $('#modalModul').modal('show');
}

function hapusModul(id) {
    if (confirm('Yakin hapus modul ini?')) {
        $.post(`${modulBaseUrl}/admin/modul/hapus/${id}`, function(res) {
            alert(res.message);
            if (res.success) location.reload();
        });
    }
}
