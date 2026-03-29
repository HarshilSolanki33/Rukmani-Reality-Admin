
document.querySelectorAll(".completeBtn").forEach(button => {

button.addEventListener("click", function(){

let inquiryId = this.dataset.id;
let row = this.closest("tr");

Swal.fire({
title: "Complete Inquiry?",
text: "This inquiry will be removed.",
icon: "question",
showCancelButton: true,
confirmButtonColor: "#16a34a",
confirmButtonText: "Yes, Complete"
}).then((result)=>{

if(result.isConfirmed){

fetch("complete_inquiry.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"id="+inquiryId
})
.then(res=>res.text())
.then(data=>{

if(data=="success"){

Swal.fire({
icon:"success",
title:"Inquiry Completed!",
text:"The inquiry has been removed.",
timer:1500,
showConfirmButton:false
});

row.remove();

}

});

}

});

});

});
