document.addEventListener("DOMContentLoaded", () => {
    const license = document.getElementById("license_number");
    const nik = document.getElementById("nik");

    if (license) {
        license.addEventListener("input", () => {
            license.value = license.value.replace(/\D/g, "").slice(0, 16);
        });
    }

    if (nik) {
        nik.addEventListener("input", () => {
            nik.value = nik.value.replace(/\D/g, "").slice(0, 16);
        });
    }
});
