<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <div class="bg-dark py-3">
        <h3 class="text-white text-center">Task Manager</h3>
    </div>

    <div class="container">
        <div class="row justify-content-center mt-4">
            <div class="col-md-10 d-flex justify-content-end">
                <a href="{{ route('dashboard') }}" class="btn btn-dark">Back</a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-lg my-4">
                    <div class="card-header bg-dark">
                        <h3 class="text-white">Edit Task</h3>
                    </div>
                    <form enctype="multipart/form-data" action="{{ route('admin.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            
                            <!-- Name Field -->
                            <div class="mb-3">
                                <label class="form-label h5">Name</label>
                                <input 
                                    value="{{ old('name', $user->name) }}" 
                                    type="text" 
                                    name="name" 
                                    class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                    placeholder="Name">
                                @error('name')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="mb-3">
                                <label class="form-label h5">Email</label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    value="{{ old('email', $user->email) }}" 
                                    placeholder="Email">
                                @error('email')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Optional Image Upload -->
                            {{-- 
                            <div class="mb-3">
                                <label class="form-label h5">Image</label>
                                <input type="file" name="image" class="form-control form-control-lg">
                                @if ($user->image)
                                    <img class="w-50 my-3" src="{{ asset('uploads/users/' . $user->image) }}" alt="Current Image">
                                @endif
                            </div>
                            --}}

                            <!-- Due Date Field -->
                            <div class="mb-3">
                                <label class="form-label h5">Due Date</label>
                                <input class="form-control form-control-lg @error('usertype') is-invalid @enderror" type="text" name="usertype" value="{{ old('usertype', $user->usertype) }}" placeholder="Due Date">
                                @error('usertype')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-lg btn-primary" type="submit">Update</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

  </body>
</html>
