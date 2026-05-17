@extends('layouts.app')

@section('body')
<div class="d-flex">
    <h1>list Produk</h1>
    <a href="{{ route('produk.create')}}" class="btn btn-primary"></a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Merek Produk</th>
            <th>Harga Produk</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($produks as $produk)
        <tr>
            <td>1</td>
            <td>{{ $produk['nama_produk'] }}</td>
            <td>{{ $produk['merek_produk'] }}</td>
            <td>{{ $produk['harga_produk'] }}</td>
            <td>
                <div class="btn-group" role="group" aria-label="Basic example">
                    <button type="button" class="btn btn-primary">Left</button>
                    <button type="button" class="btn btn-primary">Middle</button>
                    <button type="button" class="btn btn-primary">Right</button>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
