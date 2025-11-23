@extends('layouts.app')


@section('content')
<div class="container">
<h3>Data Curah Hujan</h3>


<table class="table">
<thead>
<tr>
<th>ID</th>
<th>PT</th>
<th>Tanggal</th>
<th>Estate</th>
<th>Divisi</th>
<th>Nilai (mm)</th>
</tr>
</thead>
<tbody>
@foreach($data as $row)
<tr>
<td>{{ $row->id }}</td>
<td>{{ $row->pt }}</td>
<td>{{ $row->dates->format('d-m-Y') }}</td>
<td>{{ $row->estate }}</td>
<td>{{ $row->divisi }}</td>
<td>{{ $row->ch }}</td>
</tr>
@endforeach
</tbody>
</table>


{{ $data->links() }}
</div>
@endsection