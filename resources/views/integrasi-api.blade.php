@extends('layouts.app')
@section('title', 'Integrasi API')
@section('content')
<section class="container py-5"><div class="mb-4"><p class="text-brand fw-semibold mb-1">Praktikum Pertemuan 12</p><h1 class="section-title">Integrasi Third Party API</h1><p class="text-body-secondary">Data wilayah Indonesia diambil dari API Emsifa melalui Laravel HTTP Client.</p></div>
<div class="card card-soft border-0"><div class="card-body p-4"><h2 class="h5 mb-3">Form pilihan wilayah</h2><div class="row g-3"><div class="col-md-6"><label for="province" class="form-label">Provinsi</label><select id="province" class="form-select"><option value="">Pilih provinsi</option>@foreach($provinces as $province)<option value="{{ $province['id'] }}">{{ $province['name'] }}</option>@endforeach</select></div><div class="col-md-6"><label for="regency" class="form-label">Kabupaten/Kota</label><select id="regency" class="form-select" disabled><option value="">Pilih provinsi terlebih dahulu</option></select></div></div><p id="region-message" class="small text-body-secondary mt-3 mb-0">Jumlah provinsi yang berhasil dimuat: {{ count($provinces) }}.</p></div></div>
<div class="mt-4 alert alert-info"><strong>API yang digunakan:</strong><br>Wilayah: emsifa.github.io/api-wilayah-indonesia<br>Cuaca: api.open-meteo.com (ditampilkan pada banner halaman Beranda).</div></section>
@endsection
@push('scripts')
<script>
const province = document.getElementById('province'), regency = document.getElementById('regency'), message = document.getElementById('region-message');
province.addEventListener('change', async () => { regency.innerHTML='<option value="">Memuat kabupaten/kota...</option>'; regency.disabled=true; if(!province.value){regency.innerHTML='<option value="">Pilih provinsi terlebih dahulu</option>';return;} try { const response=await fetch(@json(url('/api/wilayah/regencies'))+'/'+encodeURIComponent(province.value)); if(!response.ok) throw new Error(); const items=await response.json(); regency.innerHTML='<option value="">Pilih kabupaten/kota</option>'; items.forEach(item=>{const option=document.createElement('option');option.value=item.id;option.textContent=item.name;regency.appendChild(option);}); regency.disabled=false;message.textContent=`${items.length} kabupaten/kota berhasil dimuat.`;} catch(e){regency.innerHTML='<option value="">Data tidak tersedia</option>';message.textContent='API wilayah sedang tidak dapat diakses. Coba beberapa saat lagi.';} });
</script>
@endpush
