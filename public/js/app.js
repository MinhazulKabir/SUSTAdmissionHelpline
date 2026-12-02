/* SUST Admission Helpline — Minimal Progressive Enhancement JS */
document.addEventListener('DOMContentLoaded', () => {
  // Mobile nav toggle
  const navToggle = document.querySelector('[data-nav-toggle]');
  const navCollapse = document.querySelector('[data-nav-collapse]');
  if (navToggle && navCollapse) {
    navToggle.addEventListener('click', () => {
      const open = navCollapse.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Dismissible alerts
  document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.alert')?.remove();
    });
  });

  // Confirmation prompt on destructive forms
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      const message = form.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(message)) {
        event.preventDefault();
      }
    });
  });

  // Admin table select-all & bulk destroy
  const selectAll = document.querySelector('[data-select-all]');
  const rowChecks = Array.from(document.querySelectorAll('[data-row-check]'));
  const bulkButton = document.querySelector('[data-bulk-submit]');

  const syncBulkState = () => {
    if (!bulkButton) return;
    const count = rowChecks.filter((cb) => cb.checked).length;
    bulkButton.disabled = count === 0;
    bulkButton.textContent = count > 0 ? `Trash Selected (${count})` : 'Trash Selected';
  };

  if (selectAll && rowChecks.length > 0) {
    selectAll.addEventListener('change', () => {
      rowChecks.forEach((cb) => {
        cb.checked = selectAll.checked;
      });
      syncBulkState();
    });

    rowChecks.forEach((cb) => {
      cb.addEventListener('change', () => {
        selectAll.checked = rowChecks.every((item) => item.checked);
        syncBulkState();
      });
    });

    syncBulkState();
  }

  // Transportation route swap & interactive map
  initTransportationPage();
});

function initTransportationPage() {
  const mapEl = document.getElementById('sust-route-map');
  if (!mapEl) return;

  const sourceSelect = document.getElementById('source');
  const destSelect = document.getElementById('destination');
  const swapBtn = document.getElementById('swap-points');
  const gpsBtn = document.getElementById('use-my-location');
  const gmapsLink = document.getElementById('open-google-maps');
  const mapStatus = document.getElementById('map-status');

  // Known Sylhet landmarks for instant offline-ready map rendering
  const knownCoords = {
    'sust main gate': [24.9172, 91.8319],
    'sust academic buildings': [24.9207, 91.8325],
    'modina market': [24.9082, 91.8495],
    'ambarkhana': [24.9045, 91.8691],
    'bandarbazar': [24.8919, 91.8705],
    'zindabazar': [24.8964, 91.8686],
    'sylhet railway station': [24.8819, 91.8669],
    'kadamtali': [24.8806, 91.8742],
    'osmani international airport': [24.9632, 91.8668],
    'pathantula': [24.9046, 91.8555],
    'chauhatta': [24.8989, 91.8703],
    'rikabibazar': [24.8963, 91.8615],
    'akhalia': [24.9136, 91.8414],
  };

  const resolveCoords = (label) => {
    if (!label) return null;
    const normalized = label.toLowerCase();
    for (const [key, coords] of Object.entries(knownCoords)) {
      if (normalized.includes(key)) {
        return coords;
      }
    }
    return null;
  };

  const updateGoogleMapsUrl = (originText, destText) => {
    if (!gmapsLink) return;
    const origin = encodeURIComponent(originText || 'Sylhet, Bangladesh');
    const dest = encodeURIComponent(destText || 'Shahjalal University of Science and Technology, Sylhet');
    gmapsLink.href = `https://www.google.com/maps/dir/?api=1&origin=${origin}&destination=${dest}&travelmode=driving`;
  };

  if (swapBtn && sourceSelect && destSelect) {
    swapBtn.addEventListener('click', () => {
      const currentSource = sourceSelect.value;
      const currentDest = destSelect.value;
      const hasDestInSource = Array.from(sourceSelect.options).some((o) => o.value === currentDest);
      const hasSourceInDest = Array.from(destSelect.options).some((o) => o.value === currentSource);
      if (hasDestInSource && hasSourceInDest) {
        sourceSelect.value = currentDest;
        destSelect.value = currentSource;
        renderMap();
      }
    });
  }

  let map = null;
  let layerGroup = null;

  const renderMap = () => {
    const originLabel = sourceSelect?.value || 'Ambarkhana Point, Sylhet';
    const destLabel = destSelect?.value || 'SUST Main Gate, Kumargaon, Sylhet';
    updateGoogleMapsUrl(originLabel, destLabel);

    if (typeof window.L === 'undefined') {
      if (mapStatus) {
        mapStatus.textContent = 'Interactive map library unavailable offline — use the route table below or open directions in Google Maps.';
      }
      return;
    }

    if (!map) {
      map = window.L.map(mapEl).setView([24.9172, 91.8319], 13);
      window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
      }).addTo(map);
      layerGroup = window.L.layerGroup().addTo(map);
    }

    layerGroup.clearLayers();

    const originCoords = resolveCoords(originLabel) || [24.9045, 91.8691];
    const destCoords = resolveCoords(destLabel) || [24.9172, 91.8319];

    const startMarker = window.L.marker(originCoords).bindPopup(`<strong>From:</strong> ${originLabel}`);
    const endMarker = window.L.marker(destCoords).bindPopup(`<strong>To:</strong> ${destLabel}`);
    layerGroup.addLayer(startMarker);
    layerGroup.addLayer(endMarker);

    const line = window.L.polyline([originCoords, destCoords], {
      color: '#0b5d46',
      weight: 4,
      dashArray: '8 6',
    });
    layerGroup.addLayer(line);

    const bounds = window.L.latLngBounds([originCoords, destCoords]);
    map.fitBounds(bounds.pad(0.25));

    if (mapStatus) {
      mapStatus.textContent = `Showing route preview from "${originLabel}" to "${destLabel}".`;
    }
  };

  sourceSelect?.addEventListener('change', renderMap);
  destSelect?.addEventListener('change', renderMap);

  if (gpsBtn) {
    gpsBtn.addEventListener('click', () => {
      if (!navigator.geolocation) {
        if (mapStatus) mapStatus.textContent = 'Geolocation is not supported by your browser.';
        return;
      }

      if (mapStatus) mapStatus.textContent = 'Detecting your current location...';
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const userCoords = [pos.coords.latitude, pos.coords.longitude];
          const destLabel = destSelect?.value || 'SUST Main Gate, Kumargaon, Sylhet';
          const destCoords = resolveCoords(destLabel) || [24.9172, 91.8319];
          updateGoogleMapsUrl(`${userCoords[0]},${userCoords[1]}`, destLabel);

          if (map && layerGroup) {
            layerGroup.clearLayers();
            window.L.marker(userCoords).bindPopup('<strong>Your Current Location</strong>').addTo(layerGroup);
            window.L.marker(destCoords).bindPopup(`<strong>Destination:</strong> ${destLabel}`).addTo(layerGroup);
            window.L.polyline([userCoords, destCoords], { color: '#0b5d46', weight: 4 }).addTo(layerGroup);
            map.fitBounds(window.L.latLngBounds([userCoords, destCoords]).pad(0.25));
          }

          if (mapStatus) {
            mapStatus.textContent = `Located (${userCoords[0].toFixed(4)}, ${userCoords[1].toFixed(4)}). Click "Open in Google Maps" for turn-by-turn navigation.`;
          }
        },
        (err) => {
          if (mapStatus) mapStatus.textContent = `Unable to detect location: ${err.message}`;
        },
        { enableHighAccuracy: true, timeout: 10000 }
      );
    });
  }

  renderMap();
}
