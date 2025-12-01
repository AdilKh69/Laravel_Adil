<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Header mirip navbar */
        .page-header {
            background: #0d6efd;
            color: white;
            padding: 18px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 25px;
            font-size: 20px;
            font-weight: 600;
        }

        /* Tabel lebih bagus */
        table {
            border-radius: 8px;
            overflow: hidden;
        }

        table thead {
            background: #0d6efd;
            color: white;
        }

        table tbody tr:hover {
            background: #f1f5ff;
        }
    </style>
</head>
<body class="container py-4">

    <!-- HEADER -->
<div class="page-header"><i class="fa-solid fa-box"></i> Daftar Barang</div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

      @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @if($errors->any())
            <div class="alert alert-danger">
                  <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                  </ul>
            </div>
      @endif


    <!-- Tombol Tambah -->
     <div class="text-end mb-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#barangModal" onclick="openAddModal()">
                  <i class="fa-solid fa-plus"></i> Tambah Barang
            </button>
     </div>


    <!-- TABEL -->
    <table class="table table-bordered shadow-sm">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $b)
                  <tr>
                        <td>{{ $b->kode_barang }}</td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>Rp {{ number_format($b->harga) }}</td>
                        <td>
                        <button class="btn btn-warning btn-sm"
                                    onclick="openEditModal({{ $b }})"
                                    data-bs-toggle="modal"
                                    data-bs-target="#barangModal">
                              <i class="fa-solid fa-pen-to-square"></i>
                        </button>

                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline">
                              @csrf
                              @method('DELETE')
                              <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fa-solid fa-trash"></i>
                              </button>
                        </form>
                        </td>
                  </tr>
            @empty
                  <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                        <i class="fa-solid fa-circle-info"></i> Tidak ada barang
                        </td>
                  </tr>
            @endforelse
            </tbody>

    </table>


    <!-- MODAL -->
    <div class="modal fade" id="barangModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="barang-form" method="POST" action="{{ route('barang.store') }}">
                    @csrf
                    <input type="hidden" id="method" name="_method" value="POST">

                    <div class="modal-body">

                        <div class="mb-3">
                              <label>Kode Barang</label>
                              <input type="text" id="kode_barang" name="kode_barang" class="form-control" required>
                              <small id="kode_error" class="text-danger d-none">Kode barang sudah dipakai!</small>
                        </div>

                        <div class="mb-3">
                              <label>Nama Barang</label>
                              <input type="text" id="nama_barang" name="nama_barang" class="form-control" required>
                              <small id="nama_error" class="text-danger d-none">Nama barang sudah ada!</small>
                        </div>

                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" id="harga" name="harga" class="form-control" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" id="submit-btn">Tambah</button>
                    </div>

                </form>

            </div>
        </div>
    </div>


    <script>
        // Tambah Barang
        function openAddModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Barang';
            document.getElementById('barang-form').action = '{{ route('barang.store') }}';
            document.getElementById('method').value = 'POST';

            document.getElementById('kode_barang').value = '';
            document.getElementById('nama_barang').value = '';
            document.getElementById('harga').value = '';

            document.getElementById('submit-btn').innerText = 'Tambah';
        }

        // Edit Barang
        function openEditModal(data) {
            document.getElementById('modalTitle').innerText = 'Edit Barang';
            document.getElementById('barang-form').action = '/barang/' + data.id;

            document.getElementById('method').value = 'PUT';

            document.getElementById('kode_barang').value = data.kode_barang;
            document.getElementById('nama_barang').value = data.nama_barang;
            document.getElementById('harga').value = data.harga;

            document.getElementById('submit-btn').innerText = 'Update';
        }

        // Auto close alert
        setTimeout(() => {
            let alert = document.querySelector('.alert');
            if (alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 2500);

            // Cek kode barang real-time
            document.getElementById('kode_barang').addEventListener('keyup', function () {
            let kode = this.value;

            fetch(`/barang/check?kode_barang=${kode}`)
                  .then(res => res.json())
                  .then(data => {
                        let err = document.getElementById('kode_error');
                        if (data.exists) {
                        err.classList.remove('d-none');
                        } else {
                        err.classList.add('d-none');
                        }
                  });
            });

            // Cek nama barang real-time
            document.getElementById('nama_barang').addEventListener('keyup', function () {
            let nama = this.value;

            fetch(`/barang/check?nama_barang=${nama}`)
                  .then(res => res.json())
                  .then(data => {
                        let err = document.getElementById('nama_error');
                        if (data.exists) {
                        err.classList.remove('d-none');
                        } else {
                        err.classList.add('d-none');
                        }
                  });
            });

        
    </script>

</body>
</html>
