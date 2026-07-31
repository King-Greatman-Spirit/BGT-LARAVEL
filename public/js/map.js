/**
 * BGT Premium Interactive World Map
 * Enterprise-grade location explorer for B.G. Technical Limited
 * Uses Leaflet + OpenStreetMap (no API key required)
 */

(function() {
    'use strict';

    // Office data extracted from website footer
    const OFFICE_DATA = [
        {
            id: 'port-harcourt-head-office',
            name: 'Head Office',
            type: 'Head Office',
            address: '149 Trans Amadi Industrial Layout',
            city: 'Port Harcourt',
            state: 'Rivers State',
            country: 'Nigeria',
            lat: 4.82056,
            lng: 7.037686,
            isHeadOffice: true
        },
        {
            id: 'lagos-office',
            name: 'Lagos Office',
            type: 'International Office',
            address: '1 Femi Sule Street, Dideolu Estate, Behind Ark Towers, Off Ligali Ayorinde, Victoria Island',
            city: 'Lagos',
            country: 'Nigeria',
            phone: '+234-803-548-0012, +234-803-548-0025',
            email: 'info@bgtlimited.com',
            lat: 6.428056,
            lng: 3.421944,
            isHeadOffice: false
        },
        {
            id: 'usa-office',
            name: 'USA Office',
            type: 'International Office',
            address: '12808 West Airport Blvd Suite 250',
            city: 'Sugar Land',
            country: 'United States',
            phone: '+1-281-240-1030',
            fax: '+1-281-935-8849',
            email: 'usa@bgtlimited.com',
            lat: 29.6136,
            lng: -95.6289,
            isHeadOffice: false
        }
    ];

    // Map configuration
    const MAP_CONFIG = {
        initialCenter: [20, 0],
        initialZoom: 2,
        minZoom: 2,
        maxZoom: 18,
        headOfficeZoom: 13,
        officeZoom: 13,
        animationDuration: 1.2
    };

    // Custom marker classes
    const markerClasses = {
        headOffice: 'bgt-marker bgt-marker--head-office',
        international: 'bgt-marker bgt-marker--international'
    };

    function createMarkerIcon(isHeadOffice) {
        return L.divIcon({
            className: 'bgt-marker-wrapper ' + (isHeadOffice ? markerClasses.headOffice : markerClasses.international),
            html: `
                <div class="bgt-marker__pin">
                    <div class="bgt-marker__core"></div>
                    <div class="bgt-marker__pulse"></div>
                </div>
            `,
            iconSize: isHeadOffice ? [56, 56] : [44, 44],
            iconAnchor: isHeadOffice ? [28, 56] : [22, 44],
            popupAnchor: [0, -50]
        });
    }

    function createFullAddress(office) {
        const parts = [office.address, office.city, office.state, office.country];
        return parts.filter(Boolean).join(', ');
    }

    function createPopupContent(office) {
        const directionsUrl = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(createFullAddress(office))}`;

        let details = `
            <div class="bgt-map-popup__detail">
                <i class="fa-solid fa-location-dot"></i>
                <span>${office.address}, ${office.city}${office.state ? ', ' + office.state : ''}, ${office.country}</span>
            </div>
        `;

        // Head Office card only shows name, type, address and Get Directions.
        if (!office.isHeadOffice) {
            details += `
                <div class="bgt-map-popup__detail">
                    <i class="fa-solid fa-phone"></i>
                    <a href="tel:${office.phone.replace(/[^\d+]/g, '')}">${office.phone}</a>
                </div>
                <div class="bgt-map-popup__detail">
                    <i class="fa-regular fa-envelope"></i>
                    <a href="mailto:${office.email}">${office.email}</a>
                </div>
            `;
        }

        return `
            <div class="bgt-map-popup" data-office-id="${office.id}">
                <div class="bgt-map-popup__header">
                    <span class="bgt-map-popup__badge ${office.isHeadOffice ? 'bgt-map-popup__badge--head' : 'bgt-map-popup__badge--intl'}">
                        ${office.type}
                    </span>
                    <button class="bgt-map-popup__close" aria-label="Close popup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="bgt-map-popup__body">
                    <h3 class="bgt-map-popup__title">${office.name}</h3>
                    <div class="bgt-map-popup__divider"></div>
                    <div class="bgt-map-popup__details">
                        ${details}
                    </div>
                    <a class="bgt-map-popup__directions" href="${directionsUrl}" target="_blank" rel="noopener noreferrer">
                        <i class="fa-solid fa-location-arrow"></i> Get Directions
                    </a>
                </div>
            </div>
        `;
    }

    function initMap() {
        const mapContainers = document.querySelectorAll('.bgt-map__interactive');

        mapContainers.forEach((container, containerIndex) => {
            if (container.dataset.mapInitialized === 'true') return;

            const mapId = `bgt-map-${containerIndex}`;
            container.id = mapId;

            // Initialize map with custom style
            const map = L.map(mapId, {
                center: MAP_CONFIG.initialCenter,
                zoom: MAP_CONFIG.initialZoom,
                minZoom: MAP_CONFIG.minZoom,
                maxZoom: MAP_CONFIG.maxZoom,
                zoomControl: false,
                attributionControl: false,
                scrollWheelZoom: false,
                dragging: L.Browser.mobile,
                touchZoom: L.Browser.mobile,
                doubleClickZoom: true,
                boxZoom: false,
                keyboard: true,
                animate: true,
                duration: MAP_CONFIG.animationDuration,
                easeLinearity: 0.3
            });

            // Add custom styled tile layer (CartoDB Positron - light professional theme)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19,
                minZoom: 2
            }).addTo(map);

            // Custom zoom control
            const zoomControl = L.control.zoom({
                position: 'topright'
            }).addTo(map);

            // Attribution control
            L.control.attribution({
                position: 'bottomright',
                prefix: false
            }).addTo(map);

            // Scale control
            L.control.scale({
                position: 'bottomleft',
                metric: true,
                imperial: true
            }).addTo(map);

            // Create marker cluster group
            const clusterGroup = L.markerClusterGroup({
                maxClusterRadius: 50,
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false,
                zoomToBoundsOnClick: true,
                animate: true,
                animateAddingMarkers: true,
                chunkedLoading: true,
                iconCreateFunction: function(cluster) {
                    const count = cluster.getChildCount();
                    const size = count < 10 ? 'small' : count < 100 ? 'medium' : 'large';
                    return L.divIcon({
                        html: `<div class="bgt-cluster bgt-cluster--${size}"><span>${count}</span></div>`,
                        className: 'bgt-marker-cluster',
                        iconSize: size === 'small' ? [40, 40] : size === 'medium' ? [50, 50] : [60, 60],
                        iconAnchor: [size === 'small' ? 20 : size === 'medium' ? 25 : 30, size === 'small' ? 20 : size === 'medium' ? 25 : 30]
                    });
                }
            });

            const markers = [];
            let activePopup = null;
            let selectedOfficeId = null;
            let popupPendingAdjust = false;
            let bounceAppliedFor = null;
            let userInteracted = false;

            // Cap the popup to the map's usable area so it never exceeds the
            // container on small screens (a fixed 340px popup is wider than a
            // ~360px mobile map, and Leaflet can't be shrunk from CSS alone
            // because it sets an inline width from maxWidth/minWidth).
            function getResponsivePopupWidth() {
                const available = container.clientWidth || 340;
                return Math.min(340, Math.max(240, available - 48));
            }

            // Keep the open popup fully visible inside the map container.
            // If the popup extends past any edge, pan the map so it fits.
            function ensurePopupVisible(mapInstance, popup) {
                if (!popup || !popup.isOpen()) return;

                const popupEl = popup.getElement();
                const mapEl = mapInstance.getContainer();
                if (!popupEl || !mapEl) return;

                const padding = 24;
                const popupRect = popupEl.getBoundingClientRect();
                const mapRect = mapEl.getBoundingClientRect();

                // map.panBy(offset) moves the map content in the SAME direction as
                // the offset (positive Y moves content up, positive X moves content
                // left). The deltas below are therefore the popup's overflow past
                // each padded edge: negative when it sticks out past the top/left
                // edge (pan content down/right), positive past the bottom/right.
                let panX = 0;
                let panY = 0;

                if (popupRect.left < mapRect.left + padding) {
                    panX = popupRect.left - (mapRect.left + padding);
                } else if (popupRect.right > mapRect.right - padding) {
                    panX = popupRect.right - (mapRect.right - padding);
                }

                if (popupRect.top < mapRect.top + padding) {
                    panY = popupRect.top - (mapRect.top + padding);
                } else if (popupRect.bottom > mapRect.bottom - padding) {
                    panY = popupRect.bottom - (mapRect.bottom - padding);
                }

                if (panX !== 0 || panY !== 0) {
                    mapInstance.panBy([panX, panY], {
                        animate: true,
                        duration: 0.4,
                        easeLinearity: 0.25
                    });
                }
            }

            // Create markers for each office
            OFFICE_DATA.forEach((office, index) => {
                const marker = L.marker([office.lat, office.lng], {
                    icon: createMarkerIcon(office.isHeadOffice),
                    riseOnHover: true,
                    riseOffset: 500
                });

                // Bind popup
                const popup = L.popup({
                    className: 'bgt-map-popup-container',
                    closeButton: false,
                    autoClose: false,
                    closeOnClick: false,
                    autoPan: false,
                    autoPanPadding: [24, 24],
                    autoPanPaddingTopLeft: [24, 24],
                    autoPanPaddingBottomRight: [24, 24],
                    maxWidth: 340,
                    minWidth: 300,
                    offset: [0, -20]
                }).setContent(createPopupContent(office));

                marker.bindPopup(popup);

                popup.on('popupopen', function() {
                    const closeBtn = popup.getElement()?.querySelector('.bgt-map-popup__close');
                    if (closeBtn && !closeBtn.dataset.bound) {
                        closeBtn.dataset.bound = 'true';
                        closeBtn.addEventListener('click', function() {
                            map.closePopup(popup);
                        });
                    }
                });

                popup.on('popupclose', function() {
                    popupPendingAdjust = false;
                });

                // Marker events
                marker.on('click', function(e) {
                    e.originalEvent?.stopPropagation();
                    userInteracted = true;
                    setMapActive(true);
                    selectOffice(office.id, map);
                });

                marker.on('mouseover', function() {
                    this.getElement()?.classList.add('bgt-marker--hover');
                });

                marker.on('mouseout', function() {
                    this.getElement()?.classList.remove('bgt-marker--hover');
                });

                markers.push(marker);
                clusterGroup.addLayer(marker);
            });

            map.addLayer(clusterGroup);

            // Fit bounds to show all markers initially
            const group = new L.featureGroup(markers);
            map.fitBounds(group.getBounds().pad(0.2), {
                padding: [60, 60],
                duration: MAP_CONFIG.animationDuration
            });

            // Office selection logic
            function selectOffice(officeId, triggerMap = map) {
                const office = OFFICE_DATA.find(o => o.id === officeId);
                if (!office) return;

                // Already showing this office with its popup open: do nothing.
                // Repeated clicks otherwise re-fly, re-open and re-run the
                // marker animation, which looks like continuous shaking.
                if (selectedOfficeId === officeId && activePopup && activePopup.isOpen()) {
                    return;
                }

                // Close existing popup
                if (activePopup) {
                    activePopup.close();
                }

                // Find and open the marker's popup
                const targetMarker = markers.find(m => {
                    const pos = m.getLatLng();
                    return pos.lat === office.lat && pos.lng === office.lng;
                });

                if (targetMarker) {
                    activePopup = targetMarker.getPopup();

                    // Keep the popup within the map's usable width. Leaflet
                    // re-measures the popup against maxWidth/minWidth each time
                    // it opens, so updating the options here takes effect.
                    activePopup.options.maxWidth = getResponsivePopupWidth();
                    activePopup.options.minWidth = Math.min(activePopup.options.maxWidth, 300);

                    // Open the popup directly on the map at the office's
                    // coordinates. markerClusterGroup only keeps markers inside
                    // the visible area on the map, so marker.openPopup() silently
                    // does nothing for an office that is not currently rendered
                    // (e.g. one you are flying to from far away).
                    triggerMap.openPopup(activePopup, [office.lat, office.lng]);

                    // Animate map to location. The open popup is re-positioned
                    // only after the animation settles (see the persistent
                    // moveend handler), so no panBy ever fights the flyTo.
                    popupPendingAdjust = true;
                    triggerMap.flyTo([office.lat, office.lng], office.isHeadOffice ? MAP_CONFIG.headOfficeZoom : MAP_CONFIG.officeZoom, {
                        duration: MAP_CONFIG.animationDuration,
                        easeLinearity: 0.25
                    });
                }

                // Update selection state
                selectedOfficeId = officeId;
                updateOfficeSelector(officeId);
                updateMapMarkers(officeId);

                // Dispatch custom event for UI sync
                container.dispatchEvent(new CustomEvent('bgt:office:selected', {
                    detail: { office, map: triggerMap }
                }));
            }

            function updateOfficeSelector(selectedId) {
                document.querySelectorAll('.bgt-office-selector__item').forEach(item => {
                    item.classList.toggle('bgt-office-selector__item--active', item.dataset.officeId === selectedId);
                    item.setAttribute('aria-selected', item.dataset.officeId === selectedId);
                });
            }

            // Office selector item clicks
            document.querySelectorAll('.bgt-office-selector__item').forEach(item => {
                item.addEventListener('click', function() {
                    userInteracted = true;
                    selectOffice(this.dataset.officeId, map);
                });
            });

            function updateMapMarkers(selectedId) {
                markers.forEach((marker, index) => {
                    const office = OFFICE_DATA[index];
                    const el = marker.getElement();
                    if (!el) return;

                    const isSelected = office.id === selectedId;
                    el.classList.toggle('bgt-marker--selected', isSelected);

                    if (isSelected) {
                        // Play the one-shot bounce/pulse only when this marker
                        // transitions into the selected state. Leaflet can recreate
                        // marker elements while the map moves (clusters/zoom), which
                        // would otherwise replay the animation on every moveend.
                        if (bounceAppliedFor !== office.id) {
                            el.classList.remove('bgt-marker--bounce');
                            void el.offsetWidth;
                            el.classList.add('bgt-marker--bounce');
                            bounceAppliedFor = office.id;
                        }
                    } else if (bounceAppliedFor === office.id) {
                        bounceAppliedFor = null;
                        el.classList.remove('bgt-marker--bounce');
                    }
                });
            }

            // Sync multiple map instances
            function syncMapState(sourceMap) {
                document.querySelectorAll('.bgt-map__interactive').forEach(otherContainer => {
                    if (otherContainer !== container && otherContainer._leafletMap) {
                        const otherMap = otherContainer._leafletMap;
                        if (selectedOfficeId) {
                            const office = OFFICE_DATA.find(o => o.id === selectedOfficeId);
                            if (office) {
                                otherMap.flyTo([office.lat, office.lng], office.isHeadOffice ? MAP_CONFIG.headOfficeZoom : MAP_CONFIG.officeZoom, {
                                    duration: MAP_CONFIG.animationDuration,
                                    easeLinearity: 0.25
                                });
                            }
                        }
                        otherMap.invalidateSize();
                    }
                });
            }

            // Sync on view change + re-apply marker state (leaflet may recreate
            // marker elements after a zoom/pan) and fit the open popup once the
            // flyTo has settled.
            map.on('moveend', function() {
                if (selectedOfficeId) {
                    updateMapMarkers(selectedOfficeId);
                    syncMapState(map);
                }

                if (popupPendingAdjust && activePopup && activePopup.isOpen()) {
                    popupPendingAdjust = false;
                    ensurePopupVisible(map, activePopup);
                }
            });

            // Expose API for external control
            container._leafletMap = map;
            container._bgtMapApi = {
                selectOffice,
                getMap: () => map,
                getSelectedOffice: () => selectedOfficeId
            };

            // Re-initialize on resize
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    map.invalidateSize();
                    // Re-fit an open popup to the new container size.
                    if (activePopup && activePopup.isOpen()) {
                        activePopup.options.maxWidth = getResponsivePopupWidth();
                        activePopup.options.minWidth = Math.min(activePopup.options.maxWidth, 300);
                        activePopup.update();
                        ensurePopupVisible(map, activePopup);
                    }
                }, 100);
            });

            // --- Scrolling / activation handling ---
            // The map starts passive so it never hijacks page scrolling.
            // Scroll-wheel zoom is disabled by default on all devices.
            map.scrollWheelZoom.disable();

            function setMapActive(active) {
                if (active) {
                    map.scrollWheelZoom.enable();
                    map.dragging.enable();
                    map.touchZoom.enable();
                    container.classList.add('bgt-map__interactive--active');
                    container.classList.remove('bgt-map__interactive--passive');
                } else {
                    map.scrollWheelZoom.disable();
                    map.dragging.disable();
                    map.touchZoom.disable();
                    container.classList.remove('bgt-map__interactive--active');
                    container.classList.add('bgt-map__interactive--passive');
                }
            }

            // Start passive so page scrolling is never blocked.
            setMapActive(false);

            // A single click anywhere on the map activates it.
            container.addEventListener('click', function() {
                setMapActive(true);
            });

            // Clicking outside the map returns it to its passive state.
            document.addEventListener('click', function(e) {
                if (activePopup && container.contains(e.target)) return;
                if (!container.contains(e.target)) {
                    setMapActive(false);
                }
            });

            // Scrolling away from the map also returns it to its passive state.
            let scrollTimer;
            window.addEventListener('scroll', function() {
                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(function() {
                    const rect = container.getBoundingClientRect();
                    const inViewport = rect.top < window.innerHeight && rect.bottom > 0;
                    if (!inViewport) {
                        setMapActive(false);
                    }
                }, 120);
            }, { passive: true });

            container.dataset.mapInitialized = 'true';

            // Auto-select head office on load (unless the user has already
            // interacted with the map, to avoid fighting their selection).
            setTimeout(() => {
                if (!userInteracted) {
                    selectOffice('port-harcourt-head-office');
                }
            }, 1600);
        });
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMap);
    } else {
        initMap();
    }

    // Re-initialize when new content loaded
    document.addEventListener('bgt:map:init', initMap);

    // Expose globally for external access
    window.BGTMap = {
        init: initMap,
        getInstances: () => Array.from(document.querySelectorAll('.bgt-map__interactive')).map(el => el._bgtMapApi)
    };
})();