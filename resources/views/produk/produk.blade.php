@extends('layouts.app')
@section('ext_css')
<link rel="stylesheet" href="{{asset('mazer-1.0.0/dist')}}/assets/vendors/simple-datatables/style.css">
@endsection
@section('content')
<section class="row">
    <div class="{{auth()->user()->level=='karyawan'?'col-8':'col-12'}}">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Produk</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>{{ __('produk.name') }}</th>
                            <th>{{ __('produk.unit') }}</th>
                            <th>{{ __('produk.kategori') }}</th>
                            <th class="text-right">{{ __('produk.qty') }}</th>
                            <th class="text-right">{{ __('produk.price') }}</th>
                            <th class="text-right">{{ __('produk.sell') }}</th>
                            @if(auth()->user()->level=="karyawan")
                            <th class="text-center">{{ __('app.action') }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produk as $key => $produk)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$produk->name}}</td>
                            <td class="text-right">{{$produk->unit->name}}</td>
                            <td class="text-right">{{$produk->kategori->name}}</td>
                            <td class="text-right">{{$produk->stok}}</td>
                            <td class="text-right">{{format_rp($produk->price)}}</td>
                            <td class="text-right">{{format_rp($produk->sell)}}</td>
                            @if(auth()->user()->level=="karyawan")
                            <td class="text-center">
                                {!! link_to_route('produk.index', trans('app.edit'), ['action' => 'edit', 'id' => $produk->id], ['id' => 'edit-produk-' . $produk->id]) !!} |
                                {!! link_to_route('produk.index', trans('app.delete'), ['action' => 'delete', 'id' => $produk->id], ['id' => 'del-produk-' . $produk->id]) !!}
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @if(auth()->user()->level=="karyawan")
    @include('produk.produk.form')
    @endif
</section>
@endsection
@push('ext_js')
<script src="{{asset('mazer-1.0.0/dist')}}/assets/vendors/simple-datatables/simple-datatables.js"></script>
@endpush
@section('script')
<script>
    // Simple Datatable
    let table1 = document.querySelector('#table1');
    let dataTable = new simpleDatatables.DataTable(table1,{
        labels: {
        placeholder: "Cari...",
        noRows: "Data tidak ditemukan",
        noResults: "Data tidak ditemukan",
        info: "Menampilkan {start} sampai {end} dari {rows} data"
    }
    });
</script>
@endsection