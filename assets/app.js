import './styles/app.css';

const btnCreateForm = document.getElementById("button-create-form");

document.body.addEventListener("click", (e) => {
    if(btnCreateForm.contains(e.target)) {
        console.log("create new form");
    } 
})
