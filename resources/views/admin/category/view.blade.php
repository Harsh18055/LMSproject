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
                                <div class="add-new-contact mr-20" style="    background: #e9e7ff;
 
    padding: 12px;
    border-radius: 20px;">
                                    <a href="#" data-toggle="modal" data-target="#contactAddModal">
                                        Add Category <i class="icofont-ui-add ml-2"></i>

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
                                @if ($categoryPermission && $categoryPermission->can_delete)
                                <form id="restoreSelectedForm" action="{{ route('category.restore.selected') }}" method="POST">
                                    @csrf
                                    <button type="submit" title="Restore Selected">
                                        <i class="material-icons">backup</i>
                                    </button>
                                </form>
                                @endif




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

                                        @if ($categories->where('deleted_at', '!=', null)->count() > 0)
                                        <th>Select Restore Data</th>
                                        @endif
                                        <th>Id </th>
                                        <th>Name </th>
                                        <th>Image</th>
                                        @if ($categoryPermission && $categoryPermission->can_edit || $categoryPermission && $categoryPermission->can_delete)
                                        <th>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                    <tr>
                                        @if ($category->trashed())
                                        <td>
                                            <input type="checkbox" name="selected_categories[]" form="restoreSelectedForm" value="{{ $category->id }}">
                                        </td>
                                        @elseif ($categories->where('deleted_at', '!=', null)->count() > 0)
                                        {{-- Maintain column structure for non-trashed rows when at least one is trashed --}}
                                        <td></td>
                                        @endif
                                        @if ($categoryPermission && $categoryPermission->can_view)
                                        <td>{{ $category->id }}</td>
                                        <td>
                                            {{ $category->name }}
                                            @if($category->is_draft)
                                            <span class="badge badge-warning ml-2">Draft</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" alt="Category Image" style="height: 40px;">
                                            @else
                                            <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        @endif

                                        <td class="actions">
                                            @if ($category->trashed())
                                            <!-- Restore Button -->
                                            @if ($categoryPermission && $categoryPermission->can_delete)
                                            <form action="{{ route('category.restore', $category->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                <button type="submit" title="Restore">
                                                    <i class="material-icons">restore</i>
                                                </button>
                                            </form>
                                            <form action="{{ route('category.forceDelete', $category->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to permanently delete this category? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Permanent Delete">
                                                    <i class="material-icons">delete_forever</i>
                                                </button>
                                            </form>
                                            @endif
                                            @else
                                            <!-- Edit and Delete Buttons -->
                                            @if ($categoryPermission && $categoryPermission->can_edit)
                                            <span class="eduadmin-edit" data-toggle="modal" data-target="#contactEditModal{{ $category->id }}">
                                                <img src="{{ asset('demo/assets/img/svg/c-edit.svg') }}" alt="" class="svg">
                                            </span>
                                            @endif

                                            @if ($categoryPermission && $categoryPermission->can_delete)
                                            <form action="{{ route('category.delete', $category->id) }}" method="POST" style="display: inline-block;">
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

                                    <!-- Edit Modal for This Category -->
                                    <div id="contactEditModal{{ $category->id }}" class="modal fade">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <!-- Modal Body -->
                                                <div class="modal-body">
                                                    <form action="{{ route('category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="contact-account-setting media-body">
                                                            <h4 class="mb-4">Edit Category</h4>

                                                            <div class="mb-4">
                                                                <label class="bold black mb-2">Name</label>
                                                                <input type="text" name="name" class="theme-input-style" value="{{ $category->name }}" required>
                                                            </div>


                                                            <div class="mb-4">
                                                                <label class="bold black mb-2">Image</label>
                                                                <input type="file" name="image" class="theme-input-style">
                                                                @if ($category->image)
                                                                <div class="mt-2">
                                                                    <img src="{{ asset('storage/' . $category->image) }}" alt="Category Image" style="height: 60px;">
                                                                </div>
                                                                @endif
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
                                    @endforeach

                                </tbody>


                            </table>
                            <!-- End Invoice List Table -->
                        </div>
                    </div>
                    <!-- End Card -->

                    <!-- Contact Add New PopUp -->
                    @if ($categoryPermission && $categoryPermission->can_create)
                    <div id="contactAddModal" class="modal fade">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- Modal Body -->
                                <div class="modal-body">
                                    <form id="addCategoryForm" action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">


                                        @csrf
                                        <div class="contact-account-setting media-body">
                                            <h4 class="mb-4">Add Category</h4>

                                            <div class="mb-4">
                                                <label class="bold black mb-2" for="as_name">Name</label>
                                                <input type="text" name="name" id="as_name" class="theme-input-style" placeholder="Type Here" required>
                                            </div>

                                            <div class="mb-4">
                                                <label class="bold black mb-2">Image</label>
                                                <input type="file" name="image" class="theme-input-style">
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
                    @endif
                    <!-- End Contact Add New PopUp -->


                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Main Content -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('contactAddModal');
        const nameInput = document.getElementById('as_name');
        const form = document.getElementById('addCategoryForm');

        // Get dynamic Save button (if $category is set)
        const saveBtn = document.getElementById('saveCategoryBtn{{ $category->id ?? "new" }}');

        let isManuallySubmitted = false;

        // ✅ Detect actual submit via Save button click
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                isManuallySubmitted = true;
            });
        }

        // ✅ Save draft if modal closes without submitting form
        $(modal).on('hidden.bs.modal', function() {
            setTimeout(() => {
                const name = nameInput.value.trim();
                if (!isManuallySubmitted && name) {
                    saveCategoryDraft(name);
                }
                isManuallySubmitted = false; // reset after modal closes
            }, 300); // wait for Bootstrap to close modal
        });



        function saveCategoryDraft(name) {
            fetch("{{ route('categories.autosave') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        name: name
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log("✅ Auto-saved draft:", data.category_id);
                })
                .catch(error => {
                    console.error("❌ Auto-save failed:", error);
                });
        }
    });
</script>








@endsection