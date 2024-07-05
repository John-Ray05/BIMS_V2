<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\CedulaController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\BarangayStaffController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\OccupationController;
use App\Http\Controllers\ClearanceController;
use App\Http\Controllers\DemographicsController;
use App\Http\Controllers\ExportDemographicsController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\MapsController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LogsController;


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
    return view('welcome');
});

// Route::get('/', function () {
//     return view('2fa');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
    

Route::middleware('auth', 'twofactor')->group(function () {
    Route::get('verify/resend', [TwoFactorController::class, 'resend'])->name('verify.resend');
    Route::resource('verify', TwoFactorController::class)->only(['index', 'store']);

    Route::middleware('verified','role:new')->get('/newUser', [DashboardController::class, 'newUser'])->name('newUser');
    Route::middleware('role:admin,viewer,bhw')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // RESIDENTS
    Route::prefix('residents')->group(function () {
        Route::get('list', [ResidentController::class, 'index'])->name('residents.list');
        Route::middleware('role:admin,bhw')->get('create', [ResidentController::class, 'create'])->name('residents.create');
        Route::middleware('role:admin,bhw')->post('/', [ResidentController::class, 'store'])->name('residents.store');
        Route::get('{id}', [ResidentController::class, 'show'])->name('residents.profile');
        Route::middleware('role:admin,bhw')->get('{id}/edit', [ResidentController::class, 'edit'])->name('residents.edit');
        Route::middleware('role:admin,bhw')->put('{id}/update', [ResidentController::class, 'update'])->name('residents.update');

        //EXPORTS
        Route::get('/residents/export', [ResidentController::class, 'exportResidentsBySector'])->name('export.sector');

        
        //DELETE
        Route::delete('/residents/{id}', [ResidentController::class, 'destroy'])->name('residents.destroy');
        // ARCHIVE
        Route::post('/residents/{id}/archive', [ResidentController::class, 'archive'])->name('residents.archive');
        Route::post('/residents/{id}/restore', [ResidentController::class, 'restore'])->name('residents.restore');

        // Show archived residents
        Route::get('/archived-residents', [ResidentController::class, 'showArchivedResidents'])->name('residents.archived');
        Route::get('/residents/archived', [ResidentController::class, 'showArchived'])->name('residents.archived');



        
    });

    
    
    Route::middleware('auth')->group(function () {

    // User-Resource

        Route::get('/users/list', [UserController::class, 'list'])->name('users.list');
        Route::get('/users/{user}/view', [UserController::class, 'view'])->name('users.view');

        // creating user
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');

        // updating user
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/update-role/{id}', [UserController::class, 'updateRole'])->name('update.role');
        Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile/destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/export', [ResidentController::class, 'exportResidents'])->name('export.residents');
    });

    
    // BARANGAY STAFF
    Route::prefix('staffs')->group(function () {
        Route::get('list', [BarangayStaffController::class, 'index'])->name('staffs.list');
        Route::get('{staff}/view', [BarangayStaffController::class, 'view'])->name('staffs.view');

        Route::get('create', [BarangayStaffController::class, 'create'])->name('staffs.create');
        Route::post('store', [BarangayStaffController::class, 'store'])->name('staffs.store');

        // updating user
        Route::get('{staff}/edit', [BarangayStaffController::class, 'edit'])->name('staffs.edit');
        Route::put('{staff}', [BarangayStaffController::class, 'update'])->name('staffs.update');

        // export barangay staff
        Route::get('/export-barangay-staff', [BarangayStaffController::class, 'export'])->name('staffs.export');
    });

    // Requests
    Route::middleware(['role:admin,viewer'])->group(function () {
        Route::prefix('requests')->group(function () {
            Route::get('list', [RequestController::class, 'list'])->name('requests.list');
            // Route::get('view/{id}', [RequestController::class, 'viewRequest'])->name('requests.view');

            Route::middleware('role:admin')->group(function () {
                Route::get('edit/{id}', [RequestController::class, 'editRequest'])->name('requests.edit');
                Route::put('update/{id}', [RequestController::class, 'updateRequest'])->name('requests.update');
                Route::get('create', [RequestController::class, 'createRequest'])->name('requests.create');
                Route::post('store', [RequestController::class, 'store'])->name('requests.store');
            });
        });
    });

    // HOUSEHOLD
    Route::prefix('households')->group(function () {
        Route::get('list', [HouseholdController::class, 'index'])->name('households.list');
        Route::get('{household}/view', [HouseholdController::class, 'view'])->name('households.view');

        // export
        Route::get('/household/export', [HouseholdController::class, 'export'])->name('households.export');

        Route::middleware(['role:admin,bhw'])->group(function () {
            Route::get('create', [HouseholdController::class, 'create'])->name('households.create');
            Route::post('store', [HouseholdController::class, 'store'])->name('households.store');

            Route::get('/households/{id}/edit', [HouseholdController::class, 'edit'])->name('households.edit');
            Route::put('/households/{id}', [HouseholdController::class, 'update'])->name('households.update');

            Route::get('create-family', [HouseholdController::class, 'createFamily'])->name('households.create-family');
            Route::post('store-family', [HouseholdController::class, 'storeFamily'])->name('households.store-family');

            Route::get('/households/{household}/create-another-family', [HouseholdController::class, 'createAnotherFamily'])
                ->name('households.create-another-family');

            Route::get('{family}/create-family-member', [HouseholdController::class, 'createFamilyMember'])->name('households.create-family-member');
            Route::post('{family}/store-family-member', [HouseholdController::class, 'storeFamilyMember'])->name('households.store-family-member');
            Route::get('view-family-members/{family}', [HouseholdController::class, 'viewFamilyWithMembers'])->name('households.view-family-with-members');

            // updating user
            Route::get('{household}/edit', [HouseholdController::class, 'edit'])->name('households.edit');
            Route::put('{household}', [HouseholdController::class, 'update'])->name('households.update');
        });
    });

    // COMPLAINTS
    Route::prefix('complaints')->group(function () {
        Route::get('list', [ComplaintController::class, 'index'])->name('complaints.list');
        Route::get('{complaint}/view', [ComplaintController::class, 'view'])->name('complaints.view');

        Route::get('create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('store', [ComplaintController::class, 'store'])->name('complaints.store');

        // updating user
        Route::get('{complaint}/edit', [ComplaintController::class, 'edit'])->name('complaints.edit');
        Route::put('{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');

        // export
        Route::get('export', [ComplaintController::class, 'export'])->name('complaints.export');
    });

    // OCCUPATIONS
    Route::prefix('occupations')->group(function () {
        Route::get('list', [OccupationController::class, 'listOccupations'])->name('occupations.list');
        Route::get('{occupation}/view', [OccupationController::class, 'view'])->name('occupations.view');

        Route::get('create', [OccupationController::class, 'create'])->name('occupations.create');
        Route::post('store', [OccupationController::class, 'store'])->name('occupations.store');

        Route::get('{occupation}/edit', [OccupationController::class, 'edit'])->name('occupations.edit');
        Route::put('{occupation}/update', [OccupationController::class, 'update'])->name('occupations.update');

        //adding resident to occupation
        Route::get('{occupation}/add-resident', [OccupationController::class, 'addResident'])->name('occupations.add-resident');
        Route::post('{occupation}/store-resident', [OccupationController::class, 'storeResident'])->name('occupations.store-resident');
    });


    //LOGS
    Route::middleware('role:admin')->group(function () {
        Route::get('/list', [LogsController::class, 'logsList'])->name('logs.list');
    });



    
    Route::middleware('role:admin')->group(function () {
        // Clearances
        Route::prefix('clearance')->group(function () {
            Route::get('list', [ClearanceController::class, 'list'])->name('clearance.list');
            Route::get('view/{id}', [ClearanceController::class, 'view'])->name('clearance.view');
            Route::put('update/{id}', [ClearanceController::class, 'update'])->name('clearance.update');
        });

        // Permits
        Route::prefix('permit')->group(function () {
            Route::get('list', [PermitController::class, 'list'])->name('permit.list');
            Route::get('view/{id}', [PermitController::class, 'view'])->name('permit.view');
            Route::put('update/{id}', [PermitController::class, 'update'])->name('permit.update');
        });

        // CERTIFICATES
        Route::prefix('certificates')->group(function () {
            Route::get('list', [CertificateController::class, 'list'])->name('certificates.list');
            Route::get('view/{id}', [CertificateController::class, 'viewCertificate'])->name('certificates.view');
            Route::put('update{id}', [CertificateController::class, 'update'])->name('certificates.update');
        });

        //CEDULA
        Route::prefix('cedula')->group(function () {
            Route::get('list', [CedulaController::class, 'list'])->name('cedula.list');
            Route::get('view/{id}', [CedulaController::class, 'viewCedula'])->name('cedula.view');
            Route::put('update{id}', [CedulaController::class, 'update'])->name('cedula.update');
        });

    });

    // Projects
    Route::prefix('projects')->group(function () {
        Route::get('list', [ProjectsController::class, 'list'])->name('projects.list');
        Route::get('create', [ProjectsController::class, 'create'])->name('projects.create');
        Route::post('store', [ProjectsController::class, 'store'])->name('projects.store');
        Route::get('edit/{id}', [ProjectsController::class, 'edit'])->name('projects.edit');
        Route::put('{project}', [ProjectsController::class, 'update'])->name('projects.update');
        Route::get('preview-pdf/{id}', [ProjectsController::class, 'view'])->name('projects.view');
    });

    // DEMOGRAPHICS
    Route::get('/demographics', [DemographicsController::class, 'index'])->name('demographics.view');
    Route::get('/export-demographics', [ExportDemographicsController::class, 'exportDemographicsToSpreadsheet'])->name('export.demographics');

    Route::get('/export-demographics', [ExportDemographicsController::class, 'exportDemographicsToSpreadsheet'])->name('export.demographics');


    // Route::get('/maps', [MapsController::class, 'index'])->name('maps.index');


    // Route::get('/searchmap/{lat}/{lng}', [MapsController::class, 'searching'])->name('searchmap');
        Route::prefix('maps')->group(function () {
            Route::get('/maps', [MapsController::class, 'index'])->name('maps.index');
            // Route::get('/searchmap', [MapsController::class, 'searching'])->name('searchmap');
            Route::get('/loadMap', [MapsController::class, 'searching'])->name('loadMap');
            
        });
    
});



require __DIR__ . '/auth.php';
