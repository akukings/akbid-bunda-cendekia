import './bootstrap';
import Alpine from 'alpinejs';

window.sharePage = async () => {
    const shareData = {
        title: document.title,
        url: window.location.href,
    };

    try {
        if (navigator.share) {
            await navigator.share(shareData);

            return true;
        }

        await navigator.clipboard.writeText(shareData.url);

        return true;
    } catch (error) {
        if (error && error.name === 'AbortError') {
            return false;
        }

        window.prompt('Salin tautan kegiatan berikut:', shareData.url);

        return false;
    }
};

window.communityAddressLookup = (latitude, longitude, fallbackAddress = '') => ({
    address: '',
    async init() {
        if (latitude === null || latitude === '' || longitude === null || longitude === '') {
            this.address = fallbackAddress;

            return;
        }

        try {
            const url = new URL('https://photon.komoot.io/reverse');
            url.searchParams.set('lat', latitude);
            url.searchParams.set('lon', longitude);
            url.searchParams.set('lang', 'default');
            url.searchParams.set('limit', '1');
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error('Reverse geocoding gagal.');
            }

            const properties = (await response.json()).features?.[0]?.properties;
            const address = properties?.address ?? {};
            const parts = [
                address.road || properties?.street || properties?.name,
                address.village || address.suburb || address.neighbourhood || address.locality || properties?.locality || properties?.district,
                address.city || address.town || address.municipality || properties?.city || properties?.county,
                address.state || address.state_district || properties?.state,
                address.postcode || properties?.postcode,
                address.country || properties?.country,
            ].filter(Boolean);

            this.address = properties?.display_name || [...new Set(parts)].join(', ') || fallbackAddress;
        } catch (error) {
            this.address = fallbackAddress || 'Alamat koordinat tidak dapat dimuat.';
        }
    },
});

window.communityLocationPicker = (initialLatitude = null, initialLongitude = null, nearbyServices = []) => {
    let map = null;
    let marker = null;
    let routeLayer = null;
    let lookupTimer = null;
    let lookupController = null;
    let lastLookupAt = 0;
    let lookupVersion = 0;

    return {
        latitude: initialLatitude === null || initialLatitude === '' ? '' : String(initialLatitude),
        longitude: initialLongitude === null || initialLongitude === '' ? '' : String(initialLongitude),
        locationDetail: '',
        lookupState: '',
        routeState: '',
        routeSummary: '',
        routeSteps: [],
        routeLoading: false,
        addressRows: [],
        nearbyServices: [],

        initNearbyServices() {
            this.nearbyServices = Array.isArray(nearbyServices) ? nearbyServices : [];
            this.refreshNearbyServices();
        },

        refreshNearbyServices() {
            if (this.latitude === '' || this.longitude === '') {
                this.nearbyServices = (Array.isArray(nearbyServices) ? nearbyServices : [])
                    .map((service) => ({ ...service, distanceLabel: null }))
                    .slice(0, 8);

                return;
            }

            const toRadians = (degrees) => (Number(degrees) * Math.PI) / 180;
            const latitude = Number(this.latitude);
            const longitude = Number(this.longitude);
            const distances = (Array.isArray(nearbyServices) ? nearbyServices : [])
                .map((service) => {
                    const deltaLatitude = toRadians(Number(service.latitude) - latitude);
                    const deltaLongitude = toRadians(Number(service.longitude) - longitude);
                    const arc = Math.sin(deltaLatitude / 2) ** 2
                        + Math.cos(toRadians(latitude))
                        * Math.cos(toRadians(Number(service.latitude)))
                        * Math.sin(deltaLongitude / 2) ** 2;
                    const distance = 6371000 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));

                    return {
                        ...service,
                        distance,
                        distanceLabel: distance >= 1000
                            ? `${(distance / 1000).toFixed(2)} km (garis lurus)`
                            : `${Math.round(distance)} m (garis lurus)`,
                    };
                })
                .sort((first, second) => first.distance - second.distance);

            this.nearbyServices = distances.slice(0, 8);
        },

        init() {
            if (!window.L || !this.$refs.map) {
                return;
            }

            const hasPoint = this.latitude !== '' && this.longitude !== '';
            const center = hasPoint
                ? [Number(this.latitude), Number(this.longitude)]
                : [-3.305554, 114.591866];
            map = window.L.map(this.$refs.map).setView(center, hasPoint ? 14 : 12);
            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            if (hasPoint) {
                this.setMarker(center[0], center[1]);
            }

            map.on('click', (event) => this.setMarker(event.latlng.lat, event.latlng.lng));
        },

        setMarker(latitude, longitude) {
            this.latitude = Number(latitude).toFixed(7);
            this.longitude = Number(longitude).toFixed(7);
            this.refreshNearbyServices();

            if (!map) {
                return;
            }

            const point = [Number(this.latitude), Number(this.longitude)];
            if (routeLayer) {
                map.removeLayer(routeLayer);
                routeLayer = null;
                this.routeSummary = '';
                this.routeSteps = [];
                this.routeState = '';
            }

            if (marker) {
                marker.setLatLng(point);
            } else {
                marker = window.L.marker(point, { draggable: true }).addTo(map);
                marker.on('dragend', () => {
                    const position = marker.getLatLng();
                    this.latitude = position.lat.toFixed(7);
                    this.longitude = position.lng.toFixed(7);
                    this.refreshNearbyServices();
                    this.lookupLocation();
                });
            }

            map.setView(point, Math.max(map.getZoom(), 14));
            this.lookupLocation();
        },

        routeFromDevice() {
            if (!navigator.geolocation) {
                this.routeState = 'Browser ini tidak menyediakan lokasi perangkat.';

                return;
            }

            if (this.latitude === '' || this.longitude === '') {
                this.routeState = 'Tandai lokasi kegiatan terlebih dahulu.';

                return;
            }

            this.routeLoading = true;
            this.routeState = 'Mengambil lokasi perangkat…';
            navigator.geolocation.getCurrentPosition(
                (position) => this.loadRoute(position.coords.latitude, position.coords.longitude),
                () => {
                    this.routeLoading = false;
                    this.routeState = 'Lokasi perangkat tidak tersedia. Izinkan akses lokasi lalu coba lagi.';
                },
                { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 },
            );
        },

        async loadRoute(startLatitude, startLongitude) {
            this.routeState = 'Menghitung rute…';

            try {
                const coordinates = `${startLongitude},${startLatitude};${this.longitude},${this.latitude}`;
                const url = `https://router.project-osrm.org/route/v1/driving/${coordinates}?overview=full&geometries=geojson`;
                const response = await fetch(url);
                const result = await response.json();
                const route = result.routes?.[0];

                if (!response.ok || result.code !== 'Ok' || !route) {
                    throw new Error('Rute tidak ditemukan untuk kedua titik tersebut.');
                }

                if (routeLayer) {
                    map.removeLayer(routeLayer);
                }

                routeLayer = window.L.geoJSON(route.geometry, {
                    style: { color: '#176b5b', weight: 5, opacity: 0.88 },
                }).addTo(map);
                map.fitBounds(routeLayer.getBounds(), { padding: [24, 24] });
                this.routeSummary = `${(route.distance / 1000).toFixed(1)} km · ${Math.max(1, Math.round(route.duration / 60))} menit berkendara`;
                this.routeSteps = [];
                this.routeState = '';
            } catch (error) {
                this.routeSummary = '';
                this.routeSteps = [];
                this.routeState = error.message || 'Rute tidak dapat dimuat saat ini.';
            } finally {
                this.routeLoading = false;
            }
        },

        lookupLocation() {
            const version = ++lookupVersion;
            clearTimeout(lookupTimer);
            if (lookupController) {
                lookupController.abort();
            }

            this.addressRows = [];
            this.lookupState = 'Mencari alamat sekitar…';
            lookupTimer = setTimeout(async () => {
                const wait = Math.max(0, 1000 - (Date.now() - lastLookupAt));
                if (wait > 0) {
                    await new Promise((resolve) => setTimeout(resolve, wait));
                }

                if (version !== lookupVersion) {
                    return;
                }

                lookupController = new AbortController();
                lastLookupAt = Date.now();

                try {
                    const url = new URL('https://photon.komoot.io/reverse');
                    url.searchParams.set('lat', this.latitude);
                    url.searchParams.set('lon', this.longitude);
                    url.searchParams.set('lang', 'default');
                    url.searchParams.set('limit', '1');
                    const response = await fetch(url, { signal: lookupController.signal });

                    if (version !== lookupVersion) {
                        return;
                    }

                    if (!response.ok) {
                        throw new Error('Pencarian alamat gagal.');
                    }

                    const result = await response.json();
                    const properties = result.features?.[0]?.properties;
                    const address = properties?.address ?? {};
                    const street = address.road
                        || properties?.street
                        || properties?.name;
                    const village = address.village
                        || address.suburb
                        || address.neighbourhood
                        || address.locality
                        || properties?.locality
                        || properties?.district;
                    const city = address.city
                        || address.town
                        || address.municipality
                        || properties?.city
                        || properties?.county;
                    const province = address.state
                        || address.state_district
                        || properties?.state;
                    const postcode = address.postcode || properties?.postcode;
                    const country = address.country || properties?.country;
                    const addressParts = [street, village, city, province, postcode, country]
                        .filter((part) => Boolean(part));

                    this.locationDetail = properties
                        ? (properties.display_name || addressParts.join(', ') || properties.name || '')
                        : '';
                    this.addressRows = [
                        ['Jalan', street],
                        ['Kelurahan/Desa', village],
                        ['Kota/Kabupaten', city],
                        ['Provinsi', province],
                        ['Kode pos', postcode],
                    ].map(([label, value]) => [label, value || 'Tidak tersedia']);
                    this.lookupState = this.locationDetail
                        ? ''
                        : 'Detail alamat belum tersedia untuk titik ini.';
                } catch (error) {
                    if (version === lookupVersion && error.name !== 'AbortError') {
                        this.locationDetail = '';
                        this.lookupState = 'Detail alamat tidak dapat dimuat. Koordinat tetap tersimpan.';
                    }
                }
            }, 350);
        },
    };
};

window.imageUpload = (existingPreview = null, initialRemoveExisting = false, aspect = 16 / 9) => {
    const ratio = Number(aspect) > 0 ? Number(aspect) : 16 / 9;
    const previewWidth = ratio < 1 ? 400 : 640;
    const previewHeight = Math.round(previewWidth / ratio);
    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

    let sourceImage = null;
    let dragState = null;
    let commitTimer = null;

    return {
        existing: existingPreview,
        preview: null,
        removeExisting: Boolean(existingPreview) && Boolean(initialRemoveExisting),
        fileName: '',
        sourceName: '',
        fileError: '',
        dragOver: false,
        isAdjusting: false,
        isDragging: false,
        zoom: 1,
        centerX: 0.5,
        centerY: 0.5,
        canvasWidth: previewWidth,
        canvasHeight: previewHeight,

        handleFile(file) {
            this.fileError = '';

            if (!file) {
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                this.clearSelection();
                this.fileError = 'Format foto harus JPG, PNG, atau WebP.';

                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                this.clearSelection();
                this.fileError = 'Ukuran foto maksimal 2 MB.';

                return;
            }

            this.removeExisting = false;
            this.resetInput();

            const reader = new FileReader();
            reader.onload = (event) => this.loadSource(String(event.target.result), file.name);
            reader.onerror = () => {
                this.clearSelection();
                this.fileError = 'Foto gagal dibaca. Silakan pilih ulang foto.';
            };
            reader.readAsDataURL(file);
        },

        handleInput(event) {
            this.handleFile(event.target.files[0]);
        },

        handleDrop(event) {
            const file = event.dataTransfer.files[0];

            if (!file) {
                return;
            }

            this.handleFile(file);
        },

        resetInput() {
            if (this.$refs.input) {
                this.$refs.input.value = '';
            }

            this.fileName = '';
        },

        clearSelection() {
            sourceImage = null;
            dragState = null;
            clearTimeout(commitTimer);
            this.preview = null;
            this.fileError = '';
            this.isAdjusting = false;
            this.isDragging = false;
            this.zoom = 1;
            this.centerX = 0.5;
            this.centerY = 0.5;
            this.resetInput();
        },

        loadSource(src, name) {
            const image = new Image();
            const isInline = src.startsWith('data:') || src.startsWith('blob:');

            if (!isInline && /^https?:\/\//.test(src) && !src.startsWith(window.location.origin)) {
                image.crossOrigin = 'anonymous';
            }

            image.onload = () => {
                if (!image.naturalWidth || !image.naturalHeight) {
                    this.fileError = 'Ukuran foto tidak valid. Coba unggah foto lain.';

                    return;
                }

                sourceImage = image;
                this.sourceName = name || 'foto.jpg';
                this.zoom = 1;
                this.centerX = 0.5;
                this.centerY = 0.5;
                this.fileName = this.sourceName;
                this.preview = null;
                this.removeExisting = false;
                this.isAdjusting = true;
                this.fileError = '';
                this.$nextTick(() => {
                    this.renderPreview();
                    this.commitCrop();
                });
            };

            image.onerror = () => {
                sourceImage = null;
                this.isAdjusting = false;
                this.isDragging = false;
                this.fileError = 'Foto tidak dapat dibaca atau disesuaikan. Silakan unggah ulang foto.';
                this.resetInput();
            };

            image.src = src;
        },

        startAdjust() {
            if (sourceImage) {
                this.isAdjusting = true;
                this.$nextTick(() => this.renderPreview());

                return;
            }

            if (this.existing && !this.removeExisting) {
                const fileName = decodeURIComponent(this.existing.split('?')[0].split('/').pop() || 'foto.jpg');
                this.loadSource(this.existing, fileName);
            }
        },

        computeCropRect() {
            if (!sourceImage) {
                return { sx: 0, sy: 0, sw: 1, sh: 1 };
            }

            const nw = sourceImage.naturalWidth;
            const nh = sourceImage.naturalHeight;
            const maxWidth = nw / nh > ratio ? nh * ratio : nw;
            const maxHeight = maxWidth / ratio;
            const zoom = clamp(Number(this.zoom) || 1, 1, 3);
            const sw = maxWidth / zoom;
            const sh = maxHeight / zoom;
            const minX = sw / 2;
            const maxX = nw - sw / 2;
            const minY = sh / 2;
            const maxY = nh - sh / 2;
            const cx = clamp(this.centerX * nw, minX, maxX);
            const cy = clamp(this.centerY * nh, minY, maxY);

            return {
                sx: cx - sw / 2,
                sy: cy - sh / 2,
                sw,
                sh,
            };
        },

        renderPreview() {
            if (!sourceImage || !this.$refs.cropCanvas) {
                return;
            }

            const canvas = this.$refs.cropCanvas;
            const ctx = canvas.getContext('2d');

            if (!ctx) {
                return;
            }

            const crop = this.computeCropRect();
            ctx.fillStyle = '#f5f5f5';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(sourceImage, crop.sx, crop.sy, crop.sw, crop.sh, 0, 0, canvas.width, canvas.height);
        },

        startDrag(event) {
            if (!sourceImage || !this.$refs.cropCanvas) {
                return;
            }

            event.preventDefault();
            this.isDragging = true;
            dragState = { x: event.clientX, y: event.clientY };

            try {
                this.$refs.cropCanvas.setPointerCapture(event.pointerId);
            } catch (error) {
                // Pointer capture tidak didukung; drag tetap berjalan selama pointer di dalam kanvas.
            }
        },

        drag(event) {
            if (!this.isDragging || !dragState || !sourceImage || !this.$refs.cropCanvas) {
                return;
            }

            const rect = this.$refs.cropCanvas.getBoundingClientRect();

            if (!rect.width || !rect.height) {
                return;
            }

            const crop = this.computeCropRect();
            const nw = sourceImage.naturalWidth;
            const nh = sourceImage.naturalHeight;
            const deltaX = event.clientX - dragState.x;
            const deltaY = event.clientY - dragState.y;

            dragState = { x: event.clientX, y: event.clientY };
            this.centerX = clamp(
                this.centerX - (deltaX * (crop.sw / rect.width)) / nw,
                crop.sw / (2 * nw),
                1 - crop.sw / (2 * nw),
            );
            this.centerY = clamp(
                this.centerY - (deltaY * (crop.sh / rect.height)) / nh,
                crop.sh / (2 * nh),
                1 - crop.sh / (2 * nh),
            );
            this.renderPreview();
        },

        endDrag(event) {
            if (!this.isDragging) {
                return;
            }

            this.isDragging = false;
            dragState = null;

            if (event && this.$refs.cropCanvas) {
                try {
                    this.$refs.cropCanvas.releasePointerCapture(event.pointerId);
                } catch (error) {
                    // Abaikan jika pointer capture sudah dilepas.
                }
            }

            this.commitCrop();
        },

        zoomChanged() {
            this.renderPreview();
            clearTimeout(commitTimer);
            commitTimer = setTimeout(() => this.commitCrop(), 180);
        },

        resetCrop() {
            this.zoom = 1;
            this.centerX = 0.5;
            this.centerY = 0.5;
            this.renderPreview();
            this.commitCrop();
        },

        finishAdjusting() {
            clearTimeout(commitTimer);
            this.commitCrop();
            this.isAdjusting = false;
        },

        commitCrop() {
            if (!sourceImage) {
                return;
            }

            const crop = this.computeCropRect();
            const outWidth = Math.max(1, Math.round(Math.min(1600, crop.sw)));
            const outHeight = Math.max(1, Math.round(outWidth / ratio));
            const canvas = document.createElement('canvas');
            canvas.width = outWidth;
            canvas.height = outHeight;
            const ctx = canvas.getContext('2d');

            if (!ctx) {
                this.fileError = 'Browser tidak mendukung penyesuaian foto.';

                return;
            }

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, outWidth, outHeight);
            ctx.drawImage(sourceImage, crop.sx, crop.sy, crop.sw, crop.sh, 0, 0, outWidth, outHeight);

            let dataUrl;

            try {
                dataUrl = canvas.toDataURL('image/jpeg', 0.9);
            } catch (error) {
                this.fileError = 'Foto tidak dapat diproses. Coba unggah foto lain.';

                return;
            }

            const binary = atob(dataUrl.split(',')[1]);
            const bytes = new Uint8Array(binary.length);

            for (let i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }

            const baseName = (this.sourceName || 'foto').replace(/\.[^.]+$/, '') || 'foto';
            const file = new File([bytes], baseName + '.jpg', { type: 'image/jpeg' });

            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);

                if (this.$refs.input) {
                    this.$refs.input.files = transfer.files;
                }
            } catch (error) {
                this.fileError = 'Browser tidak mendukung pengiriman foto hasil penyesuaian.';

                return;
            }

            this.preview = dataUrl;
            this.fileName = file.name;
            this.fileError = '';
        },
    };
};

window.courseModal = (init = {}) => ({
    open: Boolean(init.open),
    mode: init.mode ?? 'create',
    heading: init.heading ?? 'Tambah Mata Kuliah',
    action: init.action ?? '',
    createAction: init.createAction ?? '',
    fields: init.fields ?? {
        id: null,
        code: '',
        name: '',
        semester: 1,
        credits: 2,
        credit_breakdown: '',
    },

    showCreate() {
        this.mode = 'create';
        this.heading = 'Tambah Mata Kuliah';
        this.action = this.createAction;
        this.fields = {
            id: null,
            code: '',
            name: '',
            semester: 1,
            credits: 2,
            credit_breakdown: '',
        };
        this.open = true;
    },

    showEdit(item) {
        this.mode = 'edit';
        this.heading = 'Ubah Mata Kuliah';
        this.action = item.updateUrl;
        this.fields = {
            id: item.id,
            code: item.code,
            name: item.name,
            semester: item.semester,
            credits: item.credits,
            credit_breakdown: item.credit_breakdown ?? '',
        };
        this.open = true;
    },

    close() {
        this.open = false;
    },
});

window.Alpine = Alpine;
Alpine.start();
