@extends('admin.layout.app')

@section('content')

<div class="main-wrapper">
    <!-- Main Content -->
    <div class="main-content d-flex flex-column flex-md-row">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Card -->
                    <div class="card bg-transparent">
                        <!-- Contact Header -->
                        <div class="contact-header d-flex align-items-sm-center media flex-column flex-sm-row bg-white mb-30">
                            <div class="contact-header-left media-body d-flex align-items-center mr-4">
                                <!-- Add New Contact Btn -->
                                    <div class="add-new-contact mr-20" style="    background: #e9e7ff;padding: 12px;border-radius: 20px;">
                     
                                    <a href="#" data-toggle="modal" data-target="#contactAddModal">
                                      Add Role <i class="icofont-ui-add ml-2"></i>
                                             
                                    </a>
                                </div>
                                <!-- End Add New Contact Btn -->


                            </div>

                            <div class="contact-header-right d-flex align-items-center justify-content-end mt-3 mt-sm-0">
                                <!-- Grid -->
                                <div class="grid">
                                    <a href="contact-grid.html"><img src="../../../assets/img/svg/grid-icon.svg" alt="" class="svg"></a>
                                </div>
                                <!-- End Grid -->

                                <!-- Starred -->
                                <div class="star">
                                    <a href="#"><img src="../../../assets/img/svg/star.svg" alt="" class="svg"></a>
                                </div>
                                <!-- End Starred -->

                                <!-- Delete Mail -->
                                <div class="contact-header-right d-flex align-items-center justify-content-end mt-3 mt-sm-0">
                                    @if ($rolePermission && $rolePermission->can_delete)
                                    <form id="restoreSelectedForm" action="{{ route('role.restore.selected') }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Restore Selected">
                                            <i class="material-icons">backup</i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                                <!-- Pagination -->
                                <div class="pagination style--two d-flex flex-column align-items-center ml-n2">
                                    <ul class="list-inline d-inline-flex align-items-center">
                                        <li><a href="#">
                                                <img src="../../../assets/img/svg/left-angle.svg" alt="" class="svg">
                                            </a></li>
                                        <li><a href="#" class="current">
                                                <img src="../../../assets/img/svg/right-angle.svg" alt="" class="svg">
                                            </a></li>
                                    </ul>
                                </div>
                                <!-- End Pagination -->
                            </div>
                        </div>
                        <!-- End Contact Header -->


                        <div class="table-responsive">
                            <!-- Invoice List Table -->



                            <table class="contact-list-table text-nowrap bg-white">

                                <thead>
                                    <tr>
                                        @if ($roles->where('deleted_at', '!=', null)->count() > 0)
                                        <th>Select Restore Data</th>
                                        @endif
                                        <th>Id </th>
                                        <th>Name </th>

                                        @if ($rolePermission && $rolePermission->can_edit || $rolePermission && $rolePermission->can_delete)
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                    <tr>
                                        @if ($role->trashed())
                                        <td>
                                            <input type="checkbox" name="selected_role[]" form="restoreSelectedForm" value="{{ $role->id }}">
                                        </td>
                                        @elseif ($roles->where('deleted_at', '!=', null)->count() > 0)
                                        <td></td>
                                        @endif
                                        @if ($rolePermission && $rolePermission->can_view)
                                        <td>{{ $role->id }}</td>
                                        <td>{{ $role->name }}</td>
                                        @endif
                                        <td class="actions">
                                            @if ($role->trashed())
                                            @if ($rolePermission && $rolePermission->can_delete)
                                            <form action="{{ route('role.restore', $role->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <button type="submit" title="Restore">
                                                    <i class="material-icons">restore</i>
                                                </button>
                                            </form>
                                            @endif
                                            @else
                                            @if ($rolePermission && $rolePermission->can_edit)
                                            <span class="contact-edit" data-toggle="modal" data-target="#contactEditModal{{ $role->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>
                                            @endif

                                            @if ($rolePermission && $rolePermission->can_delete)
                                            <form action="{{ route('admin.role.delete', $role->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete">
                                                    <img src="{{ asset('demo/assets/img/svg/c-close.svg') }}" alt="Delete" class="svg">
                                                </button>
                                            </form>
                                            @endif
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Contact Edit PopUp (inside foreach loop) -->
                                    <div id="contactEditModal{{ $role->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <form action="{{ route('admin.role.update', $role->id ) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="contact-account-setting media-body">
                                                            <h4 class="mb-4">Edit Role</h4>
                                                            <div class="mb-4">
                                                                <label class="bold black mb-2">Name</label>
                                                                <input type="text" name="name" class="theme-input-style" value="{{ $role->name }}" required>
                                                            </div>
                                                            <div class="form-element color-options">
                                                                <div class="row">
                                                                    @foreach ($modules as $module)
                                                                    @php
                                                                    $modulePermission = $allRolePermissions[$role->id][$module] ?? null;
                                                                    @endphp

                                                                    <div class="col-lg-3 col-sm-6 mb-30 mb-lg-0">
                                                                        <h6 class="text_color mb-3 pt-1">{{ ucfirst($module) }}</h6>

                                                                        <div class="d-flex align-items-center mb-3">
                                                                            <label class="custom-checkbox brand position-relative mr-2">
                                                                                <input type="checkbox" name="permissions[{{ $module }}][can_view]"
                                                                                    {{ $modulePermission && $modulePermission->can_view ? 'checked' : '' }}>
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                            <label>Can View</label>
                                                                        </div>

                                                                        <div class="d-flex align-items-center mb-3">
                                                                            <label class="custom-checkbox success position-relative mr-2">
                                                                                <input type="checkbox" name="permissions[{{ $module }}][can_create]"
                                                                                    {{ $modulePermission && $modulePermission->can_create ? 'checked' : '' }}>
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                            <label>Can Add</label>
                                                                        </div>

                                                                        <div class="d-flex align-items-center mb-3">
                                                                            <label class="custom-checkbox brand position-relative mr-2">
                                                                                <input type="checkbox" name="permissions[{{ $module }}][can_edit]"
                                                                                    {{ $modulePermission && $modulePermission->can_edit ? 'checked' : '' }}>
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                            <label>Can Edit</label>
                                                                        </div>

                                                                        <div class="d-flex align-items-center mb-1">
                                                                            <label class="custom-checkbox danger position-relative mr-2">
                                                                                <input type="checkbox" name="permissions[{{ $module }}][can_delete]"
                                                                                    {{ $modulePermission && $modulePermission->can_delete ? 'checked' : '' }}>
                                                                                <span class="checkmark"></span>
                                                                            </label>
                                                                            <label>Can Delete</label>
                                                                        </div>
                                                                    </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div>
                                                            <button type="submit" class="btn mr-4">Save Changes</button>
                                                            <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                                        </div>
                                                </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                        </div>

                        <!-- End Modal -->
                        @endforeach

                        </tbody>


                        </table>
                        <!-- End Invoice List Table -->
                    </div>
                </div>
                <!-- End Card -->
                @if ($rolePermission && $rolePermission->can_create)
                <!-- Contact Add New PopUp -->
                <div id="contactAddModal" class="modal fade">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <!-- Modal Body -->
                            <div class="modal-body">
                                <form action="{{route('admin.role.store')}}" method="POST">
                                    @csrf

                                    <div class="contact-account-setting media-body">
                                        <h4 class="mb-4">Add Role</h4>

                                        <div class="mb-4">
                                            <label class="bold black mb-2" for="as_name">Name</label>
                                            <input type="text" name="name" id="as_name" class="theme-input-style" placeholder="Type Here">
                                        </div>

                                        <!-- @foreach ($modules as $module)
                                            <h3>{{ ucfirst($module) }}</h3>
                                            <label><input type="checkbox" name="permissions[{{ $module }}][can_view]"> Can View</label><br>
                                            <label><input type="checkbox" name="permissions[{{ $module }}][can_create]"> Can Add</label><br>
                                            <label><input type="checkbox" name="permissions[{{ $module }}][can_edit]"> Can Edit</label><br>
                                            <label><input type="checkbox" name="permissions[{{ $module }}][can_delete]"> Can Delete</label><br>
                                            @endforeach -->

                                        <div class="form-element color-options">
                                            <div class="row">
                                                @foreach ($modules as $module)
                                                <div class="col-lg-3 col-sm-6 mb-30 mb-lg-0">
                                                    <h6 class="text_color mb-3 pt-1">{{ ucfirst($module) }} </h6>

                                                    <form action="#" class="pt-1">
                                                        {{-- View Permission --}}
                                                        <div class="d-flex align-items-center mb-3">
                                                            <label class="custom-checkbox brand position-relative mr-2">
                                                                <input type="checkbox" name="permissions[{{ $module }}][can_view]">
                                                                <span class="checkmark"></span>
                                                            </label>
                                                            <label>Can View</label>
                                                        </div>

                                                        {{-- Create Permission --}}
                                                        <div class="d-flex align-items-center mb-3">
                                                            <label class="custom-checkbox success position-relative mr-2">
                                                                <input type="checkbox" name="permissions[{{ $module }}][can_create]">
                                                                <span class="checkmark"></span>
                                                            </label>
                                                            <label>Can Add</label>
                                                        </div>

                                                        {{-- Edit Permission --}}
                                                        <div class="d-flex align-items-center mb-3">
                                                            <label class="custom-checkbox brand position-relative mr-2">
                                                                <input type="checkbox" name="permissions[{{ $module }}][can_edit]">
                                                                <span class="checkmark"></span>
                                                            </label>
                                                            <label>Can Edit</label>
                                                        </div>

                                                        {{-- Delete Permission --}}
                                                        <div class="d-flex align-items-center mb-1">
                                                            <label class="custom-checkbox danger position-relative mr-2">
                                                                <input type="checkbox" name="permissions[{{ $module }}][can_delete]">
                                                                <span class="checkmark"></span>
                                                            </label>
                                                            <label>Can Delete</label>
                                                        </div>
                                                    </form>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="">
                                            <button type="submit" class="btn mr-4">Save Changes</button>
                                            <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                        </div>
                                    </div>
                                </form>


                            </div>
                            <!-- End Modal Body -->
                        </div>
                    </div>
                </div>
                <!-- End Contact Add New PopUp -->
                @endif
            </div>
        </div>
    </div>
</div>
</div>
<!-- End Main Content -->

@endsection