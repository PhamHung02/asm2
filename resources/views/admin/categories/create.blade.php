 @extends('layouts.admin')

 @section('content')
  <h2>Create Category</h2>
  <form action="{{ route('admin.categories.store') }}" method="POST">
  @csrf
  <div class="form-group">
  <label for="name">Name:</label>
  <input type="text" name="name" id="name" class="form-control">
  </div>
  <button type="submit" class="btn btn-primary">Create</button>
  </form>
 @endsection
