const btnGoPayment = $('#btn-goPayment')
const containerBasket = $('#container-basket')
const contentBasket = $('#content-basket')
const templateBasket = $('#template-basket')
const amountBasket = $('#amount-basket')
const qtyInput = $('.qty-input')
const btnModifyBasket = $('#btn-modifyBasket')
const btnOkRemoveBasket = $('#btn-okRemoveBasket')
const btnUndoBasket = $('#btn-undoBasket')


let oldBasket = [];
let countModify = 0


const forbiddenPrefix = '/forgotten_sea/public/paiement';
const currentPath = window.location.pathname;

if (!currentPath.startsWith(forbiddenPrefix)) {
    getBasket();
}



btnModifyBasket.on('click', () => {
    let productsQty = [];
    $('#container-basket input.modified').each(function () {
        let inputId = this.id.split('_')[1];
        let inputQty = $(this).val();

        productsQty.push({
            product: inputId,
            quantity: inputQty
        });
    });

    updateProduct(productsQty);
    $('.RemoveProduct').removeClass('btn-outline-warning')

})

btnUndoBasket.on('click', () => {
    if ($('.RemoveProduct.modified').length > 0) {
        $('.RemoveProduct.modified').removeClass('btn-danger').addClass('btn-dark').removeClass('modified');
        switchModify('danger')
    } else {
        oldBasket.forEach((oldProductQty) => {
            $('.qty-input').each(function () {
                let inputId = this.id.split('_')[1]
                if (oldProductQty.product.id == inputId) {
                    $(this).val(oldProductQty.quantity)
                    $(this).removeClass('modified')
                    $(this).removeClass('border-warning')
                }
            })
        })
        switchModify('warning')
    }
})

btnOkRemoveBasket.on('click', () => {
    const modifiedLines = $('.RemoveProduct.modified');

    if (modifiedLines.length > 0) {
        const productIds = Array.from(modifiedLines).map(line => parseInt(line.id.split('_')[1], 10));
        $('.RemoveProduct').removeClass('modified');

        deleteProducts(productIds);
    }
    switchModify('danger')

})

$('#btn-goPayment').on('click', async () => {
    if($('#btn-user').hasClass('Logged')){
        let answer = await saveBasket()
        if(answer.success) window.location.href = baseUrl + 'paiement'
    }else{
        window.location.href = baseUrl + 'login'
    }
})


// Ajoute au panier
$('#container-body').on('click', '.AddProduct', function(e) {
    e.stopPropagation()
    const idProduct = $(this).data('product-id');
    const qty = $(this).siblings('input[type="number"]').val();

    addProduct(idProduct, qty);
});

// Renvois vers la page produit
$('#container-body, #basket-table').on('click', '.ShowProduct', function () {
    let id = this.id.split('_')[1]
    window.location.href = baseUrl + 'produit/' + id
});


// Decorations pour les suppression de lignes
$('#container-basket').on('click', '.RemoveProduct', function () {
    let danger = 'danger'

    if ($(this).hasClass('btn-dark')) {
        $(this).removeClass('btn-dark').addClass('btn-danger').addClass('modified')
    } else if ($(this).hasClass('btn-outline-' + danger)) {
        $(this).removeClass('btn-outline-' + danger).addClass('btn-danger').addClass('modified')
    } else if ($(this).hasClass('btn-' + danger)) {
        if ($('.modified').length > 0) {
            $(this).removeClass('btn-' + danger).addClass('btn-outline-' + danger).removeClass('modified')
        } else {
            $(this).removeClass('btn-' + danger).addClass('btn-dark').removeClass('modified')
        }
    }
    switchModify(danger)
})

// Decoration pour les changements de quantités
$('#container-basket').on('input', '.qty-input', function () {
    let target = $(this)
    let targetId = $(this)[0].id.split('_')[1]

    oldBasket.forEach((oldProductQty) => {
        if (oldProductQty.product.id == targetId) {
            if (oldProductQty.quantity != target.val()) {
                target.addClass('modified')
                target.addClass('border-warning')

            } else {
                target.removeClass('modified')
                target.removeClass('border-warning')
            }
        }
    })
    switchModify('warning')
})


///////////
// FUNCTION

// recuperation du panier

function getBasket() {
    $.ajax({
        url: baseUrl + "api/basket/getBasket",
        type: "POST",
        dataType: "json",
        success: (answer) => {
            if (answer.success) {
                updateBasket(answer.data)
                $('#btn-basket').removeClass('d-none')
                $('#span-basket').text(' ( ' + answer.data.length + ' )')
            } else {
                    $('#btn-basket').addClass('d-none')
                    $('#dropdown-basket').addClass('d-none')
                    $('#overlay').addClass('d-none')
                
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }
    })
}

function addProduct(id, qty = 1) {

    $.ajax({
        url: baseUrl + "api/basket/addProduct",
        type: "POST",
        dataType: "json",
        data: {
            productId: id,
            productQty: qty
        },
        success: (answer) => {
            if (answer.success) {
                getBasket()
                $('#btn-basket').addClass('btn-outline-white'),
                    setTimeout(() => $('#btn-basket').removeClass('btn-outline-white'), 200)
            } else {
                console.log(answer.message)
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }

    })
}

function deleteProducts(list) {
    $.ajax({
        url: baseUrl + "api/basket/removeProduct",
        type: "POST",
        dataType: "json",
        data: {
            productIds: list
        },
        success: (answer) => {
            if (answer.success) {
                getBasket()
                setTimeout(() => switchModify('danger'), 20)
            } else {
                console.log(answer.message)
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }
    })

}

function updateProduct(list) {
    $.ajax({
        url: baseUrl + "api/basket/updateProductQty",
        type: "POST",
        dataType: "json",
        data: {
            basketLines: list
        },
        success: (answer) => {
            if (answer.success) {
                getBasket()
                $('.modified').removeClass('modified')
                setTimeout(() => switchModify('warning'), 20)
            } else {
                console.log(answer.message)
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }
    })
}

async function saveBasket() {
    return $.ajax({
        url: baseUrl + "api/basket/saveBasket",
        type: "POST",
        dataType: "json",
    })
}


function updateBasket(basket) {

    oldBasket = basket

    contentBasket.empty()

    let amount = 0

    basket.forEach(line => {
        let row = $("#template-basket").clone()
        row.removeClass("d-none")
        row.removeAttr("id")

        let price = line.quantity * line.product.price

        row.find(".product-name").text(line.product.name).attr("id", "productName_" + line.product.id).addClass("text-nowrap text-truncate").css('width', '150')
        row.find(".product-name").addClass('ShowProduct')
        row.find(".qty-input").val(line.quantity).attr("id", "qty-basket_" + line.product.id)
        row.find(".product-price").text(price.toFixed(2) + " €")
        row.find(".RemoveProduct").attr("id", "remove-basket_" + line.product.id)

        amount += price

        contentBasket.append(row)
    })

    amountBasket.text(amount.toFixed(2) + " €")

}

function switchModify(type) {
    const btnRemoveProduct = $('.RemoveProduct:not(.modified)')
    const inputQtyProduct = $('#content-basket input')

    if (type == "warning") {

        if ($('.modified').length != 0) {
            containerBasket.removeClass('border-dark')
            containerBasket.addClass('border-' + type)

            btnGoPayment.addClass('d-none')
            btnModifyBasket.removeClass('d-none')
            btnUndoBasket.removeClass('d-none')


            btnRemoveProduct.prop('disabled', true)
            btnRemoveProduct.removeClass('btn-dark')
            btnRemoveProduct.addClass('btn-outline-' + type)

        } else {
            containerBasket.removeClass('border-' + type)
            containerBasket.addClass('border-dark')

            btnModifyBasket.addClass('d-none')
            btnUndoBasket.addClass('d-none')
            btnGoPayment.removeClass('d-none')

            btnRemoveProduct.prop('disabled', false)
            btnRemoveProduct.removeClass('btn-outline-' + type)
            btnRemoveProduct.addClass('btn-dark')
        }
    } else {

        if ($('.modified').length != 0) {

            inputQtyProduct.prop('disabled', true)

            containerBasket.removeClass('border-dark')
            containerBasket.addClass('border-' + type)

            btnGoPayment.addClass('d-none')
            btnOkRemoveBasket.removeClass('d-none')
            btnUndoBasket.removeClass('d-none')


            btnRemoveProduct.removeClass('btn-dark')
            btnRemoveProduct.addClass('btn-outline-' + type)

        } else {

            inputQtyProduct.prop('disabled', false)

            containerBasket.removeClass('border-' + type)
            containerBasket.addClass('border-dark')

            btnOkRemoveBasket.addClass('d-none')
            btnUndoBasket.addClass('d-none')
            btnGoPayment.removeClass('d-none')

            btnRemoveProduct.removeClass('btn-outline-' + type)
            btnRemoveProduct.addClass('btn-dark')
        }
    }
}

function colorBasket(color, timer = 500) {

    containerBasket.removeClass('border-dark')
    containerBasket.addClass('border-' + color)

    btnGoPayment.removeClass('btn-dark')
    btnGoPayment.addClass('btn-' + color)


    $('.RemoveProduct').removeClass('btn-dark')
    $('.RemoveProduct').addClass('btn-outline-' + color)

    $('#btn-save').removeClass('btn-warning')
    $('#btn-save').addClass('btn-' + color)

    setTimeout(() => {
        containerBasket.removeClass('border-' + color)
        containerBasket.addClass('border-dark')

        btnGoPayment.removeClass('btn-' + color)
        btnGoPayment.addClass('btn-dark')

        $('.RemoveProduct').removeClass('btn-outline-' + color)
        $('.RemoveProduct').addClass('btn-dark')

        $('#btn-save').removeClass('btn-' + color)
        $('#btn-save').addClass('btn-warning')
        if (color == 'success') {
            $('#btn-save').addClass('d-none')
        }


    }, timer)

}


// Détection des erreurs de stock envoyées par le contrôleur PHP
$(document).ready(function() {
    const errorDiv = $('#php-error-message');
    if (errorDiv.length > 0) {
        const message = errorDiv.data('message');
        
        // On affiche l'alerte à l'utilisateur
        alert("⚠️ Problème de stock : " + message);
        
        // Optionnel : On peut aussi colorer le panier en rouge pour attirer l'attention
        // en utilisant ta fonction existante :
        if (typeof colorBasket === 'function') {
            colorBasket('danger', 3000);
        }
    }
});
