<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <style>
    body{font-family:'Poppins',sans-serif;background:#f5f7fa;margin:0;color:#222}
    .header{background:#231D8F;color:#fff;padding:18px 24px;display:flex;justify-content:space-between;align-items:center}
    .container{max-width:1200px;margin:24px auto;padding:0 16px}
    .card{background:#fff;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.08);padding:20px;margin-bottom:18px}
    h2{margin:0;font-size:1.2rem}
    table{width:100%;border-collapse:collapse}
    th,td{padding:12px 10px;border-bottom:1px solid #eee;text-align:left}
    th{background:#f3f5ff;color:#231D8F;text-transform:uppercase;font-size:.85rem}
    .btn{border:none;border-radius:8px;padding:8px 14px;cursor:pointer;background:#231D8F;color:#fff}
    .btn-approve{background:#231D8F;color:#fff}
    .btn-reject{background:#231D8F;color:#fff}
    .btn-logout{background:#dc3545;color:#fff}
    .notice{padding:12px;border-left:4px solid #231D8F;background:#eef1ff;border-radius:8px;margin-bottom:12px}
    .muted{color:#777;font-size:.9rem}
    .badge{display:inline-block;padding:4px 10px;border-radius:999px;font-size:.8rem}
    .badge-pending{background:#fff3cd;color:#856404}
    .badge-approved{background:#d4edda;color:#155724}
    .badge-rejected{background:#f8d7da;color:#721c24}
    .top-actions{display:flex;gap:10px}
    a.btn-link{background:#fff;border:1px solid #e0e3ff;color:#231D8F;text-decoration:none}

    /* Stats cards */
    .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:18px}
    .stat{background:#fff;border-radius:14px;box-shadow:0 2px 8px rgba(0,0,0,.08);padding:18px}
    .stat-label{font-size:.9rem;color:#6b6f7b;margin-bottom:6px}
    .stat-value{font-size:1.8rem;font-weight:700;color:#231D8F}
    .stat-sub{font-size:.85rem;color:#8b8f9b}

    /* Tabs */
    .tabs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
    .tab{padding:10px 14px;border-radius:999px;border:1px solid #e2e6ff;background:#fff;color:#231D8F;cursor:pointer;font-weight:600}
    .tab.active{background:#231D8F;color:#fff;border-color:#231D8F}
    .tab-panel{display:none}
    .tab-panel.active{display:block}
  </style>
</head>
<body>
  <header class="header">
    <h1 style="font-size:1.4rem;margin:0">Dashboard Admin</h1>
    <div class="top-actions">
      <form action="{{ route('logout') }}" method="POST" style="display:inline-block;margin:0">
        @csrf
        <button type="submit" class="btn btn-logout" onclick="return confirm('Logout sekarang?')">Logout</button>
      </form>
    </div>
  </header>

  <div class="container">
    @if(session('success'))
      <div class="notice">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="notice" style="border-left-color:#dc3545;background:#fdeaec">{{ session('error') }}</div>
    @endif

    <!-- Overview Stats -->
    <div class="stats">
      <div class="stat">
        <div class="stat-label">Total Pekerja</div>
        <div class="stat-value">{{ number_format($countPekerja ?? 0) }}</div>
        <div class="stat-sub">Akun dengan peran pekerja</div>
      </div>
      <div class="stat">
        <div class="stat-label">Total Mitra</div>
        <div class="stat-value">{{ number_format($countMitra ?? 0) }}</div>
        <div class="stat-sub">Akun dengan peran mitra</div>
      </div>
      <div class="stat">
        <div class="stat-label">Total Admin</div>
        <div class="stat-value">{{ number_format($countAdmin ?? 0) }}</div>
        <div class="stat-sub">Akun admin</div>
      </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="tabs">
      <button class="tab active" data-tab="tab-overview">Overview</button>
      <button class="tab" data-tab="tab-pending">Pengajuan Pending</button>
      <button class="tab" data-tab="tab-history">Riwayat</button>
      <button class="tab" data-tab="tab-pekerja">Pekerja</button>
      <button class="tab" data-tab="tab-mitra">Mitra</button>
      <button class="tab" data-tab="tab-messages">Pesan Kontak</button>
    </div>

    <!-- Tab Panels -->
    <div id="tab-overview" class="tab-panel active">
      <div class="card">
        <h2>Ringkasan</h2>
        <p class="muted" style="margin-top:8px">Gunakan tab di atas untuk menavigasi.</p>
      </div>
    </div>

    <div id="tab-pending" class="tab-panel">
      <div class="card">
        <h2>Pengajuan Mitra - Pending</h2>
        @if(($pending ?? collect())->isEmpty())
          <p class="muted" style="margin-top:10px">Tidak ada pengajuan pending.</p>
        @else
          <table>
            <thead>
              <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>NIK</th>
                <th>Alasan</th>
                <th>Diajukan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            @foreach($pending as $app)
              <tr>
                <td>{{ $app->nama }}</td>
                <td>{{ $app->user->email }}</td>
                <td>{{ $app->nik }}</td>
                <td>{{ $app->alasan ?? '-' }}</td>
                <td>{{ $app->created_at->format('d M Y H:i') }}</td>
                <td>
                  <form action="{{ route('admin.mitra.approve', $app->id) }}" method="POST" style="display:inline-block">
                    @csrf
                    <button class="btn btn-approve" onclick="return confirm('Setujui pengajuan ini?')">Setujui</button>
                  </form>
                  <form action="{{ route('admin.mitra.reject', $app->id) }}" method="POST" style="display:inline-block">
                    @csrf
                    <button class="btn btn-reject" onclick="return confirm('Tolak pengajuan ini?')">Tolak</button>
                  </form>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    <div id="tab-history" class="tab-panel">
      <div class="card">
        <h2>Riwayat Pengajuan Terbaru</h2>
        @if(($recent ?? collect())->isEmpty())
          <p class="muted" style="margin-top:10px">Belum ada riwayat.</p>
        @else
          <table>
            <thead>
              <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th>Diproses Oleh</th>
                <th>Waktu</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recent as $app)
                <tr>
                  <td>{{ $app->nama }}</td>
                  <td>{{ $app->user->email }}</td>
                  <td>
                    @if($app->status === 'approved')
                      <span class="badge badge-approved">Approved</span>
                    @elseif($app->status === 'rejected')
                      <span class="badge badge-rejected">Rejected</span>
                    @else
                      <span class="badge badge-pending">Pending</span>
                    @endif
                  </td>
                  <td>{{ $app->approver?->name ?? '-' }}</td>
                  <td>{{ $app->approved_at?->format('d M Y H:i') ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    <div id="tab-pekerja" class="tab-panel">
      <div class="card">
        <h2>Daftar Pekerja (10 terbaru)</h2>
        @if(($pekerjaSample ?? collect())->isEmpty())
          <p class="muted" style="margin-top:10px">Belum ada pekerja.</p>
        @else
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Bergabung</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pekerjaSample as $u)
                <tr>
                  <td>{{ $u->id }}</td>
                  <td>{{ $u->name }}</td>
                  <td>{{ $u->email }}</td>
                  <td>{{ $u->created_at->format('d M Y') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    <div id="tab-mitra" class="tab-panel">
      <div class="card">
        <h2>Daftar Mitra (10 terbaru)</h2>
        @if(($mitraSample ?? collect())->isEmpty())
          <p class="muted" style="margin-top:10px">Belum ada mitra.</p>
        @else
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Bergabung</th>
              </tr>
            </thead>
            <tbody>
              @foreach($mitraSample as $u)
                <tr>
                  <td>{{ $u->id }}</td>
                  <td>{{ $u->name }}</td>
                  <td>{{ $u->email }}</td>
                  <td>{{ $u->created_at->format('d M Y') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </div>

    <div id="tab-messages" class="tab-panel">
      <div class="card">
        <h2 style="margin-bottom:12px">Pesan Kontak</h2>
        <div class="stats" style="grid-template-columns: repeat(3, 1fr);">
          <div class="stat">
            <div class="stat-label">Total Pesan</div>
            <div class="stat-value">{{ number_format($countMessages ?? 0) }}</div>
            <div class="stat-sub">Semua waktu</div>
          </div>
          <div class="stat">
            <div class="stat-label">Belum Ditanggapi</div>
            <div class="stat-value" style="color:#c0392b">{{ number_format($countMessagesPending ?? 0) }}</div>
            <div class="stat-sub">Menunggu aksi</div>
          </div>
          <div class="stat">
            <div class="stat-label">Sudah Ditanggapi</div>
            <div class="stat-value" style="color:#27ae60">{{ number_format($countMessagesResponded ?? 0) }}</div>
            <div class="stat-sub">Terselesaikan</div>
          </div>
        </div>

        @if(($messages ?? collect())->isEmpty())
          <p class="muted" style="margin-top:10px">Belum ada pesan.</p>
        @else
          <div style="overflow:auto">
            <table>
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
                @foreach($messages as $m)
                  <tr>
                    <td>{{ $m->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->email }}</td>
                    <td>{{ $m->phone ?? '-' }}</td>
                    <td>{{ $m->subject ?? '-' }}</td>
                    <td style="max-width:420px;white-space:pre-wrap">{{ $m->message }}</td>
                    <td>
                      @if($m->responded_at)
                        <span class="badge badge-approved">Sudah ditanggapi</span>
                        <div class="muted">oleh {{ $m->responder?->name ?? 'Admin' }}<br>{{ $m->responded_at->format('d M Y H:i') }}</div>
                      @else
                        <span class="badge badge-pending">Belum ditanggapi</span>
                      @endif
                    </td>
                    <td>
                      @if(!$m->responded_at)
                        <form action="{{ route('admin.messages.respond', $m->id) }}" method="POST">
                          @csrf
                          <button class="btn btn-approve" onclick="return confirm('Tandai pesan ini sudah ditanggapi?')">Sudah Ditanggapi</button>
                        </form>
                      @else
                        <button class="btn" disabled style="border:1px solid #e0e0e0;color:#777;background:#fff">Sudah Ditanggapi</button>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif

        <div style="margin-top:10px">
          <a class="btn" href="/admin/messages" style="border:1px solid #e2e6ff;color:#231D8F;background:#fff">Buka Halaman Pesan Lengkap →</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Tabs behavior
    const tabs = document.querySelectorAll('.tab');
    const panels = document.querySelectorAll('.tab-panel');
    tabs.forEach(t => {
      t.addEventListener('click', () => {
        const id = t.getAttribute('data-tab');
        tabs.forEach(x => x.classList.remove('active'));
        panels.forEach(p => p.classList.remove('active'));
        t.classList.add('active');
        const panel = document.getElementById(id);
        if (panel) panel.classList.add('active');
      });
    });
  </script>
</body>
</html>
