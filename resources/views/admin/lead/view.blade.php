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
                                      Add lead <i class="icofont-ui-add ml-2"></i>
                                             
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

                                <div class="contact-header-right d-flex align-items-center justify-content-end mt-3 mt-sm-0">
                                    @if ($leadPermission && $leadPermission->can_delete)
                                    <form id="restoreSelectedForm" action="{{ route('leads.restore.selected') }}" method="POST">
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
                                        @if ($leads->where('deleted_at', '!=', null)->count() > 0)
                                        <th>Select Restore Data</th>
                                        @endif
                                        <th>ID</th>
                                        <th>Email</th>
                                        <th>Business Name</th>
                                        <th>Owner Name</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        @if ($leadPermission && $leadPermission->can_edit || $leadPermission && $leadPermission->can_delete)
                                        <th>Actions</th>
                                        @endif

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leads as $lead)

                                    <tr>
                                        @if ($lead->trashed())
                                        <td>
                                            <input type="checkbox" name="selected_lead[]" form="restoreSelectedForm" value="{{ $lead->id }}">
                                        </td>
                                        @elseif ($leads->where('deleted_at', '!=', null)->count() > 0)
                                        <td></td>
                                        @endif
                                        @if ($leadPermission && $leadPermission->can_view)
                                        <td>{{ $lead->id }}</td>
                                        <td>{{ $lead->email }}</td>
                                        <td>{{ $lead->business_name }}</td>
                                        <td>{{ $lead->owner_name }}</td>
                                        <td>{{ $lead->phone }}</td>
                                        <td>
                                            {{ ucfirst($lead->status) }}
                                            <span class="ml-2" data-toggle="modal" data-target="#statusEditModal{{ $lead->id }}" style="cursor:pointer;">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="Edit" class="svg" title="Edit Status">
                                            </span>
                                        </td>

                                        @endif




                                        <td class="actions">
                                            @if ($lead->trashed())
                                            @if ($leadPermission && $leadPermission->can_delete)
                                            <form action="{{ route('leads.restore', $lead->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <button type="submit" title="Restore">
                                                    <i class="material-icons">restore</i>
                                                </button>
                                            </form>
                                            @endif
                                            @else
                                            @if ($leadPermission && $leadPermission->can_edit)
                                            <span class="contact-edit" data-toggle="modal" data-target="#contactEditModal{{ $lead->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>
                                            @endif

                                            @if ($leadPermission && $leadPermission->can_delete)
                                            <form action="{{ route('leads.delete', $lead->id) }}" method="POST" style="display: inline-block;">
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

                                    <!-- Modal for Each Admin -->
                                    <div id="contactEditModal{{ $lead->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="media flex-column flex-sm-row">


                                                            <div class="contact-account-setting media-body">
                                                                <h4 class="mb-4">Edit Lead Information</h4>


                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Email</label>
                                                                    <input type="email" name="email" class="theme-input-style" value="{{ $lead->email }}" required>
                                                                </div>


                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Business Name</label>
                                                                    <input type="text" name="business_name" class="theme-input-style" value="{{ $lead->business_name }}" required>
                                                                </div>


                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Owner Name</label>
                                                                    <input type="text" name="owner_name" class="theme-input-style" value="{{ $lead->owner_name }}" required>
                                                                </div>


                                                                <div class="mb-4">
                                                                    <label class="bold black mb-2">Phone</label>
                                                                    <input type="text" name="phone" class="theme-input-style" value="{{ $lead->phone }}" required>
                                                                </div>


                                                                <!-- <div class="mb-4">
                                                                    <label class="bold black mb-2" for="status">Status</label>
                                                                    <select name="status" class="theme-input-style" required>
                                                                        <option value="lead" {{ $lead->status == 'lead' ? 'selected' : '' }}>Lead</option>
                                                                        <option value="confirm" {{ $lead->status == 'confirm' ? 'selected' : '' }}>Confirm</option>
                                                                        <option value="complete" {{ $lead->status == 'complete' ? 'selected' : '' }}>Complete</option>
                                                                        <option value="reject" {{ $lead->status == 'reject' ? 'selected' : '' }}>Reject</option>
                                                                    </select>
                                                                </div> -->


                                                                <div>
                                                                    <button type="submit" class="btn mr-4">Save Changes</button>
                                                                    <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Status Edit Modal -->
                                    <div id="statusEditModal{{ $lead->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <form action="{{ route('leads.update.status', $lead->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <h4 class="mb-4">Update Lead Status</h4>

                                                        <div class="mb-4">
                                                            <label class="bold black mb-2">Status</label>
                                                            <select name="status" class="theme-input-style" required>
                                                                <option value="lead" {{ $lead->status == 'lead' ? 'selected' : '' }}>Lead</option>
                                                                <option value="confirm" {{ $lead->status == 'confirm' ? 'selected' : '' }}>Confirm</option>
                                                                <option value="complete" {{ $lead->status == 'complete' ? 'selected' : '' }}>Complete</option>
                                                                <option value="reject" {{ $lead->status == 'reject' ? 'selected' : '' }}>Reject</option>
                                                            </select>
                                                        </div>

                                                        <div>
                                                            <button type="submit" class="btn mr-4">Update</button>
                                                            <a href="#" class="cancel font-14 bold" data-dismiss="modal">Cancel</a>
                                                        </div>
                                                    </form>
                                                </div>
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



                    <!-- Contact Add New PopUp -->
                    <div id="contactAddModal" class="modal fade">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-body">
                                    <form action="{{ route('leads.store') }}" method="POST">
                                        @csrf

                                        <div class="contact-account-setting media-body">
                                            <h4 class="mb-4">Add Lead Settings</h4>


                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="email">Email</label>
                                                <input type="email" name="email" id="email" class="theme-input-style" placeholder="Type Here" required>
                                            </div>


                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="business_name">Business Name</label>
                                                <input type="text" name="business_name" id="business_name" class="theme-input-style" placeholder="Type Here" required>
                                            </div>


                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="owner_name">Owner Name</label>
                                                <input type="text" name="owner_name" id="owner_name" class="theme-input-style" placeholder="Type Here" required>
                                            </div>


                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="phone">Phone</label>
                                                <input type="text" name="phone" id="phone" class="theme-input-style" placeholder="Type Here" required>
                                            </div>


                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="status">Status</label>
                                                <select name="status" id="status" class="theme-input-style" required>
                                                    <option value="lead">Lead</option>
                                                    <option value="confirm">Confirm</option>
                                                    <option value="complete">Complete</option>
                                                    <option value="reject">Reject</option>
                                                </select>
                                            </div>

                                            <div>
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


                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Main Content -->

@endsection