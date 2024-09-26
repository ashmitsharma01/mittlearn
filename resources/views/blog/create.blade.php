@extends('admin.layouts.master')

@section('content')

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Blog</h5>

          <form action="/admin/blog/store" method="post">
            @csrf
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Title</label>
              <div class="col-sm-10">
                <input type="text" name="title" class="form-control">
              </div>
            </div>
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Meta Title</label>
              <div class="col-sm-10">
                <input type="text" name="meta_title" class="form-control">
              </div>
            </div>
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Meta Tag</label>
              <div class="col-sm-10">
                <input type="text" name="meta_tag" class="form-control">
              </div>
            </div>
            <div class="row mb-3">
              <label for="inputText" class="col-sm-2 col-form-label">Meta Description</label>
              <div class="col-sm-10">
                <input type="text" name="meta_description"  class="form-control">
              </div>
            </div>
            <div class="row mb-3">
              <label for="inputPassword" class="col-sm-2 col-form-label">Description</label>
              <div class="col-sm-10">
                <textarea class="form-control" name="description" style="height: 100px"></textarea>
              </div>
            </div>
            <div class="row mb-3">
             
              <div class="col-sm-10">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </div>

          </form>

        </div>
      </div>

    </div>

    
  </div>
</section>

@endsection
