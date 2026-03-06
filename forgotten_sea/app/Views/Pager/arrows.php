<?php $pager->setSurroundCount(0) ?>

<nav aria-label="Page navigation" class="d-flex justify-content-between align-items-center w-100">
    <!-- Page Précédente -->
    <?php if ($pager->hasPrevious()) : ?>
        <a href="<?= $pager->getPrevious() ?>" class="btn btn-dark rounded-circle shadow-lg d-flex align-items-center justify-content-center border-0" style="width: 50px; height: 50px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" aria-label="Précédent">
            <span class="fs-4 fw-bold">&lt;</span>
        </a>
    <?php else: ?>
        <span class="btn btn-secondary rounded-circle shadow-sm d-flex align-items-center justify-content-center disabled opacity-50 border-0" style="width: 50px; height: 50px;">
            <span class="fs-4 fw-bold">&lt;</span>
        </span>
    <?php endif ?>

    <!-- Indicateur de page au centre -->
    <span class="badge bg-light text-dark shadow-sm border px-4 py-2 rounded-pill fs-6 fw-normal">
        Page <?= $pager->getCurrentPageNumber() ?> / <?= $pager->getPageCount() ?>
    </span>

    <!-- Page Suivante -->
    <?php if ($pager->hasNext()) : ?>
        <a href="<?= $pager->getNext() ?>" class="btn btn-dark rounded-circle shadow-lg d-flex align-items-center justify-content-center border-0" style="width: 50px; height: 50px; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'" aria-label="Suivant">
            <span class="fs-4 fw-bold">&gt;</span>
        </a>
    <?php else: ?>
        <span class="btn btn-secondary rounded-circle shadow-sm d-flex align-items-center justify-content-center disabled opacity-50 border-0" style="width: 50px; height: 50px;">
            <span class="fs-4 fw-bold">&gt;</span>
        </span>
    <?php endif ?>
</nav>
