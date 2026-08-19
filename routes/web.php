<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\CompanySwitchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StormController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

/*
 | Storm-Ops — Phase 1 routes. Modules register as their slices ship;
 | navigation auto-lights when a module route exists.
 */

/* One-time installer wizard — self-locking (Chris req #4): 404s once installed.lock exists. */
Route::middleware('installer')->group(function () {
    Route::get('install', [\App\Http\Controllers\InstallController::class, 'show'])->name('install.show');
    Route::post('install', [\App\Http\Controllers\InstallController::class, 'store'])->name('install.store');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
});

/*
 | Phase 2 / Slice C — public customer self-sign links. No login: the URL
 | carries a random token, the DB only its SHA-256. Single-purpose, expiring,
 | dies on complete/void/revoke. Explicitly OUTSIDE the auth group.
 */
Route::get('sign/{token}', [\App\Http\Controllers\SignController::class, 'show'])
    ->where('token', '[A-Za-z0-9]{40,80}')->name('sign.show');
Route::post('sign/{token}', [\App\Http\Controllers\SignController::class, 'complete'])
    ->where('token', '[A-Za-z0-9]{40,80}')->middleware('throttle:10,1')->name('sign.complete');

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)
        ->middleware('perm:dashboard,view')
        ->name('dashboard');

    Route::resource('storms', \App\Http\Controllers\StormController::class)
        ->middlewareFor(['index', 'show'], 'perm:storms,view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:storms,manage');

    Route::resource('leads', \App\Http\Controllers\LeadController::class)
        ->middlewareFor(['index', 'show'], 'perm:leads,view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:leads,manage');
    Route::post('leads/{lead}/convert', [\App\Http\Controllers\LeadController::class, 'convert'])
        ->middleware('perm:leads,manage')->name('leads.convert');

    Route::resource('customers', \App\Http\Controllers\CustomerController::class)
        ->except(['create', 'store'])
        ->middlewareFor(['index', 'show'], 'perm:customers,view')
        ->middlewareFor(['edit', 'update', 'destroy'], 'perm:customers,manage');

    Route::get('vehicles', [\App\Http\Controllers\VehicleController::class, 'index'])
        ->middleware('perm:vehicles,view')->name('vehicles.index');
    Route::get('customers/{customer}/vehicles/create', [\App\Http\Controllers\VehicleController::class, 'create'])
        ->middleware('perm:vehicles,manage')->name('customers.vehicles.create');
    Route::post('customers/{customer}/vehicles', [\App\Http\Controllers\VehicleController::class, 'store'])
        ->middleware('perm:vehicles,manage')->name('customers.vehicles.store');
    Route::get('vehicles/{vehicle}/edit', [\App\Http\Controllers\VehicleController::class, 'edit'])
        ->middleware('perm:vehicles,manage')->name('vehicles.edit');
    Route::put('vehicles/{vehicle}', [\App\Http\Controllers\VehicleController::class, 'update'])
        ->middleware('perm:vehicles,manage')->name('vehicles.update');
    Route::delete('vehicles/{vehicle}', [\App\Http\Controllers\VehicleController::class, 'destroy'])
        ->middleware('perm:vehicles,manage')->name('vehicles.destroy');

    Route::post('vehicles/{vehicle}/photos', [\App\Http\Controllers\VehiclePhotoController::class, 'store'])
        ->middleware('perm:vehicles,manage')->name('vehicles.photos.store');
    Route::delete('vehicle-photos/{photo}', [\App\Http\Controllers\VehiclePhotoController::class, 'destroy'])
        ->middleware('perm:vehicles,manage')->name('vehicle-photos.destroy');
    Route::get('media/vehicle-photos/{photo}', [\App\Http\Controllers\VehiclePhotoController::class, 'show'])
        ->middleware('perm:vehicles,view')->name('vehicle-photos.show');

    /* Slice D — Repairs: kanban shop floor + stage pipeline */
    Route::resource('repairs', \App\Http\Controllers\RepairOrderController::class)
        ->middlewareFor(['index', 'show'], 'perm:repairs,view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:repairs,manage');
    Route::patch('repairs/{repair}/stage', [\App\Http\Controllers\RepairOrderController::class, 'moveStage'])
        ->middleware('perm:repairs,manage')->name('repairs.stage');

    /* Phase 2 / Slice A — Paperless forms & documents vault (ADR-001) */
    Route::resource('documents', \App\Http\Controllers\DocumentController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
        ->middleware('schema:documents')
        ->middlewareFor(['index', 'show'], 'perm:documents,view')
        ->middlewareFor(['create', 'store', 'edit', 'update'], 'perm:documents,manage');
    Route::post('documents/{document}/complete', [\App\Http\Controllers\DocumentController::class, 'complete'])
        ->middleware('schema:documents', 'perm:documents,manage')->name('documents.complete');
    Route::post('documents/{document}/void', [\App\Http\Controllers\DocumentController::class, 'void'])
        ->middleware('schema:documents', 'perm:documents,manage')->name('documents.void');
    Route::post('documents/{document}/link', [\App\Http\Controllers\DocumentController::class, 'generateLink'])
        ->middleware('schema:documents', 'perm:documents,manage')->name('documents.link.create');
    Route::post('documents/{document}/link/revoke', [\App\Http\Controllers\DocumentController::class, 'revokeLink'])
        ->middleware('schema:documents', 'perm:documents,manage')->name('documents.link.revoke');
    Route::get('documents/{document}/signature', [\App\Http\Controllers\DocumentController::class, 'signature'])
        ->middleware('schema:documents', 'perm:documents,view')->name('documents.signature');

    Route::resource('doc-templates', \App\Http\Controllers\DocumentTemplateController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->middleware('schema:form_templates')
        ->middlewareFor(['index'], 'perm:documents,view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:documents,manage');
    Route::post('doc-templates/{docTemplate}/toggle', [\App\Http\Controllers\DocumentTemplateController::class, 'toggle'])
        ->middleware('schema:form_templates', 'perm:documents,manage')->name('doc-templates.toggle');

    /* Phase 3 — Operations: claims (insurance), loaner fleet, communications */
    Route::resource('claims', \App\Http\Controllers\ClaimController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'])
        ->middleware('schema:claims,plan:claims')
        ->middlewareFor(['index', 'show'], 'perm:claims,view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:claims,manage');
    Route::patch('claims/{claim}/status', [\App\Http\Controllers\ClaimController::class, 'changeStatus'])
        ->middleware('schema:claims','plan:claims', 'perm:claims,manage','plan:claims')->name('claims.status');
    Route::post('claims/{claim}/supplements', [\App\Http\Controllers\ClaimController::class, 'storeSupplement'])
        ->middleware('schema:claims','plan:claims', 'perm:claims,manage','plan:claims')->name('claims.supplements.store');
    Route::patch('supplements/{supplement}/decide', [\App\Http\Controllers\ClaimController::class, 'decideSupplement'])
        ->middleware('schema:claims','plan:claims', 'perm:claims,manage','plan:claims')->name('supplements.decide');

    Route::get('loaners', [\App\Http\Controllers\LoanerController::class, 'index'])
        ->middleware('perm:loaners,view','plan:loaners')->name('loaners.index'); // tables exist since Phase 1 (dormant)
    Route::post('loaners/vehicles', [\App\Http\Controllers\LoanerController::class, 'storeVehicle'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.vehicles.store');
    Route::patch('loaners/vehicles/{loaner}', [\App\Http\Controllers\LoanerController::class, 'updateVehicle'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.vehicles.update');
    Route::patch('loaners/vehicles/{loaner}/toggle', [\App\Http\Controllers\LoanerController::class, 'toggleVehicle'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.vehicles.toggle');
    Route::post('loaners/assignments', [\App\Http\Controllers\LoanerController::class, 'storeAssignment'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.assign');
    Route::patch('loaners/assignments/{assignment}/checkout', [\App\Http\Controllers\LoanerController::class, 'checkout'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.checkout');
    Route::patch('loaners/assignments/{assignment}/checkin', [\App\Http\Controllers\LoanerController::class, 'checkin'])
        ->middleware('perm:loaners,manage','plan:loaners')->name('loaners.checkin');

    Route::get('communications', [\App\Http\Controllers\CommController::class, 'index'])
        ->middleware('schema:comm_logs', 'perm:communications,view','plan:communications')->name('comms.index');
    Route::post('communications', [\App\Http\Controllers\CommController::class, 'store'])
        ->middleware('schema:comm_logs', 'perm:communications,manage','plan:communications')->name('comms.store');

    /* Phase 4 — Commissions */
    Route::get('commissions', [\App\Http\Controllers\CommissionController::class, 'index'])
        ->middleware('schema:commission_payouts', 'perm:commissions,view','plan:commissions')->name('commissions.index');
    Route::get('commissions/user/{user}', [\App\Http\Controllers\CommissionController::class, 'show'])
        ->middleware('schema:commission_payouts', 'perm:commissions,view','plan:commissions')->name('commissions.show');
    Route::post('commissions/rules', [\App\Http\Controllers\CommissionController::class, 'storeRule'])
        ->middleware('schema:commission_rules', 'perm:commissions,manage','plan:commissions')->name('commissions.rules.store');
    Route::patch('commissions/rules/{rule}/toggle', [\App\Http\Controllers\CommissionController::class, 'toggleRule'])
        ->middleware('schema:commission_rules', 'perm:commissions,manage','plan:commissions')->name('commissions.rules.toggle');
    Route::delete('commissions/rules/{rule}', [\App\Http\Controllers\CommissionController::class, 'destroyRule'])
        ->middleware('schema:commission_rules', 'perm:commissions,manage','plan:commissions')->name('commissions.rules.destroy');
    Route::post('commissions/generate', [\App\Http\Controllers\CommissionController::class, 'generate'])
        ->middleware('schema:commission_payouts', 'perm:commissions,manage','plan:commissions')->name('commissions.generate');
    Route::patch('commissions/payouts/{payout}/decide', [\App\Http\Controllers\CommissionController::class, 'decidePayout'])
        ->middleware('schema:commission_payouts', 'perm:commissions,manage','plan:commissions')->name('commissions.decide');


    /* Phase 6 — Expansion: Estimates (native operational estimator, NOT insurer-certified) */
    Route::resource('estimates', \App\Http\Controllers\EstimateController::class)
        ->middleware('schema:estimates,plan:estimates')
        ->middlewareFor(['index', 'show'], 'perm:estimates,view','plan:estimates')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'perm:estimates,manage','plan:estimates');
    Route::post('estimates/{estimate}/line-items', [\App\Http\Controllers\EstimateController::class, 'addLineItem'])
        ->middleware('schema:estimate_line_items', 'perm:estimates,manage','plan:estimates')->name('estimates.line-items.store');
    Route::get('estimates/{estimate}/pdf', [\App\Http\Controllers\EstimateController::class, 'pdf'])
        ->middleware('schema:estimates', 'perm:estimates,view','plan:estimates')->name('estimates.pdf');

    /* Adjusters (reusable) */
    Route::resource('adjusters', \App\Http\Controllers\AdjusterController::class)
        ->only(['index','create','store','edit','update','destroy'])
        ->middleware('schema:adjusters')
        ->middlewareFor(['index'], 'perm:adjusters,view')
        ->middlewareFor(['create','store','edit','update','destroy'], 'perm:adjusters,manage');

    /* Claim timeline quick-note */
    Route::post('claims/{claim}/timeline', function(\Illuminate\Http\Request $r, \App\Models\Claim $claim){
        $data=$r->validate(['event_type'=>'required|string|max:80','title'=>'nullable|string|max:200','description'=>'nullable|string|max:2000']);
        \App\Models\ClaimTimelineEvent::record($claim, $data['event_type'], $data['title']??$data['event_type'], $data['description']??null);
        \App\Models\Activity::record('claim.timeline_added', $claim, $data);
        return back()->with('ok','Timeline note added.');
    })->middleware('schema:claim_timeline_events','perm:claims,manage')->name('claims.timeline.store');

    /* Submissions (insurance submission center) */
    Route::resource('submissions', \App\Http\Controllers\SubmissionController::class)
        ->only(['index','create','store','show'])
        ->middleware('schema:submissions')
        ->middlewareFor(['index','show'], 'perm:claims,view')
        ->middlewareFor(['create','store'], 'perm:claims,manage');
    Route::patch('submissions/{submission}/status', [\App\Http\Controllers\SubmissionController::class, 'changeStatus'])
        ->middleware('schema:submissions','perm:claims,manage')->name('submissions.status');

    /* Payments reconciliation (Approved ≠ Paid) */
    Route::resource('payments', \App\Http\Controllers\PaymentController::class)
        ->only(['index','create','store'])
        ->middleware('schema:payments,plan:payments')
        ->middlewareFor(['index'], 'perm:payments,view','plan:payments')
        ->middlewareFor(['create','store'], 'perm:payments,manage','plan:payments');

    /* Integration Hub — §17-25, provider-agnostic */
    Route::get('integrations', [\App\Http\Controllers\IntegrationHubController::class, 'index'])
        ->middleware('schema:integrations','perm:integrations,view','plan:integrations')->name('integrations.index');
    Route::post('integrations', [\App\Http\Controllers\IntegrationHubController::class, 'store'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.store');
    Route::get('integrations/{integration}', [\App\Http\Controllers\IntegrationHubController::class, 'show'])
        ->middleware('schema:integrations','perm:integrations,view','plan:integrations')->name('integrations.show');
    Route::post('integrations/{integration}/auth', [\App\Http\Controllers\IntegrationHubController::class, 'saveAuth'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.auth');
    Route::post('integrations/{integration}/test', [\App\Http\Controllers\IntegrationHubController::class, 'test'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.test');
    Route::post('integrations/{integration}/disconnect', [\App\Http\Controllers\IntegrationHubController::class, 'disconnect'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.disconnect');
    Route::post('integrations/{integration}/mappings', [\App\Http\Controllers\IntegrationHubController::class, 'saveMapping'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.mappings.store');
    Route::post('integrations/{integration}/sync', [\App\Http\Controllers\IntegrationHubController::class, 'triggerSync'])
        ->middleware('schema:integration_syncs','perm:integrations,manage','plan:integrations')->name('integrations.sync');
    Route::post('integrations/syncs/{sync}/retry', [\App\Http\Controllers\IntegrationHubController::class, 'retrySync'])
        ->middleware('schema:integration_syncs','perm:integrations,manage','plan:integrations')->name('integrations.sync.retry');
    Route::get('integrations/{integration}/import', [\App\Http\Controllers\IntegrationHubController::class, 'importForm'])
        ->middleware('schema:integrations','perm:integrations,view','plan:integrations')->name('integrations.import');
    Route::post('integrations/{integration}/import', [\App\Http\Controllers\IntegrationHubController::class, 'importStore'])
        ->middleware('schema:integrations','perm:integrations,manage','plan:integrations')->name('integrations.import.store');

    /* Webhook — signature-verified, rate-limited (public + auth guest) */
    Route::post('webhooks/{provider}', [\App\Http\Controllers\IntegrationHubController::class, 'webhook'])
        ->middleware('throttle:60,1')->name('integrations.webhook');


    /* Provision — One-click tenant creation + plan gating (super-admin) */
    Route::get('provision', [\App\Http\Controllers\ProvisionController::class, 'index'])
        ->middleware('perm:settings,view')->name('provision.index');
    Route::get('provision/create', [\App\Http\Controllers\ProvisionController::class, 'create'])
        ->middleware('perm:settings,manage')->name('provision.create');
    Route::post('provision', [\App\Http\Controllers\ProvisionController::class, 'store'])
        ->middleware('perm:settings,manage')->name('provision.store');
    Route::get('subscription', [\App\Http\Controllers\ProvisionController::class, 'showSubscription'])
        ->middleware('perm:settings,view')->name('subscription.show');

    /* Phase 5 — Reports (computed; no new schema) */
    Route::get('reports', [\App\Http\Controllers\ReportController::class, 'index'])
        ->middleware('perm:reports,view')->name('reports.index');
    Route::get('reports/export', [\App\Http\Controllers\ReportController::class, 'export'])
        ->middleware('perm:reports,view')->name('reports.export');

    /* No-CLI schema updates for production (owner-gated, audit-logged) */
    Route::post('system/updates', [\App\Http\Controllers\SystemUpdateController::class, 'store'])
        ->middleware('perm:settings,manage')->name('system.updates.run');

    Route::post('switch-company', [CompanySwitchController::class, 'store'])->name('company.switch');

    Route::resource('team', TeamController::class)
        ->except(['show', 'destroy'])
        ->parameters(['team' => 'member'])
        ->middlewareFor(['index'], 'perm:team,view')
        ->middlewareFor(['create', 'store', 'edit', 'update'], 'perm:team,manage');

    Route::get('settings', [SettingsController::class, 'edit'])
        ->middleware('perm:settings,view')->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])
        ->middleware('perm:settings,manage')->name('settings.update');

    Route::get('activity', [ActivityLogController::class, 'index'])
        ->middleware('perm:activity,view')->name('activity.index');
});

/* Public login-free live demo — read-only sample company. */
Route::get('demo', [\App\Http\Controllers\DemoController::class, 'enter'])
    ->middleware('throttle:15,1')->name('demo.enter');