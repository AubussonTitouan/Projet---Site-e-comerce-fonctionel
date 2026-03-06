<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>
 
<div class="container mt-4">
    <h2 class="text-start mb-4 text-dark">Admin panel</h2>

    <div class="list-group">
        <a href="<?=base_url('admin/users/page/1')?>" class="list-group-item list-group-item-action">Modifier Utilisateurs</a>
        <a href="<?=base_url('admin/products/page/1')?>" class="list-group-item list-group-item-action">Modifier Produits</a>
        <a href="<?=base_url('admin/categories')?>" class="list-group-item list-group-item-action">Modifier Categories</a>
        <a href="<?=base_url('admin/orders')?>" class="list-group-item list-group-item-action">Les Commandes</a>
    </div>    

</div>

<?= $this->endSection() ?>