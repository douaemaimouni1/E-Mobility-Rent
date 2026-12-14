
document.addEventListener('DOMContentLoaded', function () {

    /* ==========================================
       MENU RESPONSIVE
    ========================================== */

    const menuButton = document.querySelector('.ui-menu-toggle');
    const navigation = document.querySelector('.ui-navigation');

    if (menuButton && navigation) {

        menuButton.addEventListener('click', function () {

            const opened = navigation.classList.toggle('is-open');

            menuButton.setAttribute(
                'aria-expanded',
                String(opened)
            );

        });
    }

    /* ==========================================
       AFFICHER / MASQUER LE MOT DE PASSE
    ========================================== */

    document.querySelectorAll('[data-password-toggle]')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const input = document.getElementById(
                    button.dataset.passwordToggle
                );

                if (!input) return;

                const visible = input.type === 'password';

                input.type = visible ? 'text' : 'password';

                button.textContent = visible
                    ? 'Masquer'
                    : 'Afficher';

                button.setAttribute(
                    'aria-pressed',
                    String(visible)
                );

            });

        });

    /* ==========================================
       APERCU DES PHOTOS AVANT PUBLICATION
    ========================================== */

    document.querySelectorAll('[data-photo-input]')
        .forEach(function (input) {

            const preview = document.getElementById(
                input.dataset.photoInput
            );

            if (!preview) return;

            let temporaryUrls = [];

            input.addEventListener('change', function () {

                temporaryUrls.forEach(function (url) {
                    URL.revokeObjectURL(url);
                });

                temporaryUrls = [];
                preview.replaceChildren();

                Array.from(input.files || [])
                    .forEach(function (file) {

                        if (!file.type.startsWith('image/')) {
                            return;
                        }

                        const url = URL.createObjectURL(file);
                        temporaryUrls.push(url);

                        const image = document.createElement('img');

                        image.src = url;
                        image.alt = 'Aperçu : ' + file.name;

                        preview.appendChild(image);

                    });

            });

        });

    /* ==========================================
       GALERIE DES PHOTOS
    ========================================== */

    document.querySelectorAll('[data-gallery-target]')
        .forEach(function (thumbnail) {

            thumbnail.addEventListener('click', function () {

                const mainImage = document.getElementById(
                    thumbnail.dataset.galleryTarget
                );

                if (!mainImage) return;

                mainImage.src =
                    thumbnail.dataset.fullImage ||
                    thumbnail.src;

            });

        });

    /* ==========================================
       VALIDATION VISUELLE DES DATES
    ========================================== */

    document.querySelectorAll('[data-date-start]')
        .forEach(function (startDate) {

            const endDate = document.getElementById(
                startDate.dataset.dateStart
            );

            if (!endDate) return;

            const minimum = endDate.min;

            function updateDates() {

                endDate.min = startDate.value || minimum;

                if (
                    startDate.value &&
                    endDate.value &&
                    endDate.value < startDate.value
                ) {
                    endDate.value = startDate.value;
                }
            }

            startDate.addEventListener(
                'change',
                updateDates
            );

            updateDates();

        });

});
