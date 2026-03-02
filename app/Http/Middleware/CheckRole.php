<?php
	namespace App\Http\Middleware;

	use Closure;
	use Illuminate\Http\Request;
	use Illuminate\Support\Facades\Auth;
	use Symfony\Component\HttpFoundation\Response;

	class CheckRole
	{
		/**
			* Handle an incoming request.
			*
			* @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
			*/
		public function handle(Request $request, Closure $next): Response
		{
			if (Auth::check()) {
				$user = Auth::user();

				if ($user->role_id == 3) {
					// List of routes that should be excluded from the redirect (means routes we give the cashier to have access with)
					$excludedRoutes = ['admin.cart.allProducts', 'admin.user.admAccountCheck'];
					// Check if the current route is one of the excluded routes
					if (!in_array($request->route()->getName(), $excludedRoutes) && !$request->routeIs('admin.pos.index')) {
						return redirect()->route('admin.pos.index');
					}
				}
			}
			//  else {
			// 	return redirect()->route('login');
			// }

			return $next($request);
		}
	}