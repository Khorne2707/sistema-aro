<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MetaOAuthController extends Controller
{
    protected const SCOPES = 'pages_show_list,pages_manage_metadata,leads_retrieval';

    public function redirect(Request $request): RedirectResponse
    {
        Gate::authorize('manage', Auth::user()->currentTeam);

        $state = Str::random(40);
        $request->session()->put('meta_oauth_state', $state);

        $query = http_build_query([
            'client_id' => PlatformSetting::get('meta_app_id'),
            'redirect_uri' => route('crm.meta-oauth.callback'),
            'state' => $state,
            'scope' => self::SCOPES,
            'response_type' => 'code',
        ]);

        return redirect("https://www.facebook.com/v21.0/dialog/oauth?{$query}");
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('meta_oauth_state');

        if ($request->filled('error')) {
            return redirect()->route('crm.meta-ads.index')
                ->dangerBanner($request->string('error_description', 'Cancelaste la conexión con Facebook.'));
        }

        if (! $expectedState || $request->query('state') !== $expectedState) {
            return redirect()->route('crm.meta-ads.index')
                ->dangerBanner(__('No se pudo validar la conexión con Facebook (state inválido). Intenta de nuevo.'));
        }

        $userToken = $this->exchangeForLongLivedUserToken($request->query('code'));

        if (! $userToken) {
            return redirect()->route('crm.meta-ads.index')
                ->dangerBanner(__('No se pudo completar la conexión con Facebook. Intenta de nuevo.'));
        }

        $pages = $this->fetchManagedPages($userToken);

        if ($pages->isEmpty()) {
            return redirect()->route('crm.meta-ads.index')
                ->dangerBanner(__('Tu cuenta de Facebook no administra ninguna Página, o no diste permiso sobre ninguna. Vuelve a intentar y selecciona al menos una Página.'));
        }

        if ($pages->count() === 1) {
            return $this->connectPage(Auth::user()->currentTeam, $pages->first());
        }

        $request->session()->put('meta_oauth_pages', $pages->all());

        return redirect()->route('crm.meta-oauth.choose-page');
    }

    public function choosePage(Request $request)
    {
        Gate::authorize('manage', Auth::user()->currentTeam);

        $pages = collect($request->session()->get('meta_oauth_pages', []));

        if ($pages->isEmpty()) {
            return redirect()->route('crm.meta-ads.index');
        }

        return view('crm.meta-ads-choose-page', ['pages' => $pages]);
    }

    public function selectPage(Request $request): RedirectResponse
    {
        Gate::authorize('manage', Auth::user()->currentTeam);

        $request->validate(['page_id' => 'required|string']);

        $pages = collect($request->session()->pull('meta_oauth_pages', []));
        $page = $pages->firstWhere('id', $request->string('page_id'));

        if (! $page) {
            return redirect()->route('crm.meta-ads.index')
                ->dangerBanner(__('Esa Página ya no está disponible, vuelve a conectar con Facebook.'));
        }

        return $this->connectPage(Auth::user()->currentTeam, $page);
    }

    protected function connectPage(Team $team, array $page): RedirectResponse
    {
        Gate::authorize('manage', $team);

        $team->update([
            'meta_page_id' => $page['id'],
            'meta_page_name' => $page['name'],
            'meta_page_access_token' => $page['access_token'],
        ]);

        $this->subscribePageToWebhook($page['id'], $page['access_token']);

        return redirect()->route('crm.meta-ads.index')
            ->banner(__('Página ":name" conectada. Ya puedes recibir leads de Meta Ads automáticamente.', ['name' => $page['name']]));
    }

    protected function exchangeForLongLivedUserToken(?string $code): ?string
    {
        if (! $code) {
            return null;
        }

        $shortLived = Http::get('https://graph.facebook.com/v21.0/oauth/access_token', [
            'client_id' => PlatformSetting::get('meta_app_id'),
            'client_secret' => PlatformSetting::get('meta_app_secret'),
            'redirect_uri' => route('crm.meta-oauth.callback'),
            'code' => $code,
        ]);

        if (! $shortLived->successful() || ! $shortLived->json('access_token')) {
            Log::warning('Meta OAuth: no se pudo canjear el code por un token.', ['error' => $shortLived->body()]);

            return null;
        }

        $longLived = Http::get('https://graph.facebook.com/v21.0/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => PlatformSetting::get('meta_app_id'),
            'client_secret' => PlatformSetting::get('meta_app_secret'),
            'fb_exchange_token' => $shortLived->json('access_token'),
        ]);

        if (! $longLived->successful() || ! $longLived->json('access_token')) {
            Log::warning('Meta OAuth: no se pudo obtener el token de larga duración.', ['error' => $longLived->body()]);

            return null;
        }

        return $longLived->json('access_token');
    }

    protected function fetchManagedPages(string $userToken)
    {
        $response = Http::get('https://graph.facebook.com/v21.0/me/accounts', [
            'access_token' => $userToken,
            'fields' => 'id,name,access_token',
        ]);

        if (! $response->successful()) {
            Log::warning('Meta OAuth: no se pudieron listar las Páginas.', ['error' => $response->body()]);

            return collect();
        }

        return collect($response->json('data', []));
    }

    protected function subscribePageToWebhook(string $pageId, string $pageAccessToken): void
    {
        $response = Http::asForm()->post("https://graph.facebook.com/v21.0/{$pageId}/subscribed_apps", [
            'subscribed_fields' => 'leadgen',
            'access_token' => $pageAccessToken,
        ]);

        if (! $response->successful()) {
            Log::warning('Meta OAuth: no se pudo suscribir la Página al webhook de leadgen.', [
                'page_id' => $pageId,
                'error' => $response->body(),
            ]);
        }
    }
}
