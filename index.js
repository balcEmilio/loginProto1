const items = document.querySelectorAll('#contenedorColumnas div');

let btnForm = document.getElementById("btnForm");
btnForm.addEventListener("click", validarFormulario);





function validarFormulario(){

        let inEmail = document.getElementById("inEmail");

        let inClave = document.getElementById("inClave");


        let form1 = document.getElementById("form1");

        form1.addEventListener("submit", function(e){
            e.preventDefault();
        });

        console.log("enviando form1");

}
