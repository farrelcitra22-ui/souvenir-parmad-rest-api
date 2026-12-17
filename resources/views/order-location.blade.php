@extends('layouts.app')

@section('title', 'Demo Pilihan Wilayah')

@section('content')
<section class="container py-5" style="max-width:760px">
    <p class="text-brand fw-semibold mb-1">Integrasi API pihak ketiga</p>
    <h1 class="section-title mb-2">Pilihan provinsi dan kota</h1>
    <p class="text-body-secondary mb-4">Contoh pemakaian API Wilayah Indonesia (Emsifa) untuk mengisi pilihan wilayah pada form pesanan souvenir.</p>
    <div class="card card-soft"><div class="card-body p-4">
        <div class="mb-3">
            <label for="province" class="form-label fw-semibold">Provinsi</label>
            <select id="province" class="form-select"><option value="">Memuat provinsi...</option></select>
        </div>
        <div class="mb-3">
            <label for="regency" class="form-label fw-semibold">Kota/Kabupaten</label>
            <select id="regency" class="form-select" disabled><option value="">Pilih provinsi terlebih dahulu</option></select>
        </div>
        <div id="region-message" class="small text-body-secondary" role="status"></div>
    </div></div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const province = document.getElementById('province');
    const regency = document.getElementById('regency');
    const message = document.getElementById('region-message');

    async function loadJson(url) {
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Layanan wilayah tidak dapat diakses. Silakan coba lagi.');
        return response.json();
    }

    loadJson('/api/wilayah/provinces').then(items => {
        province.innerHTML = '<option value="">Pilih provinsi</option>';
        items.forEach(item => province.add(new Option(item.name, item.id)));
        message.textContent = 'Data wilayah dimuat dari API Emsifa.';
    }).catch(error => {
        province.innerHTML = '<option value="">Data provinsi tidak tersedia</option>';
        message.textContent = error.message;
    });

    province.addEventListener('change', async () => {
        regency.disabled = true;
        regency.innerHTML = '<option value="">Memuat kota/kabupaten...</option>';
        if (!province.value) {
            regency.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
            return;
        }
        try {
            const items = await loadJson(`/api/wilayah/regencies/${encodeURIComponent(province.value)}`);
            regency.innerHTML = '<option value="">Pilih kota/kabupaten</option>';
            items.forEach(item => regency.add(new Option(item.name, item.id)));
            regency.disabled = false;
            message.textContent = 'Daftar kota/kabupaten berhasil dimuat.';
        } catch (error) {
            regency.innerHTML = '<option value="">Data kota/kabupaten tidak tersedia</option>';
            message.textContent = error.message;
        }
    });
})();
</script>
@endpush
