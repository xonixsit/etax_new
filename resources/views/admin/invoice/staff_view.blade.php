@extends('layouts.auth-base')

@section('title', 'Invoice')

@section('content')
    <div class="container">
        <div class="row pb-5">
            <div class="col-12">
                <h3 class="font-weight-light pb-5">Invoice Details</h3>

                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Restricted Access:</strong> You are viewing a limited invoice view. Contact your administrator for full invoice details.
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="50">Serial</th>
                            <th>Invoice Item</th>
                            <th>Price</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($invoiceItems as $item)
                            <tr>
                                <td>{{$loop->index +1 }}</td>
                                <td>{{ $item->title }}</td>
                                <td>***</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="2" class="text-right">Total</td>
                            <td>***</td>
                        </tfoot>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center">
                    @if($invoice->payment_status == 0)
                        <div class="text-center">
                            <div class="alert alert-warning">
                                <strong>Payment Status:</strong> Pending
                            </div>
                        </div>
                    @else
                        <div class="text-center">
                            <div class="alert alert-success">
                                <strong>Payment Status:</strong> Paid
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
