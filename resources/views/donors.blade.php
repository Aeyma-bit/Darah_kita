@extends('layouts.app')

@section('content')
<style>
    .table-container {
        max-width: 1100px;
        margin: 3rem auto;
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
    }
    .table-header-box {
        background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        text-align: center;
    }
    .table-header-box h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .table-header-box p {
        opacity: 0.9;
        font-size: 0.95rem;
        margin: 0;
    }
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }
    .custom-table th, .custom-table td {
        padding: 1.1rem 1rem;
        text-align: left;
        border-bottom: 1px solid #f5ebeb;
    }
    .custom-table th {
        background-color: #fff5f5;
        color: #c0392b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .badge-blood {
        background: #fce4e4;
        color: #c0392b;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.9rem;
    }
    .action-group {
        display: flex;
        gap: 8px;
    }
    .btn-action {
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-edit {
        background-color: #fff9f0;
        color: #e67e22;
        border: 1px solid #fdebd0;
    }
    .btn-edit:hover {
        background-color: #e67e22;
        color: white;
    }
    .btn-delete {
        background-color: #fff5f5;
        color: #e74c3c;
        border: 1px solid #fce4e4;
    }
    .btn-delete:hover {
        background-color: #e74c3c;
        color: white;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-weight: 600;
        border-left: 5px solid #28a745;
    }
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: #666;
        font-size: 1.1rem;
    }
    .empty-state i {
        font-size: 3.5rem;
        color: #e74c3c;
        margin-bottom: 1.2rem;
        display: block;
        opacity: 0.3;
    }
    .empty-state a {
        color: #c0392b;
        text-decoration: none;
        font-weight: 700;
    }
    .empty-state a:hover {
        text-decoration: underline;
    }
</style>

<div class="table-container">
    <div class="table-header-box">
        <h2>Data Pahlawan Donor Darah</h2>
        <p>Terima kasih kepada para relawan yang telah tulus membagikan harapan kehidupan bagi sesama</p>
    </div>
    
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($donors->count() > 0)
        <table class="custom-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Relawan</th>
                    <th>Golongan Darah</th>
                    <th>Asal Kota</th>
                    <th>Tanggal Rencana Donor</th>
                    <th>Aksi Kerja</th>
                </tr>
            </thead>
            <tbody>
                @foreach($donors as $key => $donor)
                <tr>
                    <td>{{ $donors->firstItem() + $key }}</td>
                    <td><strong>{{ $donor->nama }}</strong></td>
                    <td><span class="badge-blood">{{ $donor->golongan_darah }}{{ $donor->rhesus }}</span></td>
                    <td>{{ $donor->kota }}</td>
                    <td>{{ date('d M Y', strtotime($donor->tanggal_donor)) }}</td>
                    <td>
                        <div class="action-group">
                            <a href="{{ route('donor.edit', $donor->id) }}" class="btn-action btn-edit">Edit</a>
                            
                            <form action="{{ route('donor.delete', $donor->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 1.5rem;">
            {{ $donors->links() }}
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-tint-slash"></i>
            Belum ada donor yang terdaftar. <a href="{{ route('daftar') }}">Jadilah yang pertama!</a>
        </div>
    @endif
</div>
@endsection