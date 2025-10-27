<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Tiket Travel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f9fafb;
        font-family: 'Segoe UI', sans-serif;
      }
      h2 {
        color: #2c3e50;
        font-weight: 700;
      }
      .card {
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      }
      .table thead {
        background-color: #e9ecef;
      }
      .btn-custom {
        background-color: #4e73df;
        color: white;
        border-radius: 8px;
      }
      .btn-custom:hover {
        background-color: #375ac4;
      }
    </style>
  </head>

  <body>
    <div class="container py-5">
      <div class="text-center mb-5">
        <h2>Formulir Pemesanan Tiket Travel</h2>
        <p class="text-muted">Silakan isi data berikut untuk memesan tiket perjalanan Anda.</p>
      </div>

      <!-- Formulir Pemesanan -->
      <div class="card p-4 mb-5">
        <form>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Lengkap</label>
              <input type="text" class="form-control" placeholder="Masukkan nama lengkap">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="nama@email.com">
            </div>
            <div class="col-md-6">
              <label class="form-label">Nomor Telepon</label>
              <input type="text" class="form-control" placeholder="+62...">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Keberangkatan</label>
              <input type="date" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Destinasi</label>
              <select class="form-select">
                <option selected>Pilih Destinasi</option>
                <option>New York</option>
                <option>Swiss</option>
                <option>China</option>
                <option>Turkey</option>
                <option>Japan</option>
                <option>Korea</option>
                <option>Europe</option>
                <option>Roma</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Jumlah Penumpang</label>
              <input type="number" class="form-control" min="1" value="1">
            </div>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-custom px-4 py-2">Pesan Tiket</button>
          </div>
        </form>
      </div>

      <!-- Tabel Data Pemesanan -->
      <div class="card p-4">
        <h4 class="mb-3">Daftar Pemesanan Tiket</h4>
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Destinasi</th>
                <th>Tanggal Keberangkatan</th>
                <th>Jumlah Penumpang</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Andi Saputra</td>
                <td>Japan</td>
                <td>2025-11-02</td>
                <td>2</td>
                <td><span class="badge bg-success">Dikonfirmasi</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>Siti Rahma</td>
                <td>Swiss</td>
                <td>2025-12-10</td>
                <td>1</td>
                <td><span class="badge bg-warning text-dark">Menunggu</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </body>
</html>
