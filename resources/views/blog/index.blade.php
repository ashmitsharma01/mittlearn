@extends('admin.layouts.master')

@section('content')

<section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Blogs</h5>
             <table class="table datatable">
                <thead>
                    <tr>
                        <th>S.No</th>
                      <th>
                        <b>Title</b>
                      </th>
                      <th>Meta-Title</th>
                      <th>Meta-Tag</th>
                      <th>Meta-Description</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody >
                    @foreach($data as $data)
                    <tr >    
                      <td>{{$data->id}}</td>
                      <td>{{$data->title}}</td>
                      <td>{{$data->meta_title}}</td>
                      <td>{{$data->meta_tag}}</td>
                      <td>{{$data->meta_description}}</td> 
                      <td>
                        <a href="/admin/blog/edit/{{$data->id}}">Edit</a>              
                        <a href="/admin/blog/delete/{{$data->id}}">Delete</a>
                    </td>              
                    </tr>
                @endforeach
                </tbody>
            </table>

          </div>
        </div>

      </div>
    </div>
  </section>
 
{{-- <main id="main" class="main">

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Datatables</h5>
              <table class="table ">
                <thead>
                  <tr>
                      <th>S.No</th>
                    <th>
                      <b>data.title</b>
                    </th>
                    <th>Meta-Title</th>
                    <th>Meta-Tag</th>
                    <th>Meta-Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody >
                    @foreach($data as $data)
                    <tr >    
                      <td>{{$data->id}}</td>
                      <td>{{$data->title}}</td>
                      <td>{{$data->meta_title}}</td>
                      <td>{{$data->meta_tag}}</td>
                      <td>{{$data->meta_description}}</td> 
                      <td>
                        <a href="/admin/blog/edit/{{$data->id}}">Edit</a>              
                        <a href="/admin/blog/delete">Delete</a>
                    </td>              
                    </tr>
                @endforeach
                </tbody>
              </table>

            </div>
          </div>

        </div>
      </div>
    </section> --}}

  




      @endsection
