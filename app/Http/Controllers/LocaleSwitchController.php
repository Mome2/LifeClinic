<?php

namespace App\Http\Controllers;

use App\Http\Requests\SwitchLocaleRequest;
use App\Services\Localization\LocaleSwitcher;
use App\Services\Localization\LocaleUrlGenerator;

class LocaleSwitchController extends Controller
{
    public function __construct(
        protected LocaleSwitcher $localeSwitcher,
        protected LocaleUrlGenerator $urlGenerator
    ) {}

    public function __invoke(SwitchLocaleRequest $request)
    {
        $locale = $request->validated('locale');

        $this->localeSwitcher->switch($request, $locale);

        return redirect(
            $this->urlGenerator->generate($request, $locale)
        );
    }
}
