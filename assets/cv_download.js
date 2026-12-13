const form = document.querySelector("[data-cv-download-form]");
form?.addEventListener("submit", (event) => {
    event.preventDefault();

    if (!form.reportValidity()) {
        return;
    }

    const option = form.querySelector('[name="format"]').selectedOptions[0];

    if (option.value === "print") {
        window.print();
        return;
    }

    const link = document.createElement("a");
    link.href = option.dataset.downloadUrl;
    link.download = option.dataset.filename;
    link.click();

    const status = form.querySelector("[data-cv-download-status]");
    status.textContent = status.dataset.message;
});
