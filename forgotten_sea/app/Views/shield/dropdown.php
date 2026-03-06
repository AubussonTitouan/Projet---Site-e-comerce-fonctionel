<div id="content-login" class="shadow rounded text-center border border-dark bg-white p-3">

    <?php if (auth()->loggedIn()) : ?>

        <h4 class="mb-3 text-dark">Bienvenue <?= auth()->user()->username ?></h4>

        <div class="mb-1">
            <button id="btn-account" type="button" class="btn btn-outline-dark" style="width: 200px;">Mes informations</button>
        </div>
        <div class="mb-4">
            <button id="btn-order" type="button" class="btn btn-outline-dark" style="width: 200px;">Mes commandes</button>
        </div>
              <?php if(is_admin()): ?>

        <div class="">
            <button id="btn-admin" type="button" class="btn btn-outline-danger" style="width: 200px;">Admin panel</button>
        </div>

                <?php endif;?>

        <div class="mt-4">
            <button id="btn-logout" class="text-decoration-none text-center btn btn-dark col-8 m-auto">Se deconnecter</button>
        </div>
    <?php endif; ?>

</div>