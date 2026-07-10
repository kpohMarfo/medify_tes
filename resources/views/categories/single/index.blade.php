@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="form-group mb-2">
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    <table class="table table-sm mb-4">
                        <tr>
                            <th width="20%">Kode</th>
                            <td>:</td>
                            <td>{{$data->kode}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Items</th>
                            <td>:</td>
                            <td>
                                <span class="badge bg-primary">{{$data->masterItems->count()}}</span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <div class="mt-4">
                        <h5>Daftar Master Items dalam Kategori Ini</h5>
                        
                        @if($data->masterItems->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Jenis</th>
                                        <th>Harga Beli</th>
                                        <th>Harga Jual</th>
                                        <th>Supplier</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data->masterItems as $item)
                                    @php
                                        $harga_jual = $item->harga_beli + $item->harga_beli * $item->laba / 100;
                                        $harga_jual = round($harga_jual);
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{$item->kode}}</span>
                                        </td>
                                        <td>{{$item->nama}}</td>
                                        <td>{{$item->jenis}}</td>
                                        <td>Rp {{number_format($item->harga_beli, 0, ',', '.')}}</td>
                                        <td>Rp {{number_format($harga_jual, 0, ',', '.')}}</td>
                                        <td>{{$item->supplier}}</td>
                                        <td>
                                            <a href="{{url('master-items/view/')}}/{{$item->kode}}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> Tidak ada master item yang terhubung dengan kategori ini.
                        </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <a class="btn btn-success" href="{{url('categories/download-pdf')}}/{{$data->kode}}" title="Download PDF">
                            <i class="fas fa-file-pdf"></i> Download PDF
                        </a>
                        <a class="btn btn-info" href="{{url('categories/form/edit')}}/{{$data->id}}" title="Edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$data->id}}" onclick="return confirm('Yakin ingin menghapus kategori ini?');" title="Delete">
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
