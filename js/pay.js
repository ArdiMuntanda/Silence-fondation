document.getElementById("formulaire_don").addEventListener("submit" , function (e) {
    e.preventDefault(); 
    let data1 = new FormData(this); 
    console.log(data1.getAll("payement_method"));
    if (data1.getAll("payement_method") == "mobile") {
        document.getElementById("amount").value = data1.getAll("montant");
        document.getElementById("phone").value = data1.getAll("tel");
        document.getElementById("mail").value = data1.getAll("email");
        document.getElementById("reference").value = data1.getAll("noms");
        console.log(document.getElementById("maxicash_form"));
        document.getElementById("maxicash_form").submit(); 
    }
});