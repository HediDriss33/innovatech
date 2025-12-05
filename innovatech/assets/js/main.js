document.addEventListener("DOMContentLoaded", function() {
    
    const likeButton = document.querySelector('.like-button');
    
    if (likeButton) {
        likeButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const postId = this.dataset.postId;
            const icon = this.querySelector('i');
            const countSpan = this.querySelector('.like-count');
            let currentLikes = parseInt(countSpan.innerText);
            let status;
            
            if (this.classList.contains('active')) {
                this.classList.remove('active');
                icon.classList.remove('fas');
                icon.classList.add('far');
                countSpan.innerText = currentLikes - 1;
                status = 'remove';
            } else {
                this.classList.add('active');
                icon.classList.remove('far');
                icon.classList.add('fas');
                countSpan.innerText = currentLikes + 1;
                status = 'add';
            }

            fetch(`index.php?action=likePost&id=${postId}&status=${status}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success === false) {
                        
                        this.classList.toggle('active');
                        icon.classList.toggle('fas');
                        icon.classList.toggle('far');
                        countSpan.innerText = (status === 'add') ? currentLikes : currentLikes + 1;
                    }
                })
                .catch(error => {
                    
                    this.classList.toggle('active');
                    icon.classList.toggle('fas');
                    icon.classList.toggle('far');
                    countSpan.innerText = (status === 'add') ? currentLikes : currentLikes + 1;
                });
        });
    }

});