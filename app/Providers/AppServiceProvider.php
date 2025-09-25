<?php
namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
	public function register(): void
	{
	}

	public function boot(): void
	{
		View::composer('*', function ($view) {
			$view->with('authUser', Auth::user());
		});
          Blade::componentNamespace('App\\View\\Components', 'components');
        Blade::componentNamespace('App\\View\\Components\\Enseignant', 'enseignant.components');

        // Aliases pour les composants
        Blade::component('enseignant.components.enseignant-header', 'enseignant-header');
        Blade::component('enseignant.components.seance-header', 'seance-header');
        Blade::component('enseignant.components.alert', 'alert');
        Blade::component('enseignant.components.presence-legend', 'presence-legend');
        Blade::component('enseignant.components.empty-class-alert', 'empty-class-alert');
        Blade::component('enseignant.components.read-only-presences', 'read-only-presences');
        Blade::component('enseignant.components.tips-section', 'tips-section');
	}


}
