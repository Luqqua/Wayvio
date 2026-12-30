<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Session\NullSessionHandler;
use Illuminate\View\View;

use Auth;

use App\Models\User;
use App\Models\Link;
use App\Models\Page;
use App\Services\Compliance\ComplianceAuditService;
use App\Services\Compliance\LegalAgreementTextService;
use App\Services\Dashboard\DashboardHome;

class AdminController extends Controller
{
    public function index(): View
    {
        return view('panel.index', app(DashboardHome::class)->page(Auth::user(), request()));
    }

    /**
     * The parts of the start page that need internal-apis, fetched by assets/js/dashboard-home.js.
     *
     * This answer can take seconds and Laravel stores the session at the end of a request. An agency may have switched to
     * another hub by then, so nothing of this request may reach the session.
     */
    public function dashboardNumbers(Request $request): JsonResponse
    {
        $request->session()->setHandler(new NullSessionHandler());
        $data = app(DashboardHome::class)->numbers($request->user());

        return response()->json([
            'is_long' => $data['isLong'],
            'parts' => array_map(
                fn (string $part): string => view("panel.home.{$part}", $data)->render(),
                $data['hasMessages'] ? ['messages', 'week', 'details'] : ['week', 'details'],
            ),
        ])->header('Cache-Control', 'no-store, private');
    }

    //View footer page: terms
    public function pagesTerms(Request $request)
    {
        return $this->footerPage('terms');
    }

    public function pagesAgb(Request $request)
    {
        $legalLocale = $this->resolveLegalDocumentLocale($request);
        app()->setLocale($legalLocale);

        $snapshot = app(ComplianceAuditService::class)->currentAgreementSnapshot('agb');
        $previousVersion = (string) config('legal.agreements.agb.previous.version');
        $version = $request->query('version', $snapshot['version']);
        abort_unless(in_array($version, array_filter([$snapshot['version'], $previousVersion]), true), 404);

        $showsPrevious = $version !== $snapshot['version'];
        $texts = app(LegalAgreementTextService::class);
        $document = $showsPrevious
            ? $texts->loadPreviousAgreementText('agb', $legalLocale)
            : $texts->loadAgreementText('agb', $legalLocale);
        if (!is_array($document)) {
            abort(503, 'AGB document is currently unavailable.');
        }

        return view('pages.legal-agreement', array_merge([
            'agreementType' => 'agb',
            'agreementLabel' => $legalLocale === 'en'
                ? 'General Terms and Conditions (AGB)'
                : 'Allgemeine Geschäftsbedingungen (AGB)',
            'agreementVersion' => $version,
            'agreementUrl' => route('pagesAgb', ['legal_lang' => $legalLocale], false),
            'showsPreviousVersion' => $showsPrevious,
            'otherVersion' => $showsPrevious ? $snapshot['version'] : $previousVersion,
            'documentText' => $document['text'],
            'documentHash' => $document['sha256'],
            'sections' => [],
        ], $this->legalPageViewData($request, $legalLocale)));
    }

    public function pagesAvv(Request $request)
    {
        $legalLocale = $this->resolveLegalDocumentLocale($request);
        app()->setLocale($legalLocale);

        $snapshot = app(ComplianceAuditService::class)->currentAgreementSnapshot('avv');
        $document = app(LegalAgreementTextService::class)->loadAgreementText('avv', $legalLocale);
        if (!is_array($document)) {
            abort(503, 'AVV document is currently unavailable.');
        }

        return view('pages.legal-agreement', array_merge([
            'agreementType' => 'avv',
            'agreementLabel' => $legalLocale === 'en'
                ? 'Data Processing Agreement (DPA / AVV)'
                : 'Auftragsverarbeitungsvertrag (AVV)',
            'agreementVersion' => $snapshot['version'],
            'agreementUrl' => route('pagesAvv', ['legal_lang' => $legalLocale], false),
            'documentText' => $document['text'],
            'documentHash' => $document['sha256'],
            'sections' => [],
        ], $this->legalPageViewData($request, $legalLocale)));
    }

    //View footer page: privacy
    public function pagesPrivacy(Request $request)
    {
        $legalLocale = $this->resolveLegalDocumentLocale($request);
        app()->setLocale($legalLocale);

        $document = app(LegalAgreementTextService::class)->loadAgreementText('privacy', $legalLocale);
        if (!is_array($document)) {
            abort(503, 'Privacy document is currently unavailable.');
        }

        $config = (array) config('legal.documents.privacy', []);
        $label = trim((string) ($config['label'] ?? 'Datenschutzerklärung'));
        $version = trim((string) ($config['version'] ?? 'unknown'));
        if ($label === '') {
            $label = 'Datenschutzerklärung';
        }
        if ($version === '') {
            $version = 'unknown';
        }
        if ($legalLocale === 'en') {
            $label = 'Privacy Policy';
        }

        return view('pages.legal-agreement', array_merge([
            'agreementType' => 'privacy',
            'agreementLabel' => $label,
            'agreementVersion' => $version,
            'agreementUrl' => route('pagesPrivacy', ['legal_lang' => $legalLocale], false),
            'documentText' => $document['text'],
            'documentHash' => $document['sha256'],
            'sections' => [],
        ], $this->legalPageViewData($request, $legalLocale)));
    }

    public function pagesWithdrawal(Request $request): View
    {
        $legalLocale = $this->resolveLegalDocumentLocale($request);
        app()->setLocale($legalLocale);

        $document = app(LegalAgreementTextService::class)->loadAgreementText('withdrawal', $legalLocale);
        abort_unless(is_array($document), 503, 'Withdrawal notice is currently unavailable.');

        return view('pages.legal-agreement', array_merge([
            'agreementType' => 'withdrawal',
            'agreementLabel' => $legalLocale === 'en' ? 'Withdrawal notice' : 'Widerrufsbelehrung',
            'agreementVersion' => (string) config('legal.documents.withdrawal.version'),
            'documentText' => $document['text'],
            'documentHash' => $document['sha256'],
        ], $this->legalPageViewData($request, $legalLocale)));
    }

    public function pagesImprint(Request $request)
    {
        $legalLocale = $this->resolveLegalDocumentLocale($request);
        app()->setLocale($legalLocale);

        $document = app(LegalAgreementTextService::class)->loadAgreementText('imprint', $legalLocale);
        if (!is_array($document)) {
            abort(503, 'Imprint document is currently unavailable.');
        }

        $config = (array) config('legal.documents.imprint', []);
        $label = trim((string) ($config['label'] ?? 'Impressum'));
        $version = trim((string) ($config['version'] ?? '2026-03'));
        if ($label === '') {
            $label = 'Impressum';
        }
        if ($version === '') {
            $version = '2026-03';
        }
        if ($legalLocale === 'en') {
            $label = 'Imprint';
        }

        $platformFormsHub = null;
        try {
            $platformHubId = (int) config('forms.platform_hub_user_id', 0);
            $platformFormsHub = $platformHubId > 0
                ? \App\Models\User::query()->find($platformHubId)
                : \App\Models\User::query()->whereNotNull('email')->orderBy('id')->first();
        } catch (\Throwable) {
            $platformFormsHub = null;
        }

        return view('pages.legal-agreement', array_merge([
            'agreementType' => 'imprint',
            'agreementLabel' => $label,
            'agreementVersion' => $version,
            'agreementUrl' => route('pagesImprint', ['legal_lang' => $legalLocale], false),
            'documentText' => $document['text'],
            'documentHash' => $document['sha256'],
            'sections' => [],
            'platformFormsHub' => $platformFormsHub,
        ], $this->legalPageViewData($request, $legalLocale)));
    }

    private function resolveLegalDocumentLocale(Request $request): string
    {
        $candidate = $request->query('legal_lang');
        $candidate = is_string($candidate) ? strtolower(trim($candidate)) : '';
        $candidate = str_replace('_', '-', $candidate);
        $base = strtok($candidate, '-');
        if (is_string($base) && in_array($base, ['de', 'en'], true)) {
            return $base;
        }

        return 'de';
    }

    /**
     * @return array{legalLocale:string,legalLinks:array{agb:string,avv:string,privacy:string,imprint:string},legalLocaleSwitchUrls:array{de:string,en:string}}
     */
    private function legalPageViewData(Request $request, string $legalLocale): array
    {
        $currentPath = '/' . ltrim((string) $request->path(), '/');
        $currentPath = $currentPath === '/' ? $request->url() : $currentPath;

        return [
            'legalLocale' => $legalLocale,
            'legalLinks' => [
                'agb' => route('pagesAgb', ['legal_lang' => $legalLocale], false),
                'avv' => route('pagesAvv', ['legal_lang' => $legalLocale], false),
                'privacy' => route('pagesPrivacy', ['legal_lang' => $legalLocale], false),
                'imprint' => route('pagesImprint', ['legal_lang' => $legalLocale], false),
            ],
            'legalLocaleSwitchUrls' => [
                'de' => $this->buildUrlWithQuery($currentPath, array_merge($request->query(), ['legal_lang' => 'de'])),
                'en' => $this->buildUrlWithQuery($currentPath, array_merge($request->query(), ['legal_lang' => 'en'])),
            ],
        ];
    }

    /**
     * @param array<string,mixed> $query
     */
    private function buildUrlWithQuery(string $url, array $query): string
    {
        $normalized = [];
        foreach ($query as $key => $value) {
            if (!is_string($key) || $key === '' || is_array($value) || is_object($value)) {
                continue;
            }

            $normalized[$key] = (string) $value;
        }

        $queryString = http_build_query($normalized);

        return $queryString === '' ? $url : ($url . '?' . $queryString);
    }

    /** A page whose text is stored in the database. Without a text there is no page. */
    private function footerPage(string $name)
    {
        $page = Page::query()->first();
        abort_if(blank($page?->$name), 404);

        return view('pages', ['data' => ['page' => $page], 'name' => $name]);
    }

    //View footer page: contact
    public function pagesContact(Request $request)
    {
        return $this->footerPage('contact');
    }
    
    //Show info about link
    public function redirectInfo(request $request)
    {
        $linkId = $request->id;

        if (empty($linkId)) {
            return abort(404);
        }
        
        $linkData = Link::find($linkId);

        if (empty($linkData)) {
            return abort(404);
        }

        function isValidLink($url) {
            $validPrefixes = array('http', 'https', 'ftp', 'mailto', 'tel', 'news');
        
            $pattern = '/^(' . implode('|', $validPrefixes) . '):/i';
        
            if (preg_match($pattern, $url) && strlen($url) <= 155) {
                return $url;
            } else {
                return "N/A";
            }
        }

        $link = isValidLink($linkData->link);

        $userID = $linkData->user_id;
        $userData = User::find($userID);

        return view('linkinfo', ['linkID' => $linkId, 'link' => $link, 'id' => $userID, 'userData' => $userData]);

    }

}
