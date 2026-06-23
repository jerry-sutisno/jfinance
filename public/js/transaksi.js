let kategoriPengeluaran = [];
let kategoriPemasukan = [];

function toggleJenis(jenis) {
    const lblPengeluaran = document.getElementById('label-pengeluaran');
    const lblPemasukan = document.getElementById('label-pemasukan');
    
    // Update Toggle Styles
    if (jenis === 'pengeluaran') {
        if (lblPengeluaran) lblPengeluaran.className = 'flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all bg-white shadow-sm border border-slate-200 text-rose-600 font-medium';
        if (lblPemasukan) lblPemasukan.className = 'flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all text-slate-500 font-medium hover:text-slate-700';
        populateKategori(kategoriPengeluaran);
    } else {
        if (lblPemasukan) lblPemasukan.className = 'flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all bg-white shadow-sm border border-slate-200 text-emerald-600 font-medium';
        if (lblPengeluaran) lblPengeluaran.className = 'flex-1 text-center py-2.5 rounded-xl cursor-pointer transition-all text-slate-500 font-medium hover:text-slate-700';
        populateKategori(kategoriPemasukan);
    }
}

function populateKategori(data) {
    const select = document.getElementById('kategori-select');
    if (!select) return;
    
    select.innerHTML = '<option value="" disabled selected>Pilih Kategori</option>';
    data.forEach(item => {
        const option = document.createElement('option');
        option.value = item;
        option.textContent = item;
        select.appendChild(option);
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    const dataEl = document.getElementById('kategori-data');
    if (dataEl) {
        const data = JSON.parse(dataEl.textContent);
        kategoriPengeluaran = data.pengeluaran;
        kategoriPemasukan = data.pemasukan;
    }
    
    populateKategori(kategoriPengeluaran);
    
    // Expose functions to global window for inline event handlers
    window.toggleJenis = toggleJenis;

    // Filter Dropdown Toggle
    const filterBtn = document.getElementById('filterButton');
    const filterDrop = document.getElementById('filterDropdown');
    if (filterBtn && filterDrop) {
        filterBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (filterDrop.classList.contains('hidden')) {
                filterDrop.classList.remove('hidden');
                setTimeout(() => {
                    filterDrop.classList.remove('opacity-0', 'scale-95');
                    filterDrop.classList.add('opacity-100', 'scale-100');
                }, 10);
            } else {
                filterDrop.classList.remove('opacity-100', 'scale-100');
                filterDrop.classList.add('opacity-0', 'scale-95');
                setTimeout(() => filterDrop.classList.add('hidden'), 300);
            }
        });
        document.addEventListener('click', (e) => {
            if (!filterDrop.contains(e.target) && !filterBtn.contains(e.target)) {
                if (!filterDrop.classList.contains('hidden')) {
                    filterDrop.classList.remove('opacity-100', 'scale-100');
                    filterDrop.classList.add('opacity-0', 'scale-95');
                    setTimeout(() => filterDrop.classList.add('hidden'), 300);
                }
            }
        });
    }

    // Filter Logic
    const searchInput = document.getElementById('searchInput');
    const filterRadios = document.querySelectorAll('input[name="filter_jenis"]');
    const rows = document.querySelectorAll('.transaction-row');

    function applyFilters() {
        const query = searchInput ? searchInput.value.toLowerCase() : '';
        const selectedJenis = document.querySelector('input[name="filter_jenis"]:checked')?.value || 'semua';

        rows.forEach(row => {
            const jenis = row.getAttribute('data-jenis');
            const deskripsi = row.getAttribute('data-deskripsi');
            const kategori = row.getAttribute('data-kategori');

            const matchesSearch = deskripsi.includes(query) || kategori.includes(query);
            const matchesJenis = selectedJenis === 'semua' || jenis === selectedJenis;

            if (matchesSearch && matchesJenis) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    filterRadios.forEach(radio => {
        radio.addEventListener('change', applyFilters);
    });
});
