const form = document.querySelector("form");

if(form){

form.addEventListener("submit",function(e){

const nama = document.querySelector("[name='nama_minuman']").value;

if(nama.trim()==""){

alert("Nama minuman wajib diisi.");

e.preventDefault();

}

});

}