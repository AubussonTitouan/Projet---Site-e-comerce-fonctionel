<?php
$hideLoginBtn = $hideLoginBtn ?? false;
$hideLayoutBg = $hideLayoutBg ?? false;
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?? 'title' ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>" />

    <script>
        const baseUrl = "<?= base_url() ?>"
    </script>

    <script src="<?= base_url('js/navbar.js') ?>" defer></script>
    <script src="<?= base_url('js/login.js') ?>" defer></script>
    <script src="<?= base_url('js/basket.js') ?>" defer></script>
    <script src="<?= base_url('js/admin.js') ?>" defer></script>
    <script src="<?= base_url('js/user.js') ?>" defer></script>



</head>

<body>

    <?php
    define('NAVBAR_HEIGHT', 100);
    define('FOOTER_HEIGHT', 40);

    echo view('elements/navbar');
    ?>

    <div id="container-body" 
        class="container <?= $hideLayoutBg ? 'col-12 col-lg-6 mx-auto' : 'px-5 ' ?> bg-white" 
        style="height: calc(100vh - <?= NAVBAR_HEIGHT + FOOTER_HEIGHT ?>px);
                        margin-top: <?= NAVBAR_HEIGHT ?>px; 
                        margin-bottom:<?= FOOTER_HEIGHT ?>px;
                        overflow-y: auto;
                        overflow-x: hidden;
                        scrollbar-gutter: stable;">

        <!-- Div pour les messages d'erreurs -->
        <div id="alert-content" class="d-flex justify-content-center mt-3 ">
            <div id="alert-message" class="position-absolute alert text-center col-4 d-none z-3 fs-5" role="alert"></div>
        </div>

        <!-- Overlay -->
        <div id="overlay"
            class="position-fixed top-0 start-0 w-100 h-100 bg-white opacity-25 d-none z-1">
        </div>

        <?= $this->renderSection('content'); ?>

    </div>

    <?= view('elements/footer');?>

</body>

</html>