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

const requestForm = document.querySelector("[data-request-form]");
if (requestForm) {
    requestForm.addEventListener("change", ({ target }) => {
        if (target.matches("input[data-summary]")) {
            requestForm.querySelector(`[data-summary-for="${target.name}"]`).textContent = target.dataset.summary;
        }
    });
}

const galleryForm = document.querySelector("[data-gallery-form]");
if (galleryForm) {
    const count = galleryForm.querySelector("[data-selection-count]");
    const progress = galleryForm.querySelector("[data-selection-progress]");
    const updateSelection = () => {
        const selected = galleryForm.querySelectorAll('input[type="checkbox"]:checked').length;
        count.textContent = selected;
        progress.value = selected;
    };
    galleryForm.addEventListener("change", updateSelection);
    window.addEventListener("pageshow", updateSelection);
}
