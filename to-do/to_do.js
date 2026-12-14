let addTask = document.querySelector("#add-task-btn");
let header = document.querySelector("header");
let main = document.querySelector("main");
let promptBox = document.querySelector("#prompt-box");
let promptInput = document.querySelector("#prompt-text");
let promptDone = document.querySelector("#submit-btn");
let taskBox = document.querySelectorAll(".task-box");


addTask.addEventListener("click", () => {
    promptBox.style.display = "flex";
    header.style.opacity = main.style.opacity = addTask.style.opacity = "0.4";
    main.style.backgroundColor = "rgb(227, 227, 227)";
});

const promptBoxVan = () => {
    promptBox.style.display = "none";
    header.style.opacity = main.style.opacity = addTask.style.opacity = "1";
}

header.addEventListener("click", () => {
    promptBoxVan();
});

main.addEventListener("click", () => {
    promptBoxVan();
});

taskBox.forEach((singletaskBox) => {

    singletaskBox.querySelector("#task-text").addEventListener("click", () => {
        console.log("yo");
    }); 

    singletaskBox.querySelector("#check-area").addEventListener("click", () => {

        if(singletaskBox.querySelector(".status").innerText == "complete") {
            singletaskBox.querySelector(".status").innerText = "incomplete";
            singletaskBox.querySelector("#check-area").style.backgroundColor = "rgb(255, 0, 0)";
        }   
        else    {
            if(singletaskBox.querySelector(".status").innerText == "incomplete") {
                singletaskBox.querySelector(".status").innerText = "complete";
                singletaskBox.querySelector("#check-area").style.backgroundColor = "rgb(92, 225, 62)";
            }
        }

    }); 

})

promptDone.addEventListener("click", () => {
    promptBoxVan();
});

promptInput.addEventListener("input", () => {
    promptInput.style.height = "30px";
    promptInput.style.height = Math.min(promptInput.scrollHeight, 180)+"px";
});