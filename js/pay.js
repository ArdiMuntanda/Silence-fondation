document.getElementById("formulaire_don").addEventListener("submit" , function (e) {
    e.preventDefault(); 
    let data1 = new FormData(this); 
    if (data1.getAll("payement_method") == "mobile" || data1.getAll("payement_method") == "banc") {
        document.getElementById("amount").value = data1.getAll("montant");
        document.getElementById("phone").value = data1.getAll("tel");
        document.getElementById("mail").value = data1.getAll("email");
        document.getElementById("reference").value = data1.getAll("noms");
        console.log(document.getElementById("maxicash_form"));
        document.getElementById("maxicash_form").submit(); 
    }
});