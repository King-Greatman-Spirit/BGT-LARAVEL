/**
 * BGT AJAX Pagination
 * Replaces the grid content + pagination controls in place when a pagination
 * link is clicked, instead of reloading the entire page. Preserves scroll
 * position and re-initialises lightGallery so zoom still works on new items.
 */
(function () {
    'use strict';

    if (window.__bgtAjaxPaginationInit) { return; }
    window.__bgtAjaxPaginationInit = true;

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Match the Laravel-side check: $request->ajax() requires this header.
    function ajaxHeaders() {
        return { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' };
    }

    function findContainer(galleryId) {
        return document.querySelector('[data-ajax-gallery-container="' + galleryId + '"]');
    }

    function loadGallery(galleryId, url) {
        var container = findContainer(galleryId);
        if (!container) { return; }

        var itemsWrap = container.querySelector('[data-ajax-items]');
        var lockHeight = null;
        if (itemsWrap) {
            lockHeight = Math.ceil(itemsWrap.getBoundingClientRect().height);
            itemsWrap.style.minHeight = lockHeight + 'px';
        }

        var pager = container.querySelector('.bgt-pagination');
        if (pager) { pager.classList.add('bgt-pagination--loading'); }

        fetch(url, { headers: ajaxHeaders() })
            .then(function (res) {
                if (!res.ok) { throw new Error('Request failed'); }
                return res.json();
            })
            .then(function (data) {
                if (!data.ok || !data.galleries || !data.galleries[galleryId]) {
                    throw new Error('Invalid response');
                }

                container.innerHTML = data.galleries[galleryId];

                var newItems = container.querySelector('[data-ajax-items]');
                if (newItems) { newItems.style.minHeight = ''; }

                // Ensure scroll-reveal state is present so new cards are visible.
                var reveal = container.closest('.bgt-animate');
                if (reveal) { reveal.classList.add('bgt-animate--visible'); }

                // Update the URL so the current page/filter is shareable and refresh-safe.
                history.replaceState({}, '', url);

                reinitLightGallery();
                keepInView(container);
            })
            .catch(function () {
                // Fallback to a normal navigation if anything goes wrong.
                window.location.href = url;
            })
            .finally(function () {
                var currentPager = document.querySelector('[data-ajax-gallery-container="' + galleryId + '"] .bgt-pagination');
                if (currentPager) { currentPager.classList.remove('bgt-pagination--loading'); }
            });
    }

    // Keep the gallery in view with a subtle scroll, only if it went above the
    // viewport (never jump the user back to the top of the page).
    function keepInView(container) {
        if (reducedMotion) { return; }
        var rect = container.getBoundingClientRect();
        if (rect.top < 0) {
            var top = Math.max(0, rect.top + window.pageYOffset - 80);
            window.scrollTo({ top: top, behavior: 'smooth' });
        }
    }

    // Re-bind lightGallery on the gallery container so newly loaded items open
    // the lightbox. destroy(true) skips the scroll-restore side effect.
    function reinitLightGallery() {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.lightGallery) { return; }
        var $ = window.jQuery;
        var $container = $('#bgtGalleryContainer');
        if (!$container.length) { return; }

        var instance = $container.data('lightGallery');
        if (instance) {
            try { instance.destroy(true); } catch (e) { /* noop */ }
            $container.removeData('lightGallery');
        }
        $container.lightGallery({
            selector: "[data-lightgallery='item']",
            thumbnail: true,
            autoplay: false,
            pause: 5000,
            mode: 'lg-slide',
            loop: true
        });
    }

    document.addEventListener('click', function (event) {
        var link = event.target && event.target.closest ? event.target.closest('.bgt-pagination a') : null;
        if (!link) { return; }

        var pager = link.closest('.bgt-pagination');
        if (!pager || !pager.hasAttribute('data-ajax-gallery')) { return; }
        if (link.classList.contains('bgt-pagination__page--disabled')) { return; }

        event.preventDefault();
        loadGallery(pager.getAttribute('data-ajax-gallery'), link.href);
    });
})();
