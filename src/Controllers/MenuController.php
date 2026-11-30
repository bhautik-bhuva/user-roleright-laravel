<?php

namespace RoleRight\UserAccess\Controllers;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use RoleRight\UserAccess\Models\ModuleAction;
 
use RoleRight\UserAccess\Models\RBACConfiguration;
use RoleRight\UserAccess\Models\InterfaceAccess;
use RoleRight\UserAccess\Services\MenuSequence;

class MenuController extends Controller{
    private $useraccessData;
    public function __construct(){
        $content = $this->useraccessData = [];
        $Configuration = RBACConfiguration::where('config_key', 'useraccess_config')->first();
        if(isset($Configuration)){
            $content = $Configuration->toArray();
            $this->useraccessData = json_decode($content['config_value'], true);
        }
    }
    public function list(){
        $menus = ModuleAction::all()->filter(function ($item) {
            return !Str::contains($item->controller, 'RoleRight\\UserAccess') ;
        })->map(function ($menu) {
            $accessIds = explode(',', $menu->menu_type);
            $menu->access_types = InterfaceAccess::whereIn('id', $accessIds)->pluck('name')->toArray();
            return $menu;
        });

        $frontendView = $this->useraccessData['frontend'] == 'tailwind' ? 'useraccess::tailwind.menu.index' : 'useraccess::bootstrap.menu.index';
        return view($frontendView, compact('menus') );
    }
    public function sequence(){
        $moduleGroups = ModuleAction::orderBy('menu_sequence')->orderBy('id')->get()->unique('module_label')->values();

        return view('useraccess::menu.sequence-page', compact('moduleGroups'));
    }
    public function create(Request $request){
        $data['controllers'] = $this->controllersName();
        $data['accessFor'] = InterfaceAccess::all()->toArray();
        $data['moduleLabels'] = ModuleAction::orderBy('module_label')->pluck('module_label')
            ->filter(fn ($label) => $label !== null && $label !== '')->uniqueStrict()->values()->all();
        $frontendView = $this->useraccessData['frontend'] == 'tailwind' ? 'useraccess::tailwind.menu.create' : 'useraccess::bootstrap.menu.create';
        return view($frontendView, compact('data'));
    }
    public function store(Request $request){
        $moduleLabel = $request->filled('module_label') ? $request->input('module_label') : $request->input('new_module_label');
        $inputData = [
            'name' => $request->name,
            'controller' => $request->controller,
            'method' => $request->method,
            'action' => $request->action,
            'route_name' => $request->route_name,
            'prefix' => $request->prefix,
            'route_type' => isset($request->route_type) ? implode(",",$request->route_type) : '',
            'menu_type' => $request->menu_type,
            'menu_label' => $request->menu_label,
            'menu_status' => $request->menu_status,
            'menu_order' => $request->menu_order,
            'menu_icon' => $request->menu_icon,
            'module_label' => $moduleLabel,
            // 'extra_options' => isset($request->extra_options) ? json_encode(["filters"=> implode(",",$request->extra_options) ], true) : "",
            'status' => $request->status
        ];
        $validator = Validator::make( $inputData, [
            'name' => 'required',
            'controller' => 'required',
            'method' => 'required',
            'action' => 'required',
            'route_name' => 'required',
            'prefix' => 'nullable',
            'route_type' => 'required',
            'menu_type' => 'required',
            'menu_label' => 'required',
            'menu_status' => 'required',
            'menu_order' =>'required|numeric',
            'menu_icon'   => 'required',
            'module_label' => 'required|string|max:255',
            'status' => 'required',
            // 'extra_options' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect('/useraccess/menu/create')
                ->withErrors($validator)
                ->withInput();
        }else{
            // Check if the menu already exists
            $existingMenu = ModuleAction::where('controller', $request->controller)
                ->where('method', $request->method)
                ->first();

            if ($existingMenu) {
                return redirect('/useraccess/menu/create')
                    ->with('route_error','The route with selected controller and method is already exists.' )
                    ->withInput();
            }

            $route_name = isset($request->route_name) ?  $request->route_name : '';
            $prefix = isset($request->prefix) ?  $request->prefix : '';
            $filters = isset($request->extra_options) ? implode(",",$request->extra_options) : "";

            $extra_option = ["filters" => $filters,"route_name" => $route_name,"prefix" => $prefix] ;
            $requestData = [
                'name' => $request->name,
                'controller' => $request->controller,
                'method' => $request->method,
                'action' => $request->action,
                'route_type' => isset($request->route_type) ? implode(",",$request->route_type) : '',
                'menu_type' => $request->menu_type,
                'menu_label' => $request->menu_label,
                'menu_status' => $request->menu_status,
                'menu_order' => $request->menu_order,
                'menu_icon' => $request->menu_icon,
                'module_label' => $moduleLabel,
                'extra_options' => json_encode($extra_option, true) ,
                'status' => $request->status
            ];
            $requestData['menu_type'] = implode(",", $request->menu_type);

            app(MenuSequence::class)->save(new ModuleAction, $requestData);
            return redirect('/useraccess/menu/list')->with('success', 'Menu created successfully.');
        }
    }
    public function edit( ModuleAction $moduleAction){
        $data['controllers'] = $this->controllersName();
        $data['menuOrder'] = ModuleAction::orderBy('menu_sequence')->orderBy('id')->get()->unique('module_label')->toArray();
        $class = $moduleAction->controller;
		// $classObj = new $class();
        $reflectionClass = new \ReflectionClass($class);

		$Ignore = array("__construct","__destruct",'middleware', 'getMiddleware', 'callAction', '__call', 'authorize', 'authorizeForUser','parseAbilityAndArguments','normalizeGuessedAbilityName','authorizeResource','resourceAbilityMap','resourceMethodsWithoutModels','validateWith','validate','validateWithBag','getValidationFactory');
		// $methods = array_diff(get_class_methods($classObj), $Ignore);
        $methods = array_diff(
            array_map(fn($m) => $m->getName(), $reflectionClass->getMethods(\ReflectionMethod::IS_PUBLIC | \ReflectionMethod::IS_PROTECTED | \ReflectionMethod::IS_PRIVATE)),
            $Ignore
        );
		$methodWithNumArgus = array();
		foreach ($methods as $key => $value) {
			// $reflection = new \ReflectionMethod($class, $value);
            $reflection = $reflectionClass->getMethod($value);
			$parameters = $reflection->getParameters();

			$methodWithNumArgus[$key][$value]['num'] = count($parameters);
			foreach ($parameters as $parameter) {
				$parameterName = $parameter->getName();
				$parameterType = $parameter->getType();

				if ($parameterType !== null) {
					$parameterTypeName = $parameterType->getName();
                    $parameterTypeName = method_exists($parameterType, 'getName') ? $parameterType->getName() : (string) $parameterType;
					$methodWithNumArgus[$key][$value]['argus'][] = '$'.$parameterName;
				} else {
					$methodWithNumArgus[$key][$value]['argus'][] = '$'.$parameterName;
				}
			}
		}
		$edit_methods = array_values($methodWithNumArgus);
        $accessFor = InterfaceAccess::all()->toArray();
        $frontendView = $this->useraccessData['frontend'] == 'tailwind' ? 'useraccess::tailwind.menu.edit' : 'useraccess::bootstrap.menu.edit';
        return view($frontendView, compact('data','moduleAction','edit_methods','accessFor'));
    }
    public function update( Request $request,ModuleAction $moduleAction){
        // Use the existing update route and its menu permissions for reordering.
        if ($request->has('module_order')) {
            $validated = Validator::make($request->all(), [
                'module_order' => 'required|array|min:1',
                'module_order.*' => 'required|string|max:255|distinct:strict',
            ])->validate();
            app(MenuSequence::class)->reorder($validated['module_order']);

            return redirect()->route('useraccess.menu.sequence')->with('success', 'Menu sequence saved successfully.');
        }

        $inputData = [
            'name' => $request->name,
            'controller' => $request->controller,
            'method' => $request->method,
            'action' => $request->action,
            'route_name' => $request->route_name,
            'prefix' => $request->prefix,
            'route_type' => isset($request->route_type) ? implode(",",$request->route_type) : '',
            'menu_type' => $request->menu_type,
            'menu_label' => $request->menu_label,
            'menu_status' => $request->menu_status,
            'menu_sequence' => $request->menu_sequence,
            'menu_order' => $request->menu_order,
            'menu_icon' => $request->menu_icon,
            'module_label' => $request->module_label,
            // 'extra_options' => isset($request->extra_options) ? json_encode(["filters"=> implode(",",$request->extra_options) ], true) : "",
            'status' => $request->status
        ];
        $validator = Validator::make( $inputData, [
            'name' => 'required',
            'controller' => 'required',
            'method' => 'required',
            'action' => 'required',
            'route_name' => 'required',
            'prefix' => 'nullable',
            'route_type' => 'required',
            'menu_type' => 'required',
            'menu_label' => 'required',
            'menu_status' => 'required',
            'menu_sequence' =>'required|integer|min:1|max:2147483647',
            'menu_order' =>'required|numeric',
            'menu_icon'   => 'required',
            'module_label' => 'required|string|max:255',
            'status' => 'required',
            // 'extra_options' => 'required'
        ]);
        if ($validator->fails()) {
            return redirect('/useraccess/menu/edit/'.$moduleAction->id )
                ->withErrors($validator)
                ->withInput();
        }else{
            // Check if the menu already exists
            // p($inputData);

            $existingMenu = ModuleAction::where('controller', $request->controller)
                ->where('method', $request->method)
                ->where('id', '!=', $moduleAction->id)
                ->first();

            if ($existingMenu) {
                return redirect('/useraccess/menu/edit/'.$moduleAction->id)
                    ->with('route_error','The route with selected controller and method is already exists.' )
                    ->withInput();
            }
            $route_name = isset($request->route_name) ?  $request->route_name : '';
            $prefix = isset($request->prefix) ?  $request->prefix : '';
            $filters = isset($request->extra_options) ? implode(",",$request->extra_options) : "";

            $extra_option = ["filters" => $filters,"route_name" => $route_name,"prefix" => $prefix] ;
            $requestData = [
                'name' => $request->name,
                'controller' => $request->controller,
                'method' => $request->method,
                'action' => $request->action,
                'route_type' => isset($request->route_type) ? implode(",",$request->route_type) : '',
                'menu_type' => $request->menu_type,
                'menu_label' => $request->menu_label,
                'menu_status' => $request->menu_status,
                'menu_sequence' => $request->menu_sequence,
                'menu_order' => $request->menu_order,
                'menu_icon' => $request->menu_icon,
                'module_label' => $request->module_label,
                'extra_options' => json_encode($extra_option, true) ,
                'status' => $request->status
            ];
            $requestData['menu_type'] = implode(",", $request->menu_type);

            app(MenuSequence::class)->save($moduleAction, $requestData);
            return redirect('/useraccess/menu/edit/'.$moduleAction->id)->with('success', 'Menu updated successfully.');
        }
    }
    public function delete(ModuleAction $moduleAction){
        // p($moduleAction);
        $moduleAction->delete();
        return redirect('/useraccess/menu/list')->with('success', 'Menu deleted successfully.');
    }
    public function bulkDelete(Request $request){
        $ids = $request->ids;
        if (is_array($ids) && count($ids) > 0) {
            ModuleAction::whereIn('id', $ids)->delete();
            return response()->json(['success' => true, 'message' => 'Selected menus deleted successfully.']);
        }
        return response()->json(['success' => false, 'message' => 'No menus selected.'], 400);
    }

    // get all controllers name
    public function controllersName(){
        $rescontrollers = [];
        $controllersDir = app_path('Http/Controllers');
        
        if (is_dir($controllersDir)) {
            $files = \Illuminate\Support\Facades\File::allFiles($controllersDir);
            foreach ($files as $file) {
                if ($file->getExtension() === 'php') {
                    $className = $file->getFilenameWithoutExtension();
                    
                    if (!in_array($className, ['Controller', 'BaseController'])) {
                        $relativePath = $file->getRelativePath();
                        $namespace = 'App\\Http\\Controllers' . ($relativePath ? '\\' . str_replace('/', '\\', $relativePath) : '');
                        $fqcn = $namespace . '\\' . $className;
                        
                        if (class_exists($fqcn)) {
                            $rescontrollers[$fqcn] = $fqcn;
                        }
                    }
                }
            }
        }

        // Add custom packages from vendor/destroking (excluding user-roleright)
        $packageVendorDir = base_path('vendor/destroking');
        if (is_dir($packageVendorDir)) {
            $packages = scandir($packageVendorDir);
            foreach ($packages as $pkg) {
                if ($pkg === '.' || $pkg === '..' || $pkg === 'user-roleright') {
                    continue;
                }

                $controllerDir = $packageVendorDir . DIRECTORY_SEPARATOR . $pkg . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Controllers';
                if (is_dir($controllerDir)) {
                    $files = \Illuminate\Support\Facades\File::allFiles($controllerDir);
                    foreach ($files as $file) {
                        if ($file->getExtension() === 'php') {
                            $className = $file->getFilenameWithoutExtension();
                            
                            $content = file_get_contents($file->getPathname());
                            if (preg_match('/namespace\s+([^;]+);/', $content, $matches)) {
                                $namespace = trim($matches[1]);
                                $fqcn = $namespace . '\\' . $className;
                                if (class_exists($fqcn) && $className !== 'Controller' && $className !== 'BaseController') {
                                    $rescontrollers[$fqcn] = $fqcn;
                                }
                            }
                        }
                    }
                }
            }
        }
        
		return $rescontrollers;
	}
    public function getDirContents($dir, &$results = array()) {
		$files = scandir($dir);
		foreach ($files as $key => $value) {
			$path = realpath($dir . DIRECTORY_SEPARATOR . $value);
			if (!is_dir($path)) {
				$path = str_replace([app_path('Http').DIRECTORY_SEPARATOR.'Controllers'.DIRECTORY_SEPARATOR, app_path('Http').DIRECTORY_SEPARATOR.'Controllers', '.php'], "", $path);
				$results[] = ltrim(str_replace(DIRECTORY_SEPARATOR, "\\", $path), "\\");
				$path = str_replace([app_path('Http')."\Controllers\\", app_path('Http')."\Controllers", ".php"], "", $path);
				$results[] = ltrim(str_replace('/',"\\",$path),"\\");
			} else if ($value != "." && $value != "..") {
				$this->getDirContents($path, $results);
			}
		}

		return $results;
	}
    // AJAX : get all methods based on controllersName
    public function methodNames(Request $request){
        $className = $request['controller'];
        $class = $className;
		// $classObj = new $class();
        $reflectionClass = new \ReflectionClass($class);

		$Ignore = array("__construct","__destruct",'middleware', 'getMiddleware', 'callAction', '__call', 'authorize', 'authorizeForUser','parseAbilityAndArguments','normalizeGuessedAbilityName','authorizeResource','resourceAbilityMap','resourceMethodsWithoutModels','validateWith','validate','validateWithBag','getValidationFactory');
		// $methods = array_diff(get_class_methods($classObj), $Ignore);
        $methods = array_diff(
            array_map(fn($m) => $m->getName(), $reflectionClass->getMethods(\ReflectionMethod::IS_PUBLIC | \ReflectionMethod::IS_PROTECTED | \ReflectionMethod::IS_PRIVATE)),
            $Ignore
        );

		$methodWithNumArgus = array();
		foreach ($methods as $key => $value) {
			// $reflection = new \ReflectionMethod($class, $value);
            $reflection = $reflectionClass->getMethod($value);
			$parameters = $reflection->getParameters();

			$methodWithNumArgus[$key][$value]['num'] = count($parameters);
			foreach ($parameters as $parameter) {
				$parameterName = $parameter->getName();
				$parameterType = $parameter->getType();

				if ($parameterType !== null) {
					$parameterTypeName = method_exists($parameterType, 'getName') ? $parameterType->getName() : (string) $parameterType;
					$methodWithNumArgus[$key][$value]['argus'][] = '$'.$parameterName;
				} else {
					$methodWithNumArgus[$key][$value]['argus'][] = '$'.$parameterName;
				}
			}
		}
		$result = array_values($methodWithNumArgus);
		return json_encode($result);
	}
}
