@extends('admin.layout.app')

@section('content')
<div class="container" style="margin: 150px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Website Maintenance Settings</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.maintenance.update') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Start Time (IST)</label>
                            <input type="datetime-local" name="start_time" class="form-control"
                                value="{{ $setting->start_time ? \Carbon\Carbon::parse($setting->start_time)->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">End Time (IST)</label>
                            <input type="datetime-local" name="end_time" class="form-control"
                                value="{{ $setting->end_time ? \Carbon\Carbon::parse($setting->end_time)->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">Save Settings</button>
                        </div>
                    </form>
                </div>

                
            </div>
        </div>
    </div>
</div>


@endsection
