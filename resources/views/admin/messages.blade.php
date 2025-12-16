<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Kontak - Admin</title>
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f5f7fa}
    .container{max-width:1200px}
    .card{border:none;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
    .badge-status{border-radius:999px;padding:.35rem .7rem}
    .status-belum{background:#fff3cd;color:#856404}
    .status-sudah{background:#d4edda;color:#155724}
    .topbar{display:flex;justify-content:space-between;align-items:center;gap:12px}
  </style>
</head>
<body>
  <div class="container py-4">
    <div class="topbar mb-3">
      <h1 class="h4 m-0">Pesan Kontak</h1>
      <div>
        <a href="/admin/dashboard" class="btn btn-outline-primary">← Kembali ke Dashboard</a>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card p-3">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Waktu</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Telepon</th>
              <th>Subjek</th>
              <th>Pesan</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($messages as $m)
              <tr>
                <td>{{ $m->created_at->format('d M Y H:i') }}</td>
                <td>{{ $m->name }}</td>
                <td>{{ $m->email }}</td>
                <td>{{ $m->phone ?? '-' }}</td>
                <td>{{ $m->subject ?? '-' }}</td>
                <td style="max-width:360px; white-space:pre-wrap">{{ $m->message }}</td>
                <td>
                  @if($m->responded_at)
                    <span class="badge-status status-sudah">Sudah ditanggapi</span>
                    <div class="text-muted small">oleh {{ $m->responder?->name ?? 'Admin' }}<br>{{ $m->responded_at->format('d M Y H:i') }}</div>
                  @else
                    <span class="badge-status status-belum">Belum ditanggapi</span>
                  @endif
                </td>
                <td>
                  @if(!$m->responded_at)
                    <form method="POST" action="{{ route('admin.messages.respond', $m->id) }}">
                      @csrf
                      <button class="btn btn-sm btn-success" onclick="return confirm('Tandai pesan ini sudah ditanggapi?')">Sudah Ditanggapi</button>
                    </form>
                  @else
                    <button class="btn btn-sm btn-outline-secondary" disabled>Sudah Ditanggapi</button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted">Belum ada pesan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div>
        {{ $messages->links() }}
      </div>
    </div>
  </div>
</body>
</html>
