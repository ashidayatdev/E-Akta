import Chart from "chart.js/auto";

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

// Smooth hover effects for cards
document.querySelectorAll(".stat-card").forEach((card) => {
    card.addEventListener("mouseenter", function () {
        this.style.transform = "translateY(-2px)";
        this.style.boxShadow = "0 10px 25px -5px rgba(59, 130, 246, 0.1)";
    });

    card.addEventListener("mouseleave", function () {
        this.style.transform = "translateY(0)";
        this.style.boxShadow = "none";
    });
});

// Active state for sidebar items
document.querySelectorAll(".sidebar-item").forEach((item) => {
    item.addEventListener("click", function () {
        document.querySelectorAll(".sidebar-item").forEach((i) => {
            i.classList.remove("active");
        });
        this.classList.add("active");
    });
});

// Add loading animation
document.addEventListener("DOMContentLoaded", function () {
    document.body.style.opacity = "0";
    document.body.style.transition = "opacitimporty 0.3s ease";

    setTimeout(() => {
        document.body.style.opacity = "1";
    }, 100);
});

const ctx = document.getElementById("chart");

if (ctx) {
    const labels7 = JSON.parse(ctx.dataset.labels7);
    const data7 = JSON.parse(ctx.dataset.data7);
    const labels30 = JSON.parse(ctx.dataset.labels30);
    const data30 = JSON.parse(ctx.dataset.data30);

    let chart = new Chart(ctx, {
        type: "line",
        data: {
            labels: labels7,
            datasets: [
                {
                    label: "Jumlah Pengajuan",
                    data: data7,
                    borderWidth: 2,
                    tension: 0.4,
                },
            ],
        },
    });

    window.updateChart = function (range) {
        chart.data.labels = range === 7 ? labels7 : labels30;
        chart.data.datasets[0].data = range === 7 ? data7 : data30;
        chart.update();

        const label = document.getElementById("rangeLabel");
        if (label) {
            label.textContent =
                range === 7 ? "7 Hari Terakhir" : "30 Hari Terakhir";
        }
    };
}

// Export for module usage
if (typeof module !== "undefined" && module.exports) {
    module.exports = SettingsManager;
}

function openRejectModal(id, rejectCertificateNumber) {
    const modal = document.getElementById("rejectModal");
    const form = document.getElementById("rejectForm");
    const certificateText = document.getElementById("rejectCertificateNumber");

    form.action = `/admin/certificates/update-status/${id}`;
    certificateText.textContent = rejectCertificateNumber;

    modal.classList.remove("hidden");
}

function closeRejectModal() {
    const modal = document.getElementById("rejectModal");
    modal.classList.add("hidden");
}

window.openRejectModal = openRejectModal;
window.closeRejectModal = closeRejectModal;

function openApprovedModal(id) {
    const modal = document.getElementById("approvedModal");
    const form = document.getElementById("approvedForm");

    form.action = `/admin/certificates/update-status/${id}`;

    modal.classList.remove("hidden");
}

function closeApprovedModal() {
    const modal = document.getElementById("approvedModal");
    modal.classList.add("hidden");
}

window.openApprovedModal = openApprovedModal;
window.closeApprovedModal = closeApprovedModal;

function openCompleteModal(id) {
    const modal = document.getElementById("completeModal");
    const form = document.getElementById("completeForm");

    form.action = `/admin/certificates/update-status/${id}`;

    modal.classList.remove("hidden");
}

function closeCompleteModal() {
    const modal = document.getElementById("completeModal");
    modal.classList.add("hidden");
}

window.openCompleteModal = openCompleteModal;
window.closeCompleteModal = closeCompleteModal;

function openActivateModal(id) {
    const modal = document.getElementById("activateModal");
    const form = document.getElementById("activateForm");
    // const certificateText = document.getElementById("activeUsername");

    form.action = `/admin/users/change-activate/${id}`;
    // certificateText.textContent = activeUsername;

    modal.classList.remove("hidden");
}

function closeActivateModal() {
    const modal = document.getElementById("activateModal");
    modal.classList.add("hidden");
}

window.openActivateModal = openActivateModal;
window.closeActivateModal = closeActivateModal;

function openNonActivateModal(id) {
    const modal = document.getElementById("nonActivateModal");
    const form = document.getElementById("nonActivateForm");
    // const certificateText = document.getElementById("activeUsername");

    form.action = `/admin/users/change-activate/${id}`;
    // certificateText.textContent = activeUsername;

    modal.classList.remove("hidden");
}

function closeNonActivateModal() {
    const modal = document.getElementById("nonActivateModal");
    modal.classList.add("hidden");
}

window.openNonActivateModal = openNonActivateModal;
window.closeNonActivateModal = closeNonActivateModal;

// admin.js
window.currentCertificateId = null;
window.currentCertificateNumber = null;
window.currentDeleteButton = null;

// Open Delete Modal
window.openDeleteModal = function (certificateId, certificateNumber, button) {
    window.currentCertificateId = certificateId;
    window.currentCertificateNumber = certificateNumber;
    window.currentDeleteButton = button;

    document.getElementById("deleteCertificateNumber").textContent =
        certificateNumber;
    document.getElementById("deleteModal").classList.remove("hidden");
};

// Close Delete Modal
window.closeDeleteModal = function () {
    document.getElementById("deleteModal").classList.add("hidden");
    window.currentCertificateId = null;
    window.currentCertificateNumber = null;
    window.currentDeleteButton = null;
};

// Show Notification
window.showNotification = function (type, message) {
    // Hapus notifikasi sebelumnya jika ada
    const existingNotification = document.querySelector(".fixed-notification");
    if (existingNotification) {
        existingNotification.remove();
    }

    const notification = document.createElement("div");
    notification.className = `fixed-notification fixed top-4 right-4 p-4 rounded-lg text-white z-50 transform transition-transform duration-300 ${
        type === "success" ? "bg-green-600" : "bg-red-600"
    }`;
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas ${
                type === "success" ? "fa-check-circle" : "fa-exclamation-circle"
            }"></i>
            <span>${message}</span>
        </div>
    `;
    document.body.appendChild(notification);

    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
};

// Event Listeners
document.addEventListener("DOMContentLoaded", function () {
    // Confirm Delete Button
    const confirmDeleteBtn = document.getElementById("confirmDeleteBtn");
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener(
            "click",
            window.deleteBirthCertificate
        );
    }

    // Close modal when clicking outside
    const deleteModal = document.getElementById("deleteModal");
    if (deleteModal) {
        deleteModal.addEventListener("click", function (e) {
            if (e.target.id === "deleteModal") {
                window.closeDeleteModal();
            }
        });
    }

    // Close modal with ESC key
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            window.closeDeleteModal();
        }
    });

    // Set URL for redirect (jika perlu)
    if (typeof window.birthCertificateListUrl === "undefined") {
        window.birthCertificateListUrl = "/admin/certificates";
    }
});

// document-viewer.js

// Global variables untuk document modal
window.currentDocumentUrl = null;
window.currentDocumentTitle = null;

// Open Document Modal
window.openDocumentModal = function (fileUrl, title) {
    try {
        window.currentDocumentUrl = fileUrl;
        window.currentDocumentTitle = title;

        const modal = document.getElementById("documentModal");
        const modalTitle = document.getElementById("documentModalTitle");
        const documentContent = document.getElementById("documentContent");
        const downloadBtn = document.getElementById("downloadDocumentBtn");

        if (!modal || !modalTitle || !documentContent || !downloadBtn) {
            console.error("Modal elements not found");
            return;
        }

        // Set judul modal
        modalTitle.textContent = title;

        // Set download button
        downloadBtn.href = fileUrl;
        downloadBtn.setAttribute("download", "");

        // Cek tipe file
        const fileExtension = fileUrl
            .split(".")
            .pop()
            .toLowerCase()
            .split("?")[0]; // Remove query params

        let contentHTML = "";

        if (fileExtension === "pdf") {
            // Tampilkan PDF menggunakan embed full screen
            contentHTML = `
                <div class="w-full h-full">
                    <embed src="${fileUrl}#toolbar=0&navpanes=0" type="application/pdf" width="100%" height="100%">
                </div>
            `;
        } else if (
            ["jpg", "jpeg", "png", "gif", "webp"].includes(fileExtension)
        ) {
            // Tampilkan gambar full screen
            contentHTML = `
                <div class="w-full h-full flex items-center justify-center p-4">
                    <img src="${fileUrl}" alt="${title}" 
                         class="max-w-full max-h-full object-contain rounded-lg shadow-2xl"
                         onerror="this.onerror=null; this.style.display='none'; document.getElementById('imageError').style.display='block';">
                    <div id="imageError" class="hidden text-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-gray-600 text-lg">Gagal memuat gambar</p>
                    </div>
                </div>
            `;
        } else {
            // File type tidak didukung
            contentHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
                    <p class="text-gray-600 text-lg">Format file tidak didukung untuk preview</p>
                    <p class="text-sm text-gray-500 mt-2">Ekstensi file: .${fileExtension}</p>
                </div>
            `;

            // Sembunyikan download button untuk file yang tidak didukung
            downloadBtn.style.display = "none";
        }

        documentContent.innerHTML = contentHTML;

        // Tampilkan modal
        modal.classList.remove("hidden");
        document.body.style.overflow = "hidden"; // Prevent background scrolling
    } catch (error) {
        console.error("Error opening document modal:", error);
        alert("Gagal membuka dokumen: " + error.message);
    }
};

// Close Document Modal
window.closeDocumentModal = function () {
    try {
        const modal = document.getElementById("documentModal");
        const downloadBtn = document.getElementById("downloadDocumentBtn");

        if (modal) {
            modal.classList.add("hidden");
        }

        document.body.style.overflow = ""; // Restore scrolling

        // Clear content
        const documentContent = document.getElementById("documentContent");
        if (documentContent) {
            documentContent.innerHTML = "";
        }

        // Reset download button
        if (downloadBtn) {
            downloadBtn.href = "#";
            downloadBtn.removeAttribute("download");
            downloadBtn.style.display = "flex"; // Tampilkan kembali
        }

        window.currentDocumentUrl = null;
        window.currentDocumentTitle = null;
    } catch (error) {
        console.error("Error closing document modal:", error);
    }
};

// Initialize event listeners
window.initializeDocumentViewer = function () {
    const documentModal = document.getElementById("documentModal");

    if (documentModal) {
        // Close modal dengan ESC key
        document.addEventListener("keydown", function (e) {
            if (
                e.key === "Escape" &&
                !documentModal.classList.contains("hidden")
            ) {
                window.closeDocumentModal();
            }
        });

        // Prevent modal close when clicking inside content
        documentModal.addEventListener("click", function (e) {
            // Hanya close jika klik langsung pada modal background
            // (bukan pada child elements)
            if (e.target === documentModal) {
                window.closeDocumentModal();
            }
        });
    }
};

// Auto initialize ketika DOM ready
document.addEventListener("DOMContentLoaded", function () {
    window.initializeDocumentViewer();
});

// Optional: Function untuk check jika modal sedang terbuka
window.isDocumentModalOpen = function () {
    const modal = document.getElementById("documentModal");
    return modal && !modal.classList.contains("hidden");
};

// Optional: Function untuk update download filename
window.setDownloadFilename = function (filename) {
    const downloadBtn = document.getElementById("downloadDocumentBtn");
    if (downloadBtn) {
        downloadBtn.setAttribute("download", filename);
    }
};

// edit-document-viewer.js

// Open Edit Document Modal
window.openEditDocumentModal = function (fileUrl, title, event) {
    try {
        // Prevent default behavior dan stop propagation
        if (event) {
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();
        }

        const modal = document.getElementById("editDocumentModal");
        const modalTitle = document.getElementById("editDocumentModalTitle");
        const documentContent = document.getElementById("editDocumentContent");

        if (!modal || !modalTitle || !documentContent) {
            console.error("Edit modal elements not found");
            return;
        }

        // Set judul modal
        modalTitle.textContent = title;

        // Cek tipe file
        const fileExtension = fileUrl
            .split(".")
            .pop()
            .toLowerCase()
            .split("?")[0];

        let contentHTML = "";

        if (fileExtension === "pdf") {
            contentHTML = `
                <div class="w-full h-full">
                    <embed src="${fileUrl}#toolbar=0&navpanes=0&scrollbar=0" 
                           type="application/pdf" 
                           width="100%" 
                           height="100%"
                           style="min-height: calc(100vh - 140px);">
                </div>
            `;
        } else if (
            ["jpg", "jpeg", "png", "gif", "webp"].includes(fileExtension)
        ) {
            contentHTML = `
                <div class="w-full h-full flex items-center justify-center">
                    <img src="${fileUrl}" alt="${title}" 
                         class="max-w-[95vw] max-h-[85vh] object-contain rounded-lg shadow-2xl"
                         style="min-height: 60vh;"
                         onerror="this.onerror=null; this.style.display='none'; document.getElementById('editImageError').style.display='block';">
                    <div id="editImageError" class="hidden text-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-gray-600 text-lg">Gagal memuat gambar</p>
                    </div>
                </div>
            `;
        } else {
            contentHTML = `
                <div class="text-center py-16">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
                    <p class="text-gray-600 text-lg">Format file tidak didukung untuk preview</p>
                    <p class="text-sm text-gray-500 mt-2">Ekstensi file: .${fileExtension}</p>
                </div>
            `;
        }

        documentContent.innerHTML = contentHTML;

        // Force full screen
        modal.style.width = "100vw";
        modal.style.height = "100vh";
        modal.style.margin = "0";
        modal.style.padding = "0";

        // Tampilkan modal
        modal.classList.remove("hidden");
        document.body.style.overflow = "hidden";
        document.documentElement.style.overflow = "hidden";

        // Return false untuk mencegah default behavior tambahan
        return false;
    } catch (error) {
        console.error("Error opening edit document modal:", error);
        alert("Gagal membuka dokumen: " + error.message);
        return false;
    }
};

// Close Edit Document Modal
window.closeEditDocumentModal = function (event) {
    try {
        // Prevent default behavior jika ada event
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        const modal = document.getElementById("editDocumentModal");

        if (modal) {
            modal.classList.add("hidden");
        }

        document.body.style.overflow = "";
        document.documentElement.style.overflow = "";

        const documentContent = document.getElementById("editDocumentContent");
        if (documentContent) {
            documentContent.innerHTML = "";
        }

        return false;
    } catch (error) {
        console.error("Error closing edit document modal:", error);
        return false;
    }
};

// Initialize Edit Document Viewer
window.initializeEditDocumentViewer = function () {
    const editDocumentModal = document.getElementById("editDocumentModal");

    if (editDocumentModal) {
        document.addEventListener("keydown", function (e) {
            if (
                e.key === "Escape" &&
                !editDocumentModal.classList.contains("hidden")
            ) {
                window.closeEditDocumentModal(e);
            }
        });

        // Tambahkan event listener untuk semua preview buttons
        document
            .querySelectorAll("[data-preview-document]")
            .forEach((button) => {
                button.addEventListener("click", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const fileUrl = this.getAttribute("data-file-url");
                    const title = this.getAttribute("data-title");
                    window.openEditDocumentModal(fileUrl, title, e);
                });
            });
    }
};

// Auto initialize
document.addEventListener("DOMContentLoaded", function () {
    window.initializeEditDocumentViewer();
});

window.openResetPasswordModal = function () {
    document.getElementById("resetPasswordModal").classList.remove("hidden");
    document.body.style.overflow = "hidden";
};

window.closeResetPasswordModal = function () {
    document.getElementById("resetPasswordModal").classList.add("hidden");
    document.body.style.overflow = "";
};

// Close modal dengan ESC
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
        window.closeResetPasswordModal();
    }
});

// Close modal ketika klik di luar
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("resetPasswordModal");
    if (modal) {
        modal.addEventListener("click", function (e) {
            if (e.target.id === "resetPasswordModal") {
                window.closeResetPasswordModal();
            }
        });
    }
});

// Password toggle function
window.togglePassword = function (fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.parentElement.querySelector("button i");

    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        field.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
};

// Password match checker
window.checkPasswordMatch = function () {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById(
        "password_confirmation"
    ).value;
    const matchMessage = document.getElementById("password-match");

    if (confirmPassword && password !== confirmPassword) {
        matchMessage.classList.remove("hidden");
    } else {
        matchMessage.classList.add("hidden");
    }
};

// Form validation
window.validateUserForm = function (e) {
    const password = document.getElementById("password").value;
    const confirmPassword = document.getElementById(
        "password_confirmation"
    ).value;

    if (password !== confirmPassword) {
        e.preventDefault();
        alert("Password dan konfirmasi password tidak cocok!");
        return false;
    }
    return true;
};

// Initialize event listeners
window.initializeUserForm = function () {
    // Password strength checker
    const passwordField = document.getElementById("password");
    if (passwordField) {
        passwordField.addEventListener("input", function (e) {
            const password = e.target.value;
            const lengthCheck = document.getElementById("length-check");
            const complexityCheck = document.getElementById("complexity-check");

            // Length check
            if (password.length >= 8) {
                lengthCheck.innerHTML =
                    '<i class="fas fa-check text-green-500 mr-2"></i><span class="text-green-500">Minimal 8 karakter</span>';
            } else {
                lengthCheck.innerHTML =
                    '<i class="fas fa-times text-red-500 mr-2"></i><span class="text-gray-500">Minimal 8 karakter</span>';
            }

            // Complexity check
            const hasLetter = /[a-zA-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);

            if (hasLetter && hasNumber) {
                complexityCheck.innerHTML =
                    '<i class="fas fa-check text-green-500 mr-2"></i><span class="text-green-500">Mengandung angka dan huruf</span>';
            } else {
                complexityCheck.innerHTML =
                    '<i class="fas fa-times text-red-500 mr-2"></i><span class="text-gray-500">Mengandung angka dan huruf</span>';
            }

            // Check password match
            window.checkPasswordMatch();
        });
    }

    // Password confirmation listener
    const confirmPasswordField = document.getElementById(
        "password_confirmation"
    );
    if (confirmPasswordField) {
        confirmPasswordField.addEventListener(
            "input",
            window.checkPasswordMatch
        );
    }

    // Form submission listener
    const userForm = document.getElementById("userForm");
    if (userForm) {
        userForm.addEventListener("submit", window.validateUserForm);
    }
};

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    window.initializeUserForm();
});

const AdminDashboard = {
    // Mobile Menu Toggle
    toggleMobileMenu: function () {
        const sidebar = document.getElementById("sidebar");
        if (sidebar) {
            sidebar.classList.toggle("-translate-x-full");
        }
    },

    // Smooth hover effects for cards
    initializeCardHover: function () {
        document.querySelectorAll(".stat-card").forEach((card) => {
            card.addEventListener("mouseenter", function () {
                this.style.transform = "translateY(-2px)";
                this.style.boxShadow =
                    "0 10px 25px -5px rgba(59, 130, 246, 0.1)";
            });

            card.addEventListener("mouseleave", function () {
                this.style.transform = "translateY(0)";
                this.style.boxShadow = "none";
            });
        });
    },

    // Active state for sidebar items
    initializeSidebarItems: function () {
        document.querySelectorAll(".sidebar-item").forEach((item) => {
            item.addEventListener("click", function () {
                document.querySelectorAll(".sidebar-item").forEach((i) => {
                    i.classList.remove("active");
                });
                this.classList.add("active");
            });
        });
    },

    // Quick action functions
    openQuickForm: function () {
        alert("Membuka form input kelahiran baru...");
        // window.location.href = '/admin/akta/create';
    },

    openSearch: function () {
        alert("Membuka pencarian data pasien...");
        // window.location.href = '/admin/search';
    },

    // Initialize no-scroll behavior
    initializeDashboard: function () {
        document.body.style.opacity = "0";
        document.body.style.transition = "opacity 0.3s ease";

        setTimeout(() => {
            document.body.style.opacity = "1";
        }, 100);

        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    },

    // Initialize all event listeners
    init: function () {
        // Mobile menu button
        const mobileMenuButton = document.getElementById("mobileMenuButton");
        if (mobileMenuButton) {
            mobileMenuButton.addEventListener(
                "click",
                this.toggleMobileMenu.bind(this)
            );
        }

        // Initialize card hover effects
        this.initializeCardHover();

        // Initialize sidebar items
        this.initializeSidebarItems();

        // Initialize dashboard (kunci scroll hanya untuk layout dengan sidebar,
        // supaya halaman guest seperti register/login tetap bisa di-scroll)
        if (document.getElementById("sidebar")) {
            this.initializeDashboard();
        }
    },
};

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    AdminDashboard.init();
});

// Export functions to global scope jika diperlukan
window.toggleMobileMenu = AdminDashboard.toggleMobileMenu;
window.openQuickForm = AdminDashboard.openQuickForm;
window.openSearch = AdminDashboard.openSearch;