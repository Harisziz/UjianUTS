<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .pagination a, .pagination span {
            padding: 6px 12px;
            margin: 0 3px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        .pagination .active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }
    </style>
</head>

<body class="bg-gray-100 p-10">

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 1500
            })
        </script>
    @endif

    <div class="max-w-5xl mx-auto bg-white p-7 rounded-xl shadow-lg">

        <div class="flex justify-between mb-4">
            <h1 class="text-2xl font-bold">Data Barang</h1>

            <button onclick="openCreate()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                + Tambah Barang
            </button>
        </div>

        {{-- SEARCH --}}
        <div class="mb-4">
            <input type="text" id="searchInput" placeholder="Cari barang..."
                   class="w-full px-4 py-2 border rounded-lg"
                   onkeyup="searchBarang()">
        </div>

        {{-- TABLE --}}
        <div class="overflow-hidden rounded-xl border">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">Nama Barang</th>
                        <th class="p-3">Harga</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tableData">
                    @foreach ($data as $b)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3">{{ $b->kode }}</td>
                        <td class="p-3">{{ $b->nama_barang }}</td>
                        <td class="p-3">Rp {{ number_format($b->harga) }}</td>
                        <td class="p-3 text-center">

                            <button onclick="openEdit({{ $b->id }}, '{{ $b->kode }}', '{{ $b->nama_barang }}', '{{ $b->harga }}')"
                                class="px-3 py-1 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                                Edit
                            </button>

                            <button onclick="hapus({{ $b->id }})"
                                class="px-3 py-1 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                Hapus
                            </button>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-4">
            {{ $data->links() }}
        </div>

    </div>



<script>
// ================================
// SWEETALERT CREATE
// ================================
function openCreate() {
    Swal.fire({
        title: 'Tambah Barang',
        html: `
        <form id="createForm" action="{{ route('barang.store') }}" method="POST">
            @csrf
            <input type="text" name="kode" class="swal2-input" placeholder="Kode">
            <input type="text" name="nama_barang" class="swal2-input" placeholder="Nama Barang">
            <input type="number" name="harga" class="swal2-input" placeholder="Harga">
        </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Simpan',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            document.getElementById('createForm').submit();
        }
    });
}



// ================================
// SWEETALERT EDIT
// ================================
function openEdit(id, kode, nama, harga) {
    Swal.fire({
        title: 'Edit Barang',
        html: `
        <form id="editForm" action="/barang/${id}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="kode" class="swal2-input" value="${kode}">
            <input type="text" name="nama_barang" class="swal2-input" value="${nama}">
            <input type="number" name="harga" class="swal2-input" value="${harga}">
        </form>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            document.getElementById('editForm').submit();
        }
    });
}



// ================================
// DELETE
// ================================
function hapus(id) {
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data akan hilang permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {

            let form = document.createElement('form');
            form.action = '/barang/' + id;
            form.method = 'POST';

            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;

            document.body.appendChild(form);
            form.submit();
        }
    });
}



// ================================
// LIVE SEARCH FRONTEND ONLY
// ================================
function searchBarang() {
    let value = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll("#tableData tr");

    rows.forEach(r => {
        let text = r.innerText.toLowerCase();
        r.style.display = text.includes(value) ? "" : "none";
    });
}
</script>

</body>
</html>
