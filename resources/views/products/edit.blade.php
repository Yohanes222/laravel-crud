<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Form Ubah Data</title>
</head>

<body style="background: lightgray">
    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card-border-0 shadow-sm rounded">
                    <div class="card-body">
                        <form action="{{ route('products.update',$product->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-3">
                                <label class="font-weight-bold" for="">Upload gambar</label>
                                <input type="file" name="gambar" id=""
                                    class="form-control @error('gambar')  is-invalid @enderror">
                                    <!-- tampilkan pesan error -->
                                    @error('
                                    ')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label class="font-weight-bold" for="">Deksripsi Produk</label>
                                <textarea name="deskripsi" id=""
                                    class="form-control @error('deskripsi') is-invalid @enderror" rows="5" placeholder="Masukkan Deskripsi">{{ old('deskripsi',$product->deskripsi) }}
                                    </textarea>
                                @error('deskripsi')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label class="font-weight-bold" for="">Judul</label>
                                <input name="judul" id=""
                                    class="form-control @error('judul') is-invalid @enderror" rows="5" placeholder="Masukkan Judul" value="{{ old('judul',$product->judul) }}">
                                    </input>
                                @error('judul')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label class="font-weight-bold" for="">Harga</label>
                                <input type="number" name="harga" id=""
                                    class="form-control @error('harga') is-invalid @enderror" rows="5" placeholder="Masukkan Harga" value="{{ old('harga',$product->harga) }}">
                                    </input>
                                @error('harga')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label class="font-weight-bold" for="">Stok</label>
                                <input type="number" name="stok" id=""
                                    class="form-control @error('stok') is-invalid @enderror" rows="5" placeholder="Masukkan Deskripsi" value="{{ old('stok',$product->stok) }}">
                                   </input>
                                @error('stok')
                                        <div class="alert alert-danger mt-2">
                                            {{ $message }}
                                        </div>
                                @enderror
                        </div>
                        <button type="submit" class="btn btn-md btn-primary me-3">Ubah</button>
                        <a href="{{ route('products.index') }}" class="btn btn-md btn-danger me-3">Batal</a>
                </form>
            </div>

        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('deskripsi');
</script>
</body>
</html>
