let modebtn=document.querySelector("#mode");
let currmode="light";
modebtn.addEventListener('click',()=>{
    if (currmode === "light"){
        currmode === "dark";
        console.log("dark");
        document.querySelector("body").style.backgroundColor="black";
    }else{
        currmode === "light";
        document.querySelector("body").style.backgroundColor="white";
        console.log("light");
    }
}
);
