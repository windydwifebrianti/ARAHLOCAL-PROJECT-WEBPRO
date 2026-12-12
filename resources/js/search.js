/**
 * ARAHLOCAL — Guide Catalog
 * Search, Filter, Sort & Pagination
 * Data bersumber dari database Laravel.
 */
(function (window, $) {
    'use strict';

    const PER_PAGE = 6;

    let currentPage = 1;
    let selectedGender = 'all';

    const guides = Array.isArray(window.ArahLocalGuides)
        ? window.ArahLocalGuides
        : [];

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function formatIDR(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function readUrlParams() {
        const params = new URLSearchParams(window.location.search);

        if (params.get('dest')) {
            $('#filterKeyword').val(params.get('dest'));
        }

        if (params.get('date')) {
            $('#filterDate').val(params.get('date'));
        }

        if (params.get('guests')) {
            $('#filterGuests').val(params.get('guests'));
        }
    }

    function getFilteredGuides() {
        const keyword = $('#filterKeyword').val().trim().toLowerCase();
        const maxRate = Number($('#filterMaxRate').val()) || 500000;
        const minRating = Number($('#filterMinRating').val()) || 0;
        const verifiedOnly = $('#filterVerifiedOnly').is(':checked');

        const locations = $('.js-filter-loc:checked')
            .map(function () {
                return $(this).val().toLowerCase();
            }).get();

        const languages = $('.js-filter-lang:checked')
            .map(function () {
                return $(this).val();
            }).get();

        const interests = $('.js-filter-interest:checked')
            .map(function () {
                return $(this).val();
            }).get();

        let filtered = guides.filter(function (guide) {
            const name = guide.display_name || '';
            const city = guide.main_city || '';
            const province = guide.main_province || '';
            const region = guide.region_label || '';
            const headline = guide.headline || '';
            const bio = guide.short_bio || '';

            const searchable = [
                name,
                city,
                province,
                region,
                headline,
                bio
            ].join(' ').toLowerCase();

            if (keyword && !searchable.includes(keyword)) {
                return false;
            }

            if (Number(guide.hourly_rate) > maxRate) {
                return false;
            }

            const rating = Number(guide.reviews_avg_rating) || 0;

            if (rating < minRating) {
                return false;
            }

            if (verifiedOnly && guide.verification_status !== 'verified') {
                return false;
            }

            if (selectedGender !== 'all' && guide.gender !== selectedGender) {
                return false;
            }

            if (locations.length) {
                const locationText = [
                    city,
                    province,
                    region
                ].join(' ').toLowerCase();

                if (!locations.some(function (location) {
                    return locationText.includes(location);
                })) {
                    return false;
                }
            }

            const guideLanguages = guide.languages || [];

            if (languages.length && !languages.every(function (language) {
                return guideLanguages.includes(language);
            })) {
                return false;
            }

            const guideSpecialties = guide.specialties || [];

            if (interests.length && !interests.some(function (interest) {
                return guideSpecialties.some(function (specialty) {
                    const value = typeof specialty === 'string'
                        ? specialty
                        : specialty.name || specialty.name_id || '';

                    return value.toLowerCase().includes(interest.toLowerCase());
                });
            })) {
                return false;
            }

            return true;
        });

        const sort = $('#sortGuidesSelect').val();

        if (sort === 'price_asc') {
            filtered.sort((a, b) => a.hourly_rate - b.hourly_rate);
        } else if (sort === 'price_desc') {
            filtered.sort((a, b) => b.hourly_rate - a.hourly_rate);
        } else {
            filtered.sort((a, b) =>
                Number(b.reviews_avg_rating || 0) -
                Number(a.reviews_avg_rating || 0)
            );
        }

        return filtered;
    }

    function renderGuideCard(guide) {
        const rating = Number(guide.reviews_avg_rating || 0);
        const reviewCount = Number(guide.reviews_count || 0);

        const verified = guide.verification_status === 'verified';

        return `
            <div class="col-md-6 col-xl-4">
                <article class="al-guide-card">
                    <div class="al-guide-card-body">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="al-badge ${verified ? 'al-badge-verified' : 'al-badge-cream'}">
                                ${verified ? '✓ Terverifikasi' : 'Belum Terverifikasi'}
                            </span>

                            <span class="small fw-bold">
                                <i class="bi bi-star-fill al-rating-star"></i>
                                ${rating.toFixed(2)}
                                <span class="text-al-muted fw-normal">
                                    (${reviewCount})
                                </span>
                            </span>
                        </div>

                        <div class="small text-al-secondary fw-bold mb-2">
                            ${escapeHTML(guide.region_label)}
                        </div>

                        <h5 class="mb-1 fs-6">
                            <a href="/guides/${encodeURIComponent(guide.id)}"
                               class="text-decoration-none text-dark">
                                ${escapeHTML(guide.display_name)}
                            </a>
                        </h5>

                        <p class="small text-al-muted mb-2">
                            ${escapeHTML(guide.headline)}
                        </p>

                        <p class="small text-al-muted mb-3">
                            ${escapeHTML(guide.short_bio || 'Belum ada deskripsi pemandu.')}
                        </p>

                        <div class="small text-al-muted mb-3">
                            <i class="bi bi-geo-alt me-1"></i>
                            ${escapeHTML(guide.main_city)}, 
                            ${escapeHTML(guide.main_province)}
                        </div>

                        <div class="small text-al-muted mb-3">
                            <i class="bi bi-clock me-1"></i>
                            Pengalaman ${Number(guide.experience_years || 0)} tahun
                        </div>

                        <div class="mt-auto pt-3 border-top border-al">
                            <div class="text-al-muted small">
                                Tarif per jam
                            </div>

                            <div class="fw-bold text-al-primary mb-3">
                                ${formatIDR(guide.hourly_rate)}
                            </div>

                            <a href="/guides/${encodeURIComponent(guide.id)}"
                               class="btn btn-al-primary btn-sm w-100">
                                Lihat Profil
                            </a>
                        </div>

                    </div>
                </article>
            </div>
        `;
    }

    function renderPagination(totalPages) {
        let html = '';

        if (totalPages > 1) {
            html += `
                <button type="button"
                    class="al-page-btn"
                    data-page="${Math.max(1, currentPage - 1)}">
                    <i class="bi bi-chevron-left"></i>
                </button>
            `;

            for (let page = 1; page <= totalPages; page++) {
                html += `
                    <button type="button"
                        class="al-page-btn ${page === currentPage ? 'active' : ''}"
                        data-page="${page}">
                        ${page}
                    </button>
                `;
            }

            html += `
                <button type="button"
                    class="al-page-btn"
                    data-page="${Math.min(totalPages, currentPage + 1)}">
                    <i class="bi bi-chevron-right"></i>
                </button>
            `;
        }

        $('#alGuidesPagination').html(html);
    }

    function renderCatalog() {
        const filtered = getFilteredGuides();

        const total = filtered.length;
        const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));

        if (currentPage > totalPages) {
            currentPage = 1;
        }

        const start = (currentPage - 1) * PER_PAGE;
        const pageItems = filtered.slice(start, start + PER_PAGE);

        $('#filterMaxRateLabel').text(
            formatIDR($('#filterMaxRate').val()) + ' / jam'
        );

        $('#alResultCountText').text(
            'Menampilkan ' + pageItems.length +
            ' dari ' + total + ' pemandu'
        );

        if (total === 0) {
            $('#alGuidesGrid').empty();
            $('#alGuidesEmpty').removeClass('d-none');
            $('#alGuidesPagination').empty();
            return;
        }

        $('#alGuidesEmpty').addClass('d-none');

        $('#alGuidesGrid').html(
            pageItems.map(renderGuideCard).join('')
        );

        renderPagination(totalPages);
    }

    function resetAllFilters() {
        $('#filterKeyword').val('');
        $('#filterMaxRate').val(350000);
        $('#filterMinRating').val(0);
        $('#filterVerifiedOnly').prop('checked', false);

        $('.js-filter-loc, .js-filter-lang, .js-filter-interest')
            .prop('checked', false);

        selectedGender = 'all';

        $('.js-filter-gender')
            .removeClass('btn-al-primary')
            .addClass('btn-al-cream');

        $('.js-filter-gender[data-gender="all"]')
            .removeClass('btn-al-cream')
            .addClass('btn-al-primary');

        currentPage = 1;
        renderCatalog();
    }

    $(function () {
        readUrlParams();
        renderCatalog();

        $('#alGuidesSearchForm').on('submit', function (event) {
            event.preventDefault();
            currentPage = 1;
            renderCatalog();
        });

        $('#filterKeyword').on('input', function () {
            currentPage = 1;
            renderCatalog();
        });

        $(
            '#filterMaxRate, #filterMinRating, #filterVerifiedOnly, ' +
            '#sortGuidesSelect, .js-filter-loc, .js-filter-lang, ' +
            '.js-filter-interest'
        ).on('change input', function () {
            currentPage = 1;
            renderCatalog();
        });

        $('.js-filter-gender').on('click', function () {
            selectedGender = $(this).data('gender');

            $('.js-filter-gender')
                .removeClass('btn-al-primary')
                .addClass('btn-al-cream');

            $(this)
                .removeClass('btn-al-cream')
                .addClass('btn-al-primary');

            currentPage = 1;
            renderCatalog();
        });

        $('#alResetFiltersBtn, .js-reset-empty')
            .on('click', resetAllFilters);

        $(document).on('click', '#alGuidesPagination [data-page]', function () {
            currentPage = Number($(this).data('page')) || 1;

            renderCatalog();

            window.scrollTo({
                top: 140,
                behavior: 'smooth'
            });
        });
    });

})(window, window.jQuery);
