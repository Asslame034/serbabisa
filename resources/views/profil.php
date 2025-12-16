<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile - Serba Bisa</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

  <link href="/assets/img/logo%20SerbaBisa.png" rel="icon" type="image/png">
  <link href="/assets/img/logo%20SerbaBisa.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{
      font-family:'Poppins',sans-serif;
      background:#f7f7fb;
      color:#111;
    }

    .profile-page{
      min-height:100vh;
      padding:28px 40px;
    }

    .profile-container{
      max-width:1400px;
      margin:0 auto;
      display:flex;
      gap:32px;
    }

    /* Back button */
    .back-home{
      display:inline-block;
      margin-bottom:28px;
      padding:14px 20px;
      border-radius:10px;
      background:#171f91;
      color:#fff;
      text-decoration:none;
      font-weight:500;
      font-size:1.05rem;
      box-shadow:0 8px 22px rgba(0,0,0,0.15);
      transition:.2s;
    }
    .back-home:hover{background:#10156f;}

    /* Sidebar */
    .profile-sidebar{
      flex:0 0 32%;
      max-width:420px;
      background:#fff;
      border-radius:20px;
      padding:18px 18px 18px;
      box-shadow:0 14px 40px rgba(0,0,0,0.06);
      text-align:center;
      display:flex;
      flex-direction:column;
      max-height:calc(100vh - 96px);
      overflow:auto; /* seluruh konten sidebar bisa di-scroll */
    }
    .sidebar-scroll{flex:unset; overflow:visible; padding-right:0;}
    .sidebar-scroll::-webkit-scrollbar{width:6px}
    .sidebar-scroll::-webkit-scrollbar-thumb{background:#dcdcec;border-radius:6px}

    .avatar-wrap{
      width:120px;
      height:120px;
      aspect-ratio:1/1;
      border-radius:50%;
      overflow:hidden;
      margin:0 auto 12px;
      border:4px solid #fff;
      box-shadow:0 12px 32px rgba(0,0,0,0.2);
    }
    .avatar-wrap img{
      width:100%;
      height:100%;
      display:block;
      object-fit:cover;
      object-position:center;
    }

    .profile-name{
      font-size:1.5rem;
      font-weight:700;
      margin-bottom:4px;
    }
    .profile-role{
      font-size:1rem;
      color:#777;
      margin-bottom:10px;
    }

    .stats-row{
      display:flex;
      justify-content:space-between;
      margin-bottom:10px;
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
      padding:10px 14px;
      font-size:.95rem;
      font-weight:600;
      cursor:pointer;
      transition:.2s;
    }
    .btn-primary{
      background:#171f91;
      color:#fff;
      box-shadow:0 12px 28px rgba(0,0,0,.18);
      margin-bottom:10px;
    }
    .btn-primary:hover{background:#10156f;}
    .btn-secondary{
      background:#e8e8ed;
      color:#444;
      margin-bottom:10px;
    }
    .btn-secondary:hover{background:#dedee5;}

    .profile-bio{
      font-size:.95rem;
      color:#777;
      line-height:1.6;
      max-height:48px;
      overflow:hidden;
      display:-webkit-box;
      -webkit-line-clamp:2;
      line-clamp:2;
      -webkit-box-orient:vertical;
    }

    /* Role switch compact UI */
    .role-switch{position:static;margin:10px 0 12px 0;padding:10px;border:1px solid #eef;border-radius:12px;background:#fafbff}
    .role-switch .label{font-weight:700;color:#171f91;font-size:.95rem;margin-bottom:8px}
    .role-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px}
    .role-actions form{margin:0}
    .btn-small{padding:10px 12px;border-radius:10px;font-weight:600;border:1px solid #e0e3ff;background:#fff;color:#171f91;cursor:pointer}
    .btn-small.primary{background:#171f91;color:#fff;border-color:#171f91}
    .muted{color:#777;font-size:.85rem;margin-top:6px}

    /* Main section */
    .profile-main{flex:1;}

    .profile-header{
      display:flex;
      justify-content:flex-end;
      gap:18px;
      margin-bottom:28px;
    }

    .btn-ghost{
      padding:12px 22px;
      border-radius:10px;
      border:1px solid #d4d4dd;
      background:#fff;
      font-size:1rem;
      cursor:pointer;
      color:#555;
    }
    .btn-ghost:hover{background:#f3f3f8;}
    .btn-save{
      padding:12px 30px;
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
      font-size:1.1rem;
      font-weight:600;
      letter-spacing:.05em;
      color:#666;
      margin-bottom:10px;
    }

    .divider{
      height:1px;
      background:#e4e4ec;
      margin-bottom:26px;
    }

    form{
      background:#fff;
      border-radius:20px;
      padding:36px 40px 42px;
      box-shadow:0 14px 42px rgba(0,0,0,0.06);
    }

    .form-row{
      display:flex;
      gap:22px;
      margin-bottom:22px;
    }

    .form-group{
      flex:1;
      display:flex;
      flex-direction:column;
      gap:8px;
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
      padding:12px 14px;
      font-size:1rem;
      background:#fcfcff;
      outline:none;
    }
    .form-control:focus,.form-textarea:focus{
      border-color:#171f91;
      box-shadow:0 0 0 2px rgba(23,31,145,0.08);
    }
    .form-textarea{
      min-height:160px;
      resize:vertical;
    }

    .subsection-title{
      font-size:.9rem;
      font-weight:600;
      letter-spacing:.05em;
      text-transform:uppercase;
      color:#777;
      margin:24px 0 16px;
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
        <img id="avatarImg" src="<?= htmlspecialchars(session('avatar_url') ?? asset('assets/img/pp2.jpg'), ENT_QUOTES, 'UTF-8') ?>" alt="Avatar">
      </div>

      <div class="profile-name"><?php $p = session('profile'); echo htmlspecialchars(trim(($p['first_name'] ?? 'Muhammad') . ' ' . ($p['last_name'] ?? 'Assegaf')), ENT_QUOTES, 'UTF-8'); ?></div>
      <div class="profile-role"><?= htmlspecialchars($p['title'] ?? 'Web-designer', ENT_QUOTES, 'UTF-8') ?></div>

      <?php $currentRole = session('role') ?? 'pekerja'; $mitraStatus = session('mitra_status') ?? null; ?>
      <div class="role-switch">
        <div class="label">Peran Anda: <?= htmlspecialchars(ucfirst($currentRole), ENT_QUOTES, 'UTF-8') ?></div>
        <div class="role-actions">
          <form action="/profil/toggle-role" method="POST">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="target_role" value="mitra">
            <button type="submit" class="btn-small <?= $currentRole==='pekerja' ? 'primary' : '' ?>" <?= $currentRole==='mitra' && $mitraStatus!=='approved' ? 'disabled' : '' ?>>Beralih ke Mitra</button>
          </form>
          <form action="/profil/toggle-role" method="POST">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="target_role" value="pekerja">
            <button type="submit" class="btn-small <?= $currentRole==='mitra' ? 'primary' : '' ?>">Beralih ke Pekerja</button>
          </form>
        </div>
        <?php if($currentRole==='pekerja' && $mitraStatus==='pending'): ?>
          <div class="muted">Pengajuan mitra masih diproses admin.</div>
        <?php endif; ?>
      </div>

      <div class="sidebar-scroll">
        <div class="stats-row">
          <div class="stat-item"><div class="stat-number">21</div><div class="stat-label">Jobs</div></div>
          <div class="stat-item"><div class="stat-number">238</div><div class="stat-label">Followers</div></div>
          <div class="stat-item"><div class="stat-number">101</div><div class="stat-label">Following</div></div>
        </div>

        <input id="avatarInput" type="file" accept="image/*" style="display:none;" />
        <button id="uploadAvatarBtn" type="button" class="btn-primary">Upload new avatar</button>

        <p class="profile-bio"><?= nl2br(htmlspecialchars(($p['about_me'] ?? "I'm web designer, I work in programs like Figma, Adobe Photoshop, Adobe Illustrator."), ENT_QUOTES, 'UTF-8')) ?></p>
      </div>
    </aside>

    <!-- Main Form -->
    <main class="profile-main">
      <div class="profile-header">
        <button id="cancelProfileBtn" type="button" class="btn-ghost">Cancel</button>
        <button id="saveProfileBtn" type="button" class="btn-save">Save</button>
      </div>

      <div class="section-title">Basic Info</div>
      <div class="divider"></div>

      <form id="profileForm" action="#" method="post">
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="first_name">First Name</label>
            <input class="form-control" type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($p['first_name'] ?? 'Muhammad', ENT_QUOTES, 'UTF-8') ?>">
          </div>
          <div class="form-group">
            <label class="form-label" for="last_name">Last Name</label>
            <input class="form-control" type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($p['last_name'] ?? 'Assegaf', ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="title">Title</label>
          <input class="form-control" type="text" id="title" name="title" value="<?= htmlspecialchars($p['title'] ?? 'Sedang Mencari Pekerjaan Tambahan', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($p['email'] ?? 'muhammadassegaff24@gmail.com', ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="subsection-title">About Me</div>
        <div class="divider" style="margin-bottom:16px;"></div>
        <div class="form-group">
          <textarea class="form-textarea" id="about_me" name="about_me"><?= htmlspecialchars($p['about_me'] ?? "", ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
      </form>
    </main>

  </div>
</div>

<script>
  (function() {
    const btn = document.getElementById('uploadAvatarBtn');
    const input = document.getElementById('avatarInput');
    const img = document.getElementById('avatarImg');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const form = document.getElementById('profileForm');
    const saveBtn = document.getElementById('saveProfileBtn');
    const cancelBtn = document.getElementById('cancelProfileBtn');

    const initialFormState = form ? {
      first_name: form.querySelector('[name="first_name"]')?.value ?? '',
      last_name: form.querySelector('[name="last_name"]')?.value ?? '',
      title: form.querySelector('[name="title"]')?.value ?? '',
      email: form.querySelector('[name="email"]')?.value ?? '',
      about_me: form.querySelector('[name="about_me"]')?.value ?? ''
    } : null;

    if (!btn || !input || !img) return;

    btn.addEventListener('click', function () {
      input.click();
    });

    input.addEventListener('change', async function () {
      const file = input.files && input.files[0];
      if (!file) return;

      const fd = new FormData();
      fd.append('avatar', file);

      btn.disabled = true;
      const oldText = btn.textContent;
      btn.textContent = 'Uploading...';

      try {
        const res = await fetch('/api/profile/avatar', {
          method: 'POST',
          headers: csrf ? { 'X-CSRF-TOKEN': csrf } : undefined,
          body: fd
        });

        if (!res.ok) {
          let msg = 'Upload gagal';
          try {
            const data = await res.json();
            if (data?.message) msg = data.message;
          } catch (e) {}
          throw new Error(msg);
        }

        const data = await res.json();
        if (data && data.url) {
          img.src = data.url + '?t=' + Date.now();
        }
      } catch (e) {
        alert(e && e.message ? e.message : 'Upload gagal');
      } finally {
        btn.disabled = false;
        btn.textContent = oldText;
        input.value = '';
      }
    });

    if (form && saveBtn) {
      saveBtn.addEventListener('click', async function () {
        const fd = new FormData(form);

        saveBtn.disabled = true;
        const oldText = saveBtn.textContent;
        saveBtn.textContent = 'Saving...';

        try {
          const res = await fetch('/api/profile', {
            method: 'POST',
            headers: csrf ? { 'X-CSRF-TOKEN': csrf } : undefined,
            body: fd
          });

          if (!res.ok) {
            let msg = 'Save gagal';
            try {
              const data = await res.json();
              if (data?.message) msg = data.message;
            } catch (e) {}
            throw new Error(msg);
          }

          const data = await res.json();
          if (data?.profile) {
            initialFormState.first_name = data.profile.first_name ?? '';
            initialFormState.last_name = data.profile.last_name ?? '';
            initialFormState.title = data.profile.title ?? '';
            initialFormState.email = data.profile.email ?? '';
            initialFormState.about_me = data.profile.about_me ?? '';
          }
        } catch (e) {
          alert(e && e.message ? e.message : 'Save gagal');
        } finally {
          saveBtn.disabled = false;
          saveBtn.textContent = oldText;
        }
      });
    }

    if (form && cancelBtn && initialFormState) {
      cancelBtn.addEventListener('click', function () {
        form.querySelector('[name="first_name"]').value = initialFormState.first_name;
        form.querySelector('[name="last_name"]').value = initialFormState.last_name;
        form.querySelector('[name="title"]').value = initialFormState.title;
        form.querySelector('[name="email"]').value = initialFormState.email;
        form.querySelector('[name="about_me"]').value = initialFormState.about_me;
      });
    }
  })();
</script>

</body>
</html>
