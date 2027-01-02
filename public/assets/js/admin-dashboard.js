const baseUrl = window.location.origin;

function getRichHtml(selector) {
    const $el = $(selector);
    if ($el.length && $.fn.summernote && $el.next('.note-editor').length) {
        return ($el.summernote('code') || '').trim();
    }
    return ($el.val() || '').trim();
}

function setRichHtml(selector, html) {
    const $el = $(selector);
    const val = html || '';
    if ($el.length && $.fn.summernote && $el.next('.note-editor').length) {
        $el.summernote('code', val);
    } else if ($el.length) {
        $el.val(val);
    }
}

function syncRichHtml(selector) {
    const $el = $(selector);
    if ($el.length && $.fn.summernote && $el.next('.note-editor').length) {
        $el.val($el.summernote('code') || '');
    }
}

function lockAjaxForm($form) {
    if ($form.data('submitting')) return false;
    $form.data('submitting', true);
    const $btn = $form.find('[type="submit"]');
    $btn.data('orig-html', $btn.html());
    $btn.prop('disabled', true).text('Menyimpan...');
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
    setRichHtml('#contentArtikel', '');
    $('#imageArtikel').val('');
    $('#imageArtikelReqMark').show();
    $('#currentArtikelImage').hide().text('');
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    window.bsModalShow('#modalArtikel');
}

// FAQ
function tambahFaq() {
    $('#formFaq')[0].reset();
    $('#faqId').val('');
    $('#titleFaq').text('Tambah Tanya Jawab');
    $('.faq-category-checkbox').prop('checked', false);
    $('#pertanyaanInput').val('');
    setRichHtml('#jawabanFaq', '');
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('.helper-text').hide();
    window.bsModalShow('#modalFaq');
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
    window.bsModalShow('#modalPoster');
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
        $('#roleInput').val('pengguna');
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
                window.showToast('success', res.message || 'Data berhasil disimpan.');
                setTimeout(() => location.reload(), 650);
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
                    window.showToast('error', res.message || 'Gagal menyimpan data.');
                }
            }
        },
        error: function(xhr) {
            unlockAjaxForm($form);
            const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terjadi kesalahan. Silakan coba lagi.';
            window.showToast('error', msg);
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

    window.bsModalShow('#modalPengguna');
}

function hapusPengguna(id) {
    window.showConfirm({
        title: 'Hapus Data Akun?',
        message: 'Akun yang sudah memiliki riwayat monitoring atau kelas sebaiknya dinonaktifkan saja. Lanjutkan hapus?',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/pengguna/hapus/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Data akun dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus data.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

// ARTIKEL
$('#formArtikel').on('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    
    syncRichHtml('#contentArtikel');
    
    // Client-side validation
    let hasError = false;
    
    // Validate title
    const title = $('#titleInput').val().trim();
    if (!title) {
        $('#error-title').text('Judul artikel wajib diisi').show();
        $('#titleInput').addClass('is-invalid');
        hasError = true;
    } else if (title.length < 5 || title.length > 150) {
        $('#error-title').text('Judul artikel harus 5–150 karakter').show();
        $('#titleInput').addClass('is-invalid');
        hasError = true;
    }
    
    // Validate category (checkbox)
    const selectedCategories = $('.artikel-category-checkbox:checked').length;
    if (selectedCategories === 0) {
        $('#error-category').text('Kategori wajib dipilih (minimal 1)').show();
        hasError = true;
    }
    
    // Validate content (cek panjang teks murni, bukan tag HTML)
    const content = getRichHtml('#contentArtikel');
    const plainContent = $('<div>').html(content).text().replace(/\s+/g, ' ').trim();
    if (!plainContent) {
        $('#error-content').text('Konten artikel wajib diisi').show();
        hasError = true;
    } else if (plainContent.length < 20) {
        $('#error-content').text('Konten artikel minimal 20 karakter teks').show();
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
            if (res.success) {
                window.showToast('success', res.message || 'Artikel berhasil disimpan.');
                setTimeout(() => location.reload(), 650);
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
                    window.showToast('error', res.message || 'Gagal menyimpan artikel.');
                }
            }
        },
        error: function(xhr) {
            unlockAjaxForm($form);
            window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Silakan coba lagi.');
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

    let checkedCount = 0;
    if (Array.isArray(article.categories) && article.categories.length > 0) {
        article.categories.forEach(cat => {
            const $cb = $(`#artCat${cat.id}`);
            if ($cb.length) {
                $cb.prop('checked', true);
                checkedCount++;
            }
        });
    }
    // Fallback jika pivot article_categories kosong: cocokkan berdasarkan nama articles.category
    if (checkedCount === 0 && article.category) {
        const targetName = String(article.category).trim().toLowerCase();
        $('.artikel-category-checkbox').each(function () {
            const nm = String($(this).data('name') || '').trim().toLowerCase();
            if (nm && nm === targetName) {
                $(this).prop('checked', true);
            }
        });
    }

    setRichHtml('#contentArtikel', article.content || '');
    $('#imageArtikel').removeAttr('required').val('');
    $('#imageArtikelReqMark').hide();
    if (article.image) {
        $('#currentArtikelImage').text('Gambar saat ini: ' + article.image).show();
    } else {
        $('#currentArtikelImage').hide().text('');
    }
    window.bsModalShow('#modalArtikel');
}

function hapusArtikel(id) {
    window.showConfirm({
        title: 'Hapus Artikel?',
        message: 'Artikel yang dihapus tidak dapat dikembalikan.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/artikel/hapus/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Artikel dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus artikel.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

function setujuiArtikel(id) {
    window.showConfirm({
        title: 'Terbitkan Artikel?',
        message: 'Artikel ini akan disetujui dan tampil di halaman publik.',
        confirmText: 'Terbitkan',
        variant: 'primary',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/artikel/setujui/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Artikel diterbitkan.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menyetujui artikel.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

function tolakArtikel(id) {
    window.showConfirm({
        title: 'Tolak Artikel?',
        message: 'Artikel ini akan dipindahkan ke tab Ditolak.',
        confirmText: 'Tolak',
        variant: 'danger',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/artikel/tolak/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Artikel ditolak.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menolak artikel.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

function previewArtikel(id) {
    const article = dataArticles.find(a => a.id == id);
    if (!article) return;

    $('#previewArtikelId').val(article.id);
    $('#previewTitle').text(article.title);
    $('#previewCategory').text(article.category || '-');
    $('#previewAuthor').text(article.author_name || '-');
    $('#previewContent').html(article.content);

    const status = article.status || 'pending';
    $('#previewStatus').val(status);

    const statusText = {
        'pending': 'Menunggu Persetujuan',
        'approved': 'Terbit',
        'rejected': 'Ditolak'
    };
    const statusClass = {
        'pending': 'mz-badge mz-badge-warning',
        'approved': 'mz-badge mz-badge-success',
        'rejected': 'mz-badge mz-badge-danger'
    };
    $('#previewStatusBadge').text(statusText[status]).attr('class', statusClass[status]);

    const date = article.created_at ? new Date(article.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'}) : '-';
    $('#previewDate').text(date);

    const imgPath = article.image && article.image.includes('uploads/articles/') ? article.image : 'uploads/articles/' + (article.image || '');
    $('#previewImage').attr('src', `${baseUrl}/${imgPath}`);

    window.bsModalShow('#modalPreviewArtikel');
}

function updateStatusArtikel() {
    const id = $('#previewArtikelId').val();
    const status = $('#previewStatus').val();

    const statusText = {
        'pending': 'Menunggu Persetujuan',
        'approved': 'Terbit di Publik',
        'rejected': 'Ditolak'
    };

    window.showConfirm({
        title: 'Ubah Status Artikel?',
        message: `Status artikel akan diubah menjadi "${statusText[status]}".`,
        confirmText: 'Simpan',
        variant: 'primary',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/artikel/update-status/${id}`, { status: status })
                .done(function(res) {
                    if (res.success) {
                        window.bsModalHide('#modalPreviewArtikel');
                        window.showToast('success', res.message || 'Status artikel diperbarui.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal memperbarui status.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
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
    window.bsModalHide('#modalPreviewArtikel');
    setTimeout(() => editArtikel(id), 300);
}

function hapusArtikelFromPreview() {
    const id = $('#previewArtikelId').val();
    window.bsModalHide('#modalPreviewArtikel');
    setTimeout(() => hapusArtikel(id), 300);
}

// FAQ
$('#formFaq').on('submit', function(e) {
    e.preventDefault();

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    syncRichHtml('#jawabanFaq');
    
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
    const jawaban = getRichHtml('#jawabanFaq');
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
        if (res.success) {
            window.showToast('success', res.message || 'Tanya jawab berhasil disimpan.');
            setTimeout(() => location.reload(), 650);
        } else {
            unlockAjaxForm($form);
            if (res.errors) {
                Object.keys(res.errors).forEach(field => {
                    const errorDiv = field === 'category' ? $('#error-faq-category') : $(`#error-${field}`);
                    if (errorDiv.length) {
                        errorDiv.text(res.errors[field]).show();
                        $(`[name="${field}"]`).addClass('is-invalid');
                    }
                });
            } else {
                window.showToast('error', res.message || 'Gagal menyimpan tanya jawab.');
            }
        }
    }).fail(function(xhr) {
        unlockAjaxForm($form);
        window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Silakan coba lagi.');
    });
});

function editFaq(id) {
    const faq = dataFaqs.find(f => f.id == id);
    if (!faq) return;
    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');
    $('#titleFaq').text('Edit Tanya Jawab');
    $('#faqId').val(faq.id);
    $('.faq-category-checkbox').prop('checked', false);
    if (Array.isArray(faq.categories)) {
        faq.categories.forEach(cat => {
            $(`#faqCat${cat.id}`).prop('checked', true);
        });
    }
    $('[name="pertanyaan"]').val(faq.pertanyaan);
    setRichHtml('#jawabanFaq', faq.jawaban || '');
    window.bsModalShow('#modalFaq');
}

function hapusFaq(id) {
    window.showConfirm({
        title: 'Hapus Tanya Jawab?',
        message: 'Data tanya jawab yang dihapus tidak dapat dikembalikan.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/faq/hapus/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Tanya jawab dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus tanya jawab.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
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
            if (res.success) {
                window.showToast('success', res.message || 'Poster berhasil disimpan.');
                setTimeout(() => location.reload(), 650);
            } else {
                unlockAjaxForm($form);
                if (res.errors) {
                    Object.keys(res.errors).forEach(field => {
                        const errorDiv = field === 'title' ? $('#error-poster-title') :
                                       field === 'category' ? $('#error-poster-category') :
                                       $(`#error-${field}`);
                        if (errorDiv.length) {
                            errorDiv.text(res.errors[field]).show();
                            $(`[name="${field}"]`).addClass('is-invalid');
                        }
                    });
                } else {
                    window.showToast('error', res.message || 'Gagal menyimpan poster.');
                }
            }
        },
        error: function(xhr) {
            unlockAjaxForm($form);
            window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Terjadi kesalahan. Silakan coba lagi.');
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
    window.bsModalShow('#modalPoster');
}

function hapusPoster(id) {
    window.showConfirm({
        title: 'Hapus Poster?',
        message: 'Poster yang dihapus tidak dapat dikembalikan.',
        confirmText: 'Ya, Hapus',
        variant: 'danger',
        onConfirm: function() {
            return $.post(`${baseUrl}/admin/poster/hapus/${id}`)
                .done(function(res) {
                    if (res.success) {
                        window.showToast('success', res.message || 'Poster dihapus.');
                        setTimeout(() => location.reload(), 650);
                    } else {
                        window.showToast('error', res.message || 'Gagal menghapus poster.');
                    }
                })
                .fail(function(xhr) {
                    window.showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghubungi server.');
                });
        }
    });
}

// Reset modal (aman jika modal tidak punya <form> seperti #modalPreviewArtikel)
$('.modal').on('hidden.bs.modal', function() {
    const form = $(this).find('form')[0];
    if (form) form.reset();
    $(this).find('[type="hidden"]').not('[name="padukuhan_id"], [name="role"]').val('');
    if ($(this).is('#modalArtikel')) {
        setRichHtml('#contentArtikel', '');
        $('#currentArtikelImage').hide().text('');
        $('#imageArtikelReqMark').show();
    }
    if ($(this).is('#modalFaq')) {
        setRichHtml('#jawabanFaq', '');
    }
    const titleEl = $(this).find('.modal-title');
    if (titleEl.length) titleEl.text(titleEl.text().replace('Edit', 'Tambah'));
    $(this).find('[type="file"]').attr('required', 'required');

    $('.error-message').hide().text('');
    $('.form-control, .form-select').removeClass('is-invalid');

    setRichHtml('#contentArtikel', '');
    setRichHtml('#jawabanFaq', '');
    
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
