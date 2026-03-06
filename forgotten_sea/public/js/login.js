//   GET DOM
////////////
const btnAccount = $('#btn-account')
const btnOrder = $('#btn-order')
const btnLogin = $('#btn-login')
const btnRegister = $('#btn-register')




//  LISTENER
////////////
$('#btn-register').on('click', (e) => {
    $('#view-login').addClass('d-none')
    $('#view-register').removeClass('d-none')
})
$('#btn-login').on('click', (e) => {
    $('#view-register').addClass('d-none')
    $('#view-login').removeClass('d-none')
})
$('#btn-account').on('click', (event) => {
    window.location.href = baseUrl + 'compte'
})
$('#btn-order').on('click', () => {
    window.location.href = baseUrl + 'commandes'
})
$('#btn-logout').on('click', async function(){
    if(!$('#btn-basket').hasClass('d-none')){
            let answer = await saveBasket()
            console.log(answer)
    }

    window.location.href = baseUrl + 'logout'
})


// FUNCTIONS 
////////////
async function saveBasket() {
    return $.ajax({
        url: baseUrl + "api/basket/saveBasket",
        type: "POST",
        dataType: "json",
    })
}


function showAlert(type, text, register = false) {

    alertArea.addClass('alert-' + type).text(text).removeClass('d-none').fadeIn()

    // le parametre register permet d'indiquer la page ou l'alerte apparait
    if (!register) {
        emailLogin.addClass('border border-' + type)
        passwordLogin.addClass('border border-' + type)
        //btnLogin.removeClass('btn-white').addClass('btn-' + type)

        setTimeout(() => {
            //btnLogin.removeClass('btn-' + type).addClass('btn-white'),
            emailLogin.removeClass('border border-' + type),
                passwordLogin.removeClass('border border-' + type)
        }, 300);

    } else {
        nameRegister.addClass('border border-' + type)
        emailRegister.addClass('border border-' + type)
        passwordRegister.addClass('border border-' + type)
        password2Register.addClass('border border-' + type)
        //btnRegister.removeClass('btn-white').addClass('btn-' + type)

        setTimeout(() => {
            nameRegister.removeClass('border border-' + type),
                emailRegister.removeClass('border border-' + type),
                passwordRegister.removeClass('border border-' + type),
                password2Register.removeClass('border border-' + type)
            //,btnRegister.removeClass('btn-' + type).addClass('btn-white')

        }, 300);
    }

    setTimeout(() => { alertArea.removeClass('alert-' + type).addClass('d-none').fadeOut() }, 2000);



}