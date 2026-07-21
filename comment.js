document.addEventListener("DOMContentLoaded",()=>{


const form = document.getElementById("commentForm");
const comments = document.getElementById("comments");


if(!form){

console.log("commentForm not found");

return;

}



function loadComments(){


let post_id =
document.getElementById("post_id").value;



fetch(
"ajax/load_comments.php?post_id="+post_id
)


.then(response=>response.text())


.then(data=>{

comments.innerHTML=data;


})


.catch(error=>{

console.log(error);

});


}




form.addEventListener("submit",(e)=>{


e.preventDefault();



let formData = new FormData();



formData.append(
"post_id",
document.getElementById("post_id").value
);


formData.append(
"name",
document.getElementById("name").value
);


formData.append(
"email",
document.getElementById("email").value
);


formData.append(
"comment",
document.getElementById("comment").value
);



fetch(
"ajax/add_comment.php",
{

method:"POST",

body:formData

}

)


.then(response=>response.text())


.then(data=>{


console.log(data);



try{


let result=JSON.parse(data);



if(result.status=="success"){


alert(result.message);


form.reset();


loadComments();


}



}catch(error){


console.log(
"PHP Error:",
data
);


}



})



.catch(error=>{


console.log(
"Fetch Error:",
error
);


});



});



loadComments();


});