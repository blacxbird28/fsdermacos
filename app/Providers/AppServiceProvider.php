<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ContactUs;
use Illuminate\Http\Request;    
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(Request $request)
    {
        //
        $contactUs = ContactUs::all();

        $contactUs = $contactUs[0];

        View::share('contactUs', $contactUs);

        if (str_contains($this->app->request->getRequestUri(), 'admin')) {  
            Paginator::defaultView('pagination::argon-info');
        } else {
            Paginator::defaultView('pagination::default');
        }

    }
}
