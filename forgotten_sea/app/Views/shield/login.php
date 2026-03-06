<?php
$this->setData([
    'hideLayoutBg' => true,
    'hideLoginBtn'  => true
]);
?>

<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container m-auto col-8 text-center my-4">

    <form action="<?= url_to('login') ?>" method="post">

        <?= csrf_field() ?>

        <h4 class="fw-bold mb-5 text-dark">Déjà client ?</h4>

        <?php if (session('errors')) : ?>
        
        
        <div class="alert alert-danger text-start">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <!-- email -->
        <div class="text-start mb-3">
            <input type="text"
                class="form-control loginArea"
                id="floatingEmailInput"
                name="email"
                inputmode="email"
                autocomplete="email"
                placeholder="Adresse email"
                value="<?= old('email') ?>"
                required>
        </div>

        <!-- password -->
        <div class="text-start mb-3">
            <input type="password"
                class="form-control loginArea"
                id="floatingPasswordInput"
                name="password"
                inputmode="text"
                autocomplete="current-password"
                placeholder="Mot de passe"
                required>
        </div>

        <!-- remember me -->
        <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
            <div class="text-start mb-3" style="height: 34px;">
                <label class="form-check-label text-black">
                    <input type="checkbox"
                        name="remember"
                        class="form-check-input custom-checkbox"
                        <?php if (old('remember')): ?>
                        checked
                        <?php endif ?>>
                    Rester connecté
                </label>
            </div>
        <?php endif; ?>

        <!-- login -->
        <div class="mb-3 ">
            <button type="submit" class="btn btn-outline-dark col-8 mx-auto mt-1">Connexion</button>
        </div>

    </form>

    <!-- forgotten password -->
    <div class="">
        <?php if (setting('Auth.allowMagicLinkLogins')) : ?>
            <a class="text-decoration-none text-center text-black col-10 m-auto" href="<?= url_to('magic-link') ?>">Mot de passe oublié ?</a>
        <?php endif ?>
    </div>

        <hr class="my-5">

        <h4 class="fw-bold my-5 text-dark">Nouveau client ?</h4>

        <a href="<?= base_url('register') ?>" class="text-center btn btn-dark col-8 mx-auto">Inscription</a>
</div>

<?= $this->endSection() ?>