@php
    $mapLat = old('latitude', $initialLat ?? \App\Services\GeocodingService::DEFAULT_LAT);
    $mapLng = old('longitude', $initialLng ?? \App\Services\GeocodingService::DEFAULT_LNG);
    $mapContainerId = $mapId ?? 'deliveryPickerMap';
    $addressFieldSelector = $addressSelector ?? 'input[name="delivery_address"]';
    $geocodeUrl = route('maps.geocode');
    $reverseUrl = route('maps.reverse');
@endphp

<div class="space-y-3" data-map-picker-root>
    <div class="flex flex-wrap justify-between items-center gap-2">
        <label class="text-xs font-bold text-[#594743] flex items-center gap-1.5">
            <i class="fa-solid fa-map-pin text-[#DF7788]"></i>
            Định vị vị trí giao hoa trên bản đồ
        </label>

        <button type="button"
                id="locate-btn"
                class="text-[11px] font-bold text-[#DF7788] bg-[#FCEDEA] px-3 py-2 rounded-full border border-[#F0DAD6] hover:bg-[#F0DAD6] transition">
            <i class="fa-solid fa-crosshairs"></i>
            Vị trí hiện tại
        </button>
    </div>

    <!-- Search box for quick address / landmark lookup -->
    <div class="relative">
        <div class="flex gap-2">
            <input type="text"
                   id="map-address-search"
                   placeholder="Tìm nhanh địa chỉ, tên đường, phường/xã, quận/huyện trên bản đồ..."
                   autocomplete="off"
                   class="flex-1 text-xs border border-[#F0DAD6] rounded-xl px-3.5 py-2.5 bg-[#FFF8F5] text-[#594743] focus:outline-none focus:border-[#DF7788]">
            <button type="button"
                    id="map-search-btn"
                    class="px-4 py-2.5 rounded-xl bg-[#594743] hover:bg-[#3f312e] text-white text-xs font-bold transition flex items-center gap-1.5 flex-shrink-0">
                <i class="fa-solid fa-magnifying-glass"></i> Tìm vị trí
            </button>
        </div>

        <div id="map-search-results"
             class="hidden absolute left-0 right-0 mt-1 bg-white border border-[#F0DAD6] rounded-xl shadow-lg z-30 max-h-56 overflow-y-auto divide-y divide-[#F0DAD6]">
        </div>
    </div>

    <p class="text-[11px] text-[#9A8580]">
        Bản đồ tự động di chuyển khi bạn nhập/sửa địa chỉ. Bạn cũng có thể kéo ghim hoặc bấm trực tiếp lên bản đồ để tự động điền địa chỉ tương ứng.
    </p>

    <!-- Status notification banner -->
    <div id="map-sync-status" class="hidden rounded-xl px-3.5 py-2 text-xs font-medium flex items-center gap-2"></div>

    <input type="hidden" name="latitude" id="checkout-lat" value="{{ $mapLat }}">
    <input type="hidden" name="longitude" id="checkout-lng" value="{{ $mapLng }}">

    <div id="{{ $mapContainerId }}" class="w-full h-72 rounded-2xl border border-[#F0DAD6] z-0"></div>

    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#9A8580]">
        <span id="coords-display" class="font-mono">
            Tọa độ: {{ number_format((float) $mapLat, 6, '.', '') }}, {{ number_format((float) $mapLng, 6, '.', '') }}
        </span>
        <div class="flex items-center gap-3">
            <a id="map-google-preview"
               href="https://www.google.com/maps/search/?api=1&query={{ $mapLat }},{{ $mapLng }}"
               target="_blank"
               rel="noopener"
               class="text-[#DF7788] hover:underline font-semibold">
                <i class="fa-solid fa-arrow-up-right-from-square mr-0.5"></i> Xem Google Maps
            </a>
            <span id="map-ready-badge" class="text-emerald-600 font-semibold">
                <i class="fa-solid fa-circle-check"></i> Đã đồng bộ tọa độ
            </span>
        </div>
    </div>
</div>

@once
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endonce

<script>
document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById(@json($mapContainerId));
    if (!mapElement) return;

    const latInput = document.getElementById('checkout-lat');
    const lngInput = document.getElementById('checkout-lng');
    const coordsDisplay = document.getElementById('coords-display');
    const googlePreview = document.getElementById('map-google-preview');
    const locateBtn = document.getElementById('locate-btn');
    const statusBox = document.getElementById('map-sync-status');
    const searchInput = document.getElementById('map-address-search');
    const searchBtn = document.getElementById('map-search-btn');
    const resultsDropdown = document.getElementById('map-search-results');
    const addressInput = document.querySelector(@json($addressFieldSelector));

    const geocodeEndpoint = @json($geocodeUrl);
    const reverseEndpoint = @json($reverseUrl);

    function showMapStatus(type, text) {
        if (!statusBox) return;
        const styles = {
            info: 'bg-sky-50 border border-sky-200 text-sky-800',
            success: 'bg-emerald-50 border border-emerald-200 text-emerald-800',
            warning: 'bg-amber-50 border border-amber-200 text-amber-800',
            error: 'bg-rose-50 border border-rose-200 text-rose-800',
        };
        const icons = {
            info: 'fa-solid fa-spinner fa-spin',
            success: 'fa-solid fa-circle-check',
            warning: 'fa-solid fa-triangle-exclamation',
            error: 'fa-solid fa-wifi',
        };
        statusBox.className = 'rounded-xl px-3.5 py-2 text-xs font-medium flex items-center gap-2 ' + (styles[type] || styles.info);
        statusBox.innerHTML = `<i class="${icons[type] || icons.info}"></i><span></span>`;
        statusBox.querySelector('span').textContent = text;
        statusBox.classList.remove('hidden');
    }

    if (typeof L === 'undefined') {
        showMapStatus('error', 'Không tải được thư viện bản đồ (kiểm tra kết nối mạng). Bạn vẫn có thể nhập tay địa chỉ bình thường.');
        return;
    }

    let lat = parseFloat(latInput.value) || {{ \App\Services\GeocodingService::DEFAULT_LAT }};
    let lng = parseFloat(lngInput.value) || {{ \App\Services\GeocodingService::DEFAULT_LNG }};

    const map = L.map(@json($mapContainerId)).setView([lat, lng], 16);

    const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    tileLayer.on('tileerror', function () {
        if (!navigator.onLine) {
            showMapStatus('error', 'Mất kết nối Internet nên không tải được bản đồ. Địa chỉ bạn đã nhập vẫn được giữ nguyên.');
        }
    });

    const marker = L.marker([lat, lng], { draggable: true }).addTo(map);
    marker.bindPopup('📍 Điểm nhận hoa').openPopup();

    let isSyncingFromMap = false;
    let geocodeAbort = null;
    let reverseAbort = null;
    let debounceTimer = null;

    function updatePosition(latitude, longitude, moveView = false) {
        const latFixed = Number(latitude).toFixed(6);
        const lngFixed = Number(longitude).toFixed(6);

        latInput.value = latFixed;
        lngInput.value = lngFixed;
        coordsDisplay.textContent = `Tọa độ: ${latFixed}, ${lngFixed}`;

        if (googlePreview) {
            googlePreview.href = `https://www.google.com/maps/search/?api=1&query=${latFixed},${lngFixed}`;
        }

        marker.setLatLng([Number(latFixed), Number(lngFixed)]);
        if (moveView) {
            map.setView([Number(latFixed), Number(lngFixed)], 16);
        }
    }

    async function forwardGeocode(query, openDropdownIfMultiple = false) {
        const cleanQuery = (query || '').trim();
        if (cleanQuery.length < 3) {
            if (resultsDropdown) resultsDropdown.classList.add('hidden');
            return;
        }

        if (!navigator.onLine) {
            showMapStatus('error', 'Thiết bị đang ngoại tuyến. Không thể tự động tìm vị trí bản đồ, địa chỉ của bạn vẫn được giữ nguyên.');
            return;
        }

        if (geocodeAbort) geocodeAbort.abort();
        geocodeAbort = new AbortController();

        showMapStatus('info', 'Đang tìm vị trí trên bản đồ...');

        try {
            const url = `${geocodeEndpoint}?q=${encodeURIComponent(cleanQuery)}&limit=5`;
            const res = await fetch(url, {
                signal: geocodeAbort.signal,
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const data = await res.json();
            if (!data.ok || !Array.isArray(data.results) || data.results.length === 0) {
                if (resultsDropdown) resultsDropdown.classList.add('hidden');
                showMapStatus('warning', data.message || 'Không tìm thấy chính xác địa chỉ trên bản đồ. Bạn có thể kéo ghim để định vị thủ công.');
                return;
            }

            if (openDropdownIfMultiple && resultsDropdown) {
                renderSuggestions(data.results);
            } else {
                const first = data.results[0];
                updatePosition(first.lat, first.lng, true);
                marker.bindPopup(`📍 ${first.display_name}`).openPopup();
                showMapStatus('success', 'Đã tự động cập nhật ghim bản đồ theo địa chỉ giao hàng.');
            }
        } catch (err) {
            if (err.name === 'AbortError') return;
            showMapStatus('error', 'Không thể kết nối dịch vụ tìm kiếm bản đồ. Địa chỉ bạn đã nhập vẫn được giữ nguyên.');
        }
    }

    function renderSuggestions(items) {
        if (!resultsDropdown) return;
        resultsDropdown.innerHTML = '';

        items.forEach(item => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left px-3.5 py-2.5 text-xs text-[#594743] hover:bg-[#FCEDEA] transition flex items-start gap-2';
            btn.innerHTML = `<i class="fa-solid fa-location-dot text-[#DF7788] mt-0.5 flex-shrink-0"></i><span></span>`;
            btn.querySelector('span').textContent = item.display_name;

            btn.addEventListener('click', function () {
                isSyncingFromMap = true;
                if (addressInput) addressInput.value = item.display_name;
                if (searchInput) searchInput.value = item.display_name;
                updatePosition(item.lat, item.lng, true);
                marker.bindPopup(`📍 ${item.display_name}`).openPopup();
                resultsDropdown.classList.add('hidden');
                showMapStatus('success', 'Đã chọn địa chỉ và đồng bộ vị trí ghim trên bản đồ.');
                setTimeout(() => { isSyncingFromMap = false; }, 100);
            });

            resultsDropdown.appendChild(btn);
        });

        resultsDropdown.classList.remove('hidden');
    }

    async function reverseGeocode(latitude, longitude, labelPrefix = '📍 Điểm nhận hoa') {
        updatePosition(latitude, longitude, false);

        if (!navigator.onLine) {
            showMapStatus('error', 'Mất kết nối Internet nên không lấy được tên đường tại vị trí này. Địa chỉ đã nhập vẫn được giữ nguyên.');
            return;
        }

        if (reverseAbort) reverseAbort.abort();
        reverseAbort = new AbortController();

        showMapStatus('info', 'Đang xác định địa chỉ tương ứng với vị trí ghim...');

        try {
            const url = `${reverseEndpoint}?lat=${encodeURIComponent(latitude)}&lng=${encodeURIComponent(longitude)}`;
            const res = await fetch(url, {
                signal: reverseAbort.signal,
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const data = await res.json();
            if (!data.ok || !data.address) {
                showMapStatus('warning', data.message || 'Không xác định được tên đường tại ghim này. Địa chỉ bạn đã nhập vẫn được giữ nguyên.');
                return;
            }

            isSyncingFromMap = true;
            if (addressInput) {
                addressInput.value = data.address;
            }
            if (searchInput) {
                searchInput.value = data.address;
            }
            marker.bindPopup(`${labelPrefix}<br><small>${data.address}</small>`).openPopup();
            showMapStatus('success', 'Đã cập nhật địa chỉ giao hàng khớp với vị trí ghim trên bản đồ.');
            setTimeout(() => { isSyncingFromMap = false; }, 100);
        } catch (err) {
            if (err.name === 'AbortError') return;
            showMapStatus('error', 'Lỗi kết nối dịch vụ bản đồ khi lấy địa chỉ. Địa chỉ hiện tại của bạn vẫn được giữ nguyên.');
        }
    }

    // 1. Typing / editing delivery_address -> debounce forward geocode
    if (addressInput) {
        addressInput.addEventListener('input', function () {
            if (isSyncingFromMap) return;
            clearTimeout(debounceTimer);
            const val = this.value;
            debounceTimer = setTimeout(() => {
                forwardGeocode(val, false);
            }, 650);
        });

        addressInput.addEventListener('change', function () {
            if (isSyncingFromMap) return;
            clearTimeout(debounceTimer);
            forwardGeocode(this.value, false);
        });
    }

    // 2. Quick search input + button
    if (searchBtn && searchInput) {
        searchBtn.addEventListener('click', function () {
            forwardGeocode(searchInput.value, true);
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                forwardGeocode(searchInput.value, true);
            }
        });

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const val = this.value;
            if (val.trim().length < 3 && resultsDropdown) {
                resultsDropdown.classList.add('hidden');
                return;
            }
            debounceTimer = setTimeout(() => {
                forwardGeocode(val, true);
            }, 550);
        });
    }

    document.addEventListener('click', function (e) {
        if (resultsDropdown && !resultsDropdown.contains(e.target) && e.target !== searchInput && e.target !== searchBtn) {
            resultsDropdown.classList.add('hidden');
        }
    });

    // 3. Drag marker or click map -> reverse geocode
    marker.on('dragend', function () {
        const pos = marker.getLatLng();
        reverseGeocode(pos.lat, pos.lng);
    });

    map.on('click', function (event) {
        marker.setLatLng(event.latlng);
        reverseGeocode(event.latlng.lat, event.latlng.lng);
    });

    // 4. Current GPS location -> move pin + reverse geocode
    if (locateBtn) {
        locateBtn.addEventListener('click', function () {
            if (!navigator.geolocation) {
                showMapStatus('warning', 'Trình duyệt không hỗ trợ định vị GPS.');
                return;
            }

            locateBtn.disabled = true;
            locateBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Đang định vị...';

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const newLat = position.coords.latitude;
                    const newLng = position.coords.longitude;
                    updatePosition(newLat, newLng, true);
                    map.setView([newLat, newLng], 17);
                    reverseGeocode(newLat, newLng, '📍 Vị trí hiện tại của bạn');

                    locateBtn.disabled = false;
                    locateBtn.innerHTML = '<i class="fa-solid fa-crosshairs"></i> Vị trí hiện tại';
                },
                function () {
                    showMapStatus('warning', 'Không thể lấy vị trí GPS. Vui lòng cấp quyền định vị hoặc chọn trực tiếp trên bản đồ.');
                    locateBtn.disabled = false;
                    locateBtn.innerHTML = '<i class="fa-solid fa-crosshairs"></i> Vị trí hiện tại';
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    setTimeout(function () {
        map.invalidateSize();
    }, 300);

    // If checkout loaded with a saved default address without saved custom coordinates, sync once
    @if(!old('latitude') && empty($initialLat) && !empty($prefillAddress))
        if (addressInput && addressInput.value.trim().length >= 5) {
            forwardGeocode(addressInput.value.trim(), false);
        }
    @endif
});
</script>
