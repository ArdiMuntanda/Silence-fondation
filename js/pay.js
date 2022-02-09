document.getElementById("formulaire_don").addEventListener("submit" , function (e) {
    e.preventDefault(); 
    let data1 = new FormData(this); 
    let req = new XMLHttpRequest();
    req.onreadystatechange = function () {
        if (req.status >= 200 && req.status < 400) {
            console.log(req.responseText);
        //     if (data1.getAll("payement_method") == "mobile" || data1.getAll("payement_method") == "banc") {
        //         document.getElementById("accepturl").value = "https://www.silencefondation.org/donner.php?success=" + req.responseText;
        //         document.getElementById("amount").value = data1.getAll("montant")*100;
        //         document.getElementById("phone").value = data1.getAll("tel");
        //         document.getElementById("mail").value = data1.getAll("email");
        //         document.getElementById("reference").value = req.responseText;
        //         console.log(document.getElementById("maxicash_form"));
        //         document.getElementById("maxicash_form").submit(); 
        //     } 
        // } else {
            console.log(req.status + " " + req.statusText);
        }
    }
    req.open("POST", "https://silencefondation.org/pay_treatement.php");
    req.send(data1);
    
});