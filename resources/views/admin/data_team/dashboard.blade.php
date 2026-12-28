@extends('layouts.admin-base')

@section('title', 'Data Team Dashboard')

@section('content')

    <div class="row">
        <div class="col">
            <h4 class="font-weight-light text-info">Data Team Dashboard - Successful Payments Only</h4>
            <hr/>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Invoices (Paid)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_invoices }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Revenue (Paid)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($total_revenue, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Average Revenue (Paid)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">${{ number_format($avg_revenue, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col">
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i>
                <strong>Note:</strong> This dashboard shows only successful payments. All other financial data (unpaid invoices, pending payments) is hidden.
            </div>
        </div>
    </div>

@endsection
