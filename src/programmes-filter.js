
import { store, getContext } from '@wordpress/interactivity';

const { actions } = store('university/programmes', {
    actions: {
        filter(event) {
            event.preventDefault();

            const context = getContext();
            const filter = context.filter;

            if (filter) {
                loadProgrammes(filter);
            }
        }
    }
});

async function loadProgrammes(filter) {
    const nav = document.querySelector('.programme-filters');
    const grid = document.querySelector('.card-grid--programmes');

    if (!nav || !grid) {
        return;
    }

    const restUrl = nav.dataset.restUrl;
    const intro = document.querySelector('.programme-list__intro');

    grid.setAttribute('aria-busy', 'true');
    grid.innerHTML = '<p>Loading programmes...</p>';

    try {
        let url = restUrl + '?per_page=100&_embed';

        if (filter !== 'all') {
            const termUrl = new URL('../program-type', restUrl);
            termUrl.searchParams.set('slug', filter);

            const termResponse = await fetch(termUrl);
            const terms = await termResponse.json();

            if (!terms.length) {
                throw new Error('Programme category not found.');
            }

            url += '&program-type=' + terms[0].id;
        }

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error('Unable to load programmes.');
        }

        const programmes = await response.json();

        grid.innerHTML = '';

        programmes.forEach(function (program) {
            const article = document.createElement('article');
            article.className = 'card card--programme';

            const link = document.createElement('a');
            link.className = 'card__link';
            link.href = program.link;

            link.dataset.track = JSON.stringify({
                type: 'click',
                event: 'link',
                link: { label: program.slug },
                content_data: {
                    sectionName: 'programmes-listing',
                    uiComponent: 'componentLink'
                }
            });

            const media = document.createElement('div');
            media.className = 'card__media';

            const image = program._embedded &&
                program._embedded['wp:featuredmedia'] &&
                program._embedded['wp:featuredmedia'][0];

            if (image && image.source_url) {
                const img = document.createElement('img');
                img.src = image.source_url;
                img.alt = image.alt_text || program.title.rendered;
                img.loading = 'lazy';
                media.appendChild(img);
            }

            const body = document.createElement('div');
            body.className = 'card__body';

            const title = document.createElement('h2');
            title.className = 'card__title';
            title.textContent = program.title.rendered;

            const details = document.createElement('p');
            details.className = 'card__text';
            details.textContent =
                (program.meta._program_academic_year || 'Academic year TBA') +
                ' · ' +
                (program.meta._program_duration || 'Duration TBA');

            body.appendChild(title);
            body.appendChild(details);

            link.appendChild(media);
            link.appendChild(body);
            article.appendChild(link);
            grid.appendChild(article);
        });

        if (programmes.length === 0) {
            grid.innerHTML =
                '<p class="programme-list__empty">No programmes found.</p>';
        }

        nav.querySelectorAll('a').forEach(function (button) {
            const active = button.dataset.wpContext &&
                JSON.parse(button.dataset.wpContext).filter === filter;

            button.classList.toggle('is-active', active);

            if (active) {
                button.setAttribute('aria-current', 'page');
            } else {
                button.removeAttribute('aria-current');
            }
        });

        const activeButton = Array.from(nav.querySelectorAll('a')).find(
            button => JSON.parse(button.dataset.wpContext).filter === filter
        );

        if (activeButton) {
            history.pushState({}, '', activeButton.href);
        }

        if (intro) {
            intro.textContent = filter === 'all'
                ? 'Discover a campus that blends Scottish heritage with Indian innovation. A global education awaits!'
                : filter.charAt(0).toUpperCase() + filter.slice(1) + ' programmes';
        }

    } catch (error) {
        grid.innerHTML =
            '<p class="programme-list__empty">Unable to load programmes. Please try again.</p>';

        console.error(error);

    } finally {
        grid.removeAttribute('aria-busy');
    }
}
window.addEventListener('popstate', function () {
    const path = window.location.pathname.replace(/\/+$/, '');

    let filter = 'all';

    if (path.endsWith('/undergraduate')) {
        filter = 'undergraduate';
    } else if (path.endsWith('/postgraduate')) {
        filter = 'postgraduate';
    }

    loadProgrammes(filter);
});