<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Buat Pekerjaan - Mitra</title>
  
  <!-- Favicons -->
  <link href="/assets/img/logo SerbaBisa.png" rel="icon">
  
  <style>
    body{font-family:Arial, sans-serif;background:#f7f7fb;margin:0;padding:0;}
    .container{max-width:720px;margin:32px auto;background:#fff;padding:24px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,0.06);}
    h2{color:#171f91;margin-bottom:12px;}
    label{display:block;margin-top:12px;font-weight:600;color:#333;}
    input,textarea,select{width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:8px;margin-top:6px;font-family:inherit;}
    button, a.btn{margin-top:16px;padding:12px 16px;border:none;border-radius:8px;background:#171f91;color:#fff;font-weight:600;cursor:pointer;text-decoration:none;display:inline-block;}
    .alert{padding:12px 16px;border-radius:8px;margin-bottom:12px;}
    .alert-error{background:#ffe7e7;color:#a50000;}
  </style>
</head>
<body>
  <div class="container">
    <h2>Buat Pekerjaan</h2>
    <p>Isi detail pekerjaan agar tampil di halaman pekerja.</p>

    @if ($errors->any())
      <div class="alert alert-error">
        <ul style="margin:0;padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('error'))
      <div class="alert alert-error">
        {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('pekerjaan.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <label>Judul</label>
      <input type="text" name="judul" value="{{ old('judul') }}" required>

      <label>Deskripsi</label>
      <textarea name="deskripsi" rows="5" required>{{ old('deskripsi') }}</textarea>

      <label>Lokasi</label>
      <input type="text" name="lokasi" value="{{ old('lokasi') }}" required>

      <label>Gaji (opsional)</label>
      <input type="text" name="gaji" id="gajiInput" value="{{ old('gaji') }}" placeholder="Contoh: 1.500.000" inputmode="numeric" autocomplete="off">

      <label>Kategori (opsional)</label>
      <select name="kategori">
        <option value="">Pilih Kategori</option>
        <option value="bersih-bersih" {{ old('kategori') == 'bersih-bersih' ? 'selected' : '' }}>Bersih-bersih</option>
        <option value="jaga peliharaan" {{ old('kategori') == 'jaga peliharaan' ? 'selected' : '' }}>Jaga Peliharaan</option>
        <option value="perbaiki barang" {{ old('kategori') == 'perbaiki barang' ? 'selected' : '' }}>Perbaiki Barang</option>
        <option value="antar-jemput" {{ old('kategori') == 'antar-jemput' ? 'selected' : '' }}>Antar-jemput</option>
        <option value="teman curhat" {{ old('kategori') == 'teman curhat' ? 'selected' : '' }}>Teman Curhat</option>
      </select>

      <label>Deadline (opsional)</label>
      <input type="date" name="deadline" value="{{ old('deadline') }}">

      <label>Gambar (opsional)</label>
      <input type="file" name="image" accept="image/*" id="imageInput" onchange="previewImage(this)">
      <div id="imagePreview" style="margin-top:12px;display:none;">
        <img id="previewImg" src="" alt="Preview gambar" style="max-width:300px;max-height:200px;border-radius:8px;border:1px solid #ddd;">
        <p style="font-size:0.85rem;color:#666;margin-top:8px;">Preview gambar yang akan diupload</p>
      </div>
      <p style="font-size:0.85rem;color:#666;margin-top:4px;">Pilih gambar dari penyimpanan device Anda</p>

      <button type="submit">Simpan</button>
      <a class="btn" href="{{ route('mitra.dashboard') }}" style="background:#eef1ff;color:#171f91;">Kembali</a>
    </form>
  </div>

  <script>
    function previewImage(input) {
      const preview = document.getElementById('imagePreview');
      const previewImg = document.getElementById('previewImg');

      if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
          previewImg.src = e.target.result;
          preview.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
      } else {
        preview.style.display = 'none';
      }
    }

    // Format Rupiah helper
    function formatRupiah(val){
      if(val === null || val === undefined) return '';
      // keep digits only
      const digits = String(val).replace(/[^0-9]/g, '');
      if(!digits) return '';
      // format with thousand separators using dot
      const withSep = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
      return 'Rp ' + withSep;
    }

    // Attach formatter to Gaji input
    (function(){
      const el = document.getElementById('gajiInput');
      if(!el) return;
      // Initial format if value exists (e.g., after validation error)
      if(el.value && /\d/.test(el.value)){
        const digits = el.value.replace(/[^0-9]/g, '');
        el.value = formatRupiah(digits);
      }
      el.addEventListener('input', function(e){
        const pos = el.selectionStart;
        const digits = el.value.replace(/[^0-9]/g, '');
        el.value = digits ? formatRupiah(digits) : '';
        // try to keep caret towards the end for simplicity
        el.setSelectionRange(el.value.length, el.value.length);
      });
      // On form submit, sanitize to digits-only so backend stores clean number
      const form = el.closest('form');
      if(form){
        form.addEventListener('submit', function(){
          el.value = el.value.replace(/[^0-9]/g, '');
        });
      }
    })();
  </script>
</body>
</html>

