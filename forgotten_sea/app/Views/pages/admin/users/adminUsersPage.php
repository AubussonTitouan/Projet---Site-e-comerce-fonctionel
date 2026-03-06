<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2>Liste des utilisateurs</h2>
    <div class="d-flex align-items-center gap-2">
        <a href="<?=base_url('admin')?>" class="btn btn-secondary">Retour</a>
        <div class="input-group flex-grow-1">
            <form method="post" action="<?= base_url('admin/users/page/1') ?>" class="w-100">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un utilisateur" value="<?= esc($search ?? '') ?>">
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
            </form>

        </div>
    </div>

    <br>
    <?php if(count($users)>0):?>
        <table class="table table-sm align-items-center">
            <thead>
                <tr>
                    <th class="col-2 text-dark">Nom</th>
                    <th class="col-2 text-dark">Prenom</th>
                    <th class="col-2 text-dark">Admin</th>
                    <th class="col-2 text-dark"></th>
                </tr>
            </thead>
            <tbody id="content-admin-users">
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><strong><?= $user->firstname ?></strong></td>
                        <td><?= $user->lastname ?></td>

                        <td>
                            <?php
                                $statusLabel = match ($user->is_admin) {
                                    "1" => "Admin",
                                    default => "Client"
                                };

                                $statusColor = match ($user->is_admin) {
                                    "1" => "success",
                                    default => "secondary"
                                };
                            ?>
                            <span class="badge bg-<?= $statusColor ?>"><?= $statusLabel ?></span>
                        </td>
                        <td><a href="<?=base_url('admin/users/user/'.$user->id)?>" class="btn btn-secondary" type="button">Voir plus</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex align-items-center gap-2">
            <?php if ($numPage > 1): ?>
                <a href="<?=base_url('admin/users/page/').($numPage-1)?>" class="btn btn-primary leftPage"><</a>
            <?php endif; ?>
                <span>Page <?= $numPage ?> sur <?= $numberOfPages ?></span>
            <?php if ($numPage < $numberOfPages): ?>
                <a href="<?=base_url('admin/users/page/').($numPage+1)?>" class="btn btn-primary leftPage">></a>
            <?php endif; ?>
        </div>

    <?php else:?>
        <?php if($search!=null && $search!=''):?>
            <h3>Aucun résultat pour : <?=$search?></h3>
        <?php else:?>
            <h3>Aucun Utilisateur existant.</h3>
        <?php endif?>
    <?php endif?>
    <br>
</div>

<?= $this->endSection() ?>