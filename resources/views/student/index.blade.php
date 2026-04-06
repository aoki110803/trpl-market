<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4">

  <h4 class="mb-3 fw-bold">Data Mahasiswa</h4>

  {{-- Pesan error --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $item)
          <li>{{ $item }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- Pesan sukses --}}
  @if (session()->has('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- ===== FORM ===== --}}
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form action="" method="post">
        @csrf
        @if (Route::current()->uri == 'student/{id}')
          @method('PUT')
        @endif

        <div class="row">
          <div class="col-md-6">
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">NIM</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" name="nim"
                  value="{{ isset($student['nim']) ? $student['nim'] : old('nim') }}">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">Nama</label>
              <div class="col-sm-8">
                <input type="text" class="form-control" name="nama"
                  value="{{ isset($student['nama']) ? $student['nama'] : old('nama') }}">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">Prodi</label>
              <div class="col-sm-8">
                <select class="form-control" name="prodi">
                  <option value="">-- Pilih Prodi --</option>
                  @foreach (['TRM','TRMK','TRPL','TL'] as $p)
                    <option value="{{ $p }}"
                      {{ (isset($student['prodi']) && $student['prodi'] == $p) ? 'selected' : '' }}>
                      {{ $p }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">Tgl Lahir</label>
              <div class="col-sm-8">
                <input type="date" class="form-control" name="tanggal_lahir"
                  value="{{ isset($student['tanggal_lahir']) ? $student['tanggal_lahir'] : old('tanggal_lahir') }}">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">Email</label>
              <div class="col-sm-8">
                <input type="email" class="form-control" name="email"
                  value="{{ isset($student['email']) ? $student['email'] : old('email') }}">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-4 col-form-label">Alamat</label>
              <div class="col-sm-8">
                <textarea class="form-control" name="alamat" rows="3">{{ isset($student['alamat']) ? $student['alamat'] : old('alamat') }}</textarea>
              </div>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-primary px-4">SIMPAN</button>
        @if (Route::current()->uri == 'student/{id}')
          <a href="{{ url('student') }}" class="btn btn-secondary ms-2">Batal</a>
        @endif
      </form>
    </div>
  </div>

  {{-- ===== TABEL DATA ===== --}}
  @if (Route::current()->uri == 'student')
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead class="table-dark">
          <tr>
            <th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th>
            <th>Tgl Lahir</th><th>Email</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = $students['from']; ?>
          @foreach ($students['data'] as $data)
          <tr>
            <td>{{ $i }}</td>
            <td>{{ $data['nim'] }}</td>
            <td>{{ $data['nama'] }}</td>
            <td>{{ $data['prodi'] }}</td>
            <td>{{ date('d/m/Y', strtotime($data['tanggal_lahir'])) }}</td>
            <td>{{ $data['email'] }}</td>
            <td>
              <a href="{{ url('student/'.$data['id']) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ url('student/'.$data['id']) }}" method="post"
                    class="d-inline" onsubmit="return confirm('Hapus data?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
          <?php $i++; ?>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    @if ($students['links'])
    <div class="card-footer">
      <nav><ul class="pagination mb-0">
        @foreach ($students['links'] as $item)
          <li class="page-item {{ $item['active'] ? 'active' : '' }}">
            <a class="page-link" href="{{ $item['url2'] }}">{!! $item['label'] !!}</a>
          </li>
        @endforeach
      </ul></nav>
    </div>
    @endif
  </div>
  @endif

</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>