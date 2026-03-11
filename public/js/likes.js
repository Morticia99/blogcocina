document.addEventListener('DOMContentLoaded', function () {
    console.log("Archivo de likes.js cargado correctamente.");

    const likeButton = document.getElementById('btn-like');

    if (likeButton) {
        likeButton.addEventListener('click', function () {
            const recipeId = likeButton.dataset.id;
            let action = likeButton.dataset.action;

            if (action == 'like') {
                fetch('/createLike', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        // ¡IMPORTANTE! Laravel requiere el token CSRF para peticiones POST
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ recipe_id: recipeId }),
                })
                    .then(response => {
                        return response.json();
                    })
                    .then(data => {
                        if (data.status == 'ok') {
                            likeButton.classList.remove('btn-outline-primary');
                            likeButton.classList.add('btn-primary');
                            likeButton.textContent = '¡Te gusta!';
                            likeButton.dataset.action = 'dislike';
                        }
                    });
            }

            if (action == 'dislike') {
                fetch('/deleteLike/' + recipeId, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        // ¡IMPORTANTE! Laravel requiere el token CSRF para peticiones POST
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ recipe_id: recipeId }),
                })
                    .then(response => {
                        return response.json();
                    })
                    .then(data => {
                        if (data.status == 'ok') {
                            likeButton.classList.remove('btn-primary');
                            likeButton.classList.add('btn-outline-primary');
                            likeButton.textContent = 'Me gusta';
                            likeButton.dataset.action = 'like';
                        }
                    });
            }
        });
    }


});