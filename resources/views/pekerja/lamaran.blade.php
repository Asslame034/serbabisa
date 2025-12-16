<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="auth-user-id" content="{{ auth()->id() }}">
  <title>Lamaran Saya - Pekerja</title>
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <style>
    body{font-family:Arial, sans-serif;background:#f7f7fb;margin:0;padding:0;}
    .header{background:#171f91;color:#fff;padding:16px 24px;display:flex;justify-content:space-between;align-items:center;}
    .container{max-width:1200px;margin:0 auto;padding:24px;}
    .btn{display:inline-block;padding:10px 16px;border-radius:8px;text-decoration:none;font-weight:600;}
    .btn-secondary{background:#eef1ff;color:#171f91;}
    table{width:100%;border-collapse:collapse;margin-top:16px;background:#fff;border-radius:10px;overflow:hidden;}
    th,td{padding:12px 14px;border-bottom:1px solid #eee;text-align:left;}
    th{background:#f0f2ff;font-weight:700;color:#171f91;}
    tr:last-child td{border-bottom:none;}
    .status-badge{padding:4px 12px;border-radius:12px;font-size:.85rem;font-weight:600;display:inline-block;}
    .status-pending{background:#fff3cd;color:#856404;}
    .status-diterima{background:#d4edda;color:#155724;}
    .status-ditolak{background:#f8d7da;color:#721c24;}
    .empty{padding:40px 0;text-align:center;color:#777;}
    .lamaran-photo{width:64px;height:48px;object-fit:cover;border-radius:6px;display:block;background:#f0f0f5;}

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
    <h2>Lamaran Saya</h2>
    <div>
      <a class="btn btn-secondary" href="{{ route('pekerjaan') }}">Kembali ke Daftar Pekerjaan</a>
    </div>
  </header>

  <div class="container">
    <h3>Daftar Lamaran</h3>

    @if($lamaran->count() === 0)
      <div class="empty">Anda belum melamar pekerjaan apapun.</div>
    @else
      <table>
        <thead>
          <tr>
            <th>Gambar</th>
            <th>Foto Lamaran</th>
            <th>Judul Pekerjaan</th>
            <th>Lokasi</th>
            <th>Gaji</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Tanggal Lamar</th>
            <th>Diskusi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($lamaran as $lamar)
            <tr>
              <td>
                @if($lamar->pekerjaan->image_path)
                  <img src="{{ asset('storage/' . $lamar->pekerjaan->image_path) }}" alt="{{ $lamar->pekerjaan->judul }}" style="width:64px;height:48px;object-fit:cover;border-radius:6px;" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline';">
                  <span style="color:#bbb;display:none;">-</span>
                @else
                  <span style="color:#bbb;">-</span>
                @endif
              </td>
              <td>
                @if($lamar->foto_path)
                  <img src="{{ asset('storage/' . $lamar->foto_path) }}" alt="Foto Lamaran" class="lamaran-photo" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='inline';">
                  <span style="color:#bbb;display:none;">-</span>
                @else
                  <span style="color:#bbb;">-</span>
                @endif
              </td>
              <td>{{ $lamar->pekerjaan->judul }}</td>
              <td>{{ $lamar->pekerjaan->lokasi }}</td>
              <td>{{ $lamar->pekerjaan->gaji ?? 'Dirahasiakan' }}</td>
              <td>
                @if($lamar->pekerjaan->deadline)
                  {{ \Carbon\Carbon::parse($lamar->pekerjaan->deadline)->format('d M Y') }}
                @else
                  -
                @endif
              </td>
              <td>
                @if($lamar->status === 'pending')
                  <span class="status-badge status-pending">Menunggu Konfirmasi</span>
                @elseif($lamar->status === 'diterima')
                  <span class="status-badge status-diterima">Diterima</span>
                @elseif($lamar->status === 'ditolak')
                  <span class="status-badge status-ditolak">Ditolak</span>
                @endif
              </td>
              <td>{{ $lamar->created_at->format('d M Y') }}</td>
              <td>
                @if($lamar->status !== 'ditolak')
                  <button class="btn btn-secondary" data-lamaran-id="{{ $lamar->id }}" data-partner-name="{{ $lamar->pekerjaan->judul }} - Mitra" onclick="openChat(parseInt(this.dataset.lamaranId, 10), this.dataset.partnerName)">Chat</button>
                @else
                  <span style="color:#bbb;">-</span>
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

  <!-- Chat Floating UI -->
  <button class="chat-toggle" id="chatToggle" title="Diskusi">💬</button>
  <div class="chat-panel" id="chatPanel">
    <div class="chat-header">
      <div class="chat-title" id="chatTitle">Diskusi</div>
      <select id="chatThread" style="margin-left:8px;padding:6px 8px;border-radius:6px;border:1px solid #e0e0ff;background:#fff;color:#171f91;max-width:55%;">
        <option value="">Pilih Pekerjaan…</option>
      </select>
      <button class="chat-close" onclick="toggleChat(false)">×</button>
    </div>
    <div class="chat-body" id="chatBody"></div>
    <div class="chat-input">
      <input type="text" id="chatText" placeholder="Tulis pesan..." onkeypress="if(event.key==='Enter'){sendMessage()}"/>
      <button onclick="sendMessage()">Kirim</button>
    </div>
  </div>

  @php
    $threadsData = [];
    foreach ($lamaran as $l) {
      if ($l->status !== 'ditolak') {
        $threadsData[] = [
          'id' => $l->id,
          'label' => $l->pekerjaan->judul . ' (' . $l->created_at->format('d M Y') . ')',
        ];
      }
    }
  @endphp
  <script type="application/json" id="threadsDataJson">@json($threadsData)</script>

  <script>
    const chatPanel = document.getElementById('chatPanel');
    const chatToggle = document.getElementById('chatToggle');
    const chatBody = document.getElementById('chatBody');
    const chatTitle = document.getElementById('chatTitle');
    const chatText = document.getElementById('chatText');
    const chatThread = document.getElementById('chatThread');
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let activeLamaranId = null;
    let poller = null;

    chatToggle.addEventListener('click', ()=> toggleChat());

    // threads data from PHP ($lamaran)
    const threadsDataEl = document.getElementById('threadsDataJson');
    const threadsData = threadsDataEl ? JSON.parse(threadsDataEl.textContent || '[]') : [];
    // populate dropdown
    chatThread.innerHTML = '<option value="">Pilih Pekerjaan…</option>' + threadsData.map(t=>`<option value="${t.id}">${t.label}</option>`).join('');
    chatThread.addEventListener('change', function(){
      const val = this.value;
      const selected = threadsData.find(t=> String(t.id) === String(val));
      if(selected){
        openChat(selected.id, selected.label);
      }
    });

    function toggleChat(force) {
      const show = typeof force === 'boolean' ? force : chatPanel.style.display === 'none' || chatPanel.style.display === '';
      chatPanel.style.display = show ? 'flex' : 'none';
    }

    function openChat(lamaranId, partnerName){
      activeLamaranId = lamaranId;
      chatTitle.textContent = 'Diskusi: ' + partnerName;
      // sync dropdown selection if needed
      if(chatThread && String(chatThread.value) !== String(lamaranId)){
        chatThread.value = String(lamaranId);
      }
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
        wrap.innerHTML = `${escapeHtml(m.body)}<span class=\"msg-meta\">${m.sender_name || ''} · ${m.created_at}</span>`;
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

