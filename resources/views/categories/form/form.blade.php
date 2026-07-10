<form method="POST">
    @csrf

    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control @error('kode') is-invalid @enderror" name="kode" required value="{{$item->kode ?? ''}}">
        @error('kode')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required value="{{$item->nama ?? ''}}">
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
