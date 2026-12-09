document.addEventListener('click', function (event) {
    const element = event.target.closest('[data-track]');

    if (!element) {
        return;
    }

    let payload;

    try {
        payload = JSON.parse(element.getAttribute('data-track'));
    } catch (error) {
        console.error('Invalid tracking JSON:', error);
        return;
    }

    if (!payload || payload.type !== 'click') {
        return;
    }

    fetch(UniversityProgramTracking.endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        keepalive: true,
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': UniversityProgramTracking.nonce
        },
        body: JSON.stringify({
            payload: payload,
            page_url: window.location.pathname
        })
    }).catch(function (error) {
        console.error('Tracking request failed:', error);
    });
});