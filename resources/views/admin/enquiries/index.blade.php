@extends('admin.layouts.master')

@section('content')
    <div class="pagetitle">
        <h1>Contact Enquiries</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Home</li>
                <li class="breadcrumb-item active">Enquiries</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="card-title">All Enquiries</div>
                            </div>
                        </div>
                        <hr class="form-divider">
                        <div class="table-responsive tbleDiv ">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th><b>Name</b></th>
                                        <th><b>Email</b></th>
                                        <th><b>Mobile</b></th>
                                        <th><b>Subject</b></th>
                                        <th><b>Submitted Date</b></th>
                                        <th><b>Replied Date</b></th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($enquiry as $item)
                                        {{-- {{dd($item)}} --}}
                                        <tr>
                                            <td>{{ $enquiry->currentPage() * $enquiry->perPage() - $enquiry->perPage() + $loop->iteration . '.' }}
                                            </td>
                                            <td>{{ $item->name }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>{{ $item->mobile_no }}</td>
                                            <td>{{ $item->subject }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') ?? 'N/A' }}
                                            <td>{{ isset($item->resolved_at) ? \Carbon\Carbon::parse($item->resolved_at)->format('d/m/Y') : 'Not Replied' }}
                                            </td>
                                            <td>
                                                @isPermission('enquiry.view')
                                                    <a class="btn btn-sm btn-info"
                                                        href="{{ route('enquiry.view', $item->id) }}"><i
                                                            class="fa fa-eye"></i></a>
                                                @endisPermission
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-right text-right">
                            {!! $enquiry->links('pagination::bootstrap-4') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
