@extends('admin.layout.app')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-6">
                <div class="form-element py-30 vertical-form mb-30">
                    <h4 class="font-20 mb-30">Profile Settings</h4>
                    <form action="{{ route('admin.addadmin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label class="font-14 bold mb-2">Your Name</label>
                            <input type="text" name="name" class="theme-input-style" placeholder="Type Your Name" value="{{ old('name', $admin->name) }}">
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-14 bold mb-2">Your Email</label>
                            <input type="email" name="email" class="theme-input-style" placeholder="Type Email Address" value="{{ old('email', $admin->email) }}">
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label class="font-14 bold mb-2">Profile Photo</label>
                            <input type="file" name="photo" class="theme-input-style">
                            @error('photo') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        @if ($admin->photo)
    <div class="form-group">
        <img src="{{ asset('storage/' . $admin->photo) }}" alt="Profile Photo" width="100">
    </div>
@endif

                        <div class="form-row">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn long">Update</button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection