// $(document).ready(function() {

// //     // Toggle sidebar
//     $("#menu-toggle").click(function(e) {
//         e.preventDefault();
//         $("#wrapper").toggleClass("toggled");
//     });




// //     //Previsualisaton de l'image du produit
//     let image=document.getElementById("image");
//     let imageContainer=document.getElementById("previewImage");

//     image.addEventListener("change", (e)=>{
        
//         //Affichage de l'image
//         imageContainer.style.display="block";
//         imageContainer.innerHTML="";

//         //Creation de l'URL du produit
//         let source=URL.createObjectURL(e.target.files[0]);
//         let monimage=document.createElement("img");
//         monimage.src=source;

//         //Ajout a la apge
//         imageContainer.appendChild(monimage);


//     })
// })