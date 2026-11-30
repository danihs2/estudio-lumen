document.querySelectorAll("[data-password]").forEach((button) => {
    const input = document.getElementById(button.dataset.password);
    const label = button.getAttribute("aria-label").replace(/^Mostrar /, "");
    button.hidden = false;
    button.addEventListener("click", () => {
        const visible = input.type === "password";
        input.type = visible ? "text" : "password";
        button.textContent = visible ? "Ocultar" : "Mostrar";
        button.setAttribute("aria-label", button.textContent + " " + label);
    });
});
