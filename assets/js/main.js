document.addEventListener('DOMContentLoaded', () => {

    // ------------------------------------------------------------------
    // 1. GESTION DES LIKES (Requête AJAX)
    // ------------------------------------------------------------------
    document.querySelectorAll('.like-button').forEach(button => {
        button.addEventListener('click', function() {
            const postId = this.dataset.postId;
            const isCurrentlyLiked = this.classList.contains('active');
            const action = isCurrentlyLiked ? 'remove' : 'add';
            const icon = this.querySelector('i');
            const countSpan = this.querySelector('.like-count');
            
            // Requete AJAX pour mettre à jour le statut du like
            fetch(`index.php?action=likePost&id=${postId}&status=${action}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Mise à jour de l'interface utilisateur
                        this.classList.toggle('active');
                        icon.classList.toggle('fas'); // Coeur plein
                        icon.classList.toggle('far'); // Coeur vide
                        countSpan.textContent = data.newCount;
                    } else if (data.status === 'error' && data.message === 'Non connecté') {
                         alert("Vous devez être connecté pour liker un post.");
                    } else {
                        alert("Erreur lors de la mise à jour du like.");
                    }
                })
                .catch(error => {
                    console.error('Erreur AJAX Like:', error);
                    alert("Erreur de connexion serveur.");
                });
        });
    });


    // ------------------------------------------------------------------
    // 2. GESTION DE LA MODIFICATION DES COMMENTAIRES (Délégation d'événements)
    //    Ceci gère les clics de manière plus fiable pour les éléments dynamiques.
    // ------------------------------------------------------------------

    document.addEventListener('click', function(event) {
        const target = event.target;
        
        // --- A) GESTION DU BOUTON MODIFIER ---
        if (target.classList.contains('edit-comment-btn')) {
            event.preventDefault(); 
            
            const commentWrapper = target.closest('.comment-wrapper');
            
            if (!commentWrapper) {
                console.error("ERREUR: Conteneur .comment-wrapper non trouvé.");
                return; 
            }

            const displayDiv = commentWrapper.querySelector('.comment-content-display');
            const editDiv = commentWrapper.querySelector('.comment-edit-form');
            const textarea = commentWrapper.querySelector('.edit-textarea');
            
            if (displayDiv && editDiv) {
                displayDiv.style.display = 'none';
                editDiv.style.display = 'block';
                if (textarea) textarea.focus();
            }
        }
        
        // --- B) GESTION DU BOUTON ANNULER ---
        if (target.classList.contains('cancel-edit-btn')) {
            const commentWrapper = target.closest('.comment-wrapper');
            if (!commentWrapper) return;
            
            const displayDiv = commentWrapper.querySelector('.comment-content-display');
            const editDiv = commentWrapper.querySelector('.comment-edit-form');
            
            if (displayDiv && editDiv) {
                editDiv.style.display = 'none';
                displayDiv.style.display = 'block';
            }
        }

        // --- C) GESTION DU BOUTON ENREGISTRER (Requête AJAX) ---
        if (target.classList.contains('save-comment-btn')) {
            
            const commentWrapper = target.closest('.comment-wrapper');
            if (!commentWrapper) return;
            
            const commentId = commentWrapper.dataset.commentId;
            const newContent = commentWrapper.querySelector('.edit-textarea').value;
            const displayDiv = commentWrapper.querySelector('.comment-content-display');
            
            const formData = new FormData();
            formData.append('content', newContent);
            
            // Désactive le bouton pour éviter les doubles clics
            target.disabled = true;

            fetch(`index.php?action=updateComment&id=${commentId}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                target.disabled = false; // Réactive le bouton
                if (data.status === 'success') {
                    // Met à jour l'affichage avec le contenu renvoyé (censuré par le serveur)
                    if (displayDiv) {
                        displayDiv.innerHTML = data.newContent; 
                        commentWrapper.querySelector('.comment-edit-form').style.display = 'none';
                        displayDiv.style.display = 'block';
                    }
                    alert('Commentaire mis à jour !');
                } else {
                    alert(data.message || "Erreur lors de la mise à jour du commentaire.");
                }
            })
            .catch(error => {
                target.disabled = false; // Réactive le bouton en cas d'échec
                console.error('Erreur AJAX Update Comment:', error);
                alert("Erreur de connexion ou serveur lors de la mise à jour.");
            });
        }

    }); // Fin document.addEventListener('click')
    
});