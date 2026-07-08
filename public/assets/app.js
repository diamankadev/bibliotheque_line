document.addEventListener('DOMContentLoaded', () => {

    const form = document.querySelector('form');

    if (form) {

        form.addEventListener('submit', (e) => {

            const titre = form.querySelector('[name="titre"]');
            const auteur = form.querySelector('[name="auteur"]');
            const description = form.querySelector('[name="description"]');
            const nombre = form.querySelector('[name="nombre_exemplaire"]');


            if (titre && titre.value.trim().length < 3) {

                alert('Le titre doit contenir au moins 3 caractères.');

                e.preventDefault();

                return;
            }


            if (auteur && auteur.value.trim().length < 3) {

                alert('Le nom de l\'auteur est trop court.');

                e.preventDefault();

                return;
            }


            if (description && description.value.trim().length < 10) {

                alert('La description doit contenir au moins 10 caractères.');

                e.preventDefault();

                return;
            }


            if (nombre && nombre.value < 0) {

                alert('Le nombre d\'exemplaires doit être positif.');

                e.preventDefault();

                return;
            }

        });

    }


    const deleteLinks = document.querySelectorAll('.delete-link');


    deleteLinks.forEach((link) => {

        link.addEventListener('click', (e) => {

            const confirmation = confirm(
                'Êtes-vous sûr de vouloir supprimer ce livre ?'
            );


            if (!confirmation) {

                e.preventDefault();

            }

        });

    });

});

