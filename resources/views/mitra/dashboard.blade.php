<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="auth-user-id" content="{{ auth()->id() }}">
  <title>Dashboard Mitra</title>
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <style>
    *{box-sizing:border-box;}
    body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f5f7fa;margin:0;padding:0;line-height:1.6;}
    .header{background:linear-gradient(135deg,#231D8F 0%,#1a237e 100%);color:#fff;padding:20px 32px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,0.1);}
    .header h2{margin:0;font-size:1.5rem;font-weight:600;}
    .header-actions{display:flex;gap:12px;align-items:center;}
    .container{max-width:1200px;margin:0 auto;padding:32px 24px;}
    .btn{display:inline-block;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;font-size:.9rem;transition:all 0.3s ease;border:none;cursor:pointer;}
    .btn-primary{background:#231D8F;color:#fff;}
    .btn-primary:hover{background:#1e1a7a;transform:translateY(-2px);box-shadow:0 4px 12px rgba(35,29,143,0.3);}
    .btn-secondary{background:#e8eaf6;color:#231D8F;border:1px solid #c5cae9;}
    .btn-secondary:hover{background:#c5cae9;}
    .btn-back{background:#6c757d;color:#fff;margin-right:auto;}
    .btn-back:hover{background:#5a6268;}
    .section-card{background:#fff;border-radius:12px;padding:24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
    .section-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:2px solid #f0f2ff;}
    .section-header h3{margin:0;font-size:1.3rem;color:#231D8F;font-weight:600;}
    table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px;overflow:hidden;}
    th,td{padding:14px 16px;border-bottom:1px solid #f0f0f0;text-align:left;}
    th{background:#f8f9ff;font-weight:600;color:#231D8F;font-size:.9rem;text-transform:uppercase;letter-spacing:0.5px;}
    tbody tr:hover{background:#f8f9ff;}
    tr:last-child td{border-bottom:none;}
    .actions{display:flex;gap:8px;align-items:center;}
    .actions a{color:#231D8F;text-decoration:none;font-size:.9rem;padding:4px 8px;border-radius:4px;transition:all 0.2s;}
    .actions a:hover{background:#e8eaf6;}
    .actions button{background:none;border:none;color:#dc3545;cursor:pointer;font-size:.9rem;padding:4px 8px;border-radius:4px;transition:all 0.2s;}
    .actions button:hover{background:#ffeaea;}
    .alert{padding:14px 18px;border-radius:8px;margin-bottom:20px;border-left:4px solid;font-size:.9rem;}
    .alert-success{background:#d4edda;color:#155724;border-color:#28a745;}
    .alert-error{background:#f8d7da;color:#721c24;border-color:#dc3545;}
    .empty{padding:60px 20px;text-align:center;color:#6c757d;font-size:1rem;}
    .empty::before{content:"📋";display:block;font-size:3rem;margin-bottom:12px;opacity:0.5;}
    .lamaran-photo{width:64px;height:48px;object-fit:cover;border-radius:6px;display:block;background:#f0f0f5;}
    .status-badge{padding:6px 14px;border-radius:20px;font-size:.85rem;font-weight:600;display:inline-block;text-align:center;min-width:100px;}
    .status-pending{background:#fff3cd;color:#856404;}
    .status-diterima{background:#d4edda;color:#155724;}
    .status-ditolak{background:#f8d7da;color:#721c24;}
    .btn-success{background:#28a745;color:#fff;border:none;padding:8px 18px;border-radius:6px;cursor:pointer;font-size:.85rem;font-weight:600;transition:all 0.2s;}
    .btn-success:hover{background:#218838;transform:translateY(-1px);box-shadow:0 2px 8px rgba(40,167,69,0.3);}
    .btn-danger{background:#dc3545;color:#fff;border:none;padding:8px 18px;border-radius:6px;cursor:pointer;font-size:.85rem;font-weight:600;transition:all 0.2s;}
    .btn-danger:hover{background:#c82333;transform:translateY(-1px);box-shadow:0 2px 8px rgba(220,53,69,0.3);}
    .pagination-wrapper{margin-top:20px;display:flex;justify-content:center;}

    /* Tabs */
    .tabs{display:flex;gap:8px;flex-wrap:wrap;margin:12px 0 18px 0}
    .tab{padding:10px 14px;border-radius:999px;border:1px solid #e2e6ff;background:#fff;color:#231D8F;cursor:pointer;font-weight:600}
    .tab.active{background:#231D8F;color:#fff;border-color:#231D8F}
    .tab-panel{display:none}
    .tab-panel.active{display:block}

    /* Chat widget */
    .chat-toggle{position:fixed;right:20px;bottom:20px;background:#231D8F;color:#fff;border:none;border-radius:50%;width:56px;height:56px;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.2);display:flex;align-items:center;justify-content:center;font-size:22px;}
    .chat-panel{position:fixed;right:20px;bottom:90px;width:360px;max-height:70vh;background:#fff;border-radius:14px;box-shadow:0 12px 30px rgba(0,0,0,.2);display:none;flex-direction:column;overflow:hidden;border:1px solid #eef;}
    .chat-header{background:#231D8F;color:#fff;padding:12px 14px;display:flex;justify-content:space-between;align-items:center;gap:8px}
    .chat-title{font-weight:700;font-size:1rem;display:flex;align-items:center;gap:8px}
    .chat-avatar{width:28px;height:28px;border-radius:50%;background:#fff;color:#231D8F;display:flex;align-items:center;justify-content:center;font-weight:700}
    .chat-close{background:transparent;border:none;color:#fff;font-size:18px;cursor:pointer;}
    .chat-body{padding:12px;background:#f7f8ff;overflow:auto;height:360px;}
    .msg{margin:8px 0;max-width:78%;padding:10px 12px;border-radius:14px;font-size:.92rem;box-shadow:0 1px 2px rgba(0,0,0,.04)}
    .msg.me{background:#e6e8ff;color:#231D8F;margin-left:auto;border-bottom-right-radius:6px;}
    .msg.other{background:#fff;border:1px solid #e6e8ff;color:#333;border-bottom-left-radius:6px;}
    .msg-meta{display:block;font-size:.75rem;color:#777;margin-top:4px;}
    .date-sep{display:inline-block;margin:8px auto;padding:4px 10px;background:#eef2ff;border-radius:10px;color:#6b6f7b;font-size:.75rem}
    .chat-input{display:flex;gap:8px;border-top:1px solid #eef;align-items:center;padding:8px}
    .chat-input textarea{flex:1;border:1px solid #e6e8ff;border-radius:10px;padding:10px;font-size:.95rem;resize:none;max-height:120px}
    .chat-input button{background:#231D8F;color:#fff;border:none;padding:10px 14px;cursor:pointer;border-radius:10px}
    .typing{font-size:.8rem;color:#888;padding:0 12px;}
  </style>
</head>
<body>
  <header class="header">
    <h2>Dashboard Mitra</h2>
    <div class="header-actions">
      <a class="btn btn-back" href="/">Kembali</a>
      <a class="btn btn-primary" href="{{ route('pekerjaan.create') }}">Buat Pekerjaan</a>
    </div>
    </div>
  </header>

  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @php
      if (!function_exists('format_rupiah')) {
          function format_rupiah($val) {
              if ($val === null || $val === '') return null;
              $num = preg_replace('/[^0-9]/', '', (string) $val);
              if ($num === '') return null;
              return 'Rp ' . number_format((float)$num, 0, ',', '.');
          }
      }
    @endphp

    <div class="section-card" style="padding-bottom:10px;">
      <div class="tabs">
        <button class="tab active" data-tab="#tab-overview">Overview</button>
        <button class="tab" data-tab="#tab-pekerjaan">Pekerjaan</button>
        <button class="tab" data-tab="#tab-lamaran">Lamaran</button>
      </div>
    </div>

    <!-- Tab: Overview -->
    <div id="tab-overview" class="tab-panel active">
      <div class="section-card">
        <div class="section-header">
          <h3>Ringkasan</h3>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
          <div class="section-card" style="margin:0">
            <div style="color:#6b6f7b">Total Pekerjaan</div>
            <div style="font-size:1.8rem;color:#171f91;font-weight:800;">{{ number_format(method_exists($pekerjaan,'total') ? $pekerjaan->total() : $pekerjaan->count()) }}</div>
            <div style="color:#8b8f9b;font-size:.85rem">Yang Anda buat</div>
          </div>
          <div class="section-card" style="margin:0">
            <div style="color:#6b6f7b">Lamaran Masuk</div>
            <div style="font-size:1.8rem;color:#171f91;font-weight:800;">{{ number_format(method_exists($lamaran,'total') ? $lamaran->total() : $lamaran->count()) }}</div>
            <div style="color:#8b8f9b;font-size:.85rem">10 terakhir ditampilkan</div>
          </div>
          <div class="section-card" style="margin:0">
            <div style="color:#6b6f7b">Aksi Cepat</div>
            <div style="margin-top:6px;display:flex;gap:10px;flex-wrap:wrap">
              <a class="btn btn-primary" href="{{ route('pekerjaan.create') }}">+ Pekerjaan Baru</a>
              <a class="btn btn-secondary" href="{{ route('mitra.lamaran') }}">Kelola Lamaran</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab: Pekerjaan -->
    <div id="tab-pekerjaan" class="tab-panel">
    <div class="section-card">
      <div class="section-header">
        <h3>Pekerjaan Anda</h3>
      </div>

      @if($pekerjaan->count() === 0)
        <div class="empty">Belum ada pekerjaan. Mulai dengan membuat pekerjaan baru.</div>
      @else
        <table>
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Lokasi</th>
              <th>Deadline</th>
              <th>Gaji</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pekerjaan as $job)
              <tr>
                <td>
                  @if($job->image_path && !empty($job->image_path))
                    {{-- Mengambil path gambar dari database (kolom image_path) --}}
                    {{-- Debug: Path dari DB = {{ $job->image_path }} --}}
                    <img src="{{ route('pekerjaan.image', $job->id) }}" alt="{{ $job->judul }}" style="width:64px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #ddd;" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline';">
                    <span style="color:#aaa;display:none;">-</span>
                  @else
                    <span style="color:#aaa;">-</span>
                  @endif
                </td>
                <td><strong>{{ $job->judul }}</strong></td>
                <td>{{ $job->kategori ? ucfirst($job->kategori) : '-' }}</td>
                <td>{{ $job->lokasi }}</td>
                <td>
                  @if($job->deadline)
                    {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                  @else
                    -
                  @endif
                </td>
                <td>
                  @php $formatted = format_rupiah($job->gaji); @endphp
                  {{ $formatted ?? 'Dirahasiakan' }}
                </td>
                <td class="actions">
                  <a href="{{ route('pekerjaan.edit', $job->id) }}">Edit</a>
                  <form action="{{ route('pekerjaan.destroy', $job->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pekerjaan ini?')">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>

        <div class="pagination-wrapper">
          {{ $pekerjaan->links() }}
        </div>
      @endif
    </div>
    </div>

    <!-- Tab: Lamaran -->
    <div id="tab-lamaran" class="tab-panel">
    <div class="section-card">
      <div class="section-header">
        <h3>Lamaran Pekerjaan</h3>
      </div>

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
              <th>Diskusi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($lamaran as $lamar)
              <tr>
                <td>
                  @if($lamar->foto_path)
                    {{-- Mengambil path foto lamaran dari database (kolom foto_path) --}}
                    <img src="{{ asset('storage/' . $lamar->foto_path) }}" alt="Foto Lamaran" class="lamaran-photo" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline';">
                    <span style="color:#aaa;display:none;">-</span>
                  @else
                    <span style="color:#aaa;">-</span>
                  @endif
                </td>
                <td><strong>{{ $lamar->pekerja->name }}</strong></td>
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
                      <button type="submit" class="btn-success" onclick="return confirm('Terima lamaran ini?')">Terima</button>
                    </form>
                    <form action="{{ route('lamaran.update', $lamar->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="status" value="ditolak">
                      <button type="submit" class="btn-danger" onclick="return confirm('Tolak lamaran ini?')">Tolak</button>
                    </form>
                  @elseif($lamar->status === 'diterima')
                    @if(isset($lamar->pekerjaan) && empty($lamar->pekerjaan->is_completed))
                      <form action="{{ route('pekerjaan.complete', $lamar->pekerjaan->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-success" onclick="return confirm('Tandai pekerjaan ini sebagai selesai?')">Pekerjaan Selesai</button>
                      </form>
                    @else
                      <span class="status-badge status-diterima">Selesai</span>
                    @endif
                  @else
                    <span style="color:#999;font-size:.85rem;">Tidak ada aksi</span>
                  @endif
                </td>
                <td>
                  @if($lamar->status !== 'ditolak')
                    <button class="btn btn-secondary" data-lamaran-id="<?php echo e($lamar->id); ?>" data-partner-name="<?php echo e($lamar->pekerja->name); ?>" onclick="openChat(parseInt(this.dataset.lamaranId, 10), this.dataset.partnerName)">Chat</button>
                  @else
                    <span style="color:#bbb;">-</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>

  <!-- Chat Floating UI -->
  <button class="chat-toggle" id="chatToggle" title="Diskusi">💬</button>
  <div class="chat-panel" id="chatPanel">
    <div class="chat-header">
      <div class="chat-title"><span class="chat-avatar">SB</span><span id="chatTitle">Diskusi</span></div>
      <button class="chat-close" onclick="toggleChat(false)">×</button>
    </div>
    <div class="chat-body" id="chatBody"></div>
    <div class="chat-input">
      <textarea id="chatText" placeholder="Tulis pesan..." rows="1" onkeypress="if(event.key==='Enter' && !event.shiftKey){event.preventDefault();sendMessage()}"></textarea>
      <button onclick="sendMessage()">Kirim</button>
    </div>
  </div>

  <script>
    // Tabs behavior
    (function(){
      const tabs = document.querySelectorAll('.tab');
      const panels = document.querySelectorAll('.tab-panel');
      tabs.forEach(t=>{
        t.addEventListener('click',()=>{
          const sel = t.getAttribute('data-tab');
          tabs.forEach(x=>x.classList.remove('active'));
          panels.forEach(p=>p.classList.remove('active'));
          t.classList.add('active');
          const panel = document.querySelector(sel);
          if(panel) panel.classList.add('active');
        });
      });
    })();
    const chatPanel = document.getElementById('chatPanel');
    const chatToggle = document.getElementById('chatToggle');
    const chatBody = document.getElementById('chatBody');
    const chatTitle = document.getElementById('chatTitle');
    const chatText = document.getElementById('chatText');
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let activeLamaranId = null;
    let poller = null;

    chatToggle.addEventListener('click', ()=> toggleChat());

    function toggleChat(force) {
      const show = typeof force === 'boolean' ? force : chatPanel.style.display === 'none' || chatPanel.style.display === '';
      chatPanel.style.display = show ? 'flex' : 'none';
    }

    function openChat(lamaranId, partnerName){
      activeLamaranId = lamaranId;
      chatTitle.textContent = 'Diskusi dengan ' + partnerName;
      toggleChat(true);
      loadMessages();
      if(poller) clearInterval(poller);
      poller = setInterval(loadMessages, 3000);
    }

    async function loadMessages(){
      if(!activeLamaranId) return;
      try{
        const res = await fetch(`/chat/${activeLamaranId}`);
        if(!res.ok) throw new Error('Gagal memuat pesan');
        const data = await res.json();
        renderMessages(data.messages || []);
      }catch(e){
        // console.error(e);
      }
    }

    function renderMessages(messages){
      const myIdMeta = document.querySelector('meta[name="auth-user-id"]');
      const myId = myIdMeta ? Number(myIdMeta.getAttribute('content')) : null;
      chatBody.innerHTML = '';
      messages.forEach(m=>{
        const wrap = document.createElement('div');
        wrap.className = 'msg ' + (m.sender_id === myId ? 'me' : 'other');
        wrap.innerHTML = `${escapeHtml(m.body)}<span class="msg-meta">${m.sender_name || ''} · ${m.created_at}</span>`;
        chatBody.appendChild(wrap);
      });
      chatBody.scrollTop = chatBody.scrollHeight;
    }

    async function sendMessage(){
      const body = chatText.value.trim();
      if(!body || !activeLamaranId) return;
      try{
        const res = await fetch(`/chat/${activeLamaranId}`,{
          method:'POST',
          headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},
          body: JSON.stringify({body})
        });
        if(res.ok){
          chatText.value='';
          loadMessages();
        }
      }catch(e){ }
    }

    function escapeHtml(str){
      return str.replace(/[&<>"']/g, function(c){
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;','\'':'&#39;'}[c] || c;
      });
    }
  </script>
</body>
</html>

