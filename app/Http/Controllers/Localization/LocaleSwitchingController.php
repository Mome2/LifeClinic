<?php

namespace App\Http\Controllers\Localization;

use App\Http\Controllers\Controller;
use App\Http\Requests\SwitchLocalePOST;
use App\Services\Localization\LocaleSwitcher;
use App\Services\Localization\LocaleUrlGenerator;

class LocaleSwitchingController extends Controller
{
    public function __construct(
        protected LocaleSwitcher $localeSwitcher,
        protected LocaleUrlGenerator $urlGenerator
    ) {}

    public function __invoke(SwitchLocalePOST $request)
    {
        $locale = $request->validated('locale');

        $this->localeSwitcher->switch($request, $locale);

        return redirect(
            $this->urlGenerator->generate($request, $locale)
        );
    }
}
