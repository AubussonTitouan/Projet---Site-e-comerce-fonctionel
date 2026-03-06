//   GET DOM
////////////

const alertArea = $('#alert-message')

const overlay = $('#overlay')

const btnUser = $('#btn-user')
const dropdownLogin = $('#dropdown-login')

const btnBasket = $('#btn-basket')
const dropdownBasket = $('#dropdown-basket')

const btnHome = $('#btn-home')
const btnProducts = $('#btn-products')

const btnAdmin = $('#btn-admin')



//  LISTENER
////////////

btnAdmin.on('click', () => {
    window.location.href = baseUrl + 'admin'
})
btnHome.on('click', (event) => {
    window.location.href = baseUrl
})
btnProducts.on('click', (event) => {
    window.location.href = baseUrl + 'produits'
})

$('#navbar, #footer, #overlay').not('#dropdown-basket').on('click', () => {
    if (!overlay.hasClass('d-none')) {
        dropdownBasket.addClass('d-none')
        dropdownLogin.addClass('d-none')
        overlay.addClass('d-none')
    }
})

$('#dropdown-basket').on('click', function(e){
    e.stopPropagation()
})

btnBasket.on('click', (event) => {
    event.stopPropagation()
    if (!dropdownBasket.hasClass('d-none')) {
        overlay.addClass('d-none')
    } else {
        overlay.removeClass('d-none')
    }
    dropdownLogin.addClass('d-none')
    dropdownBasket.toggleClass('d-none')
})

btnUser.on('click', (event) => {
    event.stopPropagation()
    if (!dropdownLogin.hasClass('d-none')) {
        overlay.addClass('d-none')
    } else {
        overlay.removeClass('d-none')
    }
    dropdownBasket.addClass('d-none')
    dropdownLogin.toggleClass('d-none')
})

