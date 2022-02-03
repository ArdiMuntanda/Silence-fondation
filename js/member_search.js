function findMember() {
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange =  function () {
        if (this.readyState == 4 && this.status == 200) {
            var container = document.querySelector(".member_result_block");
            var msg = document.querySelector(".member_result_msg");
            console.log(this.response);
            if (this.response.membres.length != 0) {
                container.innerHTML = "";
                var membre = this.response.membres;
                msg.innerHTML = membre.length +" résultats correspondent à votre recherche"; 
                for (let index = 0; index < membre.length; index++) { 
                    var block = document.createElement("div");
                    block.style.alignItems= "center";
                    block.innerHTML = "<figure><img src='" +membre[index]['avatar']+"' height='50px' > </figure> <h3 style='padding: 0px;'><a href='board_admin.php?id_membre="+ this.response.id_admin +"&option=membres&membre="+membre[index]['id_membre'] +"' >"+ membre[index]['noms'] +"<br><span>"+ membre[index]['id_membre']+"</span></a><h3>";
                    if (member[index]['status'] === 0) {
                        block.innerHTML += "<section style='background-color: red; color: white; padding: 5px 8px;font-weight: bold;border-radius: 5px; margin: 10px 30px;'>New</section>";
                    }
                    container.appendChild(block);
                }
                 
            } else {
                container.innerHTML = "";
                 msg.innerHTML = this.response.msg + "<br>";  
            }
            
        } else if (this.readyState == 4) {
            alert('Une error es survenue lors du traitement du formulaire ...');
        } 
    };
    xhr.open("POST", "member_search.php", true);
    xhr.responseType = "json";
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("key="+ document.querySelector('#key_word').value); 
}
document.getElementById("key_word").addEventListener("input", function (e) {
    
    findMember();

});