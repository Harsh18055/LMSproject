<?php

use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BilController;
use App\Http\Controllers\Democontoller;

use App\Http\Controllers\FormController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\EduUserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SectionController;

use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EduAdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\MaintenanceController;

Route::middleware(['web','check.maintenance'])->group(function () {

    Route::view('register', 'website.register')->name('register');
    Route::post('edu-register', [EduUserController::class, 'store'])->name('eduuser.register');

    Route::view('login', 'website.login')->name('login');
    Route::post('login', [EduUserController::class, 'login'])->name('login.submit');

    Route::get('logout', [EduUserController::class, 'logout'])->name('logout');

});

Route::middleware(['prevent-back','check.maintenance'])->group(function () {
    Route::view('/', 'website.welcome')->name('welcome');
    Route::view('course', 'website.course')->name('course');
    Route::view('blog', 'website.blog')->name('blog');
    Route::view('contact', 'website.contact')->name('contact');
    Route::view('course-deatils', 'website.course-deatils')->name('course-deatils');
    Route::view('about', 'website.about')->name('about');
    Route::view('team', 'website.team')->name('team');
    Route::view('instructor', 'website.instructor')->name('instructor');
    Route::get('/', [WebsiteController::class, 'welcome'])->name('welcome');
    
});

    Route::get('/info', [WebsiteController::class, 'detectInfo'])->name('detectInfo');

Route::view('admin', 'admin.login')->name('admin');

Route::post('/admin', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');






Route::middleware([AdminAuth::class])->group(function () {
    // Route::view('dashboard', 'admin.dashboard')->name('dashboard');
    Route::get('/admin/users', [EduUserController::class, 'showAllUsers'])->name('admin.user');
    Route::post('/eduuser/stores', [EduUserController::class, 'store'])->name('eduuser.store');
    Route::put('/eduuser/update/{id}', [EduUserController::class, 'update'])->name('eduuser.update');
    Route::delete('/eduuser/delete/{id}', [EduUserController::class, 'destroy'])->name('eduuser.delete');

    Route::post('/eduuser/{id}/restore', [EduUserController::class, 'restore'])->name('user.restore');
    Route::post('/eduuser/restore-all', [EduUserController::class, 'restoreAll'])->name('user.restore.all');
    Route::post('/eduuser/restore-selected', [EduUserController::class, 'restoreSelected'])->name('user.restore.selected');





    // Route::view('category','admin.category.view')->name('admin.categories');
    Route::get('/category', [CategoryController::class, 'index'])->name('categories.view');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');

    Route::put('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('category.restore');
    Route::post('/categories/restore-all', [CategoryController::class, 'restoreAll'])->name('category.restore.all');
    Route::post('/category/restore-selected', [CategoryController::class, 'restoreSelected'])->name('category.restore.selected');

    Route::post('/categories/autosave', [CategoryController::class, 'autosave'])->name('categories.autosave');
    Route::delete('/categories/force-delete/{id}', [CategoryController::class, 'forceDelete'])->name('category.forceDelete');


    // EduAdmin routes
    Route::get('/admin/addadmin', [EduAdminController::class, 'index'])->name('admin.addadmin.view');
    Route::post('/admin/addadmin', [EduAdminController::class, 'store'])->name('admin.addadmin.store');
    Route::put('/admin/update/{id}', [EduAdminController::class, 'updates'])->name('admin.addadmin.update');
    Route::delete('/admin/delete/{id}', [EduAdminController::class, 'destroy'])->name('admin.addadmin.delete');
    Route::get('admin/updateStatus/{id}/{status}', [EduAdminController::class, 'updateStatus'])->name('admin.updateStatus');
    Route::post('/admin/{id}/restore', [EduAdminController::class, 'restore'])->name('admin.restore');
    Route::post('/admin/restore-all', [EduAdminController::class, 'restoreAll'])->name('admin.restore.all');
    Route::post('/admin/restore-selected', [EduAdminController::class, 'restoreSelected'])->name('admin.restore.selected');
    Route::get('/admin/profile', [EduAdminController::class, 'profile'])->name('admin.addadmin.profile');
    Route::post('/admin/profile/update', [EduAdminController::class, 'updateProfile'])->name('admin.addadmin.profile.update');


    Route::get('maintenance', [MaintenanceController::class, 'index'])->name('admin.maintenance');
    Route::post('maintenance', [MaintenanceController::class, 'update'])->name('admin.maintenance.update');
    



    Route::get('/admin/role', [RoleController::class, 'index'])->name('admin.role.view');
    Route::post('/admin/role', [RoleController::class, 'store'])->name('admin.role.store');
    Route::put('/admin/role/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
    Route::delete('/admin/role/delete/{id}', [RoleController::class, 'destroy'])->name('admin.role.delete');

    Route::post('/role/{id}/restore', [RoleController::class, 'restore'])->name('role.restore');
    Route::post('/role/restore-all', [RoleController::class, 'restoreAll'])->name('role.restore.all');
    Route::post('/role/restore-selected', [RoleController::class, 'restoreSelected'])->name('role.restore.selected');



    Route::get('/leads', [LeadController::class, 'index'])->name('leads.view');
    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
    Route::put('/leads/update/{id}', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/delete/{id}', [LeadController::class, 'destroy'])->name('leads.delete');
    Route::put('/leads/update-status/{id}', [LeadController::class, 'updateStatus'])->name('leads.update.status');
    Route::get('/leads/lead', [LeadController::class, 'showLeads'])->name('leads.lead');
    Route::get('/leads/confirm', [LeadController::class, 'showConfirmLeads'])->name('leads.confirm');
    Route::get('/leads/complete', [LeadController::class, 'showCompleteLeads'])->name('leads.complete');
    Route::get('/leads/reject', [LeadController::class, 'showRejectLeads'])->name('leads.reject');



    Route::post('/leads/{id}/restore', [LeadController::class, 'restore'])->name('leads.restore');
    Route::post('/leads/restore-all', [LeadController::class, 'restoreAll'])->name('leads.restore.all');
    Route::post('/leads/restore-selected', [LeadController::class, 'restoreSelected'])->name('leads.restore.selected');

    Route::view('profile', 'admin.profile.view')->name('admin.profile.view');


    Route::get('/products', [ProductController::class, 'index'])->name('products.view');
    Route::get('/products/manage', [ProductController::class, 'mange'])->name('products.manage');

    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/update/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/delete/{id}', [ProductController::class, 'destroy'])->name('products.delete');


    Route::get('/bil/details', [BilController::class, 'getLeadDetails'])->name('lead.details');
    Route::get('/bil', [BilController::class, 'index'])->name('bil.view');





    Route::get('/bilproof', [ProductController::class, 'view'])->name('bilproof.view');
    Route::get('/product-details', [ProductController::class, 'getProductByName'])->name('product.details');


    Route::post('bills', [ProductController::class, 'storebil'])->name('bills.store');
    Route::get('/generate-pdf/{billId}', [ProductController::class, 'generatePdf'])->name('generate-pdf');

    Route::delete('/bills/{id}', [BilController::class, 'destroy'])->name('bills.destroy');

    Route::put('/bills/{id}', [BilController::class, 'update'])->name('bills.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/slider', [SliderController::class, 'index'])->name('slider.index');
    Route::post('/admin/slider/update', [SliderController::class, 'update'])->name('slider.update');


    Route::get('/admin/page-builder', [SectionController::class, 'index'])->name('admin.page-builder');
    Route::post('/admin/page-builder/save', [SectionController::class, 'save'])->name('admin.page-builder.save');

Route::post('/admin/page-builder/save/{page}', [SectionController::class, 'update'])->name('admin.page-builder.save.update');




    Route::get('/form', [FormController::class, 'index'])->name('form.index');
    Route::post('/form-submit', [FormController::class, 'store'])->name('form.store');

});



