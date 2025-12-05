document.addEventListener("DOMContentLoaded", function() {
    
    // Fonction générique de validation
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener("submit", function(e) {
            let isValid = true;

            const showError = (inputId, message) => {
                const inputElement = document.getElementById(inputId);
                const errorElement = document.getElementById("error-" + inputId);
                if (inputElement && errorElement) {
                    inputElement.style.borderColor = "#ff4444";
                    errorElement.innerText = message;
                    errorElement.style.color = "#ff4444";
                }
                isValid = false;
            };

            const clearError = (inputId) => {
                const inputElement = document.getElementById(inputId);
                const errorElement = document.getElementById("error-" + inputId);
                if (inputElement && errorElement) {
                    inputElement.style.borderColor = "hsl(157 100% 50%)";
                    errorElement.innerText = "";
                }
            };

            // Champs communs
            const nom = document.getElementById("nom");
            const prenom = document.getElementById("prenom");
            const pseudo = document.getElementById("pseudo");
            const email = document.getElementById("email");
            const password = document.getElementById("password");

            // Validation NOM
            if (nom) {
                if (nom.value.trim() === "") showError("nom", "Le nom est obligatoire.");
                else clearError("nom");
            }

            // Validation PRENOM
            if (prenom) {
                if (prenom.value.trim() === "") showError("prenom", "Le prénom est obligatoire.");
                else clearError("prenom");
            }

            // Validation PSEUDO
            if (pseudo) {
                if (pseudo.value.trim() === "") showError("pseudo", "Le pseudo est requis.");
                else if (pseudo.value.length < 3) showError("pseudo", "Min. 3 caractères.");
                else clearError("pseudo");
            }

            // Validation EMAIL (Seulement si le champ existe sur la page)
            if (email) {
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
                if (email.value.trim() === "") showError("email", "L'email est requis.");
                else if (!emailPattern.test(email.value)) showError("email", "Email invalide.");
                else clearError("email");
            }

            // Validation PASSWORD (Seulement si le champ existe)
            if (password) {
                if (password.value.trim() === "") showError("password", "Le mot de passe est requis.");
                else if (password.value.length < 6) showError("password", "Min. 6 caractères.");
                else clearError("password");
            }
            // Validation CAPTCHA (Nouveau)
            const captchaInput = document.getElementById("captcha");
            if (captchaInput) {
                // On trouve le span d'erreur associé (error-captcha)
                const errorCaptcha = document.getElementById("error-captcha");
                
                if (captchaInput.value.trim() === "") {
                    captchaInput.style.borderColor = "#ff4444";
                    if(errorCaptcha) {
                        errorCaptcha.innerText = "Veuillez entrer le code de sécurité.";
                        errorCaptcha.style.color = "#ff4444";
                    }
                    isValid = false;
                } else if (captchaInput.value.length !== 6) {
                    // Optionnel : vérifier la longueur
                    captchaInput.style.borderColor = "#ff4444";
                    if(errorCaptcha) {
                        errorCaptcha.innerText = "Le code doit faire 6 caractères.";
                        errorCaptcha.style.color = "#ff4444";
                    }
                    isValid = false;
                } else {
                    // Reset style
                    captchaInput.style.borderColor = "hsl(157 100% 50%)";
                    if(errorCaptcha) errorCaptcha.innerText = "";
                }
            }
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
    // Appliquer la validation sur les deux formulaires possibles
    validateForm("authForm"); // Login / Register
    validateForm("editForm"); // Edit Profile
});