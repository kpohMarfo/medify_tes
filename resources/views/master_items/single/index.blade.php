@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">
                <div class="card-header">Master Item - {{$data->nama}}</div>

                <div class="card-body">
                    @if($data->foto)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto {{ $data->nama }}" style="max-width: 300px; height: auto;" class="img-thumbnail">
                    </div>
                    @else
                    <div class="mb-3">
                        <div class="alert alert-secondary">Tidak ada foto</div>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-sm">
                            <tr>
                                <th width="25%">Kode</th>
                                <td>:</td>
                                <td>
                                    <span class="badge bg-secondary">{{$data->kode}}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>:</td>
                                <td>{{$data->nama}}</td>
                            </tr>
                            <tr>
                                <th>Jenis</th>
                                <td>:</td>
                                <td>{{$data->jenis}}</td>
                            </tr>
                            <tr>
                                <th>Harga Beli</th>
                                <td>:</td>
                                <td>Rp {{number_format($data->harga_beli, 0, ',', '.')}}</td>
                            </tr>
                            <tr>
                                <th>Laba</th>
                                <td>:</td>
                                <td>{{$data->laba}}%</td>
                            </tr>
                            <tr>
                                <th>Harga Jual</th>
                                <td>:</td>
                                <td>Rp {{number_format($data->harga_beli + $data->harga_beli * $data->laba / 100, 0, ',', '.')}}</td>
                            </tr>
                            <tr>
                                <th>Supplier</th>
                                <td>:</td>
                                <td>{{$data->supplier}}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>:</td>
                                <td>
                                    @if($data->categories->count() > 0)
                                        @foreach($data->categories as $category)
                                            <a href="{{url('categories/view/')}}/{{$category->kode}}" class="badge bg-info text-decoration-none">
                                                {{$category->nama}}
                                            </a>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="mt-4">
                        <a class="btn btn-info" href="{{url('master-items/form/edit')}}/{{$data->id}}">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a class="btn btn-danger" href="{{url('master-items/delete')}}/{{$data->id}}" onclick="return confirm('Yakin ingin menghapus item ini?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection