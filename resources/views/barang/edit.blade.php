<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

    <div class="max-w-lg mx-auto bg-white shadow-lg rounded-xl p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Barang</h2>

        <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Kode Barang</label>
                <input type="text" name="kode" value="{{ $barang->kode }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Harga</label>
                <input type="number" name="harga" value="{{ $barang->harga }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="flex justify-between items-center pt-2">
                <a href="{{ route('barang.index') }}" 
                   class="text-gray-600 hover:underline">← Kembali</a>

                <button type="submit" 
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>

</body>
</html>
