<!DOCTYPE html>
<html>
<head>
    <title>Waff’s Up Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">

<div class="container-fluid">

    <h2 class="mb-4">🛠️ Admin Panel</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    📦 Daftar Pesanan
                </div>
                <div class="card-body p-2">

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama User</th>
                                    <th>Total</th>
                                    <th>Estimasi</th>
                                    <th>Bukti</th>
                                    <th>Status</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>
                                            {{ \App\Models\User::where('id', $order->user_id)->value('name') ?? '-' }}
                                        </td>
                                        <td>Rp {{ number_format($order->total_harga) }}</td>

                                        <td>20 menit</td>

                                        {{-- ✅ Kolom bukti pembayaran --}}
                                        <td class="text-center">
                                            @if($order->payment)
                                                <button class="btn btn-primary btn-sm"onclick="openPaymentImage('{{ asset('storage/'.$order->payment) }}')">
                                                    Lihat Bukti
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($order->status == 'pending')
                                                <span class="badge bg-warning text-dark">pending</span>
                                            @else
                                                <span class="badge bg-success">Confirmed</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($order->status == 'pending')
                                                <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="btn btn-success btn-sm w-100">
                                                        ✔ Confirm
                                                    </button>
                                                </form>
                                            @else
                                                <small class="text-muted">Done</small>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            Belum ada pesanan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span>🍽️ Manajemen Menu</span>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahMenuModal">
                        ➕ Tambah
                    </button>
                </div>

                <div class="card-body" style="max-height: 75vh; overflow-y: auto;">

                    @foreach($menu as $item)
                        <div class="border rounded p-2 mb-3 bg-white">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="img-fluid mb-2 rounded"
                                        style="height: 120px; object-fit: cover;">
                            @endif

                            <h6 class="mb-0">{{ $item->nama }}</h6>
                            <small class="text-muted">{{ $item->deskripsi }}</small>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    <b>Rp {{ number_format($item->harga) }}</b><br>
                                    <small>Stok: {{ $item->stok }}</small>
                                </div>

                                <div class="d-flex gap-1">
                                    <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editMenuModal{{ $item->id }}">
                                        ✏️
                                    </button>

                                    <form action="{{ route('stok.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if($menu->count() == 0)
                        <p class="text-muted text-center">Belum ada menu</p>
                    @endif

                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="tambahMenuModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('stok.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama menu" required>
                    <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>
                    <input type="number" name="harga" class="form-control mb-2" placeholder="Harga" required>
                    <input type="number" name="stok" class="form-control mb-2" placeholder="Stok" required>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>

@foreach($menu as $item)
<div class="modal fade" id="editMenuModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('stok.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Edit Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="text" name="nama" class="form-control mb-2" value="{{ $item->nama }}" required>
                    <textarea name="deskripsi" class="form-control mb-2">{{ $item->deskripsi }}</textarea>
                    <input type="number" name="harga" class="form-control mb-2" value="{{ $item->harga }}" required>
                    <input type="number" name="stok" class="form-control mb-2" value="{{ $item->stok }}" required>
                    <input type="file" name="gambar" class="form-control">

                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}" width="120" class="mt-2 rounded">
                    @endif
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endforeach

<div id="previewModal" 
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); 
        z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#fff; padding:10px; border-radius:10px; max-width:90%;">
        <img id="previewImage" src="" style="max-width:300px; width:100%; border-radius:6px;">
        <div class="text-center mt-3">
            <button onclick="closePreview()" class="btn btn-danger btn-sm">
                Tutup
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openPaymentImage(src) {
    const modal = document.getElementById("previewModal");
    const img = document.getElementById("previewImage");

    img.src = src;
    modal.style.display = "flex";
}

function closePreview() {
    document.getElementById("previewModal").style.display = "none";
}
</script>

</body>
</html>
