document.addEventListener("DOMContentLoaded", function(){
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach(btn => {
        btn.addEventListener("mouseover", () => {
            btn.style.backgroundColor = "#0056b3";
        });
        btn.addEventListener("mouseout", () => {
            btn.style.backgroundColor = "#28a745";
        });
    });
});
