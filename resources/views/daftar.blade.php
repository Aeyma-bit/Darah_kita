@extends('layouts.app')

@section('content')

<style>
    .form-container {
        max-width: 600px;
        margin: 3rem auto;
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.08);
    }
    .form-title {
        color: #c0392b;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    .form-group {
        margin-bottom: 1.25rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #444;
        font-size: 0.9rem;
    }
    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #eee;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: 0.3s;
    }
    .form-control:focus {
        outline: none;
        border-color: #e74c3c;
    }
    .row-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .btn-submit {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        border: none;
        width: 100%;
        padding: 0.9rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 1rem;
        box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }
</style>

<div class="form-container">
    <h2 class="form-title">📋 Formulir Pendaftaran Donor</h2>

    @if(session('success'))
        <div class="alert-success">
            🎉 {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('donor.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap kamu">
        </div>

        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" class="form-control" required placeholder="nama@email.com">
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Golongan Darah</label>
                <select name="golongan_darah" class="form-control" required>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rhesus</label>
                <select name="rhesus" class="form-control" required>
                    <option value="+">+</option>
                    <option value="-">-</option>
                </select>
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Tanggal Rencana Donor</label>
                <input type="date" name="tanggal_donor" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Kota / Kabupaten Tempat Tinggal</label>
                <input type="text" name="kota" class="form-control" required placeholder="Contoh: Pontianak">
            </div>
        </div>

        <div class="form-group">
            <label>Pesan / Catatan Medis (Opsional)</label>
            <textarea name="pesan" class="form-control" rows="3" placeholder="Tulis riwayat penyakit atau pesan jika ada..."></textarea>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
        </button>
    </form>
</div>

@endsection