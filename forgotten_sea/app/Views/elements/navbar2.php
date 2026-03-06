<nav id="navbar" class="navbar fixed-top shadow bg-dark px-4 z-2 border border-dark rounded-bottom">
  <div class="container-fluid d-flex align-items-center">

    <div class="col-1"></div>

    <!-- Logo + nom du site -->
    <div class="col-3 navbar-nav flex-row align-items-center justify-content-start">
      <img src="<?= base_url('img/logo5.png') ?>" alt="logo" class="navbar-brand me-3" style="width:150px;">
      <div>
        <h1 class="text-white"><?= esc(env('app.name')) ?></h1>
        <h6 class="ms-1 text-white">Découvrez ce que la mer a oublié</h6>
      </div>
    </div>

    <div class="col-2 d-flex justify-content-center align-items-center">

      <div class="row">
        <div class="col">
          <button id="btn-home" class=" btn text-white rounded-0 h7 fs-5">
            Accueil
          </button>
        </div>
        <div class="col">
          <button id="btn-products" class="btn text-white rounded-0 h7 fs-5">
            Exploration
          </button>
        </div>

      </div>
    </div>

   
  

    <!-- Boutons de connection/panier -->

    <div class="col-2 d-flex align-items-center justify-content-end">



      <?php //if (!empty($basketProducts) && empty($hideBasketBtn)) : 
      ?>
      <div class="position-relative" style="z-index: 1045;">
        <button type="button" id="btn-basket" class="btn text-white rounded-0 me-3 d-none h7 fs-5" style="width: 145px;"></button>
        <div id="dropdown-basket" class="position-absolute mt-3 d-none" style="width: 320px; left: -7px;">
          <?= view('pages/basket.php') ?>
        </div>
      </div>
      <?php //endif; 
      ?>


      <?php if (empty($hideLoginBtn)) : ?>
        <div class="position-relative" style="z-index: 1045;">

          
          <?php if (auth()->loggedIn()): // Si connecté, affiche le dropdown ?>
            <button type="button" id="btn-user" class="btn btn-white  h7 <?= auth()->loggedIn() ? 'Logged' : '' ?>" style="width: 145px;">
              <?= auth()->loggedIn() ? 'Mon compte' : 'Se connecter' ?></button>
            <div id="dropdown-login" class="position-absolute mt-3 d-none" style="width: 320px; right: -7px;">
              <?= view('shield/dropdown.php') ?>
            </div>


          <?php else: // si deconnecter, affiche un bouton qui renvois vers la page de connection?>
            <a href="<?= base_url('login') ?>" class="btn btn-white  h7" style="width: 145px;">Se connecter</a>
          <?php endif; ?>

        </div>

      <?php endif; ?>

    </div>

    <div class="col-1 d-flex justify-content-start">
      <?php if(is_admin()): 
      ?>
      <button id="btn-admin" class="btn"><img src="<?= base_url('img/admin-gear.png') ?>" alt="admin panel" style="width:35px;"></button>
      <?php endif;
      ?>
    </div>

  </div>

</nav>