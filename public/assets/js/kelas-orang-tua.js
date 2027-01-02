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

    // =========================================================================
    // LIGHTBOX GAMBAR FULLSCREEN (ARTIKEL & POSTER)
    // =========================================================================
    function openLightbox(src, title) {
        if (!src) return;
        $('#kotLightboxImg').attr('src', src).attr('alt', title || 'Pratinjau Gambar');
        $('#kotLightboxTitle').text(title || 'Pratinjau Gambar');
        $('#kotLightboxOpenRaw').attr('href', src);
        $('#kotImageLightbox').removeClass('d-none');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        $('#kotImageLightbox').addClass('d-none');
        $('#kotLightboxImg').attr('src', '');
        if ($('.modal.show').length === 0) {
            document.body.style.overflow = '';
        }
    }

    $(document).on('click', '.js-open-lightbox', function (e) {
        e.preventDefault();
        openLightbox($(this).data('src'), $(this).data('title'));
    });

    $(document).on('click', '.js-close-lightbox', function (e) {
        if ($(e.target).closest('#kotLightboxImg, .kot-lightbox-bar a').length) return;
        closeLightbox();
    });

    // Capture phase agar Escape hanya menutup Lightbox, bukan #modalBelajar di belakangnya
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !$('#kotImageLightbox').hasClass('d-none')) {
            e.preventDefault();
            e.stopPropagation();
            closeLightbox();
        }
    }, true);

    // =========================================================================
    // 1. BUKA MODAL MODUL BELAJAR
    // =========================================================================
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
        // Hentikan video/iframe agar audio tidak terus berputar di latar belakang
        $('#modalBelajarBody').empty();
        closeLightbox();
        if (needReloadAfterModal) {
            window.location.reload();
        }
    });

    function getMateriProgress(jenis) {
        return (activeModulData && activeModulData.progres && activeModulData.progres[jenis]) ? activeModulData.progres[jenis] : null;
    }

    function renderMateriCard(jenis, label, judul, contentHtml, hasContent) {
        var prog = getMateriProgress(jenis);
        var isOpened = !!(prog && prog.dibuka_pada);
        var isDone = !!(prog && prog.selesai_pada);

        // Materi selesai default ringkas (tertutup) agar halaman modal pendek & rapi; bisa dibuka kembali kapan saja
        var showViewer = isOpened && !isDone;

        var badgeHtml = '';
        if (!hasContent) {
            badgeHtml = '<span class="mz-badge mz-badge-neutral">Belum Diunggah (Opsional)</span>';
        } else if (isDone) {
            badgeHtml = '<span class="mz-badge mz-badge-success">Selesai</span>';
        } else if (isOpened) {
            badgeHtml = '<span class="mz-badge mz-badge-primary">Sedang Dipelajari</span>';
        } else {
            badgeHtml = '<span class="mz-badge mz-badge-warning">Belum Dibuka</span>';
        }

        var html = '<div class="kot-materi-box ' + (isDone ? 'is-done' : '') + '" data-materi-box="' + jenis + '">';
        html += '<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">';
        html += '<div class="min-w-0"><span class="small text-muted fw-semibold d-block">' + label + '</span><strong class="text-dark">' + escHtml(judul) + '</strong></div>';
        html += '<div class="flex-shrink-0">' + badgeHtml + '</div>';
        html += '</div>';

        if (hasContent) {
            html += '<div class="d-flex flex-wrap align-items-center gap-2">';
            if (isDone) {
                html += '<button type="button" class="btn btn-sm btn-light border js-toggle-materi" data-jenis="' + jenis + '">Lihat Lagi</button>';
                html += '<button type="button" class="btn btn-sm btn-success" disabled>Sudah Selesai</button>';
            } else if (isOpened) {
                html += '<button type="button" class="btn btn-sm btn-light border js-toggle-materi" data-jenis="' + jenis + '">Ringkas</button>';
                html += '<button type="button" class="btn btn-sm btn-primary js-selesai-materi" data-jenis="' + jenis + '">Tandai Selesai</button>';
            } else {
                html += '<button type="button" class="btn btn-sm btn-outline-primary js-buka-materi" data-jenis="' + jenis + '">Buka ' + label + '</button>';
                html += '<button type="button" class="btn btn-sm btn-primary js-selesai-materi" data-jenis="' + jenis + '" disabled>Tandai Selesai</button>';
            }
            html += '</div>';
            html += '<div class="mt-3 kot-materi-viewer ' + (showViewer ? '' : 'd-none') + '" id="viewer-' + jenis + '">' + contentHtml + '</div>';
        } else {
            html += '<div class="small text-muted">Materi ' + label.toLowerCase() + ' belum diunggah dan tidak menghalangi Anda mengerjakan Mini Quiz.</div>';
        }

        html += '</div>';
        return html;
    }

    function renderImageBlock(url, title, altText) {
        return '<div class="kot-media-frame">' +
            '<img src="' + escHtml(url) + '" alt="' + escHtml(altText) + '" loading="lazy" class="kot-media-img js-open-lightbox" data-src="' + escHtml(url) + '" data-title="' + escHtml(title) + '">' +
            '<div class="mt-2 d-flex flex-wrap justify-content-center gap-2">' +
            '<button type="button" class="btn btn-sm btn-light border js-open-lightbox" data-src="' + escHtml(url) + '" data-title="' + escHtml(title) + '">Perbesar Gambar</button>' +
            '</div></div>';
    }

    function renderModalContent() {
        var d = activeModulData;
        $('#modalTahapLabel').text(d.nama_tahap + (d.fokus_tahap ? ' — ' + d.fokus_tahap : ''));
        $('#modalBelajarLabel').text('Minggu ' + d.nomor_minggu + ' — Ruang Belajar & Mini Quiz');

        // 1. Artikel (tampilkan gambar langsung jika ada + konten rich-text rapi)
        var hasArtikel = !!(d.konten_artikel || d.file_artikel_url);
        var artikelBody = '';
        if (d.file_artikel_url) {
            var isPdf = /\.pdf(\?.*)?$/i.test(d.file_artikel_url);
            if (isPdf) {
                artikelBody += '<div class="mb-3"><a href="' + escHtml(d.file_artikel_url) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Buka Dokumen Artikel (PDF)</a></div>';
            } else {
                artikelBody += '<div class="mb-3">' + renderImageBlock(d.file_artikel_url, d.judul_artikel, d.judul_artikel) + '</div>';
            }
        }
        if (d.konten_artikel) {
            artikelBody += '<div class="kot-artikel-body">' + d.konten_artikel + '</div>';
        }

        // 2. Poster (auto-fit + lightbox zoom)
        var hasPoster = !!d.file_poster_url;
        var posterBody = hasPoster ? renderImageBlock(d.file_poster_url, d.judul_poster, d.judul_poster) : '';

        // 3. Video (YouTube Thumbnail click-to-play + referrerpolicy fix Error 153)
        var hasVideo = !!d.url_video;
        var videoBody = '';
        if (hasVideo) {
            if (d.youtube_id && d.video_embed_url) {
                videoBody = '<div class="kot-yt-facade js-play-yt-video" data-embed="' + escHtml(d.video_embed_url) + '" data-title="' + escHtml(d.judul_video) + '">' +
                    '<img src="' + escHtml(d.video_thumbnail_url) + '" alt="' + escHtml(d.judul_video) + '" loading="lazy">' +
                    '<button type="button" class="kot-yt-play-btn" aria-label="Putar video">' +
                    '<span class="kot-yt-play-circle"><i class="bi bi-play-fill"></i></span>' +
                    '<span class="kot-yt-play-label">Putar Video</span>' +
                    '</button></div>' +
                    '<div class="mt-2 d-flex justify-content-between align-items-center flex-wrap gap-2 small">' +
                    '<span class="text-muted">Jika pemutar bermasalah di perangkat Anda, buka langsung di YouTube.</span>' +
                    '<a href="' + escHtml(d.url_video) + '" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none">Tonton di YouTube</a>' +
                    '</div>';
            } else if (d.video_embed_url) {
                videoBody = '<video controls playsinline class="w-100 rounded border" style="max-height:420px;"><source src="' + escHtml(d.video_embed_url) + '"></video>';
            } else {
                videoBody = '<a href="' + escHtml(d.url_video) + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">Tonton Video Pembelajaran</a>';
            }
        }

        var html = '';
        html += renderMateriCard('artikel', 'Artikel', d.judul_artikel, artikelBody, hasArtikel);
        html += renderMateriCard('poster', 'Poster', d.judul_poster, posterBody, hasPoster);
        html += renderMateriCard('video', 'Video', d.judul_video, videoBody, hasVideo);

        // 4. Mini Quiz Section
        html += '<hr class="my-4"><div id="kotQuizWrapper">';
        html += '<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">';
        html += '<h6 class="fw-bold mb-0">Mini Quiz Minggu ' + d.nomor_minggu + '</h6>';
        html += '<span class="mz-badge mz-badge-neutral">Batas Lulus: &ge; ' + d.batas_lulus + '%</span>';
        html += '</div>';

        if (d.riwayat_terakhir) {
            var cls = d.riwayat_terakhir.lulus ? 'success' : 'warning';
            html += '<div class="alert alert-' + cls + ' py-2 small mb-3">';
            html += 'Percobaan terakhir (#' + d.riwayat_terakhir.percobaan + '): Nilai <strong>' + d.riwayat_terakhir.skor_persen + '%</strong> — ';
            html += d.riwayat_terakhir.lulus ? '<strong>LULUS</strong> (Minggu berikutnya terbuka).' : 'Belum lulus. Anda dapat mengulangi Mini Quiz.';
            html += '</div>';
        }

        if (!d.semua_materi_selesai) {
            html += '<div class="alert alert-light border small text-muted mb-0">Mini Quiz terkunci. Buka dan klik <strong>Tandai Selesai</strong> pada semua materi di atas terlebih dahulu.</div>';
        } else if (!d.soal || d.soal.length === 0) {
            html += '<div class="alert alert-warning small mb-0">Soal Mini Quiz belum tersedia untuk minggu ini.</div>';
        } else {
            html += '<form id="formMiniQuiz">';
            $.each(d.soal, function (idx, s) {
                html += '<div class="kot-quiz-card" data-soal-id="' + s.id + '">';
                html += '<div class="fw-semibold small mb-2">' + (idx + 1) + '. ' + escHtml(s.pertanyaan) + '</div>';
                ['A', 'B', 'C', 'D'].forEach(function (opt) {
                    var key = 'opsi_' + opt.toLowerCase();
                    var inputId = 'q_' + s.id + '_' + opt;
                    html += '<div class="form-check kot-choice-item mb-2">';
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
                : 'Klik "Buka" pada tiap materi terlebih dahulu agar tombol "Tandai Selesai" aktif.'
        );
    }

    function buildYoutubeFacadeHtml(d) {
        return '<div class="kot-yt-facade js-play-yt-video" data-embed="' + escHtml(d.video_embed_url) + '" data-title="' + escHtml(d.judul_video) + '">' +
            '<img src="' + escHtml(d.video_thumbnail_url) + '" alt="' + escHtml(d.judul_video) + '" loading="lazy">' +
            '<button type="button" class="kot-yt-play-btn" aria-label="Putar video">' +
            '<span class="kot-yt-play-circle"><i class="bi bi-play-fill"></i></span>' +
            '<span class="kot-yt-play-label">Putar Video</span>' +
            '</button></div>';
    }

    // Play YouTube dari Thumbnail Facade (fix Error 153 via referrerpolicy)
    $(document).on('click', '.js-play-yt-video', function () {
        var $el = $(this);
        var embed = $el.data('embed');
        var title = $el.data('title') || 'Video Pembelajaran';
        if (!embed) return;
        var sep = embed.indexOf('?') === -1 ? '?' : '&';
        var iframeHtml = '<div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark js-yt-player-wrap">' +
            '<iframe src="' + escHtml(embed + sep + 'autoplay=1') + '" ' +
            'title="' + escHtml(title) + '" ' +
            'referrerpolicy="strict-origin-when-cross-origin" ' +
            'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" ' +
            'allowfullscreen></iframe></div>';
        $el.replaceWith(iframeHtml);
    });

    // Toggle Ringkas / Lihat Lagi untuk materi yang sudah dibuka atau selesai
    $(document).on('click', '.js-toggle-materi', function () {
        var $btn = $(this);
        var jenis = $btn.data('jenis');
        var $viewer = $('#viewer-' + jenis);
        var willShow = $viewer.hasClass('d-none');
        if (willShow) {
            $viewer.removeClass('d-none');
            $btn.text('Ringkas');
        } else {
            // Hentikan video & kembalikan thumbnail agar bisa diputar lagi saat dibuka kembali
            if (jenis === 'video') {
                $viewer.find('video').each(function () { try { this.pause(); } catch (e) {} });
                if (activeModulData && activeModulData.youtube_id && $viewer.find('.js-yt-player-wrap').length) {
                    $viewer.find('.js-yt-player-wrap').replaceWith(buildYoutubeFacadeHtml(activeModulData));
                }
            }
            $viewer.addClass('d-none');
            $btn.text('Lihat Lagi');
        }
    });

    // 2. BUKA MATERI PERTAMA KALI -> CATAT dibuka_pada
    $(document).on('click', '.js-buka-materi', function () {
        if (!activeModulData) return;
        var $btn = $(this);
        var jenis = $btn.data('jenis');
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
                    $btn.removeClass('js-buka-materi btn-outline-primary')
                        .addClass('js-toggle-materi btn-light border')
                        .text('Ringkas');
                    $btn.closest('.kot-materi-box').find('.mz-badge-warning')
                        .removeClass('mz-badge-warning')
                        .addClass('mz-badge-primary')
                        .text('Sedang Dipelajari');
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
        $btn.prop('disabled', true).text('Menyimpan...');

        $.post(baseUrl + '/materi/selesai', { modul_id: activeModulData.id, jenis_materi: jenis })
            .done(function (res) {
                if (res && res.status === 'sukses') {
                    activeModulData.progres = activeModulData.progres || {};
                    activeModulData.progres[jenis] = activeModulData.progres[jenis] || {};
                    activeModulData.progres[jenis].selesai_pada = res.data.selesai_pada;
                    activeModulData.semua_materi_selesai = !!res.data.semua_materi_selesai;
                    needReloadAfterModal = true;
                    var $body = $('#modalBelajarBody');
                    var scrollPos = $body.scrollTop();
                    renderModalContent();
                    $body.scrollTop(scrollPos);
                } else {
                    $btn.prop('disabled', false).text('Tandai Selesai');
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', (res && res.pesan) || 'Gagal menandai materi selesai.');
                    }
                }
            })
            .fail(function (xhr) {
                $btn.prop('disabled', false).text('Tandai Selesai');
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
                        '<div class="p-2 rounded small bg-light border">' +
                        badge + ' ' + escHtml(item.pembahasan || '') +
                        '</div>'
                    );
                });

                var msg = 'Nilai Anda: <strong>' + d.skor_persen + '%</strong> (' + d.benar + ' dari ' + d.total_soal + ' soal benar, batas lulus ' + d.batas_lulus + '%). ';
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
                    msg += 'Nilai belum mencapai batas lulus. Pelajari pembahasan di atas lalu coba lagi.';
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

    // =========================================================================
    // 5. UNDUH GAMBAR REKAP KUIS REALTIME (PNG via HTML5 Canvas)
    // =========================================================================
    function drawRoundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    function truncateText(ctx, text, maxWidth) {
        var str = String(text || '');
        if (ctx.measureText(str).width <= maxWidth) return str;
        while (str.length > 3 && ctx.measureText(str + '...').width > maxWidth) {
            str = str.slice(0, -1);
        }
        return str + '...';
    }

    function generateRekapQuizPng(data) {
        var items = Array.isArray(data.items) ? data.items : [];
        var width = 1080;
        var rowH = 54;
        var headerH = 148;
        var infoH = 228;
        var tableHeadH = 48;
        var footerH = 74;
        var height = headerH + infoH + tableHeadH + (Math.max(items.length, 1) * rowH) + footerH + 40;

        var scale = 2;
        var canvas = document.createElement('canvas');
        canvas.width = width * scale;
        canvas.height = height * scale;
        var ctx = canvas.getContext('2d');
        ctx.scale(scale, scale);

        // Background
        ctx.fillStyle = '#F8FAFC';
        ctx.fillRect(0, 0, width, height);

        // Header Deep Navy
        ctx.fillStyle = '#13253A';
        ctx.fillRect(0, 0, width, headerH);

        // Accent bar top
        ctx.fillStyle = '#0E7AE6';
        ctx.fillRect(0, 0, width, 8);

        ctx.fillStyle = '#93C5FD';
        ctx.font = '600 16px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('E-ASFARM · KELAS ORANG TUA', 48, 52);

        ctx.fillStyle = '#FFFFFF';
        ctx.font = '700 32px "Red Hat Display", Arial, sans-serif';
        ctx.fillText('Laporan Capaian Mini Quiz', 48, 94);

        ctx.fillStyle = '#CBD5E1';
        ctx.font = '400 15px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('Diunduh pada ' + (data.tanggal_unduh || ''), 48, 124);

        // Kartu Identitas & Ringkasan KPI
        var cardX = 48;
        var cardY = headerH + 24;
        var cardW = width - 96;
        drawRoundRect(ctx, cardX, cardY, cardW, 184, 14);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();
        ctx.strokeStyle = '#E2E8F0';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        // Identitas kiri
        ctx.fillStyle = '#64748B';
        ctx.font = '600 13px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('PESERTA', cardX + 24, cardY + 34);

        ctx.fillStyle = '#13253A';
        ctx.font = '700 22px "Red Hat Display", Arial, sans-serif';
        ctx.fillText(truncateText(ctx, data.nama_ortu || '-', 420), cardX + 24, cardY + 62);

        ctx.fillStyle = '#475569';
        ctx.font = '400 15px "Nunito Sans", Arial, sans-serif';
        ctx.fillText(truncateText(ctx, 'Anak: ' + (data.nama_anak || '-') + ' (' + (data.usia_bulan || 0) + ' bulan)', 480), cardX + 24, cardY + 88);
        ctx.fillText(truncateText(ctx, 'Padukuhan: ' + (data.padukuhan || '-'), 480), cardX + 24, cardY + 112);

        // Status pill
        var isLulusAll = data.status_kelas === 'Selesai & Lulus';
        drawRoundRect(ctx, cardX + 24, cardY + 128, 175, 34, 8);
        ctx.fillStyle = isLulusAll ? '#DCFCE7' : '#EAF3FE';
        ctx.fill();
        ctx.fillStyle = isLulusAll ? '#15803D' : '#0E7AE6';
        ctx.font = '700 14px "Nunito Sans", Arial, sans-serif';
        ctx.fillText(data.status_kelas || 'Sedang Berjalan', cardX + 38, cardY + 150);

        // 2 KPI kotak di kanan
        var kpiW = 200;
        var kpiH = 136;
        var kpiY = cardY + 24;
        var kpi1X = cardX + cardW - (kpiW * 2) - 40;
        var kpi2X = cardX + cardW - kpiW - 24;

        // KPI 1: Progres
        drawRoundRect(ctx, kpi1X, kpiY, kpiW, kpiH, 12);
        ctx.fillStyle = '#F8FAFC';
        ctx.fill();
        ctx.strokeStyle = '#E2E8F0';
        ctx.stroke();
        ctx.fillStyle = '#64748B';
        ctx.font = '600 13px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('KUIS LULUS', kpi1X + 18, kpiY + 32);
        ctx.fillStyle = '#13253A';
        ctx.font = '700 32px "Red Hat Display", Arial, sans-serif';
        ctx.fillText((data.modul_lulus || 0) + ' / ' + (data.total_modul || 12), kpi1X + 18, kpiY + 78);
        ctx.fillStyle = '#0E7AE6';
        ctx.font = '600 14px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('Progres ' + (data.persen_progres || 0) + '%', kpi1X + 18, kpiY + 108);

        // KPI 2: Rata-rata
        drawRoundRect(ctx, kpi2X, kpiY, kpiW, kpiH, 12);
        ctx.fillStyle = '#F8FAFC';
        ctx.fill();
        ctx.strokeStyle = '#E2E8F0';
        ctx.stroke();
        ctx.fillStyle = '#64748B';
        ctx.font = '600 13px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('RATA-RATA NILAI', kpi2X + 18, kpiY + 32);
        ctx.fillStyle = '#13253A';
        ctx.font = '700 32px "Red Hat Display", Arial, sans-serif';
        ctx.fillText(Number(data.rata_rata_skor || 0).toFixed(1) + '%', kpi2X + 18, kpiY + 78);
        ctx.fillStyle = '#64748B';
        ctx.font = '400 13px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('Nilai terbaik mingguan', kpi2X + 18, kpiY + 108);

        // Tabel 12 Minggu (dengan clip rounded agar header & zebra row rapi)
        var tblY = cardY + 208;
        var tblH = tableHeadH + (Math.max(items.length, 1) * rowH);
        ctx.save();
        drawRoundRect(ctx, cardX, tblY, cardW, tblH, 14);
        ctx.fillStyle = '#FFFFFF';
        ctx.fill();
        ctx.clip();

        // Table Header
        ctx.fillStyle = '#F1F5F9';
        ctx.fillRect(cardX, tblY, cardW, tableHeadH);

        ctx.fillStyle = '#475569';
        ctx.font = '700 13px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('MINGGU', cardX + 20, tblY + 30);
        ctx.fillText('TOPIK MATERI', cardX + 135, tblY + 30);
        ctx.fillText('NILAI', cardX + 675, tblY + 30);
        ctx.fillText('STATUS', cardX + 775, tblY + 30);
        ctx.fillText('TANGGAL', cardX + 890, tblY + 30);

        if (items.length === 0) {
            ctx.fillStyle = '#64748B';
            ctx.font = '400 15px "Nunito Sans", Arial, sans-serif';
            ctx.fillText('Belum ada data kuis.', cardX + 20, tblY + tableHeadH + 34);
        } else {
            items.forEach(function (it, i) {
                var ry = tblY + tableHeadH + (i * rowH);
                if (i % 2 === 1) {
                    ctx.fillStyle = '#FAFBFD';
                    ctx.fillRect(cardX, ry, cardW, rowH);
                }
                ctx.strokeStyle = '#F1F5F9';
                ctx.beginPath();
                ctx.moveTo(cardX, ry);
                ctx.lineTo(cardX + cardW, ry);
                ctx.stroke();

                ctx.fillStyle = '#13253A';
                ctx.font = '700 14px "Nunito Sans", Arial, sans-serif';
                ctx.fillText('Minggu ' + it.minggu, cardX + 20, ry + 33);

                ctx.fillStyle = '#334155';
                ctx.font = '400 14px "Nunito Sans", Arial, sans-serif';
                ctx.fillText(truncateText(ctx, it.topik, 515), cardX + 135, ry + 33);

                ctx.fillStyle = '#13253A';
                ctx.font = '700 14px "Nunito Sans", Arial, sans-serif';
                ctx.fillText(it.skor !== null ? Number(it.skor).toFixed(1) + '%' : '-', cardX + 675, ry + 33);

                // Badge status
                var bg = '#F1F5F9';
                var fg = '#64748B';
                if (it.status === 'Lulus') { bg = '#DCFCE7'; fg = '#15803D'; }
                else if (it.status === 'Belum Lulus') { bg = '#FEF3C7'; fg = '#B45309'; }
                drawRoundRect(ctx, cardX + 768, ry + 13, 102, 28, 7);
                ctx.fillStyle = bg;
                ctx.fill();
                ctx.fillStyle = fg;
                ctx.font = '700 12px "Nunito Sans", Arial, sans-serif';
                ctx.fillText(it.status, cardX + 780, ry + 31);

                ctx.fillStyle = '#64748B';
                ctx.font = '400 13px "Nunito Sans", Arial, sans-serif';
                ctx.fillText(it.tgl || '-', cardX + 890, ry + 33);
            });
        }
        ctx.restore();
        drawRoundRect(ctx, cardX, tblY, cardW, tblH, 14);
        ctx.strokeStyle = '#E2E8F0';
        ctx.lineWidth = 1.5;
        ctx.stroke();

        // Footer
        var footY = tblY + tblH + 38;
        ctx.fillStyle = '#64748B';
        ctx.font = '400 14px "Nunito Sans", Arial, sans-serif';
        ctx.fillText('Program Edukasi Kesehatan Keluarga E-Asfarm · FKIK Universitas Alma Ata', cardX, footY);

        // Unduh file PNG
        var safeName = String(data.nama_ortu || 'Peserta').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_+|_+$/g, '') || 'Peserta';
        var fileName = 'Rekap_Kuis_Kelas_Orang_Tua_' + safeName + '.png';

        var triggerDownload = function (url) {
            var a = document.createElement('a');
            a.href = url;
            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        };

        if (canvas.toBlob) {
            canvas.toBlob(function (blob) {
                if (!blob) {
                    triggerDownload(canvas.toDataURL('image/png'));
                    return;
                }
                var objUrl = URL.createObjectURL(blob);
                triggerDownload(objUrl);
                setTimeout(function () { URL.revokeObjectURL(objUrl); }, 2500);
            }, 'image/png');
        } else {
            triggerDownload(canvas.toDataURL('image/png'));
        }
    }

    $('#btnUnduhGambarRekap').on('click', function () {
        var data = window.KOT_REKAP_DATA;
        if (!data) return;
        var $btn = $(this);
        var orig = $btn.text();
        $btn.prop('disabled', true).text('Menyiapkan Gambar...');

        var run = function () {
            try {
                generateRekapQuizPng(data);
                if (typeof window.showToast === 'function') {
                    window.showToast('success', 'Gambar Rekap Kuis berhasil diunduh.');
                }
            } catch (err) {
                if (typeof window.showToast === 'function') {
                    window.showToast('error', 'Gagal membuat gambar Rekap Kuis.');
                }
            } finally {
                $btn.prop('disabled', false).text(orig);
            }
        };

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(run, run);
        } else {
            run();
        }
    });

    // =========================================================================
    // 6. PERSISTENSI TAB PANTAU ANAK (FIX BUG REDIRECT TAB OBAT & HERBAL)
    // =========================================================================
    var PANTAU_TAB_KEY = 'kot_pantau_active_tab';

    function activatePantauTab(tabKey) {
        var btnId = tabKey === 'obat' ? 'tab-obat-btn' : 'tab-tkb-btn';
        var btnEl = document.getElementById(btnId);
        if (!btnEl) return;
        if (window.bootstrap && window.bootstrap.Tab) {
            window.bootstrap.Tab.getOrCreateInstance(btnEl).show();
        } else {
            btnEl.click();
        }
    }

    if (document.getElementById('kotPantauTabs')) {
        var hash = (window.location.hash || '').replace('#', '').toLowerCase();
        var saved = '';
        try { saved = sessionStorage.getItem(PANTAU_TAB_KEY) || ''; } catch (e) {}

        if (hash === 'obat' || (!hash && saved === 'obat')) {
            activatePantauTab('obat');
        }

        $('#tab-tkb-btn').on('shown.bs.tab', function () {
            try { sessionStorage.setItem(PANTAU_TAB_KEY, 'tkb'); } catch (e) {}
            if (history.replaceState) history.replaceState(null, '', '#tumbuh-kembang');
        });
        $('#tab-obat-btn').on('shown.bs.tab', function () {
            try { sessionStorage.setItem(PANTAU_TAB_KEY, 'obat'); } catch (e) {}
            if (history.replaceState) history.replaceState(null, '', '#obat');
        });

        // Sinkronisasi batas minimal lama keluhan dengan jenis pengisian
        var syncLamaMin = function () {
            var jenis = $('#formSwamedikasi [name="jenis_pengisian"]').val();
            var $lama = $('#formSwamedikasi [name="lama_keluhan_hari"]');
            if (jenis === 'Saat Anak Sakit') {
                $lama.attr('min', '1');
                if (parseInt($lama.val(), 10) < 1) $lama.val('1');
            } else {
                $lama.attr('min', '0');
            }
        };
        $('#formSwamedikasi [name="jenis_pengisian"]').on('change', syncLamaMin);
        syncLamaMin();
    }

    function reloadOnTab(tabKey, delayMs) {
        try { sessionStorage.setItem(PANTAU_TAB_KEY, tabKey); } catch (e) {}
        setTimeout(function () {
            window.location.hash = (tabKey === 'obat') ? '#obat' : '#tumbuh-kembang';
            window.location.reload();
        }, delayMs);
    }

    // 7. SIMPAN CATATAN TUMBUH KEMBANG (1x/bulan)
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
                reloadOnTab('tkb', 900);
            })
            .fail(function (xhr) {
                isSubmittingTkb = false;
                showBoxAlert($('#tkbAlertBox'), 'danger', formatValidationErrorHtml(xhr, 'Gagal menyimpan data tumbuh kembang.'));
                $btn.prop('disabled', false).text('Simpan Catatan Tumbuh Kembang');
            });
    });

    // 8. SIMPAN CATATAN OBAT & HERBAL (Simpan saja / Simpan & Cek WA)
    function validateSwamedikasiClient() {
        var $form = $('#formSwamedikasi');
        var checkedKeluhan = $form.find('input[name="keluhan[]"]:checked').length;
        var keluhanLain = $.trim($form.find('input[name="keluhan_lainnya"]').val() || '');
        if (checkedKeluhan === 0 && keluhanLain === '') {
            showBoxAlert($('#swamedikasiAlertBox'), 'danger', 'Pilih minimal 1 keluhan anak atau isi kolom keluhan lainnya.');
            return false;
        }
        return true;
    }

    function submitSwamedikasi(kirimWa) {
        if (isSubmittingSwam) return;
        if (!validateSwamedikasiClient()) return;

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
                        reloadOnTab('obat', 1800);
                    } else {
                        isSubmittingSwam = false;
                        $btnSaja.prop('disabled', false).html(origSaja);
                        $btnWa.prop('disabled', false).html(origWa);
                    }
                } else {
                    reloadOnTab('obat', 1200);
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

    // 9. KIRIM ULANG WA DARI TABEL REKAP
    $(document).on('click', '.js-kirim-wa', function () {
        var id = $(this).data('id');
        var $btn = $(this);
        $btn.prop('disabled', true);

        $.post(baseUrl + '/swamedikasi/kirim-wa/' + id)
            .done(function (res) {
                if (res && res.status === 'sukses' && res.wa && res.wa.url) {
                    window.open(res.wa.url, '_blank', 'noopener,noreferrer');
                    reloadOnTab('obat', 800);
                } else {
                    if (typeof window.showToast === 'function') {
                        window.showToast('error', (res && res.pesan) || 'Gagal membuat tautan WhatsApp.');
                    }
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
