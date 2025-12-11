document.addEventListener("DOMContentLoaded", () => {
  console.log(
    "✅ JS LOADED: Script.js initialisé et DOMContentLoaded déclenché."
  );

  // --- Fonctions Utilitaires ---

  const validateEmail = (email) => {
    if (!email) return false;
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
  };

  const validateUrl = (url) => {
    if (!url) return false;
    // Regex robuste pour l'URL
    const urlPattern =
      /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
    return urlPattern.test(url);
  };

  const clearErrors = (form) => {
    form.querySelectorAll(".error-message").forEach((el) => el.remove());
    form
      .querySelectorAll(".input-error")
      .forEach((el) => el.classList.remove("input-error"));
  };

  const displayError = (element, message) => {
    element.classList.add("input-error");
    // Supprime tous les messages d'erreur existants pour cet élément
    element.parentNode
      .querySelectorAll(".error-message")
      .forEach((el) => el.remove());

    const errorDiv = document.createElement("div");
    errorDiv.className = "error-message";
    errorDiv.textContent = message;
    errorDiv.style.color = "hsl(var(--destructive))"; // Ajout d'un style d'erreur visuel si non défini par CSS

    if (element.parentNode) {
      element.parentNode.insertBefore(errorDiv, element.nextSibling);
    }
    element.focus();
  };

  // --- Validation Formulaire Événement ---

  const eventForm = document.getElementById("event-form-client");
  if (eventForm) {
    console.log("🟢 EVENT-FORM: Écouteur activé.");
    eventForm.addEventListener("submit", (e) => {
      try {
        let isValid = true;
        clearErrors(eventForm);

        const eventName = document.getElementById("nom_event");
        const eventDate = document.getElementById("date_event");
        const eventLieu = document.getElementById("lieu_event");
        const eventDescription = document.getElementById("description_event");
        const eventImage = document.getElementById("image");

        if (eventName && eventName.value.trim().length < 5) {
          displayError(
            eventName,
            "Le nom de l'événement doit contenir au moins 5 caractères."
          );
          isValid = false;
        }
        if (
          isValid &&
          eventDescription &&
          eventDescription.value.trim().length < 10
        ) {
          displayError(
            eventDescription,
            "La description doit contenir au moins 10 caractères."
          );
          isValid = false;
        }
        if (isValid && eventDate) {
          const dateValue = eventDate.value.trim();
          if (dateValue === "") {
            displayError(eventDate, "La date de l'événement est obligatoire.");
            isValid = false;
          } else {
            const today = new Date();
            const todayMidnight = new Date(
              today.getFullYear(),
              today.getMonth(),
              today.getDate()
            );
            const selectedDate = new Date(dateValue);

            if (selectedDate < todayMidnight) {
              displayError(
                eventDate,
                "La date de l'événement doit être future."
              );
              isValid = false;
            }
          }
        }
        if (isValid && eventLieu && eventLieu.value.trim() === "") {
          displayError(eventLieu, "Le lieu de l'événement est obligatoire.");
          isValid = false;
        }
        if (
          isValid &&
          eventForm.action.includes("action=store") && // Vérifie si on est en création
          eventImage
        ) {
          if (eventImage.files.length === 0) {
            displayError(
              eventImage,
              "Une image est obligatoire pour la création."
            );
            isValid = false;
          }
        }

        if (!isValid) {
          e.preventDefault();
        }
      } catch (error) {
        console.error(
          "Erreur fatale dans la validation du formulaire d'événement:",
          error
        );
        e.preventDefault();
      }
    });
  }

  // --- Validation Formulaire Participation ---

  const participationForm = document.getElementById(
    "participation-form-client"
  );
  if (participationForm) {
    console.log("🟢 PARTICIPATION-FORM: Écouteur activé.");
    participationForm.addEventListener("submit", (e) => {
      try {
        let isValid = true;
        clearErrors(participationForm);

        const participantNom = document.getElementById("nom");
        const participantPrenom = document.getElementById("prenom");
        const participantEmail = document.getElementById("email");
        const participantTel = document.getElementById("telephone");

        if (participantNom && participantNom.value.trim().length < 3) {
          displayError(
            participantNom,
            "Le nom doit contenir au moins 3 caractères."
          );
          isValid = false;
        }

        if (
          isValid &&
          participantPrenom &&
          participantPrenom.value.trim().length < 3
        ) {
          displayError(
            participantPrenom,
            "Le prénom doit contenir au moins 3 caractères."
          );
          isValid = false;
        }
        if (
          isValid &&
          participantEmail &&
          !validateEmail(participantEmail.value)
        ) {
          displayError(
            participantEmail,
            "Veuillez entrer une adresse email valide."
          );
          isValid = false;
        }

        const phoneRegex = /^\d{8,15}$/;
        const telValue = participantTel
          ? participantTel.value.replace(/[\s-.]/g, "")
          : "";

        if (
          isValid &&
          participantTel &&
          telValue !== "" &&
          !phoneRegex.test(telValue)
        ) {
          displayError(
            participantTel,
            "Veuillez entrer un numéro de téléphone valide (uniquement des chiffres, 8 min)."
          );
          isValid = false;
        }

        if (!isValid) {
          e.preventDefault();
        }
      } catch (error) {
        console.error(
          "Erreur fatale dans la validation du formulaire de participation:",
          error
        );
        e.preventDefault();
      }
    });
  }

  // --- Validation Formulaire Sponsor (Corrigé et Complété) ---

  const sponsorForm = document.getElementById("sponsor-form-client");
  if (sponsorForm) {
    console.log("🟢 SPONSOR-FORM: Écouteur activé.");
    sponsorForm.addEventListener("submit", (e) => {
      try {
        let isValid = true;
        clearErrors(sponsorForm);

        const sponsorName = document.getElementById("nom_sponsor");
        const sponsorSite = document.getElementById("site_web");
        // Récupération du champ Montant
        const sponsorAmount = document.getElementById("montant_sponsor");

        // 1. Validation Nom du Sponsor (nom_sponsor)
        if (sponsorName && sponsorName.value.trim().length < 3) {
          displayError(
            sponsorName,
            "Le nom du sponsor doit contenir au moins 3 caractères."
          );
          isValid = false;
        }

        // 2. Validation Site Web (site_web) - Obligatoire
        if (sponsorSite && sponsorSite.value.trim() === "") {
          displayError(sponsorSite, "Le site web est obligatoire.");
          isValid = false;
        } else if (isValid && sponsorSite && sponsorSite.value.trim() !== "") {
          if (!validateUrl(sponsorSite.value.trim())) {
            displayError(
              sponsorSite,
              "Veuillez entrer une URL de site web valide (ex: http://www.site.com)."
            );
            isValid = false;
          }
        }

        // 3. Validation Montant (montant_sponsor) - Doit être un nombre valide si rempli
        if (isValid && sponsorAmount && sponsorAmount.value.trim() !== "") {
          const amountValue = parseFloat(sponsorAmount.value);
          if (isNaN(amountValue) || amountValue < 0) {
            displayError(
              sponsorAmount,
              "Le montant doit être un nombre positif valide."
            );
            isValid = false;
          }
        }

        if (!isValid) {
          e.preventDefault();
        }
      } catch (error) {
        console.error(
          "Erreur fatale dans la validation du formulaire de sponsor:",
          error
        );
        e.preventDefault();
      }
    });
  }
});
