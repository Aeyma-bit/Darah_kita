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
    .form-header-box {
        background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(192, 57, 43, 0.2);
    }
    .form-header-box h2 {
        font-size: 1.5rem;
        font-weight: 700;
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
        border: 2px solid #f5ebeb;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: 0.3s;
    }
    .form-control:focus {
        outline: none;
        border-color: #e74c3c;
        box-shadow: 0 0 8px rgba(231, 76, 60, 0.15);
    }
    .row-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .btn-update {
        background: linear-gradient(135deg, #c0392b, #e74c3c);
        color: white;
        border: none;
        width: 100%;
        padding: 0.9rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        margin-top: 1rem;
        box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
        transition: 0.2s;
    }
    .btn-update:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
</style>

<div class="form-container">
    <div class="form-header-box">
        <h2>✏️ Edit Data Pahlawan Donor</h2>
    </div>

    <form action="{{ route('donor.update', $donor->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="{{ $donor->nama }}" required>
        </div>

        <div class="form-group">
            <label>Alamat Email</label>
            <input type="email" name="email" class="form-control" value="{{ $donor->email }}" required>
        </div>

        <div class="form-group">
            <label>Nomor HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $donor->no_hp }}" required>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Golongan Darah</label>
                <select name="golongan_darah" class="form-control" required>
                    <option value="A" {{ $donor->golongan_darah == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ $donor->golongan_darah == 'B' ? 'selected' : '' }}>B</option>
                    <option value="AB" {{ $donor->golongan_darah == 'AB' ? 'selected' : '' }}>AB</option>
                    <option value="O" {{ $donor->golongan_darah == 'O' ? 'selected' : '' }}>O</option>
                </select>
            </div>
            <div class="form-group">
                <label>Rhesus</label>
                <select name="rhesus" class="form-control" required>
                    <option value="+" {{ $donor->rhesus == '+' ? 'selected' : '' }}>+</option>
                    <option value="-" {{ $donor->rhesus == '-' ? 'selected' : '' }}>-</option>
                </select>
            </div>
        </div>

        <div class="row-grid">
            <div class="form-group">
                <label>Tanggal Rencana Donor</label>
                <input type="date" name="tanggal_donor" class="form-control" value="{{ $donor->tanggal_donor }}" required>
            </div>
            <div class="form-group">
                <label>Kota / Kabupaten Tempat Tinggal</label>
                <input type="text" name="kota" class="form-control" value="{{ $donor->kota }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Pesan / Catatan Medis (Opsional)</label>
            <textarea name="pesan" class="form-control" rows="3">{{ $donor->pesan }}</textarea>
        </div>

        <button type="submit" class="btn-update">
            <i class="fas fa-save"></i> Simpan Perubahan Data
        </button>
    </form>
</div>
@endsection