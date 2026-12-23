@extends('layouts.layout')

<!-- TAMBAHAN: Mengirim Judul Halaman ke Navbar -->
@section('header_title', 'Peta Kerja Sama')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- CSS Tambahan untuk Label Provinsi -->
<style>
    .province-label {
        background: transparent;
        border: none;
        color: #475569; 
        font-family: 'Times New Roman', Times, serif; 
        font-style: italic;
        font-weight: 600;
        font-size: 15px;
        text-align: center;
        white-space: nowrap;
        pointer-events: none;
        text-transform: capitalize;
        text-shadow: 
            -1px -1px 0 #ffffff,  
             1px -1px 0 #ffffff,
            -1px  1px 0 #ffffff,
             1px  1px 0 #ffffff,
             0px  2px 4px rgba(0,0,0,0.3); 
    }
</style>

<div class="p-4 md:p-6 bg-slate-50 min-h-full">
    <!-- Header Konten (Hanya Deskripsi, Tanpa Judul Besar) -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <!-- Menghapus <h1> karena sudah ada di Navbar -->
            <p class="text-sm text-slate-500">Pilih status kerja sama pada panel kanan, warna peta dan persentase akan berubah otomatis.</p>
        </div>
        <div class="flex flex-wrap gap-4 text-xs font-bold bg-white px-5 py-3 rounded-xl shadow-sm border border-slate-200">
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Sudah</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Proses</div>
            <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Belum</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Peta -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-2 h-[500px] lg:h-[650px] relative z-0">
            <div id="mapKerjasama" class="w-full h-full rounded-xl"></div>
        </div>

        <!-- Kolom Panel Kontrol -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col h-[500px] lg:h-[650px]">
            <div class="mb-4 pb-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-lg">Panel Kontrol Wilayah</h3>
                <p class="text-xs text-slate-500 mt-1">Klik provinsi untuk melihat daftar kabupaten/kota.</p>
            </div>
            
            <!-- Loading State -->
            <div id="loadingPanel" class="text-center py-10 text-slate-400 text-sm flex-1 flex flex-col justify-center items-center">
                <svg class="animate-spin h-8 w-8 text-blue-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memuat data wilayah...
            </div>

            <!-- List Accordion Provinsi -->
            <div id="listProvinsi" class="flex-1 overflow-y-auto pr-2 space-y-3 hidden">
                <!-- Di-generate oleh JavaScript -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // (SISA KODE JAVASCRIPT TETAP SAMA PERSIS SEPERTI YANG ANDA KIRIM, TIDAK ADA YANG DIUBAH)
    const map = L.map('mapKerjasama').setView([-4.2699, 138.0803], 6);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap',
        maxZoom: 18,
    }).addTo(map);

    let geoJsonLayers = {}; 
    let statusKerjasamaDB = {}; 
    let dbNormalizedMap = {};   
    let dbExactNames = {};      
    let dataTerkelompok = {}; 
    let kabupatenToProvinsi = {}; 

    function getColor(status) {
        if (status === 'sudah') return '#10B981'; 
        if (status === 'proses') return '#F59E0B'; 
        return '#EF4444'; 
    }

    function normalizeName(name) {
        if (!name) return '';
        return name.toLowerCase()
            .replace(/kabupaten/g, '')
            .replace(/kab\./g, '')
            .replace(/kota/g, '')
            .replace(/\s+/g, ' ') 
            .trim();
    }

    function getNamaKabupaten(properties) {
        let nama = properties.NAME_2 || properties.name || properties.WADMKK || properties.KABKOTA || properties.KABUPATEN || properties.nama;
        
        if (!nama) {
            for (let key in properties) {
                let val = properties[key];
                if (typeof val === 'string' && (val.toUpperCase().includes('KABUPATEN') || val.toUpperCase().includes('KOTA') || val.toUpperCase().includes('KAB. '))) {
                    nama = val;
                    break;
                }
            }
        }
        if (!nama) {
            for (let key in properties) {
                if (typeof properties[key] === 'string' && properties[key].length > 3 && properties[key].length < 40) {
                    nama = properties[key];
                    break;
                }
            }
        }
        return nama || 'Wilayah Tidak Diketahui';
    }

    const fileProvinsiMap = [
        { url: '/geojson/papua-kabkota.geojson', provinsi: 'Provinsi Papua' },
        { url: '/geojson/papua-barat-kabkota.geojson', provinsi: 'Provinsi Papua Barat' },
        { url: '/geojson/papua-selatan-kabkota.geojson', provinsi: 'Provinsi Papua Selatan' },
        { url: '/geojson/papua-tengah-kabkota.geojson', provinsi: 'Provinsi Papua Tengah' },
        { url: '/geojson/papua-pegunungan-kabkota.geojson', provinsi: 'Provinsi Papua Pegunungan' },
        { url: '/geojson/papua-barat-daya-kabkota.geojson', provinsi: 'Provinsi Papua Barat Daya' }
    ];

    fetch('/api/peta-kerjasama')
        .then(res => res.json())
        .then(data => {
            statusKerjasamaDB = data;
            
            for(let key in data) {
                let norm = normalizeName(key);
                dbNormalizedMap[norm] = data[key];
                dbExactNames[norm] = key; 
            }
            
            Promise.allSettled(fileProvinsiMap.map(item => fetch(item.url).then(r => {
                if (!r.ok) throw new Error(`File ${item.url} tidak ditemukan`);
                return r.json();
            })))
            .then(results => {
                results.forEach((result, index) => {
                    let provinsi = fileProvinsiMap[index].provinsi;
                    
                    if (result.status === 'fulfilled') {
                        dataTerkelompok[provinsi] = [];

                        let provLayer = L.geoJSON(result.value, {
                            style: function(feature) {
                                let nama = getNamaKabupaten(feature.properties);
                                let normName = normalizeName(nama); 
                                let status = dbNormalizedMap[normName] || 'belum'; 
                                return { 
                                    fillColor: getColor(status), 
                                    weight: 0.8,             
                                    color: '#64748b',        
                                    opacity: 0.8, 
                                    fillOpacity: 0.8 
                                };
                            },
                            onEachFeature: function(feature, layer) {
                                let nama = getNamaKabupaten(feature.properties);
                                layer.bindTooltip(`<b>${nama}</b>`, {sticky: true});
                                
                                geoJsonLayers[nama] = layer; 
                                dataTerkelompok[provinsi].push(nama);
                                kabupatenToProvinsi[nama] = provinsi; 
                            }
                        }).addTo(map);

                        let bounds = provLayer.getBounds();
                        let center = bounds.getCenter();
                        
                        let offsetLat = 0;
                        let offsetLng = 0;

                        if (provinsi === 'Provinsi Papua Barat Daya') { offsetLat = 0.3; offsetLng = -0.5; }
                        else if (provinsi === 'Provinsi Papua Barat') { offsetLat = -0.5; offsetLng = -0.2; }
                        else if (provinsi === 'Provinsi Papua') { offsetLat = -0.2; offsetLng = 0; }
                        else if (provinsi === 'Provinsi Papua Tengah') { offsetLat = -0.2; offsetLng = 0; }
                        else if (provinsi === 'Provinsi Papua Pegunungan') { offsetLat = 0; offsetLng = 0.2; }
                        else if (provinsi === 'Provinsi Papua Selatan') { offsetLat = -0.2; offsetLng = 0; }

                        let adjustedCenter = L.latLng(center.lat + offsetLat, center.lng + offsetLng);

                        let labelIcon = L.divIcon({
                            className: 'custom-div-icon',
                            html: `<div class="province-label">${provinsi.replace('Provinsi ', '')}</div>`,
                            iconSize: [100, 30],
                            iconAnchor: [50, 15] 
                        });

                        L.marker(adjustedCenter, { icon: labelIcon, interactive: false }).addTo(map);

                    } else {
                        console.error(`Gagal memuat ${fileProvinsiMap[index].provinsi}:`, result.reason);
                        dataTerkelompok[provinsi] = []; 
                    }
                });
                
                renderPanelKontrol();
            });
        })
        .catch(err => {
            console.error("Gagal load API:", err);
            document.getElementById('loadingPanel').innerHTML = '<p class="text-red-500">Gagal memuat data dari server.</p>';
        });

    function renderPanelKontrol() {
        document.getElementById('loadingPanel').classList.add('hidden');
        const container = document.getElementById('listProvinsi');
        container.classList.remove('hidden');
        container.innerHTML = ''; 

        const daftarProvinsi = Object.keys(dataTerkelompok).sort();

        if (daftarProvinsi.length === 0) {
            container.innerHTML = '<p class="text-center text-red-500 text-sm">Tidak ada data wilayah.</p>';
            return;
        }

        daftarProvinsi.forEach(provinsi => {
            let kabupatenList = dataTerkelompok[provinsi];
            kabupatenList.sort();
            
            let stats = hitungStatistik(provinsi);
            let provId = provinsi.replace(/\s+/g, '-');

            let kabupatenHtml = '';
            if(kabupatenList.length === 0) {
                kabupatenHtml = '<p class="text-xs text-slate-400 p-2">Data tidak tersedia.</p>';
            } else {
                kabupatenList.forEach(nama => {
                    let normName = normalizeName(nama); 
                    let currentStatus = dbNormalizedMap[normName] || 'belum'; 
                    
                    let borderClass = currentStatus === 'sudah' ? 'border-emerald-200 bg-emerald-50' : 
                                      currentStatus === 'proses' ? 'border-amber-200 bg-amber-50' : 
                                      'border-red-200 bg-red-50';

                    kabupatenHtml += `
                        <div class="p-2.5 rounded-lg border ${borderClass} transition-colors duration-300 mt-2" id="card-${nama.replace(/\s+/g, '-')}">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">${nama}</label>
                            <select onchange="updateStatusPeta('${nama}', this.value, this)" class="block w-full py-1.5 px-2 text-xs border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 rounded-md bg-white shadow-sm cursor-pointer">
                                <option value="belum" ${currentStatus === 'belum' ? 'selected' : ''}>🔴 Belum Kerja Sama</option>
                                <option value="proses" ${currentStatus === 'proses' ? 'selected' : ''}>🟡 Sedang Proses</option>
                                <option value="sudah" ${currentStatus === 'sudah' ? 'selected' : ''}>🟢 Sudah Kerja Sama</option>
                            </select>
                        </div>
                    `;
                });
            }

            container.innerHTML += `
                <details class="group bg-slate-50 border border-slate-200 rounded-xl overflow-hidden mb-2">
                    <summary class="flex justify-between items-center p-3 cursor-pointer select-none hover:bg-slate-100 transition-colors">
                        <div class="flex flex-col">
                            <span class="font-bold text-sm text-slate-800">
                                ${provinsi} 
                                <span class="text-[11px] font-medium text-slate-500 ml-1">(${kabupatenList.length} Kab/Kota)</span>
                            </span>
                            <div class="flex items-center gap-2 mt-1">
                                <span id="badge-${provId}" class="text-[10px] px-1.5 py-0.5 rounded font-bold ${stats.badgeColor}">
                                    ${stats.persenSudah}% Selesai
                                </span>
                                <span id="counts-${provId}" class="text-[10px] text-slate-500 font-medium">
                                    (${stats.countSudah} Sudah, ${stats.countProses} Proses, ${stats.countBelum} Belum)
                                </span>
                            </div>
                        </div>
                        <span class="text-slate-400 group-open:rotate-180 transition-transform duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="p-3 pt-0 border-t border-slate-200 bg-white">
                        ${kabupatenHtml}
                    </div>
                </details>
            `;
        });
    }

    function hitungStatistik(provinsi) {
        let kabupatenList = dataTerkelompok[provinsi];
        let totalKab = kabupatenList.length;
        let countSudah = 0, countProses = 0, countBelum = 0;

        kabupatenList.forEach(nama => {
            let normName = normalizeName(nama);
            let status = dbNormalizedMap[normName] || 'belum';
            if (status === 'sudah') countSudah++;
            else if (status === 'proses') countProses++;
            else countBelum++;
        });

        let persenSudah = totalKab > 0 ? Math.round((countSudah / totalKab) * 100) : 0;
        
        let badgeColor = persenSudah > 50 ? 'bg-emerald-100 text-emerald-700' : 
                         persenSudah > 0 ? 'bg-amber-100 text-amber-700' : 
                         'bg-red-100 text-red-700';

        return { countSudah, countProses, countBelum, persenSudah, badgeColor };
    }

    window.updateStatusPeta = function(namaKabupaten, statusBaru, selectElement) {
        
        let normName = normalizeName(namaKabupaten);
        
        dbNormalizedMap[normName] = statusBaru;
        let exactDBName = dbExactNames[normName] || namaKabupaten;
        statusKerjasamaDB[exactDBName] = statusBaru;

        if(geoJsonLayers[namaKabupaten]) {
            geoJsonLayers[namaKabupaten].setStyle({ fillColor: getColor(statusBaru) });
        }

        const cardId = 'card-' + namaKabupaten.replace(/\s+/g, '-');
        const cardElement = document.getElementById(cardId);
        if(cardElement) {
            cardElement.className = 'p-2.5 rounded-lg border transition-colors duration-300 mt-2 ' + 
                (statusBaru === 'sudah' ? 'border-emerald-200 bg-emerald-50' : 
                 statusBaru === 'proses' ? 'border-amber-200 bg-amber-50' : 
                 'border-red-200 bg-red-50');
        }

        let provinsi = kabupatenToProvinsi[namaKabupaten];
        if(provinsi) {
            let provId = provinsi.replace(/\s+/g, '-');
            let statsBaru = hitungStatistik(provinsi); 

            let badgeEl = document.getElementById(`badge-${provId}`);
            let countsEl = document.getElementById(`counts-${provId}`);

            if(badgeEl) {
                badgeEl.className = `text-[10px] px-1.5 py-0.5 rounded font-bold ${statsBaru.badgeColor}`;
                badgeEl.innerText = `${statsBaru.persenSudah}% Selesai`;
            }
            if(countsEl) {
                countsEl.innerText = `(${statsBaru.countSudah} Sudah, ${statsBaru.countProses} Proses, ${statsBaru.countBelum} Belum)`;
            }
        }

        selectElement.disabled = true; 
        
        fetch('/api/peta-kerjasama/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
            },
            body: JSON.stringify({ nama_kabupaten: exactDBName, status: statusBaru })
        })
        .then(res => res.json())
        .then(data => {
            selectElement.disabled = false; 
            if(!data.success) {
                alert("Gagal menyimpan ke database!");
            }
        })
        .catch(error => {
            selectElement.disabled = false;
            console.error('Error:', error);
            alert("Terjadi kesalahan jaringan.");
        });
    }
});
</script>
@endpush