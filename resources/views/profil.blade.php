<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile - Serba Bisa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *{box-sizing:border-box;margin:0;padding:0;}

    /* ==== ALLOW PAGE SCROLL ==== */
    html, body{
      height:100%;
      overflow:hidden;
    }

    body{
      font-family:'Poppins',sans-serif;
      background:#f7f7fb;
      color:#111;
    }

    .profile-page{
      height:100dvh;
      min-height:100vh;
      padding:16px 22px;
      display:flex;
      flex-direction:column;
      overflow:hidden;
    }

    .profile-container{
      width:100%;
      max-width:none;
      margin:0;
      display:flex;
      gap:22px;
      flex:1;
      min-height:0;
      align-items:stretch;
      overflow:hidden;
    }

    /* Back button */
    .back-home{
      display:inline-block;
      margin-bottom:16px;
      padding:12px 16px;
      border-radius:10px;
      background:#171f91;
      color:#fff;
      text-decoration:none;
      font-weight:500;
      font-size:1rem;
      box-shadow:0 8px 22px rgba(0,0,0,0.15);
      transition:.2s;
    }
    .back-home:hover{background:#10156f;}

    /* Sidebar */
    .profile-sidebar{
      flex:0 0 30%;
      max-width:360px;
      background:#fff;
      border-radius:20px;
      padding:18px 18px 18px;
      box-shadow:0 14px 40px rgba(0,0,0,0.06);
      text-align:center;
      height:100%;
      display:flex;
      flex-direction:column;
      min-height:0;
      overflow:auto;
    }

    .avatar-wrap{
      width:130px;
      height:130px;
      aspect-ratio:1 / 1;
      border-radius:50%;
      overflow:hidden;
      margin:0 auto 14px;
      border:4px solid #fff;
      box-shadow:0 12px 32px rgba(0,0,0,0.2);
      align-self:center;
      flex:none;
    }
    .avatar-wrap img{
      width:100%;
      height:100%;
      display:block;
      object-fit:cover;
      object-position:center;
    }

    .profile-name{
      font-size:1.4rem;
      font-weight:700;
      margin-bottom:6px;
    }
    .profile-role{
      font-size:.95rem;
      color:#777;
      margin-bottom:10px;
    }

    .stats-row{
      display:flex;
      justify-content:space-between;
      margin-bottom:20px;
    }
    .stat-item{
      flex:1;
      border-right:1px solid #eee;
    }
    .stat-item:last-child{border-right:none;}
    .stat-number{
      font-size:1.35rem;
      font-weight:600;
      margin-bottom:6px;
    }
    .stat-label{
      font-size:.95rem;
      color:#888;
    }

    .btn-primary,.btn-secondary{
      width:100%;
      border:none;
      border-radius:10px;
      padding:12px 14px;
      font-size:1rem;
      font-weight:500;
      cursor:pointer;
      transition:.2s;
    }
    .btn-primary{
      background:#171f91;
      color:#fff;
      box-shadow:0 12px 28px rgba(0,0,0,.18);
      margin-bottom:8px;
    }
    .btn-primary:hover{background:#10156f;}
    .btn-secondary{
      background:#e8e8ed;
      color:#444;
      margin-bottom:12px;
    }
    .btn-secondary:hover{background:#dedee5;}

    .profile-bio{
      font-size:.95rem;
      color:#777;
      line-height:1.6;
      margin:10px 0 14px;
      text-align:center;
      background:#f7f7fb;
      border:1px solid #e6e6f0;
      border-radius:12px;
      padding:12px 12px;
    }

    /* Main section */
    .profile-main{
      flex:1;
      min-width:0;
      min-height:0;
      overflow:auto;
      /* kalau mau panel kanan saja yang scroll, bisa pakai:
         max-height: calc(100vh - 80px);
         overflow:auto;
      */
      display:flex;
      flex-direction:column;
    }

    .profile-header{
      display:flex;
      justify-content:flex-end;
      gap:12px;
      margin-bottom:12px;
    }

    .btn-ghost{
      padding:10px 16px;
      border-radius:10px;
      border:1px solid #d4d4dd;
      background:#fff;
      font-size:1rem;
      cursor:pointer;
      color:#555;
    }
    .btn-ghost:hover{background:#f3f3f8;}
    .btn-save{
      padding:10px 22px;
      border:none;
      border-radius:10px;
      background:#171f91;
      color:#fff;
      font-weight:500;
      cursor:pointer;
      font-size:1rem;
      box-shadow:0 12px 30px rgba(0,0,0,0.18);
    }
    .btn-save:hover{background:#10156f;}

    .section-title{
      font-size:1.05rem;
      font-weight:600;
      letter-spacing:.05em;
      color:#666;
      margin-bottom:6px;
    }

    .divider{
      height:1px;
      background:#e4e4ec;
      margin-bottom:12px;
    }

    #profileForm{
      background:#fff;
      border-radius:20px;
      padding:18px 18px 18px;
      box-shadow:0 14px 42px rgba(0,0,0,0.06);
      display:flex;
      flex-direction:column;
      gap:12px;
    }

    .form-row{
      display:flex;
      gap:16px;
      margin-bottom:10px;
    }

    .form-group{
      flex:1;
      display:flex;
      flex-direction:column;
      gap:6px;
    }
    .form-label{
      font-size:.9rem;
      font-weight:600;
      text-transform:uppercase;
      color:#777;
    }

    .form-control,.form-textarea{
      border:1px solid #e3e3ec;
      border-radius:8px;
      padding:10px 12px;
      font-size:.95rem;
      background:#fcfcff;
      outline:none;
    }
    .form-control:focus,.form-textarea:focus{
      border-color:#171f91;
      box-shadow:0 0 0 2px rgba(23,31,145,0.08);
    }
    .form-textarea{
      min-height:90px;
      resize:vertical;
    }

    .subsection-title{
      font-size:.9rem;
      font-weight:600;
      letter-spacing:.05em;
      text-transform:uppercase;
      color:#777;
      margin:14px 0 10px;
    }

    /* Compact mode to avoid scroll on shorter screens */
    @media (max-height: 800px) and (min-width: 992px) {
      .profile-page{padding:16px 24px;}
      .profile-container{gap:24px;}
      .profile-sidebar{max-width:320px;padding:18px 18px 18px;}
      .avatar-wrap{width:130px;height:130px;margin-bottom:14px;}
      .btn-primary,.btn-secondary{padding:12px 14px;}
      .form-textarea{min-height:100px;}
    }

    @media(max-width:992px){
      .profile-page{padding:24px;}
      .profile-container{flex-direction:column;gap:32px;}
      .profile-sidebar{max-width:none;}
    }
  </style>
</head>
<body>

<div class="profile-page">
  <a href="/" class="back-home">← Back to Home</a>
  <div class="profile-container">

    <!-- Sidebar -->
    <aside class="profile-sidebar">
      <div class="avatar-wrap">
        <img id="avatarPreview" src="{{ $user->profile_image ? asset($user->profile_image) : asset('assets/img/avatar-profile.jpg') }}" alt="Avatar">
      </div>

      @php($user = auth()->user())
      <div class="profile-name">{{ $user->name }}</div>
      <div class="profile-role">{{ $user->email }}</div>

      <p class="profile-bio">
        I'm web designer, I work in programs like Figma, Adobe Photoshop, Adobe Illustrator.
      </p>

      <input class="form-control" type="text" id="sidebar_name" value="{{ $user->name }}" disabled>
      <input class="form-control" type="email" id="sidebar_email" value="{{ $user->email }}" disabled>

      <form action="{{ route('logout') }}" method="POST" style="margin-top:16px;">
        @csrf
        <button type="submit" class="btn-secondary">Logout</button>
      </form>

      <input id="profile_image" name="profile_image" type="file" accept="image/*" style="display:none;" form="profileForm" />
      <button id="uploadAvatarBtn" type="button" class="btn-primary">Upload new avatar</button>

      @php($lastApp = isset($mitraApplication) ? $mitraApplication : null)
      @if(auth()->user() && auth()->user()->role === 'pekerja')
        @if(!$lastApp || in_array($lastApp->status, ['rejected']))
          <button type="button" id="openMitraModal" class="btn-secondary" style="margin-top:14px;">Daftar jadi Mitra</button>
          <!-- Modal Daftar Mitra -->
          <div id="mitraModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;">
            <div style="background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.2);width:92%;max-width:520px;padding:22px 22px 18px;">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                <div style="font-weight:700;color:#171f91;font-size:1.1rem;">Daftar Menjadi Mitra</div>
                <button type="button" id="closeMitraModal" class="btn-ghost" style="border:1px solid #e0e0e0;padding:6px 10px;border-radius:8px;background:#fff;cursor:pointer;">✕</button>
              </div>
              <form action="{{ route('mitra.apply') }}" method="POST">
                @csrf
                <div class="form-group">
                  <label class="form-label" for="modal_nama">Nama Lengkap</label>
                  <input id="modal_nama" type="text" name="nama" class="form-control" value="{{ old('nama', $user->name) }}" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="modal_nik">NIK</label>
                  <input id="modal_nik" type="text" name="nik" class="form-control" value="{{ old('nik') }}" required>
                </div>
                <div class="form-group">
                  <label class="form-label" for="modal_alasan">Alasan (opsional)</label>
                  <textarea id="modal_alasan" name="alasan" class="form-textarea" placeholder="Mengapa ingin menjadi mitra?">{{ old('alasan') }}</textarea>
                </div>
                <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:6px;">
                  <button type="button" id="cancelMitraModal" class="btn-ghost" style="border:1px solid #dcdcec;padding:10px 16px;border-radius:10px;background:#fff;cursor:pointer;">Batal</button>
                  <button type="submit" class="btn-save" style="padding:10px 18px;">Kirim Pengajuan</button>
                </div>
              </form>
            </div>
          </div>
        @elseif($lastApp && $lastApp->status === 'pending')
          <div class="card" style="margin-top:14px;background:#fff9e6;border:1px solid #ffe8a1;padding:14px;border-radius:10px;">
            <div style="font-weight:600;color:#856404;">Status Pengajuan: Pending</div>
            <div class="muted">Menunggu konfirmasi admin.</div>
          </div>
        @elseif($lastApp && $lastApp->status === 'approved')
          <div class="card" style="margin-top:14px;background:#eafff0;border:1px solid #bdeccf;padding:14px;border-radius:10px;">
            <div style="font-weight:600;color:#0f7a2a;">Pengajuan Mitra Disetujui</div>
            <div class="muted">Anda dapat beralih peran menjadi Mitra kapan saja.</div>
            <form action="{{ route('profile.toggleRole') }}" method="POST" style="margin-top:10px;">
              @csrf
              <button type="submit" class="btn-secondary">Beralih ke Mitra</button>
            </form>
          </div>
        @endif
      @elseif(auth()->user() && auth()->user()->role === 'mitra')
        <form action="{{ route('profile.toggleRole') }}" method="POST" style="margin-top:14px;">
          @csrf
          <button type="submit" class="btn-secondary">Beralih ke Pekerja</button>
        </form>
      @endif
    </aside>

    <!-- Main Form -->
    <main class="profile-main">
      <div class="profile-header">
        <button type="button" id="cancelBtn" class="btn-ghost">Cancel</button>
        <button type="submit" form="profileForm" class="btn-save">Save</button>
      </div>

      <div class="section-title">Basic Info</div>
      <div class="divider"></div>

      <form id="profileForm" action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @if (session('status'))
          <div style="margin-bottom:16px;color:#0f7a2a;font-weight:600;">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
          <div style="margin-bottom:16px;color:#b00020;font-weight:600;">
            {{ $errors->first() }}
          </div>
        @endif

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="first_name">First Name</label>
            <input class="form-control" type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}">
          </div>
          <div class="form-group">
            <label class="form-label" for="last_name">Last Name</label>
            <input class="form-control" type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="title">Title</label>
          <input class="form-control" type="text" id="title" name="title" value="{{ old('title', $user->title) }}">
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
        </div>

        <div class="subsection-title">About Me</div>
        <div class="divider" style="margin-bottom:16px;"></div>
        <div class="form-group">
          <textarea class="form-textarea" id="about_me" name="about_me">{{ old('about_me', $user->about_me) }}</textarea>
        </div>
      </form>
    </main>

  </div>
</div>

<script>
  (function () {
    const uploadBtn = document.getElementById('uploadAvatarBtn');
    const fileInput = document.getElementById('profile_image');
    const preview = document.getElementById('avatarPreview');
    const cancelBtn = document.getElementById('cancelBtn');

    if (uploadBtn && fileInput) {
      uploadBtn.addEventListener('click', function () {
        fileInput.click();
      });
    }

    if (fileInput && preview) {
      fileInput.addEventListener('change', function () {
        const file = fileInput.files && fileInput.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        preview.src = url;
      });
    }

    if (cancelBtn) {
      cancelBtn.addEventListener('click', function () {
        window.location.href = "{{ route('profile.show') }}";
      });
    }

    // Modal Daftar Mitra
    const openModalBtn = document.getElementById('openMitraModal');
    const modal = document.getElementById('mitraModal');
    const closeModalBtn = document.getElementById('closeMitraModal');
    const cancelModalBtn = document.getElementById('cancelMitraModal');

    function showModal(show){
      if (!modal) return;
      modal.style.display = show ? 'flex' : 'none';
    }

    if (openModalBtn && modal){
      openModalBtn.addEventListener('click', function(){ showModal(true); });
    }
    if (closeModalBtn){
      closeModalBtn.addEventListener('click', function(){ showModal(false); });
    }
    if (cancelModalBtn){
      cancelModalBtn.addEventListener('click', function(){ showModal(false); });
    }
    if (modal){
      modal.addEventListener('click', function(e){ if(e.target === modal){ showModal(false); } });
    }
  })();
</script>

</body>
</html>
