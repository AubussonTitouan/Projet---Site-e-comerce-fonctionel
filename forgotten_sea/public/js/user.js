$('#btn-modifyUser').on('click', function(){
    let inputs = getInputs()
    updateUser(inputs)
})


function getInputs() {
    let data = {}

    $('#user-panel').find('input').each((_, input) => {
        const name = $(input).attr('name')
        const value = $(input).val()
        data[name] = value
    })

    return data
}


function updateUser(user) {
    $.ajax({
        url: baseUrl + "api/user/updateUser",
        type: "POST",
        contentType: "application/json",
        dataType: "json",
        data: JSON.stringify(user),
        success: (answer) => {
            if (answer.success) {
                console.log("Utilisateur mis à jour !");

            } else {
                
                console.warn("Erreur : ", answer.message);
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }
    })
}


function deleteUser() {
    $.ajax({
        url: baseUrl + "api/user/deleteUser",
        type: "POST",
        dataType: "json",
        success: (answer) => {
            if (answer.success) {

            } else {

                
            }
        },
        error: (xhr, status, error) => {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse brute :", xhr.responseText);
        }
    })
}
