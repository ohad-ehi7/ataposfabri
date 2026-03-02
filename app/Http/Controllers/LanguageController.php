<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{

	public function switchLocale(Request $request, $locale)
	{


		if (in_array($locale, ['en', 'fr', 'es', 'ht'])) {
			return redirect()->back()->withCookie(cookie('app_locale', $locale, 60 * 24 * 30));
		}
		return redirect()->back();
	}
}
