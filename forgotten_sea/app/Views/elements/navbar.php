<?php $iconSize = 35;?>

<nav id="navbar" class="navbar navbar-expand-xl navbar-dark fixed-top shadow bg-dark px-4 z-2 border border-dark" style="height: <?= NAVBAR_HEIGHT ?>px">
  <div class="container d-flex align-items-center justify-content-between">

    <!-- Logo + titre -->
    <div class="navbar-nav flex-row align-items-center">
      <img src="<?= base_url('img/logo5.png') ?>" alt="logo" class="navbar-brand me-3" style="width:150px;">
      <div class="d-none d-md-block"> <!-- visible uniquement XL+ -->
        <h1 class="text-white h7"><?= esc(env('app.name')) ?></h1>
        <h6 class="ms-1 text-white h7">Découvrez ce que la mer a oublié</h6>
      </div>
    </div>

    <!-- Menu central -->
    <div class="d-flex align-items-center">

      <!-- Accueil -->
      <button id="btn-home" class="btn text-white rounded-0 d-flex align-items-center justify-content-center me-4 px-0 py-2">
        <span class="d-none d-lg-inline h7 fs-5 mx-3">Accueil</span>
        <img class="d-lg-none" src="<?= base_url('img/home.png')?>" alt="Accueil" style="max-width: <?= $iconSize ?>px">
      </button>

      <!-- Exploration -->
      <button id="btn-products" class="btn text-white rounded-0 d-flex align-items-center justify-content-center me-3 px-0 py-2">
        <span class="d-none d-lg-inline h7 fs-5 mx-3">Exploration</span>
        <img class="d-lg-none" src="<?= base_url('img/explore.png')?> " alt="Exploration" style="width: <?= $iconSize ?>px">
      </button>
    </div>

    <!-- Boutons droite (panier + compte) -->
    <div class="d-flex align-items-center position-relative">

      <!-- Panier -->
      <div class=" me-3">
        <button id="btn-basket" class="btn text-white rounded-0 d-flex align-items-center justify-content-center px-0 py-2 d-none"
                style="min-width:45px;">
          <span class="d-none d-lg-inline h7 fs-5 ms-2 me-1">Panier</span>
          <img class="d-lg-none  me-1" src="<?= base_url('img/basket.png')?> " alt="Panier" style="width: <?= $iconSize ?>px">
          <span id="span-basket" class="me-1"></span>
        </button>
        <div id="dropdown-basket" class="position-absolute mt-3 d-none" style="width:420px; right:-7px;">
          <?= view('pages/basket.php') ?>
        </div>
      </div>

      <!-- Compte -->
      <?php if (empty($hideLoginBtn)) : ?>
        <div class="">
          <?php if (auth()->loggedIn()): ?>
            <button id="btn-user" class="btn btn-white d-flex align-items-center justify-content-center p-0 Logged"
                    style="min-width:45px; height:45px;">
              <span class="d-none d-lg-inline h7 mx-3">Mon compte</span>
              <img class="d-lg-none" src="<?= base_url('img/user.png')?> " alt="Mon compte" style="width: <?= $iconSize ?>px">
              </button>

            <div id="dropdown-login" class="position-absolute mt-3 d-none z-3" style="width:420px; right:-7px;">
              <?= view('shield/dropdown.php') ?>
            </div>
          <?php else: ?>
            <a href="<?= base_url('login') ?>" class="btn btn-white d-flex align-items-center justify-content-center p-0"
               style="min-width:45px; height:45px;">
              <span class="d-none d-lg-inline h7 mx-3">Se connecter</span>
              <img class="d-lg-none" src="<?= base_url('img/user.png')?> " alt="Mon compte" style="width: <?= $iconSize ?>px">
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    </div>

  </div>
</nav>
