<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lamaran Pekerjaan - Mitra</title>
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <style>
    body{font-family:Arial, sans-serif;background:#f7f7fb;margin:0;padding:0;}
    .header{background:#171f91;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;}
    .container{max-width:1200px;margin:0 auto;padding:24px;}
    .btn{display:inline-block;padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:600;margin-left:8px;}
    .btn-primary{background:#171f91;color:#fff;}
    .btn-secondary{background:#eef1ff;color:#171f91;}
    .btn-success{background:#28a745;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;}
    .btn-danger{background:#dc3545;color:#fff;border:none;padding:8px 16px;border-radius:6px;cursor:pointer;}
    table{width:100%;border-collapse:collapse;margin-top:16px;background:#fff;border-radius:10px;overflow:hidden;}
    th,td{padding:12px 14px;border-bottom:1px solid #eee;text-align:left;}
    th{background:#f0f2ff;font-weight:700;color:#171f91;}
    tr:last-child td{border-bottom:none;}
    .status-badge{padding:4px 12px;border-radius:12px;font-size:.85rem;font-weight:600;display:inline-block;}
    .status-pending{background:#fff3cd;color:#856404;}
    .status-diterima{background:#d4edda;color:#155724;}
    .status-ditolak{background:#f8d7da;color:#721c24;}
    .alert{padding:12px 16px;border-radius:8px;margin-bottom:12px;}
    .alert-success{background:#d4edda;color:#155724;}
    .alert-error{background:#f8d7da;color:#721c24;}
    .empty{padding:40px 0;text-align:center;color:#777;}
    .lamaran-photo{width:64px;height:48px;object-fit:cover;border-radius:6px;display:block;background:#f0f0f5;}
  </style>
</head>
<body>
  <header class="header">
    <h2>Lamaran Pekerjaan</h2>
    <div>
      <a class="btn btn-secondary" href="{{ route('mitra.dashboard') }}">Kembali ke Dashboard</a>
    </div>
  </header>

  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <h3>Daftar Lamaran</h3>

    @if($lamaran->count() === 0)
      <div class="empty">Belum ada lamaran pekerjaan.</div>
    @else
      <table>
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nama Pekerja</th>
            <th>Judul Pekerjaan</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Tanggal Lamar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($lamaran as $lamar)
            <tr>
              <td>
                @if($lamar->foto_path)
                  <img src="{{ asset('storage/' . $lamar->foto_path) }}" alt="Foto Lamaran" class="lamaran-photo" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline';">
                  <span style="color:#bbb;display:none;">-</span>
                @else
                  <span style="color:#bbb;">-</span>
                @endif
              </td>
              <td>{{ $lamar->pekerja->name }}</td>
              <td>{{ $lamar->pekerjaan->judul }}</td>
              <td>{{ $lamar->pekerjaan->lokasi }}</td>
              <td>
                @if($lamar->status === 'pending')
                  <span class="status-badge status-pending">Menunggu</span>
                @elseif($lamar->status === 'diterima')
                  <span class="status-badge status-diterima">Diterima</span>
                @elseif($lamar->status === 'ditolak')
                  <span class="status-badge status-ditolak">Ditolak</span>
                @endif
              </td>
              <td>{{ $lamar->created_at->format('d M Y') }}</td>
              <td>
                @if($lamar->status === 'pending')
                  <form action="{{ route('lamaran.update', $lamar->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="diterima">
                    <button type="submit" class="btn-success">Terima</button>
                  </form>
                  <form action="{{ route('lamaran.update', $lamar->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="ditolak">
                    <button type="submit" class="btn-danger">Tolak</button>
                  </form>
                @else
                  <span style="color:#999;">-</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div style="margin-top:12px;">
        {{ $lamaran->links() }}
      </div>
    @endif
  </div>
</body>
</html>

