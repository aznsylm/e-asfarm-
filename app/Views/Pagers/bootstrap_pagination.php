<?php
$pager->setSurroundCount(1);
$pageCount = $pager->getPageCount();
if ($pageCount <= 1) {
    return;
}

$links       = $pager->links();
$currentPage = 1;
foreach ($links as $lnk) {
    if (! empty($lnk['active'])) {
        $currentPage = (int) $lnk['title'];
        break;
    }
}

$firstLink = $links[0] ?? null;
$lastLink  = $links[count($links) - 1] ?? null;
$firstNum  = $firstLink ? (int) $firstLink['title'] : 1;
$lastNum   = $lastLink ? (int) $lastLink['title'] : $pageCount;

$firstUri = $pager->getFirst();
$lastUri  = $pager->getLast();
$prevUri  = $pager->getPreviousPage();
$nextUri  = $pager->getNextPage();
?>
<?php if (! defined('EF_PAGER_ASSETS_RENDERED')): define('EF_PAGER_ASSETS_RENDERED', true); ?>
<style>
.ef-pager-wrap {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem 1rem;
    width: 100%;
}
.ef-pager-meta {
    font-size: 0.84rem;
    color: #64748B;
}
.ef-pager-meta strong {
    color: #13253A;
    font-weight: 700;
}
.ef-pager-list {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.35rem;
    list-style: none;
    margin: 0;
    padding: 0;
}
.ef-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.3rem;
    min-width: 38px;
    height: 38px;
    padding: 0 0.75rem;
    border-radius: 0.55rem;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #13253A;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.14s ease, box-shadow 0.16s ease;
    user-select: none;
}
.ef-page-btn:hover:not(.is-active):not(.is-disabled) {
    background: #F1F7FE;
    border-color: rgba(14, 122, 230, 0.45);
    color: #0E7AE6;
    transform: translateY(-1px);
}
.ef-page-btn.is-active {
    background: #0E7AE6;
    border-color: #0E7AE6;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(14, 122, 230, 0.25);
    pointer-events: none;
}
.ef-page-btn.is-disabled {
    background: #F8FAFC;
    border-color: #E2E8F0;
    color: #94A3B8;
    pointer-events: none;
    opacity: 0.75;
}
.ef-page-ellipsis {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 28px;
    height: 38px;
    color: #94A3B8;
    font-weight: 700;
    letter-spacing: 1px;
    user-select: none;
}
/* Smooth Top Progress Bar & Subtle Page Fade saat pindah halaman */
#efPageProgress {
    position: fixed;
    top: 0;
    left: 0;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #0E7AE6 0%, #38BDF8 100%);
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
}
#efPageProgress.is-loading {
    opacity: 1;
    width: 78%;
}
body.ef-nav-loading main,
body.ef-nav-loading .mz-main,
body.ef-nav-loading .content-wrapper {
    opacity: 0.62;
    transition: opacity 0.18s ease;
}
@media (max-width: 575.98px) {
    .ef-pager-wrap {
        flex-direction: column;
        align-items: center;
    }
    .ef-page-btn {
        min-width: 36px;
        height: 36px;
        padding: 0 0.6rem;
        font-size: 0.82rem;
    }
    .ef-page-nav-label {
        display: none;
    }
}
</style>
<script>
(function () {
    if (window.__efPagerReady) return;
    window.__efPagerReady = true;

    function triggerLoadingBar() {
        var bar = document.getElementById('efPageProgress');
        if (!bar) {
            bar = document.createElement('div');
            bar.id = 'efPageProgress';
            document.body.appendChild(bar);
        }
        document.body.classList.add('ef-nav-loading');
        bar.style.width = '18%';
        requestAnimationFrame(function () {
            bar.classList.add('is-loading');
            bar.style.width = '82%';
        });
    }

    window.efTriggerPageLoading = triggerLoadingBar;

    document.addEventListener('click', function (e) {
        var a = e.target.closest('a[data-ef-page]');
        if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.classList.contains('is-disabled') || a.classList.contains('is-active')) return;
        triggerLoadingBar();
    });

    window.addEventListener('pageshow', function () {
        document.body.classList.remove('ef-nav-loading');
        var bar = document.getElementById('efPageProgress');
        if (bar) {
            bar.classList.remove('is-loading');
            bar.style.width = '0';
        }
    });
})();
</script>
<?php endif; ?>

<nav class="ef-pager-wrap" aria-label="Navigasi halaman">
    <div class="ef-pager-meta">
        Halaman <strong><?= $currentPage ?></strong> dari <strong><?= $pageCount ?></strong>
    </div>
    <ul class="ef-pager-list">
        <li>
            <?php if ($prevUri): ?>
                <a class="ef-page-btn" href="<?= esc($prevUri, 'attr') ?>" data-ef-page aria-label="Halaman sebelumnya">
                    <span aria-hidden="true">&lsaquo;</span>
                    <span class="ef-page-nav-label">Sebelumnya</span>
                </a>
            <?php else: ?>
                <span class="ef-page-btn is-disabled" aria-disabled="true">
                    <span aria-hidden="true">&lsaquo;</span>
                    <span class="ef-page-nav-label">Sebelumnya</span>
                </span>
            <?php endif; ?>
        </li>

        <?php if ($firstNum > 1): ?>
            <li><a class="ef-page-btn" href="<?= esc($firstUri, 'attr') ?>" data-ef-page>1</a></li>
            <?php if ($firstNum > 2): ?>
                <li><span class="ef-page-ellipsis" aria-hidden="true">&hellip;</span></li>
            <?php endif; ?>
        <?php endif; ?>

        <?php foreach ($links as $link): ?>
            <li>
                <?php if ($link['active']): ?>
                    <span class="ef-page-btn is-active" aria-current="page"><?= esc($link['title']) ?></span>
                <?php else: ?>
                    <a class="ef-page-btn" href="<?= esc($link['uri'], 'attr') ?>" data-ef-page><?= esc($link['title']) ?></a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>

        <?php if ($lastNum < $pageCount): ?>
            <?php if ($lastNum < $pageCount - 1): ?>
                <li><span class="ef-page-ellipsis" aria-hidden="true">&hellip;</span></li>
            <?php endif; ?>
            <li><a class="ef-page-btn" href="<?= esc($lastUri, 'attr') ?>" data-ef-page><?= $pageCount ?></a></li>
        <?php endif; ?>

        <li>
            <?php if ($nextUri): ?>
                <a class="ef-page-btn" href="<?= esc($nextUri, 'attr') ?>" data-ef-page aria-label="Halaman berikutnya">
                    <span class="ef-page-nav-label">Berikutnya</span>
                    <span aria-hidden="true">&rsaquo;</span>
                </a>
            <?php else: ?>
                <span class="ef-page-btn is-disabled" aria-disabled="true">
                    <span class="ef-page-nav-label">Berikutnya</span>
                    <span aria-hidden="true">&rsaquo;</span>
                </span>
            <?php endif; ?>
        </li>
    </ul>
</nav>
