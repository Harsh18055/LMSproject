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
                                      Add User <i class="icofont-ui-add ml-2"></i>
                                             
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
                                    @if ($userPermission && $userPermission->can_delete)
                                    <form id="restoreSelectedForm" action="{{ route('user.restore.selected') }}" method="POST">
                                        @csrf
                                        <button type="submit" title="Restore Selected">
                                            <i class="material-icons">backup</i>
                                        </button>
                                    </form>
                                    @endif
                                </div>

                                <!-- End Delete Mail -->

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
                                        @if ($users->where('deleted_at', '!=', null)->count() > 0)
                                        <th>Select Restore Data</th>
                                        @endif
                                        <th>Id </th>
                                        <th>Username </th>
                                        <th>Email </th>
                                        @if ($userPermission && $userPermission->can_edit || $userPermission && $userPermission->can_delete)
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                    <tr>
                                        @if ($user->trashed())
                                        <td>
                                            <input type="checkbox" name="selected_users[]" form="restoreSelectedForm" value="{{ $user->id }}">
                                        </td>
                                        @elseif ($users->where('deleted_at', '!=', null)->count() > 0)
                                        <td></td>
                                        @endif
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td class="actions">
                                            @if ($user->trashed())
                                            @if ($userPermission && $userPermission->can_delete)
                                            <form action="{{ route('user.restore', $user->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <button type="submit" title="Restore">
                                                    <i class="material-icons">restore</i>
                                                </button>
                                            </form>
                                            @endif
                                            @else
                                            @if ($userPermission && $userPermission->can_edit)
                                            <span class="contact-edit" data-toggle="modal" data-target="#contactEditModal{{ $user->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>
                                            @endif

                                            @if ($userPermission && $userPermission->can_delete)
                                            <form action="{{ route('eduuser.delete', $user->id) }}" method="POST" style="display: inline-block;">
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

                                    <!-- User Edit Modal (unique for each user) -->
                                    <div id="contactEditModal{{ $user->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <!-- Modal Body -->
                                                <div class="modal-body">
                                                    <form action="{{ route('eduuser.update', $user->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="media flex-column flex-sm-row">
                                                            <div class="modal-upload-avatar mr-0 mr-sm-3 mr-md-5 mb-5 mb-sm-0">
                                                                <!-- Optional avatar logic -->
                                                            </div>

                                                            <div class="contact-account-setting media-body">
                                                                <h4 class="mb-4">User Settings</h4>

                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">UserName</label>
                                                                    <input type="text" name="username" class="theme-input-style" value="{{ $user->username }}">
                                                                </div>

                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Email</label>
                                                                    <input type="email" name="email" class="theme-input-style" value="{{ $user->email }}">
                                                                </div>

                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Password</label>
                                                                    <input type="password" name="password" class="theme-input-style">
                                                                </div>

                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Confirm Password</label>
                                                                    <input type="password" name="password_confirmation" class="theme-input-style">
                                                                </div>

                                                                <div>
                                                                    <button type="submit" class="btn mr-4">Save Changes</button>
                                                                    <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                                <!-- End Modal Body -->
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach

                                </tbody>

                            </table>
                            <!-- End Invoice List Table -->
                        </div>
                    </div>
                    <!-- End Card -->
                    @if ($userPermission && $userPermission->can_create)
                    <!-- Contact Add New PopUp -->
                    <div id="contactAddModal" class="modal fade">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <form action="{{ route('eduuser.store') }}" method="POST">
                                        @csrf




                                        <div class="contact-account-setting media-body">

                                            <h4 class="mb-4">User Settings</h4>

                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="as_name">Name</label>
                                                <input type="text" name="username" id="as_name" class="theme-input-style" placeholder="Type Here" required>
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="as_email">Email</label>
                                                <input type="email" name="email" id="as_email" class="theme-input-style" placeholder="Type Here" required>
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="as_phone">Password</label>
                                                <input type="password" name="password" id="as_phone" class="theme-input-style" placeholder="Type Here" required>
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="as_age">Confirm Password</label>
                                                <input type="password" name="password_confirmation" id="as_age" class="theme-input-style" placeholder="Type Here" required>
                                            </div>




                                            <div class="">
                                                <button type="submit" class="btn mr-4">Save Changes</button>
                                                <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                            </div>

                                        </div>
                                </div>
                                </form>
                            </div>
                            <!-- End Modal Body -->
                        </div>
                    </div>
                    @endif
                </div>
                <!-- End Contact Add New PopUp -->

                <!-- Contact Edit PopUp -->

                <!-- End Contact Edit PopUp -->
            </div>
        </div>
    </div>
</div>
</div>
<!-- End Main Content -->

@endsection