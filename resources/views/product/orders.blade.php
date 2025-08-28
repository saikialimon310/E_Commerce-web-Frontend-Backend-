@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Orders</div>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>name</th>
                        <th>location</th>
                        <th>product Name</th>
                        <th>Location</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $key => $value)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $value->users->name }}</td>
                            <td>{{ $value->location }}</td>
                            <td>{{ $value->product->product_name }}</td>
                            <td>{{ $value->location }}</td>
                            <td>{{ $value->product_quantity }}</td>
                            <td>{{ $value->total_price }}</td>
                            <td>{{ $value->status }}</td>
                            <td>
                                @if($status == 'new')
                                    <a href="{{ route('admin-confirm',['id'=>Crypt::encrypt($value->id),'status'=>'Confirmed']) }}" class="btn btn-primary btn-xs">Confirm</a>
                                @endif
                                @if($status == 'new' || $status == 'confirmed')
                                <a href="{{ route('admin-confirm',['id'=>Crypt::encrypt($value->id),'status'=>'Rejected']) }}" class="btn btn-danger btn-xs">Reject</a>
                                @endif
                                @if($status == 'confirmed')
                                <a href="{{ route('admin-confirm',['id'=>Crypt::encrypt($value->id),'status'=>'Delevered']) }}" class="btn btn-success btn-xs">Delevered</a>
                                @endif

                                @if($status == 'Delevered')
                                <a href="{{ route('admin-confirm',['id'=>Crypt::encrypt($value->id),'status'=>'completed']) }}" class="btn btn-success btn-xs">Completed</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
