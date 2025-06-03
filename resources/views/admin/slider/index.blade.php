@extends('admin.layout.app')

@section('content')
<div class="main-wrapper">
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid h-100">
            <div class="row h-100">
                <div class="col-12 h-100">
                    <!-- Card -->
                    <div class="card h-100">
                        <!-- File Upload Heading -->
                        <div id="file-drop-area-wrappper" class="p-4">
                            <h4 class="font-20 mb-30">Update Slider Image</h4>

                            <!-- Show success message -->
                            @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <!-- Dropzone Styled Upload Form -->
                            <form action="{{ route('slider.update') }}" method="POST" enctype="multipart/form-data" class="dropzone style--two" id="slider-dropzone">
                                @csrf
                                <div class="d-flex justify-content-center flex-column align-items-center align-self-center" data-dz-message>
                                    <div class="dz-message bold c2 font-20 mb-3">Click or Drop a file here to upload</div>
                                    <div class="upload-icon text-center" style="cursor: pointer;" onclick="document.getElementById('sliderImageInput').click();">
                                        <img src="{{ asset('demo/assets/img/svg/upload-down.svg') }}" alt="Upload" class="svg">
                                    </div>

                                    <!-- Hidden input -->
                                    <input type="file" id="sliderImageInput" name="image" class="form-control d-none" onchange="handleFileChange(this)">
                                    <div id="fileName" class="mt-2 text-muted"></div>

                                    <!-- <input type="file" name="image" class="form-control mt-3" style="width: 300px;"> -->

                                    <button type="submit" class="btn btn-primary mt-3">Update Slider</button>
                                </div>
                            </form>

                            <!-- Show current slider image -->
                            @if($slider && $slider->image)
                            <div class="mt-4 text-center">
                                <p>Current Slider Image:</p>
                                <img src="{{ asset($slider->image) }}" alt="Slider Image" width="300">
                            </div>
                            @endif
                        </div>
                        <!-- End Upload Section -->
                    </div>
                    <!-- End Card -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->
</div>



<script>
    function handleFileChange(input) {
        const fileName = input.files[0]?.name || '';
        document.getElementById('fileName').textContent = fileName;
    }
</script>

@endsection