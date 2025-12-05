document.addEventListener("DOMContentLoaded", function() {
    
    
    const postForm = document.getElementById('createPostForm');
    
    if(postForm) {
        postForm.addEventListener('submit', function(e) {
            let isValid = true;
            let errors = [];

            const title = document.getElementById('title');
            const content = document.getElementById('content');

        
            title.style.border = "1px solid #ccc";
            content.style.border = "1px solid #ccc";

            
            if (title.value.trim().length < 5) {
                isValid = false;
                title.style.border = "1px solid red";
                errors.push("Le titre doit faire au moins 5 caractères.");
            }

            
            if (content.value.trim().length < 10) {
                isValid = false;
                content.style.border = "1px solid red";
                errors.push("Le contenu doit faire au moins 10 caractères.");
            }

            if (!isValid) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }
});