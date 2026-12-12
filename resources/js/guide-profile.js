document.addEventListener('DOMContentLoaded', function () {
    const dataElement = document.getElementById('guideProfileData');

    if (!dataElement) {
        console.error('Data profil pemandu tidak ditemukan.');
        return;
    }

    const guide = JSON.parse(dataElement.textContent);
    const reviews = guide.reviews || [];

    const setText = (id, value) => {
        const element = document.getElementById(id);

        if (element && value !== null && value !== undefined) {
            element.textContent = value;
        }
    };

    const formatRupiah = (value) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: guide.currency || 'IDR',
            maximumFractionDigits: 0
        }).format(value || 0);
    };

    const averageRating = reviews.length
        ? reviews.reduce((total, review) => total + Number(review.rating || 0), 0) / reviews.length
        : Number(guide.reviews_avg_rating || 0);

    // Identitas pemandu
    setText('gpBreadcrumbName', guide.display_name);
    setText('gpName', guide.display_name);
    setText('gpHeadlineBadge', guide.headline);
    setText('gpRegion', guide.region_label);
    setText('gpExpYears', guide.experience_years);

    // Tentang pemandu
    setText('gpQuote', guide.about_text);
    setText('gpOverview', guide.overview);

    // Rating dan ulasan
    setText('gpRating', averageRating.toFixed(2));
    setText('gpReviewCount', reviews.length);
    setText('gpReviewScoreBig', averageRating.toFixed(2));
    setText('gpReviewCountBig', reviews.length + ' ulasan');

    // Tarif
    setText('bpRateIDR', formatRupiah(guide.hourly_rate));

    // Status verifikasi
    const verified = guide.verification_status === 'verified';
    const verifiedDot = document.getElementById('gpVerifiedDot');

    if (verifiedDot) {
        verifiedDot.classList.toggle('d-none', !verified);
    }

    const licenseBadge = document.getElementById('gpLicenseBadge');

    if (licenseBadge) {
        licenseBadge.classList.toggle('d-none', !verified);
    }

    // Daftar ulasan
    const reviewsContainer = document.getElementById('gpReviewsList');

    if (reviewsContainer) {
        reviewsContainer.replaceChildren();

        if (reviews.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.className = 'text-al-muted small';
            emptyMessage.textContent = 'Belum ada ulasan untuk pemandu ini.';
            reviewsContainer.appendChild(emptyMessage);
        } else {
            reviews.forEach(review => {
                const card = document.createElement('div');
                card.className = 'border rounded-3 p-3';

                const name = document.createElement('h6');
                name.className = 'mb-1 text-al-primary';
                name.textContent = review.reviewer_name || 'Wisatawan';

                const rating = document.createElement('div');
                rating.className = 'small mb-2';
                rating.textContent = '★'.repeat(
                    Math.max(0, Math.min(5, Number(review.rating) || 0))
                );

                const location = document.createElement('div');
                location.className = 'small text-al-muted mb-2';
                location.textContent = review.reviewer_location || '';

                const message = document.createElement('p');
                message.className = 'small mb-0';
                message.textContent = review.review_text || '';

                card.append(name, rating, location, message);

                reviewsContainer.appendChild(card);
            });
        }
    }

    console.log('Profil pemandu berhasil dimuat:', guide.display_name);
});
