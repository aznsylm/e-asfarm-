(function ($) {
    'use strict';

    var cfg = window.KOT_CONFIG || {};
    var baseUrl = cfg.baseUrl || '/pengguna/kelas-orang-tua';
    var activeModulData = null;
    var needReloadAfterModal = false;

    function escHtml(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showBoxAlert($box, type, msg) {
        if (typeof window.showToast === 'function') {
            var tMap = { danger: 'error', success: 'success', warning: 'warning', info: 'info' };
            window.showToast(tMap[type] || 'info', $('<div>').html(msg).text());
        }
        $box.html(
            '<div class="alert alert-' + type + ' alert-dismissible fade show py-2 small">' +
            msg +
            '<button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Tutup"></button>' +
            '</div>'
        );
    }

    var isSubmittingQuiz = false;
    var isSubmittingTkb  = false;
    var isSubmittingSwam = false;

    function handleAuthError(xhr, fallbackMsg) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.pesan) {
            return xhr.responseJSON.pesan;
        }
        if (xhr && (xhr.status === 401 || xhr.status === 403)) {
            return 'Sesi atau token keamanan Anda telah berakhir. Silakan muat ulang halaman lalu coba kembali.';
        }
        return fallbackMsg;
    }

    function formatValidationErrorHtml(xhr, fallbackMsg) {
        if (xhr && xhr.responseJSON && xhr.responseJSON.errors && typeof xhr.responseJSON.errors === 'object') {
            var list = Object.values(xhr.responseJSON.errors).filter(Boolean).map(escHtml);
            if (list.length > 0) {
                return list.join('<br>');
            }
        }
        return escHtml(handleAuthError(xhr, fallbackMsg));
    }

    // 1. BUKA MODAL MODUL
    $(document).on('click', '.js-open-modul', function () {
        var modulId = $(this).data('modul-id');
        needReloadAfterModal = false;
        $('#modalBelajarBody').html('<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>Memuat materi...</div>');
        window.bsModalShow('#modalBelajar');

        $.getJSON(baseUrl + '/modul/' + modulId)
            .done(function (res) {
                if (res.status !== 'sukses') {
                    $('#modalBelajarBody').html('<div class="alert alert-danger mb-0">' + escHtml(res.pesan || 'Gagal memuat modul.') + '</div>');
                    return;
                }
                activeModulData = res.data;
                renderModalContent();
            })
            .fail(function (xhr) {
                var msg = handleAuthError(xhr, 'Gagal memuat detail modul.');
                $('#modalBelajarBody').html('<div class="alert alert-danger mb-0">' + escHtml(msg) + '</div>');
            });
    });

    $('#modalBelajar').on('hidden.bs.modal', function () {
        if (needReloadAfterModal) {
            window.location.reload();
        }
    });

    function isMateriWajib(jenis) {
        return activeModulData && Array.isArray(activeModulData.materi_wajib) && activeModulData.materi_wajib.indexOf(jenis) !== -1;
    }

    function getMateriProgress(jenis) {
        return (activeModulData && activeModulData.progres && activeModulData.progres[jenis]) ? activeModulData.progres[jenis] : null;
    }

    function renderMateriCard(jenis, label, iconClass, judul, contentHtml, hasContent) {
        var prog = getMateriProgress(jenis);
        var isOpened = !!(prog && prog.dibuka_pada);
        var isDone = !!(prog && prog.selesai_pada);
        var wajib = isMateriWajib(jenis);

        var badgeHtml = '';
        if (!hasContent) {
            badgeHtml = '<span class="badge badge-secondary">Belum diunggah Admin (Opsional)</span>';
        } else if (isDone) {
            badgeHtml = '<span class="badge badge-success"><i class="bi bi-check-lg mr-1"></i>Selesai</span>';
        } else if (isOpened) {
            badgeHtml = '<span class="badge badge-info">Sudah Dibuka</span>';
        } else {
            badgeHtml = '<span class="badge badge-warning">Belum Dibuka</span>';
        }

        var html = '<div class="kot-materi-box ' + (isDone ? 'is-done' : '') + '" data-materi-box="' + jenis + '">';
        html += '<div class="d-flex flex-wrap justify-content-between align-items-center mb-2">';
        html += '<div><i class="' + iconClass + ' mr-2"></i><strong>' + label + ':</strong> ' + escHtml(judul) + '</div>';
        html += '<div>' + badgeHtml + '</div>';
        html += '</div>';

        if (hasContent) {
            html += '<div class="d-flex flex-wrap mb-2" style="gap: 0.5rem;">';
            html += '<button type="button" class="btn btn-sm btn-outline-primary js-buka-materi" data-jenis="' + jenis + '"><i class="bi bi-book mr-1"></i> Buka &amp; Pelajari ' + label + '</button>';
            html += '<button type="button" class="btn btn-sm ' + (isDone ? 'btn-success' : 'btn-primary') + ' js-selesai-materi" data-jenis="' + jenis + '" ' + (!isOpened || isDone ? 'disabled' : '') + '>';
            html += '<i class="bi bi-check-lg mr-1"></i> ' + (isDone ? 'Sudah Selesai' : 'Tandai Selesai') + '</button>';
            html += '</div>';
            html += '<div class="mt-3 kot-materi-viewer ' + (isOpened ? '' : 'd-none') + '" id="viewer-' + jenis + '">' + contentHtml + '</div>';
        } else {
            html += '<div class="small text-muted">Konten ' + label.toLowerCase() + ' belum diunggah oleh tim E-Asfarm dan tidak menghalangi Anda melanjutkan ke Mini Quiz.</div>';
        }

        html += '</div>';
        return html;
    }

    function renderModalContent() {
        var d = activeModulData;
        $('#modalTahapLabel').text(d.nama_tahap + (d.fokus_tahap ? ' — ' + d.fokus_tahap : ''));
        $('#modalBelajarLabel').text('Minggu ' + d.nomor_minggu + ' — Ruang Belajar & Mini Quiz');

        // 1. Artikel
        var hasArtikel = !!(d.konten_artikel || d.file_artikel_url);
        var artikelBody = '';
        if (d.konten_artikel) {
            artikelBody += '<div class="kot-artikel-body">' + d.konten_artikel + '</div>';
        }
        if (d.file_artikel_url) {
            artikelBody += '<div class="mt-2"><a href="' + escHtml(d.file_artikel_url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-earmark-pdf mr-1"></i> Unduh / Buka Dokumen Artikel PDF</a></div>';
        }

        // 2. Poster
        var hasPoster = !!d.file_poster_url;
        var posterBody = '';
        if (hasPoster) {
            posterBody = '<div class="text-center"><img src="' + escHtml(d.file_poster_url) + '" alt="' + escHtml(d.judul_poster) + '" loading="lazy" class="img-fluid rounded border" style="max-height:460px;">' +
                '<div class="mt-2"><a href="' + escHtml(d.file_poster_url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Buka Gambar Ukuran Penuh</a></div></div>';
        }

        // 3. Video
        var hasVideo = !!d.url_video;
        var videoBody = '';
        if (hasVideo) {
            if (d.video_embed_url && d.video_embed_url.indexOf('youtube.com/embed') !== -1) {
                videoBody = '<div class="ratio ratio-16x9 rounded overflow-hidden border"><iframe src="' + escHtml(d.video_embed_url) + '" allowfullscreen loading="lazy"></iframe></div>';
            } else if (d.video_embed_url) {
                videoBody = '<video controls class="w-100 rounded border" style="max-height:420px;"><source src="' + escHtml(d.video_embed_url) + '"></video>';
            } else {
                videoBody = '<a href="' + escHtml(d.url_video) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger">Tonton Video Pembelajaran</a>';
            }
        }

        var html = '';
        html += renderMateriCard('artikel', 'Artikel', 'bi bi-file-text text-primary', d.judul_artikel, artikelBody, hasArtikel);
        html += renderMateriCard('poster', 'Poster', 'bi bi-image text-primary', d.judul_poster, posterBody, hasPoster);
        html += renderMateriCard('video', 'Video', 'bi bi-play-circle text-primary', d.judul_video, videoBody, hasVideo);

        // 4. Mini Quiz Section
        html += '<hr><div id="kotQuizWrapper">';
        html += '<div class="d-flex flex-wrap justify-content-between align-items-center mb-2">';
        html += '<h6 class="fw-bold mb-0">Mini Quiz Minggu ' + d.nomor_minggu + '</h6>';
        html += '<span class="mz-badge mz-badge-neutral">Batas Lulus: &ge; ' + d.batas_lulus + '%</span>';
        html += '</div>';

        if (d.riwayat_terakhir) {
            var cls = d.riwayat_terakhir.lulus ? 'success' : 'warning';
            html += '<div class="alert alert-' + cls + ' py-2 small mb-3">';
            html += 'Percobaan terakhir (#' + d.riwayat_terakhir.percobaan + '): Skor <strong>' + d.riwayat_terakhir.skor_persen + '%</strong> — ';
            html += d.riwayat_terakhir.lulus ? '<strong>LULUS</strong> (Minggu berikutnya terbuka).' : 'Belum lulus. Anda dapat mengulangi Mini Quiz.';
            html += '</div>';
        }

        if (!d.semua_materi_selesai) {
            html += '<div class="alert alert-secondary small mb-0">Mini Quiz terkunci. Buka dan klik <strong>Tandai Selesai</strong> pada semua materi yang tersedia di atas terlebih dahulu.</div>';
        } else if (!d.soal || d.soal.length === 0) {
            html += '<div class="alert alert-warning small mb-0">Soal Mini Quiz belum tersedia untuk minggu ini.</div>';
        } else {
            html += '<form id="formMiniQuiz">';
            $.each(d.soal, function (idx, s) {
                html += '<div class="kot-quiz-card" data-soal-id="' + s.id + '">';
                html += '<div class="fw-bold small mb-2">' + (idx + 1) + '. ' + escHtml(s.pertanyaan) + '</div>';
                ['A', 'B', 'C', 'D'].forEach(function (opt) {
                    var key = 'opsi_' + opt.toLowerCase();
                    var inputId = 'q_' + s.id + '_' + opt;
                    html += '<div class="form-check kot-choice-item">';
                    html += '<input type="radio" id="' + inputId + '" name="jawaban[' + s.id + ']" value="' + opt + '" class="form-check-input" required>';
                    html += '<label class="form-check-label" for="' + inputId + '"><strong>' + opt + '.</strong> ' + escHtml(s[key]) + '</label>';
                    html += '</div>';
                });
                html += '<div class="js-pembahasan mt-2 d-none"></div>';
                html += '</div>';
            });
            html += '<div id="quizResultBox"></div>';
            html += '<button type="submit" class="btn btn-primary w-100" id="btnKirimKuis">Kirim Jawaban Mini Quiz</button>';
            html += '</form>';
        }
        html += '</div>';

        $('#modalBelajarBody').html(html);
        $('#modalBelajarHint').text(
            d.semua_materi_selesai
                ? 'Semua materi selesai. Silakan kerjakan Mini Quiz di bagian bawah.'
                : 'Klik "Buka & Pelajari" terlebih dahulu agar tombol "Tandai Selesai" aktif.'
        );
    }

    // 2. BUKA MATERI -> CATAT dibuka_pada
    $(document).on('click', '.js-buka-materi', function () {
        if (!activeModulData) return;
        var jenis = $(this).data('jenis');
        var $viewer = $('#viewer-' + jenis);
        $viewer.removeClass('d-none');

        var $btnSelesai = $('.js-selesai-materi[data-jenis="' + jenis + '"]');
        $.post(baseUrl + '/materi/buka', { modul_id: activeModulData.id, jenis_materi: jenis })
            .done(function (res) {
                if (res && res.status === 'sukses') {
                    activeModulData.progres = activeModulData.progres || {};
                    activeModulData.progres[jenis] = res.data;
                    if (!res.data.selesai_pada) {
                        $btnSelesai.prop('disabled', false);
                    }
                    needReloadAfterModal = true;
                } else if (typeof window.showToast === 'function') {
                    window.showToast('error', (res && res.pesan) || 'Sesi berakhir. Muat ulang halaman.');
                }
            })
            .fail(function (xhr) {
                if (typeof window.showToast === 'function') {
                    window.showToast('error', handleAuthError(xhr, 'Gagal mencatat progres materi. Periksa koneksi internet Anda.'));
                }
            });
    });

    // 3. TANDAI SELESAI MATERI
    $(document).on('click', '.js-selesai-materi', function () {
        if (!activeModulData) return;
        var $btn = $(this);
        var jenis = $btn.data('jenis');
        $btn.prop('disabled', true);

        $.post(baseUrl + '/materi/selesai', { modul_id: activeModulData.id, jenis_materi: jenis })
            .done(function (res) {
                if (res.status === 'sukses') {
                    activeModulData.progres = activeModulData.progres || {};
                    activeModulData.progres[jenis] = activeModulData.progres[jenis] || {};
                    activeModulData.progres[jenis].selesai_pada = res.data.selesai_pada;
                    activeModulData.semua_materi_selesai = !!res.data.semua_materi_selesai;
                    needReloadAfterModal = true;
                    var $body = $('#modalBelajarBody');
                    var scrollPos = $body.scrollTop();
                    renderModalContent();
                    $body.scrollTop(scrollPos);
                }
            })
            .fail(function (xhr) {
                $btn.prop('disabled', false);
                if (typeof window.showToast === 'function') {
                    window.showToast('error', handleAuthError(xhr, 'Gagal menandai materi selesai.'));
                }
            });
    });

    // 4. KIRIM MINI QUIZ
    $(document).on('submit', '#formMiniQuiz', function (e) {
        e.preventDefault();
        if (!activeModulData || isSubmittingQuiz) return;

        isSubmittingQuiz = true;
        var $btn = $('#btnKirimKuis');
        $btn.prop('disabled', true).text('Memeriksa jawaban...');

        var payload = $(this).serialize() + '&modul_id=' + encodeURIComponent(activeModulData.id);
        $.post(baseUrl + '/kuis/kirim', payload)
            .done(function (res) {
                isSubmittingQuiz = false;
                if (res.status !== 'sukses') {
                    showBoxAlert($('#quizResultBox'), 'danger', escHtml(res.pesan || 'Gagal mengirim kuis.'));
                    $btn.prop('disabled', false).text('Kirim Jawaban Mini Quiz');
                    return;
                }

                var d = res.data;
                needReloadAfterModal = true;

                $.each(d.pembahasan || [], function (_, item) {
                    var $box = $('.kot-quiz-card[data-soal-id="' + item.soal_id + '"] .js-pembahasan');
                    var badge = item.benar
                        ? '<span class="mz-badge mz-badge-success me-1">Benar</span>'
                        : '<span class="mz-badge mz-badge-danger me-1">Kurang Tepat (Kunci: ' + escHtml(item.kunci_jawaban) + ')</span>';
                    $box.removeClass('d-none').html(
                        '<div class="p-2 rounded small bg-light border-start border-3 ' + (item.benar ? 'border-success' : 'border-danger') + '">' +
                        badge + ' ' + escHtml(item.pembahasan || '') +
                        '</div>'
                    );
                });

                var msg = 'Skor Anda: <strong>' + d.skor_persen + '%</strong> (' + d.benar + ' dari ' + d.total_soal + ' soal benar, batas lulus ' + d.batas_lulus + '%). ';
                if (d.lulus) {
                    msg += '<strong>Selamat, Anda LULUS!</strong> ';
                    if (d.sertifikat_baru) {
                        msg += 'Seluruh program selesai — Sertifikat Kelulusan PDF Anda kini tersedia di bagian atas dashboard!';
                    } else {
                        msg += 'Minggu berikutnya kini telah terbuka.';
                    }
                    showBoxAlert($('#quizResultBox'), 'success', msg);
                    $btn.prop('disabled', false).text('Ulangi Mini Quiz (Opsional)');
                } else {
                    msg += 'Skor belum mencapai batas lulus. Pelajari pembahasan di atas lalu coba lagi.';
                    showBoxAlert($('#quizResultBox'), 'warning', msg);
                    $btn.prop('disabled', false).text('Ulangi Mini Quiz');
                }
            })
            .fail(function (xhr) {
                isSubmittingQuiz = false;
                showBoxAlert($('#quizResultBox'), 'danger', escHtml(handleAuthError(xhr, 'Terjadi kesalahan saat mengirim kuis.')));
                $btn.prop('disabled', false).text('Kirim Jawaban Mini Quiz');
            });
    });

    // 5. SIMPAN CATATAN TUMBUH KEMBANG (1x/bulan)
    $('#formTumbuhKembang').on('submit', function (e) {
        e.preventDefault();
        if (isSubmittingTkb) return;
        isSubmittingTkb = true;
        var $form = $(this);
        var $btn = $('#btnSimpanTkb');
        $btn.prop('disabled', true).text('Menyimpan...');

        $.post(baseUrl + '/tumbuh-kembang/simpan', $form.serialize())
            .done(function (res) {
                if (!res || res.status !== 'sukses') {
                    isSubmittingTkb = false;
                    showBoxAlert($('#tkbAlertBox'), 'danger', escHtml((res && res.pesan) || 'Sesi berakhir atau gagal menyimpan. Silakan muat ulang halaman.'));
                    $btn.prop('disabled', false).text('Simpan Catatan Tumbuh Kembang');
                    return;
                }
                showBoxAlert($('#tkbAlertBox'), 'success', escHtml(res.pesan || 'Catatan tumbuh kembang tersimpan.'));
                setTimeout(function () { window.location.reload(); }, 900);
            })
            .fail(function (xhr) {
                isSubmittingTkb = false;
                showBoxAlert($('#tkbAlertBox'), 'danger', formatValidationErrorHtml(xhr, 'Gagal menyimpan data tumbuh kembang.'));
                $btn.prop('disabled', false).text('Simpan Catatan Tumbuh Kembang');
            });
    });

    // 6. SIMPAN CATATAN SWAMEDIKASI (Simpan saja / Simpan & Cek WA)
    function submitSwamedikasi(kirimWa) {
        if (isSubmittingSwam) return;
        isSubmittingSwam = true;
        $('#inputKirimWa').val(kirimWa ? '1' : '0');
        var $form = $('#formSwamedikasi');
        var $btnSaja = $('#btnSimpanSaja');
        var $btnWa = $('#btnSimpanWa');
        var origSaja = $btnSaja.html();
        var origWa = $btnWa.html();
        $btnSaja.prop('disabled', true).text('Menyimpan...');
        $btnWa.prop('disabled', true);

        $.post(baseUrl + '/swamedikasi/simpan', $form.serialize())
            .done(function (res) {
                if (!res || res.status !== 'sukses') {
                    isSubmittingSwam = false;
                    showBoxAlert($('#swamedikasiAlertBox'), 'danger', escHtml((res && res.pesan) || 'Sesi berakhir atau gagal menyimpan. Silakan muat ulang halaman.'));
                    $btnSaja.prop('disabled', false).html(origSaja);
                    $btnWa.prop('disabled', false).html(origWa);
                    return;
                }
                var htmlMsg = '<strong>' + escHtml(res.pesan || 'Tersimpan.') + '</strong>';
                if (Array.isArray(res.peringatan) && res.peringatan.length > 0) {
                    htmlMsg += '<ul class="mb-0 mt-1 ps-3">';
                    res.peringatan.forEach(function (p) {
                        htmlMsg += '<li>' + escHtml(p) + '</li>';
                    });
                    htmlMsg += '</ul>';
                }
                if (kirimWa && res.wa && res.wa.url) {
                    htmlMsg += '<div class="mt-2"><a href="' + escHtml(res.wa.url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm"><i class="bi bi-whatsapp me-1"></i> Buka WhatsApp Sekarang</a></div>';
                }
                showBoxAlert($('#swamedikasiAlertBox'), (res.peringatan && res.peringatan.length) ? 'warning' : 'success', htmlMsg);

                if (kirimWa && res.wa && res.wa.url) {
                    var opened = window.open(res.wa.url, '_blank', 'noopener,noreferrer');
                    if (opened) {
                        setTimeout(function () { window.location.reload(); }, 1800);
                    } else {
                        isSubmittingSwam = false;
                        $btnSaja.prop('disabled', false).html(origSaja);
                        $btnWa.prop('disabled', false).html(origWa);
                    }
                } else {
                    setTimeout(function () { window.location.reload(); }, 1200);
                }
            })
            .fail(function (xhr) {
                isSubmittingSwam = false;
                showBoxAlert($('#swamedikasiAlertBox'), 'danger', formatValidationErrorHtml(xhr, 'Gagal menyimpan catatan obat.'));
                $btnSaja.prop('disabled', false).html(origSaja);
                $btnWa.prop('disabled', false).html(origWa);
            });
    }

    $('#formSwamedikasi').on('submit', function (e) {
        e.preventDefault();
        submitSwamedikasi(false);
    });

    $('#btnSimpanWa').on('click', function () {
        var form = document.getElementById('formSwamedikasi');
        if (form && !form.reportValidity()) {
            return;
        }
        submitSwamedikasi(true);
    });

    // 7. KIRIM ULANG WA DARI TABEL REKAP
    $(document).on('click', '.js-kirim-wa', function () {
        var id = $(this).data('id');
        var $btn = $(this);
        $btn.prop('disabled', true);

        $.post(baseUrl + '/swamedikasi/kirim-wa/' + id)
            .done(function (res) {
                if (res && res.status === 'sukses' && res.wa && res.wa.url) {
                    window.open(res.wa.url, '_blank', 'noopener,noreferrer');
                    setTimeout(function () { window.location.reload(); }, 800);
                } else if (typeof window.showToast === 'function') {
                    window.showToast('error', (res && res.pesan) || 'Gagal membuat tautan WhatsApp.');
                    $btn.prop('disabled', false);
                }
            })
            .fail(function (xhr) {
                if (typeof window.showToast === 'function') {
                    window.showToast('error', handleAuthError(xhr, 'Gagal membuat tautan WhatsApp.'));
                }
                $btn.prop('disabled', false);
            });
    });
})(jQuery);
