@extends('layouts.app')

@section('content')

<style>
    .hero {
        background: linear-gradient(135deg, #c0392b 0%, #e74c3c 50%, #c0392b 100%);
        color: white;
        text-align: center;
        padding: 5rem 2rem;
    }
    .hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 1rem; }
    .hero p { font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto 2rem; }
    .btn-hero {
        background: white;
        color: #c0392b;
        padding: 0.85rem 2.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1rem;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .stats {
        display: flex;
        justify-content: center;
        gap: 2rem;
        padding: 2.5rem 2rem;
        background: white;
        flex-wrap: wrap;
    }
    .stat-card {
        text-align: center;
        background: #fff5f5;
        border: 2px solid #fce4e4;
        border-radius: 16px;
        padding: 1.5rem 2.5rem;
        min-width: 160px;
    }
    .stat-card .number { font-size: 2.5rem; font-weight: 800; color: #e74c3c; }
    .stat-card .label { color: #666; font-size: 0.9rem; margin-top: 4px; }
    .section { padding: 3.5rem 2rem; }
    .section-title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        color: #c0392b;
        margin-bottom: 0.5rem;
    }
    .section-sub {
        text-align: center;
        color: #888;
        margin-bottom: 2.5rem;
        font-size: 0.95rem;
    }
    .steps {
        display: flex;
        gap: 1.5rem;
        max-width: 900px;
        margin: 0 auto;
        flex-wrap: wrap;
        justify-content: center;
    }
    .step-card {
        background: white;
        border-radius: 16px;
        padding: 2rem 1.5rem;
        text-align: center;
        flex: 1;
        min-width: 160px;
        max-width: 200px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        border-top: 4px solid #e74c3c;
    }
    .step-icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .step-card h3 { font-size: 1rem; font-weight: 600; color: #333; margin-bottom: 0.5rem; }
    .step-card p { font-size: 0.82rem; color: #888; line-height: 1.5; }
    .syarat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1rem;
        max-width: 900px;
        margin: 0 auto;
    }
    .syarat-item {
        background: white;
        border-radius: 12px;
        padding: 1rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    }
    .syarat-item i { color: #e74c3c; font-size: 1.2rem; flex-shrink: 0; }
    .syarat-item span { font-size: 0.9rem; color: #444; }
    .donor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.2rem;
        max-width: 1000px;
        margin: 0 auto;
    }
    .donor-card {
        background: white;
        border-radius: 14px;
        padding: 1.3rem 1.5rem;
        box-shadow: 0 3px 15px rgba(0,0,0,0.07);
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .donor-info h4 { font-size: 0.95rem; font-weight: 600; color: #333; }
    .donor-info p { font-size: 0.8rem; color: #888; margin-top: 2px; }
    .badge-gol {
        margin-left: auto;
        background: #fce4e4;
        color: #c0392b;
        font-weight: 700;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.9rem;
    }
    .cta {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: white;
        text-align: center;
        padding: 4rem 2rem;
    }
    .cta h2 { font-size: 2rem; margin-bottom: 1rem; }
    .cta p { opacity: 0.9; margin-bottom: 2rem; font-size: 1rem; }
    .btn-white {
        background: white;
        color: #c0392b;
        padding: 0.8rem 2.5rem;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .bg-light { background: #fdf2f2; }
</style>

<section class="hero">
    <h1>🩸 Darah Kita</h1>
    <p>Bersama kita selamatkan nyawa. Satu tetes darahmu bisa menjadi harapan bagi sesama.</p>
    <a href="{{ route('daftar') }}" class="btn-hero">
        <i class="fas fa-heart"></i> Daftar Jadi Donor Sekarang
    </a>
</section>

<div class="stats">
    <div class="stat-card">
        <div class="number">{{ $total }}</div>
        <div class="label">🩸 Total Donor Terdaftar</div>
    </div>
    <div class="stat-card">
        <div class="number">4</div>
        <div class="label">Golongan Darah</div>
    </div>
    <div class="stat-card">
        <div class="number">3</div>
        <div class="label">❤️ Nyawa Terselamatkan / Donor</div>
    </div>
</div>

<section class="section">
    <h2 class="section-title">Cara Menjadi Donor</h2>
    <p class="section-sub">Mudah, aman, dan penuh makna</p>
    <div class="steps">
        <div class="step-card">
            <div class="step-icon">📋</div>
            <h3>Daftar Online</h3>
            <p>Isi formulir pendaftaran dengan data diri yang lengkap dan benar.</p>
        </div>
        <div class="step-card">
            <div class="step-icon">🏥</div>
            <h3>Datang ke PMI</h3>
            <p>Kunjungi PMI atau posko donor terdekat sesuai jadwal yang dipilih.</p>
        </div>
        <div class="step-card">
            <div class="step-icon">🩺</div>
            <h3>Pemeriksaan</h3>
            <p>Tim medis akan memeriksa kesehatan dan kelayakanmu sebagai donor.</p>
        </div>
        <div class="step-card">
            <div class="step-icon">💉</div>
            <h3>Donor Darah</h3>
            <p>Proses pengambilan darah berlangsung sekitar 10-15 menit saja.</p>
        </div>
        <div class="step-card">
            <div class="step-icon">🍪</div>
            <h3>Istirahat</h3>
            <p>Nikmati snack dan minuman, lalu siap beraktivitas kembali!</p>
        </div>
    </div>
</section>

<section class="section bg-light">
    <h2 class="section-title">Syarat Donor Darah</h2>
    <p class="section-sub">Pastikan kamu memenuhi syarat berikut sebelum mendaftar</p>
    <div class="syarat-grid">
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Usia 17-65 tahun</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Berat badan minimal 45 kg</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Tekanan darah normal</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Hemoglobin 12,5-17 g/dL</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Tidak sedang sakit atau demam</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Tidak sedang hamil atau menyusui</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Tidak mengonsumsi obat-obatan tertentu</span>
        </div>
        <div class="syarat-item">
            <i class="fas fa-check-circle"></i><span>Jeda minimal 3 bulan dari donor sebelumnya</span>
        </div>
    </div>
</section>

@if($donors->count() > 0)
<section class="section">
    <h2 class="section-title">Donor Terbaru</h2>
    <p class="section-sub">Pahlawan-pahlawan kemanusiaan kita</p>
    <div class="donor-grid">
        @foreach($donors as $donor)
        <div class="donor-card">
            <div class="avatar">{{ strtoupper(substr($donor->nama, 0, 1)) }}</div>
            <div class="donor-info">
                <h4>{{ $donor->nama }}</h4>
                <p>{{ $donor->kota }}</p>
            </div>
            <div class="badge-gol">{{ $donor->golongan_darah }}{{ $donor->rhesus }}</div>
        </div>
        @endforeach
    </div>
</section>
@endif

<section class="cta">
    <h2>Siap Menjadi Pahlawan Kemanusiaan?</h2>
    <p>Donor darah adalah aksi nyata cinta kasih kepada sesama. Bergabunglah bersama kami!</p>
    <a href="{{ route('daftar') }}" class="btn-white">
        <i class="fas fa-hand-holding-heart"></i> Daftar Donor Sekarang
    </a>
</section>

@endsection