<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Turn a backend ApiException into a redirect-back response that surfaces
     * the engine's validation errors through Laravel's normal $errors bag.
     */
    protected function apiBack(ApiException $e): RedirectResponse
    {
        $errors = ! empty($e->errors) ? $e->errors : ['general' => [$e->getMessage()]];

        return back()->withInput()->withErrors($errors)->with('error', $e->getMessage());
    }
}
