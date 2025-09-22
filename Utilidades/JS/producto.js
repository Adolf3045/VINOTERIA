document.addEventListener("DOMContentLoaded", function () {
    let cadenaJson;
    let idcol = [];
    let json = [];
    let texto = "";
    idcol = document.querySelectorAll("#idcol");
    let btnenviar = document.querySelector("#btnenviar");

    let divproductos = document.createElement("div");
    divproductos.setAttribute("class", "border border danger col-6");

    btnenviar.addEventListener("click", function () {

        idcol.forEach(col => {
            cadenaJson = {
                nombreProducto: col.querySelector("#idnombre").innerHTML,
                precio: col.querySelector("#idprecio").innerHTML
            }
            json.push(cadenaJson); //un arreglo
            // console.log(cadenaJson);

        })
 

        json.forEach(valor=>{
            
            divproductos.innerHTML =  texto + JSON.stringify(valor);
            texto = divproductos.innerHTML;
            document.querySelector("#idproductos").append(divproductos);
        });
    }); //fin del boton

})