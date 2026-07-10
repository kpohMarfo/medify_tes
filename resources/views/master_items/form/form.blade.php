<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required  value="{{$item->nama ?? ''}}">
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" name="harga_beli" required  value="{{$item->harga_beli ?? ''}}">
        @error('harga_beli')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control @error('laba') is-invalid @enderror" name="laba" required  value="{{$item->laba ?? ''}}">
        @error('laba')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control @error('supplier') is-invalid @enderror" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
        @error('supplier')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control @error('jenis') is-invalid @enderror" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
        @error('jenis')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Kategori (Opsional)</label>
        <div class="border p-3" style="max-height: 200px; overflow-y: auto;">
            @forelse($categories as $category)
            <div class="form-check">
                <input 
                    class="form-check-input" 
                    type="checkbox" 
                    name="categories[]" 
                    value="{{$category->id}}" 
                    id="category_{{$category->id}}"
                    @if($method == 'edit' && $item->categories->contains($category->id)) checked @endif
                >
                <label class="form-check-label" for="category_{{$category->id}}">
                    {{$category->nama}} ({{$category->kode}})
                </label>
            </div>
            @empty
            <p class="text-muted small">Belum ada kategori. <a href="{{url('categories/form/new')}}">Buat kategori baru</a></p>
            @endforelse
        </div>
        @error('categories')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Foto (Opsional)</label>
        @if($method == 'edit' && isset($item->foto) && $item->foto)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $item->foto) }}" alt="Current Photo" style="max-width: 150px; height: auto;">
            <p class="text-muted small">Foto saat ini</p>
        </div>
        @endif
        <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto" accept="image/jpeg,image/png">
        <small class="form-text text-muted">Format: JPEG, PNG | Maksimal: 2MB</small>
        @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>