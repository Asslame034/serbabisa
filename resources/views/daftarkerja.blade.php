<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="auth-user-id" content="{{ auth()->id() }}">
  <title>Daftar Pekerjaan - Serba Bisa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{
      font-family:'Poppins',sans-serif;
      background:#f7f7fb;
      color:#111;
    }
    .header{
      background:#171f91;
      color:#fff;
      padding:20px 80px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    .header h1{font-size:1.5rem;font-weight:600;}
    .header nav a{
      color:#fff;
      text-decoration:none;
      margin-left:24px;
      font-weight:500;
    }
    .container{
      max-width:1400px;
      margin:0 auto;
      padding:40px 80px;
    }
    .page-title{
      font-size:2.2rem;
      font-weight:700;
      margin-bottom:8px;
    }
    .page-subtitle{
      color:#777;
      margin-bottom:32px;
    }
    .jobs-grid{
      display:grid;
      grid-template-columns:repeat(auto-fill,minmax(350px,1fr));
      gap:28px;
      margin-bottom:40px;
    }
    .job-card{
      background:#fff;
      border-radius:16px;
      padding:28px;
      box-shadow:0 8px 24px rgba(0,0,0,0.08);
      transition:.3s;
      cursor:pointer;
    }
    .apply-form{display:flex;gap:10px;align-items:center;justify-content:flex-end;flex-wrap:wrap;}
    .apply-form input[type="file"]{display:none;}
    .btn-secondary-action{background:#e7e9ff;color:#171f91;border:none;padding:10px 16px;border-radius:8px;font-weight:500;cursor:pointer;text-decoration:none;display:inline-block;}
    .btn-secondary-action:hover{background:#d9dcff;}
    .apply-message{width:260px;max-width:100%;padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:.9rem;}
    .job-card:hover{
      transform:translateY(-4px);
      box-shadow:0 12px 32px rgba(0,0,0,0.12);
    }
    .job-header{
      display:flex;
      justify-content:space-between;
      align-items:start;
      margin-bottom:16px;
    }
    .job-title{
      font-size:1.3rem;
      font-weight:600;
      color:#171f91;
      margin-bottom:8px;
    }
    .job-company{
      font-size:1rem;
      color:#666;
      margin-bottom:4px;
    }
    .job-location{
      font-size:.9rem;
      color:#999;
      display:flex;
      align-items:center;
      gap:6px;
    }
    .job-badge{
      background:#e7e9ff;
      color:#171f91;
      padding:4px 12px;
      border-radius:20px;
      font-size:.85rem;
      font-weight:500;
    }
    .job-deadline{
      background:#fff4e5;
      color:#b35c00;
      padding:4px 10px;
      border-radius:12px;
      font-size:.8rem;
      display:inline-block;
      margin-top:6px;
    }
    .job-description{
      color:#666;
      font-size:.95rem;
      line-height:1.6;
      margin:16px 0;
      display:-webkit-box;
      -webkit-line-clamp:3;
      line-clamp:3;
      -webkit-box-orient:vertical;
      overflow:hidden;
    }
    .job-image{
      width:100%;
      height:220px;
      object-fit:cover;
      border-radius:12px;
      margin:10px 0 6px 0;
      background:#f0f0f5;
    }
    .job-footer{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:10px;
      margin-top:20px;
      padding-top:20px;
      border-top:1px solid #eee;
    }
    .job-salary{
      font-size:1.1rem;
      font-weight:700;
      color:#171f91;
      white-space:nowrap;
    }
    .btn-apply{
      background:#171f91;
      color:#fff;
      border:none;
      padding:10px 16px;
      border-radius:8px;
      font-weight:600;
      cursor:pointer;
      text-decoration:none;
      display:inline-block;
    }
    .btn-apply:hover{background:#10156f;}
    .btn-status{background:#eef1ff;color:#171f91;border:none;padding:10px 12px;border-radius:8px;font-weight:600;}
    .btn-status.pending{background:#fff4cc;color:#8a6d00}
    .btn-status.accepted{background:#d4edda;color:#155724}
    .btn-status.rejected{background:#f8d7da;color:#721c24}
    .pagination{
      display:flex;
      justify-content:center;
      gap:8px;
      margin-top:40px;
    }
    .pagination a,.pagination span{
      padding:10px 16px;
      border-radius:8px;
      text-decoration:none;
      color:#555;
      background:#fff;
      border:1px solid #ddd;
    }
    .pagination .active{
      background:#171f91;
      color:#fff;
      border-color:#171f91;
    }
    @media(max-width:992px){
      .header,.container{padding:20px;}
      .jobs-grid{grid-template-columns:1fr;}
    }
    /* Chat widget */
    .chat-toggle{position:fixed;right:20px;bottom:20px;background:#171f91;color:#fff;border:none;border-radius:50%;width:56px;height:56px;cursor:pointer;box-shadow:0 8px 24px rgba(0,0,0,.2);display:flex;align-items:center;justify-content:center;font-size:22px;z-index:9999;}
    .chat-panel{position:fixed;right:20px;bottom:90px;width:340px;max-height:60vh;background:#fff;border-radius:12px;box-shadow:0 12px 30px rgba(0,0,0,.2);display:none;flex-direction:column;overflow:hidden;border:1px solid #eef;z-index:9999;}
    .chat-header{background:#171f91;color:#fff;padding:12px 14px;display:flex;justify-content:space-between;align-items:center;}
    .chat-title{font-weight:700;font-size:.95rem;}
    .chat-close{background:transparent;border:none;color:#fff;font-size:18px;cursor:pointer;}
    .chat-body{padding:10px;background:#f7f8ff;overflow:auto;height:300px;}
    .msg{margin:8px 0;max-width:80%;padding:8px 12px;border-radius:12px;font-size:.9rem;}
    .msg.me{background:#dce1ff;color:#171f91;margin-left:auto;border-bottom-right-radius:4px;}
    .msg.other{background:#fff;border:1px solid #e6e8ff;color:#333;border-bottom-left-radius:4px;}
    .msg-meta{display:block;font-size:.75rem;color:#777;margin-top:4px;}
    .chat-input{display:flex;border-top:1px solid #eef;}
    .chat-input input{flex:1;border:none;padding:12px 10px;font-size:.95rem;}
    .chat-input button{background:#171f91;color:#fff;border:none;padding:0 14px;cursor:pointer;}
  </style>
</head>
<body>
  <header class="header">
    <h1>Serba Bisa</h1>
    <nav>
      <a href="/">Home</a>
      <a href="/pekerjaan">Pekerjaan</a>
      @auth
        @if(auth()->user()->isMitra())
          <a href="/mitra/dashboard">Dashboard Mitra</a>
        @endif
        <a href="/profil">Profil</a>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" style="background:none;border:none;color:#fff;cursor:pointer;font-weight:500;margin-left:24px;">Logout</button>
        </form>
      @else
        <a href="/login">Login</a>
      @endauth
    </nav>
  </header>

  <div class="container">
    @if(session('success'))
      <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:20px;border:1px solid #c3e6cb;">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div style="background:#f8d7da;color:#721c24;padding:12px 16px;border-radius:8px;margin-bottom:20px;border:1px solid #f5c6cb;">
        {{ session('error') }}
      </div>
    @endif
    <h1 class="page-title">Daftar Pekerjaan</h1>
    <p class="page-subtitle">Temukan pekerjaan impian Anda di sini</p>

    @php
      if (!function_exists('format_rupiah')) {
          function format_rupiah($val) {
              if ($val === null || $val === '') return null;
              // Ambil hanya digit
              $num = preg_replace('/[^0-9]/', '', (string) $val);
              if ($num === '') return null;
              return 'Rp ' . number_format((float)$num, 0, ',', '.');
          }
      }
    @endphp

    @if($pekerjaan->count() > 0)
      <div class="jobs-grid">
        @foreach($pekerjaan as $job)
          @if(empty($job->is_completed))
          <div class="job-card">
            <div class="job-header">
              <div>
                <h3 class="job-title">{{ $job->judul }}</h3>
                <p class="job-location">📍 {{ $job->lokasi }}</p>
              </div>
              @if($job->kategori)
                <span class="job-badge">{{ ucfirst($job->kategori) }}</span>
              @endif
            </div>
            @if($job->deadline)
              <span class="job-deadline">Deadline: {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}</span>
            @endif
            @if($job->image_path)
              <img src="{{ route('pekerjaan.image.public', $job->id) }}" alt="Gambar {{ $job->judul }}" class="job-image" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='block';">
              <div style="display:none;padding:20px;text-align:center;color:#999;background:#f5f5f5;border-radius:12px;">Gambar tidak tersedia</div>
            @else
              <div style="padding:20px;text-align:center;color:#999;background:#f5f5f5;border-radius:12px;height:220px;display:flex;align-items:center;justify-content:center;">Tidak ada gambar</div>
            @endif
            <p class="job-description">{{ $job->deskripsi }}</p>
            <div class="job-footer">
              @php $formatted = format_rupiah($job->gaji); @endphp
              @if($formatted)
                <span class="job-salary">{{ $formatted }}</span>
              @else
                <span class="job-salary">Gaji Dirahasiakan</span>
              @endif
              @if(in_array($job->id, $lamaranIds ?? []))
                @php
                  $lamaran = \App\Models\LamaranPekerjaan::where('pekerjaan_id', $job->id)
                      ->where('pekerja_id', auth()->id())
                      ->first();
                @endphp
                @if($lamaran)
                  <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;justify-content:flex-end;">
                    @if($lamaran->status === 'pending')
                      <span class="btn-status pending" title="Lamaran Anda sedang ditinjau">Menunggu Konfirmasi</span>
                    @elseif($lamaran->status === 'diterima')
                      <span class="btn-status accepted">Diterima</span>
                    @elseif($lamaran->status === 'ditolak')
                      <span class="btn-status rejected">Ditolak</span>
                    @endif
                    @if($lamaran->status !== 'ditolak')
                      <button class="btn-apply chat-open" data-lamaran-id="{{ $lamaran->id }}" data-partner-name="{{ $job->judul . ' - Mitra' }}">Chat</button>
                    @endif
                  </div>
                @endif
              @else
                <form action="{{ route('lamar.pekerjaan', $job->id) }}" method="POST" class="apply-form" onmousedown="event.stopPropagation();" onclick="event.stopPropagation();">
                  @csrf
                  <input type="text" name="pesan" class="apply-message" placeholder="Pesan (opsional)" onmousedown="event.stopPropagation();" onclick="event.stopPropagation();">
                  <button type="submit" class="btn-apply" onmousedown="event.stopPropagation();" onclick="event.stopPropagation();">Lamar</button>
                </form>
              @endif
            </div>
          </div>
          @endif
        @endforeach
      </div>

      <div class="pagination">
        {{ $pekerjaan->links() }}
      </div>
    @else
      <div style="text-align:center;padding:60px 20px;">
        <p style="font-size:1.2rem;color:#999;">Belum ada pekerjaan tersedia saat ini.</p>
      </div>
    @endif
  </div>

  <!-- Chat Floating UI -->
  <button class="chat-toggle" id="chatToggle" title="Diskusi">💬</button>
  <div class="chat-panel" id="chatPanel">
    <div class="chat-header">
      <div class="chat-title" id="chatTitle">Diskusi</div>
      <button class="chat-close" onclick="toggleChat(false)">×</button>
    </div>
    <div class="chat-body" id="chatBody"></div>
    <div class="chat-input">
      <input type="text" id="chatText" placeholder="Tulis pesan..." onkeypress="if(event.key==='Enter'){sendMessage()}"/>
      <button onclick="sendMessage()">Kirim</button>
    </div>
  </div>

  <script>
    const chatPanel = document.getElementById('chatPanel');
    const chatToggle = document.getElementById('chatToggle');
    const chatBody = document.getElementById('chatBody');
    const chatTitle = document.getElementById('chatTitle');
    const chatText = document.getElementById('chatText');
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let activeLamaranId = null;
    let poller = null;

    chatToggle.addEventListener('click', ()=> toggleChat());

    function openChatFromButton(btn) {
      if (!btn) return;
      openChat(Number(btn.dataset.lamaranId), btn.dataset.partnerName);
    }

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('.chat-open');
      if (!btn) return;
      if (!btn.dataset || !btn.dataset.lamaranId) return;
      openChatFromButton(btn);
    });

    function toggleChat(force) {
      const show = typeof force === 'boolean' ? force : chatPanel.style.display === 'none' || chatPanel.style.display === '';
      chatPanel.style.display = show ? 'flex' : 'none';
    }

    function openChat(lamaranId, partnerName){
      activeLamaranId = lamaranId;
      chatTitle.textContent = 'Diskusi: ' + partnerName;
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
      }catch(e){ }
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

