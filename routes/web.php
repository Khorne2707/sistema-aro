<?php

use App\Http\Controllers\ChatwootWebhookController;
use App\Http\Controllers\MetaLeadsWebhookController;
use App\Http\Controllers\MetaOAuthController;
use App\Http\Controllers\ProposalPdfController;
use App\Http\Controllers\ReportPdfController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Middleware\CheckRecurringMessages;
use App\Livewire\Admin\CreateCompany;
use App\Livewire\Admin\PlatformSettings;
use App\Livewire\Crm\Campaigns;
use App\Livewire\Crm\Companies;
use App\Livewire\Crm\ContactShow;
use App\Livewire\Crm\Contacts;
use App\Livewire\Crm\Deals;
use App\Livewire\Crm\DigitalEmployees;
use App\Livewire\Crm\Inbox;
use App\Livewire\Crm\MessageTemplates;
use App\Livewire\Crm\MetaAdsSettings;
use App\Livewire\Crm\ProposalShow;
use App\Livewire\Crm\Proposals;
use App\Livewire\Crm\Reports;
use Illuminate\Support\Facades\Route;
use Laravel\Cashier\Http\Controllers\WebhookController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/stripe/webhook', [WebhookController::class, 'handleWebhook'])->name('cashier.webhook');

Route::post('/webhooks/chatwoot/{team}', [ChatwootWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('chatwoot.webhook');

Route::get('/webhooks/meta-leads', [MetaLeadsWebhookController::class, 'verify'])->name('meta-leads.verify');
Route::post('/webhooks/meta-leads', [MetaLeadsWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('meta-leads.webhook');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/suscripcion', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::post('/suscripcion', [SubscriptionController::class, 'store'])->name('subscription.store');

    Route::middleware('admin')->group(function () {
        Route::get('/admin/empresas/crear', CreateCompany::class)->name('admin.companies.create');
        Route::get('/admin/configuracion', PlatformSettings::class)->name('admin.settings.index');
    });

    Route::middleware(['subscribed', CheckRecurringMessages::class])->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::prefix('crm')->name('crm.')->group(function () {
            Route::get('/empresas', Companies::class)->name('companies.index');

            Route::get('/contactos', Contacts::class)->name('contacts.index');
            Route::get('/contactos/{contact}', ContactShow::class)->name('contacts.show');

            Route::get('/negocios', Deals::class)->name('deals.index');

            Route::get('/propuestas', Proposals::class)->name('proposals.index');
            Route::get('/propuestas/{proposal}', ProposalShow::class)->name('proposals.show');
            Route::get('/propuestas/{proposal}/pdf', [ProposalPdfController::class, 'show'])->name('proposals.pdf');

            Route::get('/campanas', Campaigns::class)->name('campaigns.index');

            Route::get('/mensajes', Inbox::class)->name('inbox.index');
            Route::get('/mensajes-automaticos', MessageTemplates::class)->name('message-templates.index');
            Route::get('/empleados-digitales', DigitalEmployees::class)->name('digital-employees.index');
            Route::get('/meta-ads', MetaAdsSettings::class)->name('meta-ads.index');
            Route::get('/meta-ads/conectar', [MetaOAuthController::class, 'redirect'])->name('meta-oauth.redirect');
            Route::get('/meta-ads/callback', [MetaOAuthController::class, 'callback'])->name('meta-oauth.callback');
            Route::get('/meta-ads/elegir-pagina', [MetaOAuthController::class, 'choosePage'])->name('meta-oauth.choose-page');
            Route::post('/meta-ads/elegir-pagina', [MetaOAuthController::class, 'selectPage'])->name('meta-oauth.select-page');

            Route::get('/reportes', Reports::class)->name('reports.index');
            Route::get('/reportes/pdf', [ReportPdfController::class, 'show'])->name('reports.pdf');
        });
    });
});
