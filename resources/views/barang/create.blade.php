<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

    <div class="max-w-lg mx-auto bg-white shadow-lg rounded-xl p-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Barang</h2>

        <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Kode Barang</label>
                <input type="text" name="kode" placeholder="kode"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="nama barang"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Harga</label>
                <input type="number" name="harga" placeholder="harga"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('barang.index') }}" 
                   class="text-gray-600 hover:underline">← Kembali</a>

                <button type="submit" 
                    class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Simpan
                </button>
            </div>
        </form>

    </div>

</body>
</html>
