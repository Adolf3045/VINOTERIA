document.addEventListener("DOMContentLoaded", function () {
    let idh1 = document.querySelector("#idh1");
    idh1.setAttribute('class', 'text-light text-center')


    document.querySelector("#section2").removeAttribute("class");

   // alert(document.querySelector("#txt1").getAttribute("type"));
    document.querySelector("#txt1").setAttribute("type","password");
    //alert(document.querySelector("#txt1").getAttribute("type"));

    let input=document.querySelector("#txt1");
    input.setAttribute("type","password")

    input.value=12345;
    input.classList="form-control";

    //valor tag
    idh1.textContent="SACA EL SMASH"; //aplico texto
    console.log(idh1.innerHTML); //extraigo contenido
    console.log(input.value);




//document.writeln(document.getElementById("idp").innerHTML);




/*let parrafo=[];
parrafo=document.querySelectorAll('.bg-success p');
*/




/*parrafo.forEach(variablep=>{
    document.writeln(variablep.innerHTML);
});*/


/* let texto=idh1.innerHTML;
 document.writeln(texto); */ 

});
