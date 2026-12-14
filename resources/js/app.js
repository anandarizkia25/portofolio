document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuToggle.setAttribute('aria-expanded', String(!isHidden));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const copyEmailBtn = document.getElementById('copy-email-btn');
    const copyEmailLabel = document.getElementById('copy-email-label');

    if (copyEmailBtn && copyEmailLabel) {
        const defaultLabel = copyEmailLabel.textContent;

        copyEmailBtn.addEventListener('click', async () => {
            const email = copyEmailBtn.dataset.email;
            if (!email || !navigator.clipboard) {
                return;
            }

            try {
                await navigator.clipboard.writeText(email);
                copyEmailLabel.textContent = 'Email Tersalin!';
                copyEmailBtn.classList.remove('bg-white', 'border-pink-200', 'text-pink-700');
                copyEmailBtn.classList.add('border-emerald-300', 'bg-emerald-50', 'text-emerald-700');

                setTimeout(() => {
                    copyEmailLabel.textContent = defaultLabel;
                    copyEmailBtn.classList.remove('border-emerald-300', 'bg-emerald-50', 'text-emerald-700');
                    copyEmailBtn.classList.add('bg-white', 'border-pink-200', 'text-pink-700');
                }, 2000);
            } catch {
                // Abaikan jika browser memblokir akses clipboard
            }
        });
    }
});
