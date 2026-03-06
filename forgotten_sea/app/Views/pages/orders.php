<?= $this->extend('layout.php')?>
<?= $this->section('content') ?>

<?php if (isset($orders) && !empty($orders)): ?>

<div class="container mt-4">
    <h2 class="text-start mb-4 text-dark">Historique de commandes</h2>

    <div class="table-responsive ">
        <table class="table table-hover align-middle">
            <thead class="table-dark ">
                <tr>
                    <th class="bg-dark rounded-start">#</th>
                    <th class="bg-dark">Date</th>
                    <th class="bg-dark">Montant</th>
                    <th class="bg-dark">Status</th>
                    <th class="text-center bg-dark rounded-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= $order->id ?></strong></td>
                    <td><?= $order->date ?></td>
                    <td><?= number_format($order->amount, 2) ?> €</td>

                    <td>
                        <?php
                            $statusLabel = match ($order->statuts) {
                                1 => "En attente",
                                2 => "Payée",
                                3 => "Livrée",
                                default => "Inconnu"
                            };

                            $statusColor = match ($order->status) {
                                1 => "warning",
                                2 => "success",
                                3 => "primary",
                                default => "secondary"
                            };
                        ?>
                        <span class="badge bg-<?= $statusColor ?>"><?= $statusLabel ?></span>
                    </td>

                    <td class="text-center">
                        <a href="<?= base_url('commande/'.$order->id) ?>" class="btn btn-primary btn-sm">
                            Voir détails
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>
</div>

<?php else: ?>

<div class="container text-center my-5">
    <h4>Aucune commande disponible</h4>
</div>

<?php endif; ?>
<?= $this->endSection() ?>