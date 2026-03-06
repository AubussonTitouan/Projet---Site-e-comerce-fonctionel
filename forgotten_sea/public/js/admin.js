$('#inputProductImageFile').on('change', function () {
    var file = this.files[0]; // récupérer le premier fichier

    if (!file) return; // pas de fichier sélectionné

    // Vérifie que c'est bien une image
    if (!file.type.startsWith('image/')) {
        console.log("Le fichier reçu n'est pas une image");
        return;
    }

    var reader = new FileReader();
    reader.onload = function (e) {
        $('#imgProductFile').attr('src', e.target.result); // changer l'image
    };
    reader.readAsDataURL(file);
});

