document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("authForm");

    if (form) {
        form.addEventListener("submit", function(e) {
            let isValid = true;

            // --- Fonctions Utilitaires ---

            // Fonction pour afficher une erreur sous un champ précis
            const showError = (inputId, message) => {
                const inputElement = document.getElementById(inputId);
                const errorElement = document.getElementById("error-" + inputId);
                
                if (inputElement && errorElement) {
                    inputElement.style.borderColor = "hsl(var(--destructive))"; // Bordure rouge
                    errorElement.innerText = message; // Texte de l'erreur
                }
                isValid = false;
            };

            // Fonction pour effacer l'erreur (succès)
            const clearError = (inputId) => {
                const inputElement = document.getElementById(inputId);
                const errorElement = document.getElementById("error-" + inputId);

                if (inputElement && errorElement) {
                    inputElement.style.borderColor = "hsl(var(--primary))"; // Bordure verte néon
                    errorElement.innerText = ""; // Efface le texte
                }
            };

            // --- Récupération des champs ---
            const nom = document.getElementById("nom");
            const prenom = document.getElementById("prenom");
            const pseudo = document.getElementById("pseudo");
            const email = document.getElementById("email");
            const password = document.getElementById("password");

            // --- Validation ---

            // 1. Validation Nom (Uniquement si le champ existe -> Inscription)
            if (nom) {
                if (nom.value.trim() === "") {
                    showError("nom", "Le nom est obligatoire.");
                } else {
                    clearError("nom");
                }
            }

            // 2. Validation Prénom (Uniquement si le champ existe)
            if (prenom) {
                if (prenom.value.trim() === "") {
                    showError("prenom", "Le prénom est obligatoire.");
                } else {
                    clearError("prenom");
                }
            }

            // 3. Validation Pseudo (Uniquement si le champ existe)
            if (pseudo) {
                if (pseudo.value.trim() === "") {
                    showError("pseudo", "Le pseudo est obligatoire.");
                } else if (pseudo.value.length < 3) {
                    showError("pseudo", "Le pseudo doit faire au moins 3 caractères.");
                } else {
                    clearError("pseudo");
                }
            }

            // 4. Validation Email (Commun aux deux formulaires)
            const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (email.value.trim() === "") {
                showError("email", "L'adresse email est requise.");
            } else if (!emailPattern.test(email.value)) {
                showError("email", "Format d'email invalide (ex: user@mail.com).");
            } else {
                clearError("email");
            }

            // 5. Validation Mot de passe (Commun aux deux formulaires)
            if (password.value.trim() === "") {
                showError("password", "Le mot de passe est requis.");
            } else if (password.value.length < 6) {
                showError("password", "Le mot de passe doit contenir au moins 6 caractères.");
            } else {
                clearError("password");
            }

            // --- Conclusion ---
            if (!isValid) {
                e.preventDefault(); // Empêche l'envoi du formulaire PHP si erreurs
            }
        });
    }
});