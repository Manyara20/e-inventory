<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\products\ProductController;
use App\Http\Controllers\inventory\inventoryController;
use App\Http\Controllers\settings\settingsController;
use App\Http\Controllers\category\CategoryController;
use App\Http\Controllers\condition\ConditionController;
use App\Http\Controllers\section\SectionController;
use App\Http\Controllers\department\DepartmentController;
use App\Http\Controllers\directorate\DirectorateController;
use App\Http\Controllers\unit\UnitController;
use App\Http\Controllers\assign\AssignController;
use App\Http\Controllers\hierarchy\HierarchyController;
use App\Http\Controllers\transfer\TransferController;
use App\Http\Controllers\makes\DeviceMakeController;
use App\Http\Controllers\model\DeviceModelController;
use App\Http\Controllers\additionalfields\AdditionalFieldController;
use App\Http\Controllers\reports\ReportPanelController;
use App\Http\Controllers\reports\ReportsController;
use App\Http\Controllers\return\ReturnController;
use App\Http\Controllers\Trace\TraceController;
use App\Http\Controllers\file\FileController;
use App\Http\Controllers\lifecycle\ProductLifecycleController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\PermissionsController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\financial\FinancialYearController;
use App\Http\Controllers\software\SoftwareProductController;
use App\Http\Controllers\software\ProductSoftwareAssignmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    return redirect()->route('login');
});


// Route::get('/', function () {
//     return view('welcome');
// });

//Auth::routes();
Auth::routes(['register' => false]);


Route::group(['middleware' => ['auth']], function() {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    //Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
        //Admin controller
    Route::get('/ad/mi/n', [AdminController::class, 'index'])->name('admin');
        // users controller
    Route::resource('users', UserController::class);
        // users activate
    Route::post('/admin/users/{id}/activate', [UserController::class, 'activate'])->name('admin.users.activate');
    Route::post('/admin/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');
        // users deactivate
    Route::post('/admin/users/{id}/deactivate', [UserController::class, 'deactivate'])->name('admin.users.deactivate');
        //user activate and deactivate in bulk or muiltiple
    Route::post('/admin/users/bulk-action', [UserController::class, 'bulkAction'])->name('admin.users.bulkAction');
        //profile for user
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
       //setting for user
    Route::get('/settings', [UserController::class, 'settings'])->name('settings');
    Route::post('/settings', [UserController::class, 'updateSettings'])->name('settings.update');
        // avatar image 
    Route::get('/user/{id}/avatar', [UserController::class, 'getAvatarUrl'])->name('user.avatar');
    Route::get('/user/photo/{user_id}', [UserController::class, 'previewUserPhoto'])->name('user.photo.preview');
  

        // Role controller
    Route::resource('roles', RoleController::class);
        // Permissions controller
    Route::resource('permissions', PermissionsController::class);
    //inventory controller
    Route::get('/inve/in/dex', [inventoryController::class, 'index'])->name('inve/in/dex');
    //products controller
    Route::get('/pro/in/dex', [ProductController::class, 'index'])->name('pro/in/dex');
    Route::get('/pro/cre/ate', [ProductController::class, 'create'])->name('pro/cre/ate');
    Route::post('/pro/cre/ate', [ProductController::class, 'store'])->name('sto/re');
    // Route::get('/pro/ed/it/{product_id}', [ProductController::class, 'edit'])->name('pro/ed/it');
    // Route::post('/pro/ed/it/ent/{product_id}', [ProductController::class, 'update'])->name('/upd/ates/prop');
    Route::get('/products/edit/{product_id}', [ProductController::class, 'edit'])->name('products.edit');
    //Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::get('/filter/fetch', [ProductController::class, 'fetch'])->name('filter.fetch');
    Route::get('/status/fetch', [ProductController::class, 'statusfetch'])->name('status.fetch');
         // additional Items
    Route::get('/get-additional-fields', [ProductController::class, 'getAdditionalFields'])->name('getAdditionalFields');
         //category multiselect  select
    // In routes/web.php or routes/api.php
    Route::get('/api/categories', [ProductController::class, 'getCategories'])->name('categories.data');
    Route::get('/api/makes', [ProductController::class, 'getMakesByCategory'])->name('makes.data');
    Route::get('/api/models', [ProductController::class, 'getModelsByMake'])->name('models.data');  
    // edit category multiselect 
    Route::get('/fetch-makes', [ProductController::class, 'fetchMakes']);
    Route::get('/fetch-models', [ProductController::class, 'fetchModels']);
    // Route::post('/products/{product_id}/updateCondition', [ProductController::class, 'updateCondition'])->name('products.updateCondition');
    Route::post('/products/updateCondition', [ProductController::class, 'updateCondition'])->name('products.update_Condition');
    Route::post('/products/{product_id}/update-condition', [ProductController::class, 'updateProductCondition'])->name('products.updateCondition');



         // SECTION ROUTES 
    Route::get('/sect/in/dex', [SectionController::class, 'index'])->name('sect/in/dex');
    //Route::get('/section/in/dex', [SectionController::class, 'index'])->name('/section/in/dex');
    Route::post('/add/section', [SectionController::class, 'addSection'])->name('add.section');
    Route::get('/getSectionList', [SectionController::class, 'getSectionList'])->name('get.section.list');
    Route::post('/get/section/details', [SectionController::class, 'getSectionDetails'])->name('get.section.details');
    Route::post('/updateSectionDetails', [SectionController::class, 'updateSectionDetails'])->name('update.section.details');
    Route::post('/deleteSection', [SectionController::class, 'deleteSection'])->name('delete.section');
    Route::post('/delete/selected/section', [SectionController::class, 'deleteSelectedSection'])->name('delete.selected.section');

        //settings controller
    Route::get('/set/in/dex', [settingsController::class, 'index'])->name('set/in/dex');
        //category controller
    Route::get('/cat/gory', [categoryController::class, 'index'])->name('/cat/gory');
    Route::get('/cat/in/dex', [CategoryController::class, 'index'])->name('cat/in/dex');
    Route::post('/add/cat',[CategoryController::class,'addcategory'])->name('/add/cat');
    Route::get('/getcategoryList',[CategoryController::class, 'getcategoryList'])->name('get.category.List');
    Route::post('/get/category/Details',[CategoryController::class, 'getcategoryDetails'])->name('get.category.Details');
    Route::post('/updatecategoryDetails',[CategoryController::class, 'updatecategoryDetails'])->name('update.category.details');
    Route::post('/deletecategory',[CategoryController::class,'deletecategory'])->name('delete.category');
    Route::post('/delete/Selected/category',[CategoryController::class,'deleteSelectedcategory'])->name('delete.Selected.category');
          //Condition controller stat/in/dex
    Route::get('/cond/in/dex', [ConditionController::class, 'index'])->name('/cond/in/dex');
    //Route::get('/st/at/us', [ConditionController::class, 'index'])->name('st/at/us');
    Route::post('/add/stat',[ConditionController::class,'addstatus'])->name('/add/stat');
    Route::get('/getstatusList',[ConditionController::class, 'getstatusList'])->name('get.status.List');
    Route::post('/get/status/Details',[ConditionController::class, 'getstatusDetails'])->name('get.status.Details');
    Route::post('/updatestatusDetails',[ConditionController::class, 'updatestatusDetails'])->name('update.status.details');
    Route::post('/deletestatus',[ConditionController::class,'deletestatus'])->name('delete.status');
    Route::post('/delete/Selected/status',[ConditionController::class,'deleteSelectedstatus'])->name('delete.Selected.status');
            //department controller
    Route::get('/dep/in/dex', [DepartmentController::class, 'index'])->name('/dep/in/dex');
    Route::get('/d/e/p', [DepartmentController::class, 'index'])->name('d/e/p');
    Route::post('/add/dep',[DepartmentController::class,'adddep'])->name('/add/dep');
    Route::get('/getdepartmentList',[DepartmentController::class, 'getdepartmentList'])->name('get.department.List');
    Route::post('/get/dep/Details',[DepartmentController::class, 'getdepartmentDetails'])->name('get.department.Details');
    Route::post('/updatedepDetails',[DepartmentController::class, 'updatedepartmentDetails'])->name('update.department.details');
    Route::post('/deleteddep',[DepartmentController::class,'deletedepartment'])->name('delete.department');
    Route::post('/delete/Selected/dep',[DepartmentController::class,'deleteSelecteddepartment'])->name('delete.Selected.department');  
               //directorate controller
    Route::get('/dire/in/dex', [DirectorateController::class, 'index'])->name('/dire/in/dex');
    Route::get('/di/r/e', [DirectorateController::class, 'index'])->name('di/r/e');
    Route::post('/add/dire',[DirectorateController::class,'adddire'])->name('/add/dire');
    Route::get('/getdireList',[DirectorateController::class, 'getdirectorateList'])->name('get.directorate.List');
    Route::post('/get/dire/Details',[DirectorateController::class, 'getdirectorateDetails'])->name('get.directorate.Details');
    Route::post('/updatedireDetails',[DirectorateController::class, 'updatedirectorateDetails'])->name('update.directorate.details');
    Route::post('/deleteddire',[DirectorateController::class,'deletedirectorate'])->name('delete.directorate');
    Route::post('/delete/Selected/dire',[DirectorateController::class,'deleteSelecteddirectorate'])->name('delete.Selected.directorate');
                //units controller
    Route::get('/uni/in/dex', [UnitController::class, 'index'])->name('/uni/in/dex');
    Route::get('/u/n/i', [UnitController::class, 'index'])->name('u/n/i');
    Route::post('/add/uni',[UnitController::class,'adduni'])->name('/add/uni');
    Route::get('/getuniList',[UnitController::class, 'getunitList'])->name('get.unit.List');
    Route::post('/get/unit/Details',[UnitController::class, 'getunitDetails'])->name('get.unit.Details');
    Route::post('/updateunitDetails',[UnitController::class, 'updateunitDetails'])->name('update.unit.details');
    Route::post('/deletedunit',[UnitController::class,'deleteunit'])->name('delete.unit');
    Route::post('/delete/Selected/uni',[UnitController::class,'deleteSelectedunit'])->name('delete.Selected.unit');
                //hierarchy controller
    Route::get('/hie/in/dex', [HierarchyController::class, 'index'])->name('/hie/in/dex');
    Route::get('/h/i/e', [HierarchyController::class, 'index'])->name('h/i/e');
    Route::post('/add/hie',[HierarchyController::class,'addhie'])->name('/add/hie');
    Route::get('/gethieList',[HierarchyController::class, 'gethierarchyList'])->name('get.hierarchy.List');
    Route::post('/get/hierarchy/Details',[HierarchyController::class, 'gethierarchyDetails'])->name('get.hierarchy.Details');
    Route::post('/updatehierarchyDetails',[HierarchyController::class, 'updatehierarchyDetails'])->name('update.hierarchy.details');
    Route::post('/deletedhierarchy',[HierarchyController::class,'deletehierarchy'])->name('delete.hierarchy');
    Route::post('/delete/Selected/hie',[HierarchyController::class,'deleteSelectedhierarchy'])->name('delete.Selected.hierarchy');     
        //Assign controller
    Route::get('/ent/in/dex', [AssignController::class, 'index'])->name('ent/in/dex');
    Route::get('/ent/ed/it/{product_id}', [AssignController::class, 'create'])->name('ent/ed/it');
    Route::get('/filter/division', [AssignController::class, 'filterDivision'])->name('filter.division');
    Route::get('/region.fetch', [AssignController::class, 'regionfilter'])->name('region.fetch');
    Route::post('/add/div/{product_id}',[AssignController::class,'adddiv'])->name('/add/div');
    Route::get('/getdivList/{product_id}',[AssignController::class, 'getdivisionList'])->name('get.division.List');
    Route::post('/get/division/Details',[AssignController::class, 'getdivisionDetails'])->name('get.division.Details');
    Route::post('/deleteddivision',[AssignController::class,'deletedivision'])->name('delete.division');
    Route::post('/delete/Selected/div',[AssignController::class,'deleteSelecteddivision'])->name('delete.Selected.division');
    Route::post('/live-save/{product_id}', [AssignController::class, 'liveSaveData'])->name('live.save');
       //Transfer Controller
    Route::post('/updatetransferDetails/{product_id}',[TransferController::class, 'updatetransferDetails'])->name('update.transfer.details');
    Route::post('/approve-transfer',[TransferController::class, 'approveTransfer'])->name('approve.transfer');
    Route::post('/reject-transfer', [TransferController::class, 'rejectTransfer'])->name('reject.transfer');
    Route::post('/rejected-approve', [TransferController::class, 'approveRejected'])->name('rejected.approve');
        //Return Controller
    Route::post('/updatereturnDetails/{product_id}',[ReturnController::class, 'updatereturnDetails'])->name('update.return.details');
            //Make controller
    Route::get('/device/make', [DeviceMakeController::class, 'index'])->name('device.make');
    Route::post('/add/mak', [DeviceMakeController::class, 'addmake'])->name('add.mak');
    Route::get('/getmakeList', [DeviceMakeController::class, 'getmakeList'])->name('get.make.List');
    Route::post('/get/make/Details', [DeviceMakeController::class, 'getmakeDetails'])->name('get.make.Details');
    Route::post('/updatemakeDetails', [DeviceMakeController::class, 'updatemakeDetails'])->name('update.make.details');
    Route::post('/deletemake', [DeviceMakeController::class, 'deletemake'])->name('delete.make');
    Route::post('/delete/Selected/make', [DeviceMakeController::class, 'deleteSelectedmake'])->name('delete.Selected.make');
            //Device Model controller
    Route::get('/device/model', [DeviceModelController::class, 'index'])->name('device.model');
    Route::post('/add/model', [DeviceModelController::class, 'addmodel'])->name('add.model');
    Route::get('/getmodelList', [DeviceModelController::class, 'getmodelList'])->name('get.model.List');
    Route::post('/get/model/Details', [DeviceModelController::class, 'getmodelDetails'])->name('get.model.Details');
    Route::post('/updatemodelDetails', [DeviceModelController::class, 'updatemodelDetails'])->name('update.model.details');
    Route::post('/deletemodel', [DeviceModelController::class, 'deletemodel'])->name('delete.model');
    Route::post('/delete/Selected/model', [DeviceModelController::class, 'deleteSelectedmodel'])->name('delete.Selected.model');
            //Additional fields controller            
    Route::get('/additional/fields', [AdditionalFieldController::class, 'index'])->name('additional.fields');
    Route::post('/add/field', [AdditionalFieldController::class, 'addfield'])->name('add.field');
    Route::get('/getfieldList', [AdditionalFieldController::class, 'getfieldList'])->name('get.field.List');
    Route::post('/get/field/Details', [AdditionalFieldController::class, 'getfieldDetails'])->name('get.field.Details');
    Route::post('/updatefieldDetails', [AdditionalFieldController::class, 'updatefieldDetails'])->name('update.field.details');
    Route::post('/deletefield', [AdditionalFieldController::class, 'deletefield'])->name('delete.field');
    Route::post('/delete/Selected/field', [AdditionalFieldController::class, 'deleteSelectedfield'])->name('delete.Selected.field');
        //Reports panel controller
    Route::get('/rep/or/in/dex', [ReportPanelController::class, 'index'])->name('repor.in.dex');
        //Report controller
        //assign history controller
    Route::get('/assign/in/dex', [ReportsController::class, 'index'])->name('assign.history.dex');
    Route::get('/api/assign-history', [ReportsController::class, 'getAssignHistory'])->name('api.assign-history');
    Route::get('/assign-history/{product_id}', [ReportsController::class, 'show'])->name('assign-history.show');
        //product available controller
    Route::get('/avail/produ/in/dex', [ReportsController::class, 'productavailable'])->name('available.product.dex');
    Route::post('/products/filter', [ReportsController::class, 'filterProducts'])->name('products.filter');
        //users products available controller
    Route::get('/user/produ/in/dex', [ReportsController::class, 'userproductavailable'])->name('user.available.product.dex');
    Route::post('/user/products/filter', [ReportsController::class, 'userfilterProducts'])->name('user.products.filter');
    //Trace controller
    Route::get('/trace/in/dex/{product_id}', [TraceController::class, 'index'])->name('trace.index.dex');
    // Route::get('/api/assign-history', [TraceController::class, 'getAssignHistory'])->name('api.assign-history');
    // Route::get('/assign-history/{id}', [TraceController::class, 'show'])->name('assign-history.show');
        //File controller issue note
    Route::get('/issue/in/dex/{product_id}', [FileController::class, 'issuenote'])->name('issue.index.dex');
            //Product Lifecycle controller
    Route::get('/prod/life/in/dex', [ProductLifecycleController::class, 'index'])->name('/prod/life/in/dex');
    Route::get('/products/show/{product_id}', [ProductLifecycleController::class, 'show'])->name('products.show');
    //finacial year
    Route::get('/in/dex/finan/cial', [FinancialYearController::class, 'index'])->name('financial-years.index');
    Route::get('/financial-years/list', [FinancialYearController::class, 'list'])->name('financial-years.list');
    Route::get('/financial-years/edit/{financial_id}', [FinancialYearController::class, 'edit'])->name('financial-years.edit');
    Route::post('/financial-years/create', [FinancialYearController::class, 'create'])->name('financial-years.create');
    Route::post('/financial-years/update/{financial_id}', [FinancialYearController::class, 'update'])->name('financial-years.update');
    Route::post('/financial-years/activate/{financial_id}', [FinancialYearController::class, 'activate'])->name('financial-years.activate');
    Route::post('/financial-years/disable/{financial_id}', [FinancialYearController::class, 'disable'])->name('financial-years.disable');
    //Route::delete('/financial-years/delete/{financial_id}', [FinancialYearController::class, 'destroy'])->name('financial-years.delete');
    Route::post('/financial-years/delete/{financial_id}', [FinancialYearController::class, 'destroy'])->name('financial-years.delete');
    Route::post('/financial-years/delete-multiple', [FinancialYearController::class, 'deleteMultiple'])->name('financial-years.delete-multiple');
    //open again a closed financial year
    Route::get('/financial-years/active', [FinancialYearController::class, 'getActive'])->name('financial-years.active');
    Route::post('/financial-years/reopen', [FinancialYearController::class, 'reopen'])->name('financial-years.reopen');
    //close agin apen financial year
    Route::post('/financial-years/close-again', [FinancialYearController::class, 'closeAgain'])->name('financial-years.close-again');
        //Software controller
    Route::get('/soft/in/dex', [SoftwareProductController::class, 'index'])->name('lsoft/in/dex');
    Route::get('/software/data', [SoftwareProductController::class, 'getSoftwareList'])->name('software.data');
    Route::post('/software/store', [SoftwareProductController::class, 'store'])->name('software.store');
    Route::post('/software/update', [SoftwareProductController::class, 'update'])->name('software.update');
    Route::post('/get/software/Details', [SoftwareProductController::class, 'getSoftwareDetails'])->name('get.software.Details');
    Route::post('/software/delete', [SoftwareProductController::class, 'deleteSoftware'])->name('delete.software');
    Route::post('/software/delete-selected', [SoftwareProductController::class, 'deleteSelectedSoftware'])->name('delete.Selected.software');
    //update total licenses
    Route::post('/admin/software/update-licenses', [SoftwareProductController::class, 'updateTotalLicenses'])->name('admin.software.updateLicenses');

        //Software controller
    Route::get('/assign/soft/in/dex', [ProductSoftwareAssignmentController::class, 'index'])->name('assign.software.index');
    Route::get('/software/assign/data', [ProductSoftwareAssignmentController::class, 'getSoftwareList'])->name('assign.software.data');
    Route::post('/software/assign/store', [ProductSoftwareAssignmentController::class, 'store'])->name('assign.software.store');
    Route::post('/software/assign/update', [ProductSoftwareAssignmentController::class, 'update'])->name('assign.software.update');
    Route::post('/productsoftware/unassign', [ProductSoftwareAssignmentController::class, 'unassign'])->name('unassign.software');
    Route::post('/assign-software', [ProductSoftwareAssignmentController::class, 'assign'])->name('assign.software');
    Route::post('/get-assignment-details', [ProductSoftwareAssignmentController::class, 'getAssignmentDetails'])->name('get.assignment.details');
    //generate gate pass and any other ducument
    //Route::get('/generate/document/{product_id}', [FileController::class, 'generateDocument'])->name('generate.document');
    Route::post('/generate-document/{product_id}', [FileController::class, 'storeAndGenerate'])->name('document.storeAndGenerate');
    Route::post('/document/generate/{product_id}', [FileController::class, 'generateDocument'])->name('document.generate');
    Route::get('/document/download/{product_id}', [FileController::class, 'downloadDocument'])->name('document.download');















    
    
    


            
    
    


});
Route::get('logout', 'Auth\LoginController@logout', function () {
    return abort(404);
});