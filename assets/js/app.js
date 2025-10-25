document.addEventListener('DOMContentLoaded', () => {
    const videoToggleButtons = document.querySelectorAll('.toggle-group button');
    const filmPlayer = document.querySelector('#filmPlayer');
    const audioPlayer = document.querySelector('#audioPlayer');

    if (videoToggleButtons.length && filmPlayer && audioPlayer) {
        videoToggleButtons.forEach((button) => {
            button.addEventListener('click', (event) => {
                const choice = event.currentTarget.getAttribute('data-player');
                if (choice === 'video') {
                    filmPlayer.classList.remove('hidden');
                    audioPlayer.classList.add('hidden');
                    filmPlayer.play();
                    audioPlayer.pause();
                } else {
                    audioPlayer.classList.remove('hidden');
                    filmPlayer.classList.add('hidden');
                    audioPlayer.play();
                    filmPlayer.pause();
                }

                videoToggleButtons.forEach((btn) => btn.classList.add('ghost'));
                event.currentTarget.classList.remove('ghost');
            });
        });
    }

    const audioCards = document.querySelectorAll('.audio-card');
    const audioElement = document.querySelector('#appAudio');
    const nowPlaying = document.querySelector('#nowPlaying');
    const nowTitle = document.querySelector('#nowTitle');
    const nowDescription = document.querySelector('#nowDescription');
    const nowCover = document.querySelector('#nowCover');

    if (audioCards.length && audioElement && nowPlaying && nowTitle && nowDescription && nowCover) {
        audioCards.forEach((card) => {
            card.addEventListener('click', () => {
                const source = card.getAttribute('data-audio');
                const title = card.getAttribute('data-title');
                const description = card.getAttribute('data-description');
                const cover = card.getAttribute('data-cover');

                nowTitle.textContent = title;
                nowDescription.textContent = description;
                nowCover.src = cover;
                nowPlaying.classList.remove('hidden');

                if (audioElement.getAttribute('src') !== source) {
                    audioElement.setAttribute('src', source);
                }
                audioElement.play().catch(() => {
                    // Autoplay may be blocked; user will press play manually.
                });

                audioCards.forEach((item) => item.classList.remove('active'));
                card.classList.add('active');
            });
        });
    }

    const userMenu = document.querySelector('[data-user-menu]');
    if (userMenu) {
        const toggle = userMenu.querySelector('.user-menu__toggle');
        const closeMenu = (event) => {
            if (!userMenu.contains(event.target)) {
                userMenu.classList.remove('open');
                document.removeEventListener('click', closeMenu);
            }
        };
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = userMenu.classList.toggle('open');
            document.removeEventListener('click', closeMenu);
            if (isOpen) {
                setTimeout(() => document.addEventListener('click', closeMenu), 0);
            }
        });
    }

    const profileInput = document.querySelector('input[name="profile_image"]');
    const profilePreview = document.querySelector('.profile-avatar__preview img');
    if (profileInput && profilePreview) {
        profileInput.addEventListener('change', () => {
            const file = profileInput.files && profileInput.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (event) => {
                if (typeof event.target?.result === 'string') {
                    profilePreview.src = event.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('a[data-confirm], button[data-confirm]').forEach((element) => {
        element.addEventListener('click', (event) => {
            const message = element.getAttribute('data-confirm') || 'Are you sure you want to continue?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
