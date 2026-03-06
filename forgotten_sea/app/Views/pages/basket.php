<div id="container-basket"
     class="shadow rounded text-center border border-dark bg-white p-3 d-flex flex-column w-100"
     style="max-height: 420px">

    <table class="table table-sm align-items-center mb-0" style="table-layout: fixed;">
        <thead class="sticky-top bg-white">
            <tr>
                <th  class="text-start" style="width: 150px">Nom</th>
                <th  style="width: 55px">Qté</th>
                <th >€</th>
                <th >
                    <img src="<?= base_url('img/save_white.png') ?>"
                         alt="save" style="width:22px;"
                         id="btn-save" class="btn btn-warning d-none p-0">
                </th>
            </tr>
        </thead>
    </table>

    <div class="flex-grow-1 w-100" style="overflow-y: auto; overflow-x: none;">
        <table id="basket-table" class="table table-sm align-items-center mb-0" style="table-layout: fixed;">
            <tbody id="content-basket">
                <!-- lignes JS -->
            </tbody>
        </table>
    </div>
    
    <h5 class="my-2"> Total : <span id="amount-basket"></span></h6>

    <div class="d-flex justify-content-between mb-2">
    <button id="btn-undoBasket" type="button" class="btn btn-dark mx-3 col d-none">Annuler</button>
    <button id="btn-okRemoveBasket" type="button" class="btn btn-danger mx-3 col d-none">Supprimer</button>
    <button id="btn-modifyBasket" type="button" class="btn btn-warning mx-3 col d-none">Modifier</button>
    <button id="btn-goPayment" class="btn btn-dark mx-3 col">Valider</button>
    </div>

</div>

<!-- TEMPLATE DISPLAY NONE -->
<table class="d-none">
    <tbody>
        <tr id="template-basket" class="d-none">
            <td class="py-3 product-name text-start"></td>
            <td class="py-3">
                <input type="number" class="form-control form-control-sm qty-input" style="max-width: 55px;" min="1" max="99">
            </td>
            <td class="py-3 product-price"></td>
            <td class="py-3">
                <button type="button" class="btn btn-dark btn-sm RemoveProduct p-0" style="height:30px; width:30px;">X</button>
            </td>
        </tr>
    </tbody>
</table>


<?php if (session()->getFlashdata('error')): ?>
    <div id="php-error-message" data-message="<?= esc(session()->getFlashdata('error')) ?>" style="display:none;"></div>
<?php endif; ?>