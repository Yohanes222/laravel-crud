<x-app-layout>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Apps Laravel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>

    <body style="background: lightgray;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div>
                        <h3 class="text-center my-4">CRUD</h3>
                    </div>
                    <div class="card border-0 shadow-sm rounded">
                        <div class="card-body">
                            @auth
                                <a href="{{ route('products.create') }}" class="btn btn-md btn-success mb-3">Tambah Data</a>
                            @endauth
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th scope="col">Gambar</th>
                                        <th scope="col">Judul</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Stok</th>
                                        <th scope="col" style="width: 20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($products as $product)
                                        <tr>
                                            <td class="text-center">
                                                <img src="{{ asset('/storage/products/' . $product->gambar) }}"
                                                    class="rounded" style="width: 150px;" alt="gambar">
                                            </td>
                                            <td>{{ $product->judul }}</td>
                                            <td>{{ 'Rp. ' . number_format($product->harga, 2, ',', '.') }}</td>
                                            <td>{{ $product->stok }}</td>
                                            <td class="text-center">
                                                <form onsubmit="return confirm('Apakah anda yakin?');"
                                                    action="{{ route('products.destroy', $product->id) }}"
                                                    method="post">
                                                    <a href="{{ route('products.show', $product->id) }}"
                                                        class="btn btn-sm btn-dark">Tampil</a>
                                                    @auth
                                                        <a href="{{ route('products.edit', $product->id) }}"
                                                            class="btn btn-sm btn-primary">Ubah</a>
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                    @endauth
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <div class="alert alert-danger">
                                            Data masih kosong
                                        </div>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- script -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            @if (session('success'))
                Swal.fire({
                    icon: "success",
                    title: "BERHASIL",
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 2000
                });
            @elseif (session('error'))
                Swal.fire({
                    icon: "error",
                    title: "GAGAL",
                    text: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif
        </script>
    </body>

    </html>
</x-app-layout>
