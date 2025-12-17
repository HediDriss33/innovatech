// DEBUG: Ce message doit apparaître dans la console (F12) dès que tu rafraîchis la page
console.log("Fichier main.js chargé avec succès !");

document.addEventListener('DOMContentLoaded', () => {

    /* ==========================================================================
       1. GESTION DES LIKES
       ========================================================================== */
    document.querySelectorAll('.like-button').forEach(button => {
        button.addEventListener('click', function() {
            const postId = this.dataset.postId;
            const isCurrentlyLiked = this.classList.contains('active');
            const action = isCurrentlyLiked ? 'remove' : 'add';
            const icon = this.querySelector('i');
            const countSpan = this.querySelector('.like-count');
            
            fetch(`index.php?action=likePost&id=${postId}&status=${action}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        this.classList.toggle('active');
                        if(icon) {
                            icon.classList.toggle('fas');
                            icon.classList.toggle('far');
                        }
                        countSpan.textContent = data.newCount;
                    }
                })
                .catch(error => console.error('Erreur Like:', error));
        });
    });

    /* ==========================================================================
       2. GESTION DES COMMENTAIRES (Édition/Sauvegarde)
       ========================================================================== */
    document.addEventListener('click', (e) => {
        const target = e.target;

        if (target.classList.contains('edit-comment-btn')) {
            const wrapper = target.closest('.comment-wrapper');
            if (wrapper) {
                wrapper.querySelector('.comment-content-display').style.display = 'none';
                wrapper.querySelector('.comment-edit-form').style.display = 'block';
            }
        }

        if (target.classList.contains('cancel-edit-btn')) {
            const wrapper = target.closest('.comment-wrapper');
            if (wrapper) {
                wrapper.querySelector('.comment-edit-form').style.display = 'none';
                wrapper.querySelector('.comment-content-display').style.display = 'block';
            }
        }

        if (target.classList.contains('save-comment-btn')) {
            const wrapper = target.closest('.comment-wrapper');
            if (!wrapper) return;
            const commentId = wrapper.dataset.commentId;
            const content = wrapper.querySelector('.edit-textarea').value;
            const displayDiv = wrapper.querySelector('.comment-content-display');
            
            target.disabled = true;
            const formData = new FormData();
            formData.append('content', content);

            fetch(`index.php?action=updateComment&id=${commentId}`, { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                target.disabled = false;
                if (data.status === 'success') {
                    displayDiv.innerHTML = data.newContent;
                    wrapper.querySelector('.comment-edit-form').style.display = 'none';
                    displayDiv.style.display = 'block';
                }
            })
            .catch(err => { target.disabled = false; console.error(err); });
        }
    });

    /* ==========================================================================
       3. NOUVEAU : GESTION DU RÉSUMÉ IA
       ========================================================================== */
    document.addEventListener('click', (e) => {
        // Cibler UNIQUEMENT le bouton par son ID, même si on clique sur l'icône à l'intérieur
        let target = e.target.closest('#summarize-btn'); 

        if (target) {
            e.preventDefault();
            
            const btn = target;
            const postId = btn.getAttribute('data-post-id');
            const summaryContainer = document.getElementById('ai-summary-container');
            const summaryContent = document.getElementById('ai-summary-content');
            
            if (!postId || !summaryContainer || !summaryContent) {
                console.error("Erreur: ID de post ou conteneur d'affichage manquant.");
                return;
            }

            // 1. Affichage de l'état "Chargement"
            summaryContainer.style.display = 'block';
            summaryContent.innerHTML = '🤖 L\'IA réfléchit... (Veuillez patienter)';
            
            // 2. Désactiver le bouton
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Génération...';

            // 3. Appel AJAX au PHP
            fetch('index.php?action=summarizePost&id=' + postId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Erreur HTTP: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        summaryContent.innerHTML = data.summary;
                    } else {
                        summaryContent.innerHTML = `<span style="color:red">Erreur serveur : ${data.message || "Inconnue"}</span>`;
                    }
                })
                .catch(error => {
                    console.error('Erreur AJAX:', error);
                    summaryContent.innerHTML = `<span style="color:red">Erreur technique: ${error.message}</span>`;
                })
                .finally(() => {
                    // 4. Réactiver le bouton
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
        }
    });
});