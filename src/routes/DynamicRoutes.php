<?php

namespace RoleRight\UserAccess\Routes;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use RoleRight\UserAccess\Models\Roles;
use Illuminate\Routing\RouteCollection;
use RoleRight\UserAccess\Models\RBACConfiguration;
use RoleRight\UserAccess\Models\InterfaceAccess;
use RoleRight\UserAccess\Models\UserRoleMapping;
use RoleRight\UserAccess\Controllers\GuestRedirectController;
use RoleRight\UserAccess\Controllers\MenuController;

try{

    $connection = env('DB_CONNECTION');
    $dbConn = \DB::connection($connection);
  
    // Try to get user_id and interface_type from config (set by ServiceProvider from session cookie)
    $user_id = config('useraccess.current_user_id') ?? '';
    $interface_type = config('useraccess.interface_type');
 
    $roleid = 0;
    $menu_typeArray = $access_forArr = [];
    if ($user_id) {
        $userRoleMapping = new UserRoleMapping();
        $role_id = $userRoleMapping->getUserRole($user_id);
        if($role_id){
            $menu_typeArray = Roles::whereIn('id', $role_id)->pluck('interface_access')->toArray();
            $access_forArr = (is_array($menu_typeArray) && count($menu_typeArray) > 0 )  ? explode(",",$menu_typeArray[0] ) :  [];
        
            $roleid =  (is_array($role_id) && count($role_id) > 0 )  ?  $role_id[0] : "";
        }
    }
    $access_forArr = array_values(array_filter(array_map('trim', $access_forArr), fn ($type) => $type !== ''));
    $explicitInterface = is_string($interface_type) && trim($interface_type) !== ''
        ? InterfaceAccess::where('name', trim($interface_type))->first()
        : null;
    if ($explicitInterface) {
        $access_forArr[] = $explicitInterface->id;
    } elseif ($roleid && $access_forArr === []) {
        $defaultInterface = config('useraccess.default_interface_type', 'Admin');
        if (is_string($defaultInterface) && trim($defaultInterface) !== '') {
            $defaultInterfaceId = InterfaceAccess::where('name', trim($defaultInterface))->value('id');
            if ($defaultInterfaceId !== null) {
                $access_forArr[] = $defaultInterfaceId;
            }
        }
    }
    $dataAdminQuery = $dbConn->table('module_action')
        ->select('module_action.*')
        ->where('module_action.status', 1);

    $guestRoutes = $user_id ? [] : (clone $dataAdminQuery)
        ->select('action', 'route_type', 'extra_options')->get();

    // Apply menuCondition (FIND_IN_SET for each interface access)
    if (!empty($access_forArr)) {
        $dataAdminQuery->where(function ($q) use ($access_forArr) {
            foreach ($access_forArr as $type) {
                if (trim($type) !== '') {
                    $q->orWhereRaw('FIND_IN_SET(?, module_action.menu_type)', [trim($type)]);
                }
            }
        });
    }

    // Apply permissionCondition
    if (! $explicitInterface) {
        $dataAdminQuery->where(function ($query) use ($user_id, $roleid) {
            if (empty($user_id) || empty($roleid)) {
                // Guest or no role
                $query->whereRaw("COALESCE(JSON_UNQUOTE(JSON_EXTRACT(extra_options, '$.filters')), '') = ''")
                ->orWhere('extra_options', 'LIKE', '%"filters":""%');
            } else {
                // Logged in user with role
                $query->where(function ($q) use ($user_id, $roleid) {
                    $q->whereIn('module_action.id', function ($sub) use ($roleid) {
                        $sub->select('action_id')->from('role_action')->where('role_id', $roleid);
                        })
                        ->orWhereIn('module_action.id', function ($sub) use ($user_id, $roleid) {
                            $sub->select('action_id')->from('right_action')->where('user_id', $user_id)->where('role_id', $roleid);
                        });
                }) 
                ->orWhere('extra_options', 'LIKE', '%"filters":""%');
                // ->orWhere('extra_options', 'LIKE', '%"filters":"auth"%');
            }
        });
    }
    $dataAdmin = $dataAdminQuery->orderBy('menu_sequence')->get()->toArray();
        // });
    
    // dd($dataAdmin->toSql(), $dataAdmin->getBindings());
    // echo "<pre>";print_r($dataAdmin ); die; 
    $dataAdmin = json_decode(json_encode($dataAdmin), true);
    $urlArr = [];
    foreach ($dataAdmin as $key => $value) {
        $controller = $value['controller']; 
        $method = $value['method'] != '' ? $value['method'] : 'index';
        $request_method = explode(",", $value['route_type']);
        $extra_options = json_decode($value['extra_options'], 1);
        $routeMiddleware = ($extra_options['filters'] ?? '') ?: ($explicitInterface->middleware ?? '');
        $filter = $routeMiddleware === '' ? [] : explode(',', str_replace(' ', '', $routeMiddleware));
        $route_name = $extra_options['route_name'] ?? '';
        $prefix = $extra_options['prefix'] ?? '';

        $action = $value['action'];

        if (!empty($prefix) && (str_starts_with($action, '/' . $prefix) || str_starts_with($action, $prefix))) {
            $prefix = '';
        }
        // if(count($filter) > 0 ){
            if(class_exists($controller) && method_exists($controller, $method)){
                if (count($request_method) > 1) {
                    Route::prefix($prefix)->match($request_method,$action, [$controller, $method])->middleware($filter)->name($route_name);
                    $urlArr[] = $route_name;
                }else{
                    $request_method = $request_method[0];
                    Route::prefix($prefix)->$request_method($action, [$controller, $method])->middleware($filter)->name($route_name);
                    $urlArr[] = $route_name;
                }
                // The sequence page shares the existing menu-update permission
                // and middleware, so older installs need no new permission seed.
                if ($controller === MenuController::class && $method === 'update'
                    && $route_name === 'useraccess.menu.update') {
                    $sequencePath = preg_replace('#/update/\{[^/]+\}$#', '/sequence', $action);
                    Route::prefix($prefix)->get($sequencePath, [MenuController::class, 'sequence'])
                        ->middleware($filter)->name('useraccess.menu.sequence');
                    $urlArr[] = 'useraccess.menu.sequence';
                }
            }
        // }else{
        //     if(class_exists($controller) && method_exists($controller, $method)){
        //         if (count($request_method) > 1) {
        //             Route::prefix($prefix)->match($request_method,$action, [$controller, $method])->name($route_name);
        //             $urlArr[] = $route_name;
        //         }else{
        //             $request_method = $request_method[0];
        //             Route::prefix($prefix)->$request_method($action, [$controller, $method])->name($route_name);
        //             $urlArr[] = $route_name;
        //         }
        //     }
        // }
    }
    unset($dataAdmin, $value, $key);

    // Read settings inside this try block. A booted callback executes later,
    // outside its catch, and must not query tables that an upgrade has yet to create.
    $content = [];
    $RBACConfiguration = RBACConfiguration::where('config_key', 'useraccess_config')->first();
    if(isset($RBACConfiguration)){
        $content = $RBACConfiguration->toArray();
        $content = json_decode($content['config_value'], true);
    }
    $menu_migrated = $content['menu_migrated'] ?? 'no';

    app()->booted(function () use ($urlArr, $menu_migrated, $guestRoutes) {
        // $menu_migrated =  'no';
        if ($menu_migrated == "yes") {
            $routes = Route::getRoutes()->getRoutes();   
            $newCollection = new RouteCollection();
            $excludeModules = ["", "Profile","Register","Login","Password","Verification","Logout","Confirm Password"];
            foreach ($routes as $route) {
                $module_label  = "";
                $routenames = [];
                if($route->getName() !== null || $route->getName() != ""){
                    $routenames = explode(".", $route->getName());
                    if(count($routenames) > 0){
                        if( $routenames[0] == "admin" && count($routenames) > 1){
                            $module_label = str_replace('-', ' ', $routenames[1]);
                        }else{
                            $module_label = str_replace('-', ' ', $routenames[0]);
                        }
                    }
                }else{
                    $module_label = str_replace('-', ' ', $route->uri());
                }
                $module_label = ltrim(ucwords(str_replace('_', ' ', $module_label)));
                
                $routeName = $route->getName();
                $isAllowed = false;
                
                if ($routeName) {
                    if (in_array($routeName, $urlArr)) {
                        $isAllowed = true;
                    } else {
                        // Allow resource routes if their index/base route is allowed
                        $baseName = preg_replace('/\.(index|create|store|show|edit|update|destroy|list)$/', '', $routeName);
                        if ($baseName !== $routeName && (in_array($baseName . '.list', $urlArr) || in_array($baseName . '.index', $urlArr) || in_array($baseName, $urlArr))) {
                            $isAllowed = true;
                        }
                    }
                }

                if ($route->getName() === 'useraccess.sso.callback'
                    || $isAllowed
                    || str_starts_with($route->uri(), 'api/')
                    || $route->uri() == "login" 
                    || $route->getActionName() == "Closure" 
                    || in_array($module_label, $excludeModules)
                ) {
                    $newCollection->add($route); // keep only matching
                }
            } 
            app('router')->setRoutes($newCollection);
            $newCollection->refreshNameLookups();
            $newCollection->refreshActionLookups();
        }

        if (count($guestRoutes) === 0) {
            return;
        }

        $registeredMethods = [];
        foreach (Route::getRoutes()->getRoutes() as $route) {
            foreach ($route->methods() as $method) {
                $registeredMethods[$route->uri()][$method] = true;
            }
        }

        foreach ($guestRoutes as $managedRoute) {
            $options = json_decode($managedRoute->extra_options, true);
            $prefix = trim($options['prefix'] ?? '', '/');
            $uri = trim($managedRoute->action, '/');
            if ($prefix !== '' && $uri !== $prefix && !str_starts_with($uri, $prefix.'/')) {
                $uri = trim($prefix.'/'.$uri, '/');
            }
            if ($uri === '' || $uri === 'sso/callback') {
                continue;
            }

            $methods = array_map('strtoupper', explode(',', $managedRoute->route_type));
            if (in_array('GET', $methods, true)) {
                $methods[] = 'HEAD';
            }
            $methods = array_intersect(
                ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                $methods
            );
            $methods = array_diff($methods, array_keys($registeredMethods[$uri] ?? []));
            if ($methods === []) {
                continue;
            }

            // This route only returns a redirect or a 404. Expired form tokens
            // must not block the redirect before the session check can run.
            Route::match($methods, $uri, GuestRedirectController::class)
                ->middleware('web')
                ->withoutMiddleware([
                    \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
                    \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
                ]);
            foreach ($methods as $method) {
                $registeredMethods[$uri][$method] = true;
            }
        }
    });
}catch(\Exception $e){
    
}
