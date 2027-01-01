const baseUrl = window.location.origin;

function lockAjaxForm($form) {
    if ($form.data('submitting')) return false;
    $form.data('submitting', true);
    const $btn = $form.find('[type="submit"]');
    $btn.data('orig-html', $btn.html());
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');
    return true;
}

function unlockAjaxForm($form) {
    $form.data('submitting', false);
    const $btn = $form.find('[type="submit"]');
    if ($btn.data('orig-html')) {
        $btn.html($btn.data('orig-html'));
    }
    $btn.prop('disabled', false);
}

// ARTIKEL
function tambahArtikel() {
    $('#formArtikel')[0].reset();
    $('#artikelId').val('');
    $('#titleArtikel').text('Tambah Artikel');
    $('#titleInput').val('');
    $('.artikel-category-checkbox').prop('checked', false);
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.contentArtikel) {
        CKEDITOR.instances.contentArtikel.setData('');
    }
    $('#imageArtikel').attr('required', 'required');
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    $('#modalArtikel').modal('show');
}

// FAQ
function tambahFaq() {
    $('#formFaq')[0].reset();
    $('#faqId').val('');
    $('#titleFaq').text('Tambah FAQ');
    $('.faq-category-checkbox').prop('checked', false);
    $('#pertanyaanInput').val('');
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.jawabanFaq) {
        CKEDITOR.instances.jawabanFaq.setData('');
    }
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    $('#modalFaq').modal('show');
}

// POSTER
function tambahPoster() {
    $('#formPoster')[0].reset();
    $('#posterId').val('');
    $('#titlePoster').text('Tambah Poster');
    $('#posterTitleInput').val('');
    $('.poster-category-checkbox').prop('checked', false);
    $('#linkDriveInput').val('');
    $('#thumbnailPoster').attr('required', 'required');
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    $('#modalPoster').modal('show');
}

// MODUL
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

// PENGGUNA / PASIEN
function tambahPengguna() {
    $('#formPengguna')[0].reset();
    $('#penggunaId').val('');
    $('#penggunaAuthProvider').val('manual');
    $('#titlePengguna').text('Tambah Pasien Manual');

    $('#fullNameInput').val('');
    $('#usernameInput').val('');
    $('#emailInput').val('').prop('readonly', false).removeClass('bg-light');
    $('#phone_number').val('');
    $('#padukuhan_id').val('');
    $('#genderInput').val('');
    $('#birthDateInput').val('');
    $('#addressInput').val('');
    $('#activeInput').val('1');
    $('#activeFieldWrap').hide();
    $('#googleAccountNotice').hide();

    if ($('#roleInput').length) {
        $('#roleInput').val('pengguna').prop('disabled', false);
        $('#roleFieldWrap').show();
    }
    $('#padReqMark').hide();
    $('#phoneReqMark').show();

    $('#passwordFieldAdd').show();
    $('#password').attr('disabled', false).attr('required', 'required').val('');

    $('#passwordFieldEdit').hide();
    $('#password_edit').attr('disabled', true).removeAttr('required').val('');
    $('#resetPasswordCheck').prop('checked', false);
    $('#passwordResetField').hide();

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();

    $('#modalPengguna').modal('show');
}

$('#formPengguna').on('submit', function(e) {
    e.preventDefault();

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    let hasError = false;
    const id = $('#penggunaId').val();
    const isGoogle = $('#penggunaAuthProvider').val() === 'google';
    const currentRole = $('#roleInput').length ? $('#roleInput').val() : 'pengguna';
    const isAdminRole = currentRole === 'admin';

    // Nama Lengkap
    const fullName = $('#fullNameInput').val().trim();
    if (!fullName || fullName.length < 3 || fullName.length > 100) {
        $('#error-full_name').text('Nama lengkap harus 3–100 karakter.').show();
        $('#fullNameInput').addClass('is-invalid');
        hasError = true;
    }

    // Username
    const username = $('#usernameInput').val().trim();
    if (!username || username.length < 3 || username.length > 30) {
        $('#error-username').text('Username harus 3–30 karakter.').show();
        $('#usernameInput').addClass('is-invalid');
        hasError = true;
    }

    // Email (dilewati jika akun Google readonly)
    if (!isGoogle) {
        const email = $('#emailInput').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email || !emailRegex.test(email)) {
            $('#error-email').text('Format email tidak valid.').show();
            $('#emailInput').addClass('is-invalid');
            hasError = true;
        }
    }

    // Password (hanya tambah baru atau reset akun manual)
    if (!id) {
        const password = $('#password').val();
        if (!password || password.length < 8) {
            $('#error-password').text('Password minimal 8 karakter.').show();
            $('#password').addClass('is-invalid');
            hasError = true;
        }
    } else if (!isGoogle && $('#resetPasswordCheck').is(':checked')) {
        const passwordEdit = $('#password_edit').val();
        if (!passwordEdit || passwordEdit.length < 8) {
            $('#error-password-edit').text('Password baru minimal 8 karakter.').show();
            $('#password_edit').addClass('is-invalid');
            hasError = true;
        }
    }

    // Nomor WhatsApp: wajib saat tambah baru atau role Admin; opsional saat edit Pasien
    let phone = $('#phone_number').val().replace(/[^0-9]/g, '');
    if (phone.startsWith('62')) phone = '0' + phone.slice(2);
    $('#phone_number').val(phone);

    const phoneRequired = !id || isAdminRole;
    if (phoneRequired && !phone) {
        $('#error-phone_number').text('Nomor WhatsApp wajib diisi.').show();
        $('#phone_number').addClass('is-invalid');
        hasError = true;
    } else if (phone && !/^08[0-9]{8,13}$/.test(phone)) {
        $('#error-phone_number').text('Nomor WA harus 10–15 digit diawali 08.').show();
        $('#phone_number').addClass('is-invalid');
        hasError = true;
    }

    // Padukuhan: wajib hanya untuk Admin
    if ($('#padukuhan_id').is(':visible') && !$('#padukuhan_id').is(':disabled') && isAdminRole) {
        if (!$('#padukuhan_id').val()) {
            $('#error-padukuhan_id').text('Padukuhan wajib dipilih untuk Admin.').show();
            $('#padukuhan_id').addClass('is-invalid');
            hasError = true;
        }
    }

    // Tanggal lahir
    const birthVal = $('#birthDateInput').val();
    const todayStr = new Date().toISOString().slice(0, 10);
    if (birthVal && (birthVal > todayStr || birthVal < '1920-01-01')) {
        $('#error-birth_date').text('Tanggal lahir tidak valid.').show();
        $('#birthDateInput').addClass('is-invalid');
        hasError = true;
    }

    if (hasError) {
        return false;
    }

    const $form = $(this);
    if (!lockAjaxForm($form)) return false;

    const url = id ? `${baseUrl}/admin/pengguna/ubah/${id}` : `${baseUrl}/admin/pengguna/tambah`;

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
                unlockAjaxForm($form);
                if (res.errors) {
                    Object.keys(res.errors).forEach(field => {
                        const errorDiv = $(`#error-${field}`);
                        if (errorDiv.length) {
                            errorDiv.text(res.errors[field]).show();
                            $(`[name="${field}"]`).addClass('is-invalid');
                        }
                    });
                } else {
                    alert(res.message || 'Gagal menyimpan data.');
                }
            }
        },
        error: function(xhr) {
            unlockAjaxForm($form);
            const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terjadi kesalahan. Silakan coba lagi.';
            alert(msg);
        }
    });
});

function editPengguna(id) {
    const user = dataUsers.find(u => u.id == id);
    if (!user) return;

    const isGoogle = user.auth_provider === 'google';
    const isAdminRole = user.role === 'admin';

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    $('#titlePengguna').text(isAdminRole ? 'Edit Admin Padukuhan' : 'Edit Profil Pasien');
    $('#penggunaId').val(user.id);
    $('#penggunaAuthProvider').val(user.auth_provider || 'manual');
    $('#fullNameInput').val(user.full_name || user.username || '');
    $('#usernameInput').val(user.username || '');
    $('#emailInput').val(user.email || '').prop('readonly', isGoogle).toggleClass('bg-light', isGoogle);
    $('#phone_number').val(user.phone_number || '');
    $('#padukuhan_id').val(user.padukuhan_id !== null && user.padukuhan_id !== undefined ? user.padukuhan_id : '');
    $('#genderInput').val(user.gender || '');
    $('#birthDateInput').val(user.birth_date || '');
    $('#addressInput').val(user.address || '');
    $('#activeInput').val(String(user.active !== undefined ? user.active : 1));
    $('#activeFieldWrap').show();
    $('#googleAccountNotice').toggle(isGoogle);

    if ($('#roleInput').length) {
        $('#roleInput').val(user.role || 'pengguna');
        $('#roleFieldWrap').toggle(!isGoogle);
    }

    $('#padReqMark').toggle(isAdminRole);
    $('#phoneReqMark').toggle(isAdminRole);

    $('#passwordFieldAdd').hide();
    $('#password').attr('disabled', true).removeAttr('required').val('');

    if (isGoogle) {
        $('#passwordFieldEdit').hide();
        $('#password_edit').attr('disabled', true).removeAttr('required').val('');
        $('#resetPasswordCheck').prop('checked', false);
        $('#passwordResetField').hide();
    } else {
        $('#passwordFieldEdit').show();
        $('#resetPasswordCheck').prop('checked', false);
        $('#passwordResetField').hide();
        $('#password_edit').attr('disabled', true).removeAttr('required').val('');
    }

    $('#modalPengguna').modal('show');
}

function hapusPengguna(id) {
    if(confirm('Yakin hapus pengguna ini?')) {
        $.post(`${baseUrl}/admin/pengguna/hapus/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

// ARTIKEL
$('#formArtikel').on('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    
    // Sync CKEditor content
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.contentArtikel) {
        CKEDITOR.instances.contentArtikel.updateElement();
    }
    
    // Client-side validation
    let hasError = false;
    
    // Validate title
    const title = $('#titleInput').val().trim();
    if (!title) {
        $('#error-title').text('Judul artikel wajib diisi').show();
        $('#titleInput').addClass('is-invalid');
        hasError = true;
    } else if (title.length < 10) {
        $('#error-title').text('Judul minimal 10 karakter').show();
        $('#titleInput').addClass('is-invalid');
        hasError = true;
    }
    
    // Validate category (checkbox)
    const selectedCategories = $('.artikel-category-checkbox:checked').length;
    if (selectedCategories === 0) {
        $('#error-category').text('Kategori wajib dipilih (minimal 1)').show();
        hasError = true;
    }
    
    // Validate content
    const content = CKEDITOR.instances.contentArtikel ? CKEDITOR.instances.contentArtikel.getData().trim() : $('#contentArtikel').val().trim();
    if (!content || content === '') {
        $('#error-content').text('Konten artikel wajib diisi').show();
        hasError = true;
    } else if (content.length < 50) {
        $('#error-content').text('Konten minimal 50 karakter').show();
        hasError = true;
    }
    
    // Validate image (only for new article)
    const id = $('#artikelId').val();
    const imageFile = $('#imageArtikel')[0].files[0];
    if (!id && !imageFile) {
        $('#error-image').text('Gambar artikel wajib diupload').show();
        $('#imageArtikel').addClass('is-invalid');
        hasError = true;
    } else if (imageFile) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(imageFile.type)) {
            $('#error-image').text('Format gambar harus JPG, PNG, atau WEBP').show();
            $('#imageArtikel').addClass('is-invalid');
            hasError = true;
        } else if (imageFile.size > 2 * 1024 * 1024) {
            $('#error-image').text('Ukuran gambar maksimal 2MB').show();
            $('#imageArtikel').addClass('is-invalid');
            hasError = true;
        }
    }
    
    if (hasError) {
        return false;
    }
    
    const $form = $(this);
    if (!lockAjaxForm($form)) return false;

    const url = id ? `${baseUrl}/admin/artikel/ubah/${id}` : `${baseUrl}/admin/artikel/tambah`;
    
    $.ajax({
        url: url,
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(res) {
            if(res.success) {
                alert(res.message);
                location.reload();
            } else {
                unlockAjaxForm($form);
                if (res.errors) {
                    Object.keys(res.errors).forEach(field => {
                        const errorDiv = $(`#error-${field}`);
                        if (errorDiv.length) {
                            errorDiv.text('' + res.errors[field]).show();
                            $(`[name="${field}"]`).addClass('is-invalid');
                        }
                    });
                } else {
                    alert(res.message);
                }
            }
        },
        error: function() {
            unlockAjaxForm($form);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    });
});

function editArtikel(id) {
    const article = dataArticles.find(a => a.id == id);
    if (!article) return;
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#titleArtikel').text('Edit Artikel');
    $('#artikelId').val(article.id);
    $('[name="title"]').val(article.title);
    $('.artikel-category-checkbox').prop('checked', false);
    if (Array.isArray(article.categories)) {
        article.categories.forEach(cat => {
            $(`#artCat${cat.id}`).prop('checked', true);
        });
    }

    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.contentArtikel) {
        CKEDITOR.instances.contentArtikel.setData(article.content || '');
    } else {
        $('[name="content"]').val(article.content);
    }

    $('#imageArtikel').removeAttr('required');
    $('#modalArtikel').modal('show');
}

function hapusArtikel(id) {
    if(confirm('Yakin hapus artikel ini?')) {
        $.post(`${baseUrl}/admin/artikel/hapus/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

function setujuiArtikel(id) {
    if(confirm('Setujui artikel ini?')) {
        $.post(`${baseUrl}/admin/artikel/setujui/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

function tolakArtikel(id) {
    if(confirm('Tolak artikel ini?')) {
        $.post(`${baseUrl}/admin/artikel/tolak/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

function previewArtikel(id) {
    const article = dataArticles.find(a => a.id == id);
    if (!article) return;
    
    $('#previewArtikelId').val(article.id);
    $('#previewTitle').text(article.title);
    $('#previewCategory').text(article.category);
    $('#previewAuthor').text(article.author_name);
    $('#previewContent').html(article.content);
    
    const status = article.status || 'pending';
    $('#previewStatus').val(status);
    
    const statusText = {
        'pending': 'Menunggu Persetujuan',
        'approved': 'Disetujui',
        'rejected': 'Ditolak'
    };
    const statusClass = {
        'pending': 'bg-warning',
        'approved': 'bg-success',
        'rejected': 'bg-danger'
    };
    $('#previewStatusBadge').text(statusText[status]).attr('class', 'badge fs-6 ' + statusClass[status]);
    
    const date = article.created_at ? new Date(article.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-';
    $('#previewDate').text(date);
    
    const imgPath = article.image.includes('uploads/articles/') ? article.image : 'uploads/articles/' + article.image;
    $('#previewImage').attr('src', `${baseUrl}/${imgPath}`);
    
    $('#modalPreviewArtikel').modal('show');
}

function updateStatusArtikel() {
    const id = $('#previewArtikelId').val();
    const status = $('#previewStatus').val();
    
    const statusText = {
        'pending': 'Pending (Menunggu Review)',
        'approved': 'Approved (Publish ke Publik)',
        'rejected': 'Rejected (Tidak Disetujui)'
    };
    
    if(confirm(`Ubah status artikel menjadi ${statusText[status]}?`)) {
        $.post(`${baseUrl}/admin/artikel/update-status/${id}`, {status: status}, function(res) {
            alert(res.message);
            if(res.success) {
                $('#modalPreviewArtikel').modal('hide');
                location.reload();
            }
        });
    }
}

function quickApprove() {
    $('#previewStatus').val('approved');
    updateStatusArtikel();
}

function quickPending() {
    $('#previewStatus').val('pending');
    updateStatusArtikel();
}

function quickReject() {
    $('#previewStatus').val('rejected');
    updateStatusArtikel();
}

function editArtikelFromPreview() {
    const id = $('#previewArtikelId').val();
    $('#modalPreviewArtikel').modal('hide');
    setTimeout(() => editArtikel(id), 300);
}

function hapusArtikelFromPreview() {
    const id = $('#previewArtikelId').val();
    $('#modalPreviewArtikel').modal('hide');
    setTimeout(() => hapusArtikel(id), 300);
}

// FAQ
$('#formFaq').on('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    
    // Sync CKEditor content
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.jawabanFaq) {
        CKEDITOR.instances.jawabanFaq.updateElement();
    }
    
    let hasError = false;
    
    // Validate category (checkbox)
    const selectedCategories = $('.faq-category-checkbox:checked').length;
    if (selectedCategories === 0) {
        $('#error-faq-category').text('Kategori wajib dipilih (minimal 1)').show();
        hasError = true;
    }
    
    // Validate pertanyaan
    const pertanyaan = $('#pertanyaanInput').val().trim();
    if (!pertanyaan) {
        $('#error-pertanyaan').text('Pertanyaan wajib diisi').show();
        $('#pertanyaanInput').addClass('is-invalid');
        hasError = true;
    } else if (pertanyaan.length < 10) {
        $('#error-pertanyaan').text('Pertanyaan minimal 10 karakter').show();
        $('#pertanyaanInput').addClass('is-invalid');
        hasError = true;
    }
    
    // Validate jawaban
    const jawaban = CKEDITOR.instances.jawabanFaq ? CKEDITOR.instances.jawabanFaq.getData().trim() : $('#jawabanFaq').val().trim();
    if (!jawaban || jawaban === '') {
        $('#error-jawaban').text('Jawaban wajib diisi').show();
        hasError = true;
    } else if (jawaban.length < 20) {
        $('#error-jawaban').text('Jawaban minimal 20 karakter').show();
        hasError = true;
    }
    
    if (hasError) {
        return false;
    }
    
    const $form = $(this);
    if (!lockAjaxForm($form)) return false;

    const id = $('#faqId').val();
    const url = id ? `${baseUrl}/admin/faq/ubah/${id}` : `${baseUrl}/admin/faq/tambah`;
    
    $.post(url, $(this).serialize(), function(res) {
        if(res.success) {
            alert(res.message);
            location.reload();
        } else {
            unlockAjaxForm($form);
            if (res.errors) {
                Object.keys(res.errors).forEach(field => {
                    const errorDiv = field === 'category' ? $('#error-faq-category') : $(`#error-${field}`);
                    if (errorDiv.length) {
                        errorDiv.text('' + res.errors[field]).show();
                        $(`[name="${field}"]`).addClass('is-invalid');
                    }
                });
            } else {
                alert(res.message);
            }
        }
    }).fail(function() {
        unlockAjaxForm($form);
        alert('Terjadi kesalahan. Silakan coba lagi.');
    });
});

function editFaq(id) {
    const faq = dataFaqs.find(f => f.id == id);
    if (!faq) return;
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#titleFaq').text('Edit FAQ');
    $('#faqId').val(faq.id);
    $('.faq-category-checkbox').prop('checked', false);
    if (Array.isArray(faq.categories)) {
        faq.categories.forEach(cat => {
            $(`#faqCat${cat.id}`).prop('checked', true);
        });
    }
    $('[name="pertanyaan"]').val(faq.pertanyaan);

    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.jawabanFaq) {
        CKEDITOR.instances.jawabanFaq.setData(faq.jawaban || '');
    } else {
        $('[name="jawaban"]').val(faq.jawaban);
    }

    $('#modalFaq').modal('show');
}

function hapusFaq(id) {
    if(confirm('Yakin hapus FAQ ini?')) {
        $.post(`${baseUrl}/admin/faq/hapus/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

// POSTER
$('#formPoster').on('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    
    let hasError = false;
    const id = $('#posterId').val();
    
    // Validate title
    const title = $('#posterTitleInput').val().trim();
    if (!title) {
        $('#error-poster-title').text('Judul wajib diisi').show();
        $('#posterTitleInput').addClass('is-invalid');
        hasError = true;
    } else if (title.length < 5) {
        $('#error-poster-title').text('Judul minimal 5 karakter').show();
        $('#posterTitleInput').addClass('is-invalid');
        hasError = true;
    }
    
    // Validate category (checkbox)
    const selectedCategories = $('.poster-category-checkbox:checked').length;
    if (selectedCategories === 0) {
        $('#error-poster-category').text('Kategori wajib dipilih (minimal 1)').show();
        hasError = true;
    }
    
    // Validate link drive
    const linkDrive = $('#linkDriveInput').val().trim();
    if (!linkDrive) {
        $('#error-link_drive').text('Link Google Drive wajib diisi').show();
        $('#linkDriveInput').addClass('is-invalid');
        hasError = true;
    } else if (!linkDrive.includes('drive.google.com')) {
        $('#error-link_drive').text('Link harus dari Google Drive').show();
        $('#linkDriveInput').addClass('is-invalid');
        hasError = true;
    }
    
    // Validate thumbnail (only for new upload)
    const thumbnailFile = $('#thumbnailPoster')[0].files[0];
    if (!id && !thumbnailFile) {
        $('#error-thumbnail').text('Thumbnail wajib diupload').show();
        $('#thumbnailPoster').addClass('is-invalid');
        hasError = true;
    } else if (thumbnailFile) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(thumbnailFile.type)) {
            $('#error-thumbnail').text('Format gambar harus JPG, PNG, atau WEBP').show();
            $('#thumbnailPoster').addClass('is-invalid');
            hasError = true;
        } else if (thumbnailFile.size > 2 * 1024 * 1024) {
            $('#error-thumbnail').text('Ukuran gambar maksimal 2MB').show();
            $('#thumbnailPoster').addClass('is-invalid');
            hasError = true;
        }
    }
    
    if (hasError) {
        return false;
    }
    
    const $form = $(this);
    if (!lockAjaxForm($form)) return false;

    const url = id ? `${baseUrl}/admin/poster/ubah/${id}` : `${baseUrl}/admin/poster/tambah`;
    
    $.ajax({
        url: url,
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(res) {
            if(res.success) {
                alert(res.message);
                location.reload();
            } else {
                unlockAjaxForm($form);
                if (res.errors) {
                    Object.keys(res.errors).forEach(field => {
                        const errorDiv = field === 'title' ? $('#error-poster-title') : 
                                       field === 'category' ? $('#error-poster-category') : 
                                       $(`#error-${field}`);
                        if (errorDiv.length) {
                            errorDiv.text('' + res.errors[field]).show();
                            $(`[name="${field}"]`).addClass('is-invalid');
                        }
                    });
                } else {
                    alert(res.message);
                }
            }
        },
        error: function() {
            unlockAjaxForm($form);
            alert('Terjadi kesalahan. Silakan coba lagi.');
        }
    });
});

function editPoster(id) {
    const poster = dataPosters.find(p => p.id == id);
    if (!poster) return;
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#titlePoster').text('Edit Poster');
    $('#posterId').val(poster.id);
    $('#posterTitleInput').val(poster.title);
    $('.poster-category-checkbox').prop('checked', false);
    if (Array.isArray(poster.categories)) {
        poster.categories.forEach(cat => {
            $(`#postCat${cat.id}`).prop('checked', true);
        });
    }
    $('#linkDriveInput').val(poster.link_drive);
    $('#thumbnailPoster').removeAttr('required');
    $('#modalPoster').modal('show');
}

function hapusPoster(id) {
    if(confirm('Yakin hapus poster ini?')) {
        $.post(`${baseUrl}/admin/poster/hapus/${id}`, function(res) {
            alert(res.message);
            if(res.success) location.reload();
        });
    }
}

// Reset modal
$('.modal').on('hidden.bs.modal', function() {
    $(this).find('form')[0].reset();
    $(this).find('[type="hidden"]').val('');
    $(this).find('.modal-title').text($(this).find('.modal-title').text().replace('Edit', 'Tambah'));
    $(this).find('[type="file"]').attr('required', 'required');
    
    // Clear error messages
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    
    // Reset CKEditor
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.contentArtikel) {
        CKEDITOR.instances.contentArtikel.setData('');
    }
    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances.jawabanFaq) {
        CKEDITOR.instances.jawabanFaq.setData('');
    }
    
    // Reset password fields for Pengguna modal
    if ($(this).attr('id') === 'modalPengguna') {
        $('#passwordFieldAdd').show();
        $('#password').attr('disabled', false).attr('required', 'required').val('');
        
        $('#passwordFieldEdit').hide();
        $('#password_edit').attr('disabled', true).removeAttr('required').val('');
        $('#resetPasswordCheck').prop('checked', false);
        $('#passwordResetField').hide();
        
        // Clear all input fields
        $('#usernameInput').val('');
        $('#emailInput').val('');
        $('#phone_number').val('');
        $('#padukuhan_id').val('');
        
        // Hide all helper texts
        $('.helper-text').hide();
    }
});

// Clear error on input change - Artikel
$('#titleInput, #imageArtikel').on('change input', function() {
    const fieldName = $(this).attr('name');
    $(`#error-${fieldName}`).hide().text('');
    $(this).removeClass('is-invalid');
});

$('.artikel-category-checkbox').on('change', function() {
    $('#error-category').hide().text('');
});

// Clear error on input change - Pengguna
$('#usernameInput, #emailInput, #password, #password_edit, #phone_number, #padukuhan_id').on('change input', function() {
    const fieldName = $(this).attr('name');
    const errorId = this.id === 'password_edit' ? 'error-password-edit' : `error-${fieldName}`;
    $(`#${errorId}`).hide().text('');
    $(this).removeClass('is-invalid');
});

// Clear error on input change - FAQ
$('#pertanyaanInput').on('change input', function() {
    const fieldName = $(this).attr('name');
    $(`#error-${fieldName}`).hide().text('');
    $(this).removeClass('is-invalid');
});

$('.faq-category-checkbox').on('change', function() {
    $('#error-faq-category').hide().text('');
});

// Clear error on input change - Poster
$('#posterTitleInput, #linkDriveInput, #thumbnailPoster').on('change input', function() {
    const fieldName = $(this).attr('name');
    const errorId = fieldName === 'title' ? 'error-poster-title' : `error-${fieldName}`;
    $(`#${errorId}`).hide().text('');
    $(this).removeClass('is-invalid');
});

$('.poster-category-checkbox').on('change', function() {
    $('#error-poster-category').hide().text('');
});
