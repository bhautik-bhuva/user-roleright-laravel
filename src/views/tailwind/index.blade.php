@extends('laravelMain::' . $layout_file)

@section('title', 'Useraccess Panel')
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
@endpush

@section('content')
@include('useraccess::package-update', ['tailwind' => true])
@if(session('success'))
<div class="my-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-md" role="alert">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="row mt-3">
    <div class="col-md-12">
        <div class="my-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md" role="alert">{{ session('error') }}</div>
    </div>
</div>
@endif
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
    <!-- Change Useraccess Settings Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Change Useraccess Settings</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        @if(Route::has('useraccess.update.setting'))
            <form action="{{ route('useraccess.update.setting') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="user_table" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">User Table</label>
                    <input type="text" name="user_table" id="user_table" 
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('user_table') border-red-500 @enderror" 
                        placeholder="User Table" value="{{ old('user_table',  $content['user_table'])  }}">
                    @error('user_table')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    @php $layout_path = str_replace(str_replace('\\', '/', base_path()). "/" , '', str_replace('\\', '/', $content['layout_path'])) @endphp
                    <label for="layout_path" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Layout Path</label>
                    <input type="text" name="layout_path" id="layout_path" 
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('layout_path') border-red-500 @enderror" 
                        placeholder="Layout Path" value="{{ old('layout_path', $layout_path) }}">
                    @error('layout_path')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="yield_container" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Yield container</label>
                    <input type="text" name="yield_container" id="yield_container" 
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('yield_container') border-red-500 @enderror"
                        placeholder="Yield container" value="{{ old('yield_container', $content['yield_container']) }}">
                    @error('yield_container')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="frontend" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Frontend Framework</label>
                    <select name="frontend" id="frontend" 
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('frontend') border-red-500 @enderror">
                        <option value="bootstrap" {{ old('frontend', $content['frontend'] ?? 'bootstrap') == 'bootstrap' ? 'selected' : '' }}>Bootstrap</option>
                        <option value="tailwind" {{ old('frontend', $content['frontend'] ?? 'bootstrap') == 'tailwind' ? 'selected' : '' }}>Tailwind</option>
                    </select>
                    @error('frontend')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="menu_migrated" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Migrated Menu</label>
                    <select name="menu_migrated" id="menu_migrated" 
                        class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('menu_migrated') border-red-500 @enderror">
                        <option value="no" {{ old('menu_migrated', $content['menu_migrated'] ?? 'no') == 'no' ? 'selected' : '' }}>No</option>
                        <option value="yes" {{ old('menu_migrated', $content['menu_migrated'] ?? 'no') == 'yes' ? 'selected' : '' }}>Yes</option>
                    </select>
                    @error('menu_migrated')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">Update</button>
                </div>
            </form>
        @endif
    </div>

    <!-- File Explanation Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">File Explanation</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-600 dark:text-gray-400">
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">public/assets/vendor/useraccess/hierarchical/images/</strong> - Used to store package assets.
            </li> 
        </ul>
        <br> 
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Bootstrap Frontend Framework css and js</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">

        <ul class="  text-sm text-gray-600 dark:text-gray-400">
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">- public/assets/vendor/useraccess/hierarchical/hierarchical-bootstrap.css</strong>
            </li>
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">- public/assets/vendor/useraccess/hierarchical/hierarchical-checkboxes.js</strong>
            </li>
        </ul>
    </div>

    <!-- Menu Structure Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Menu Structure</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-600 dark:text-gray-400">
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">icon_class</strong> - Used for icon in menu</li>
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">module_label</strong> - Used for Main menu</li>
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">menu_sequence</strong> - Used for sequence of Main menu</li>
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">menu_label</strong> - Used for menu label located under main menu</li>
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">menu_order</strong> - Used for sequence of sub menu</li>
            <li class="py-2"><strong class="text-gray-950 dark:text-gray-200">menu_type</strong> - Contains Role access or user access</li>
        </ul>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
    <!-- Useful Links Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Useful Links</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        
        <div class="space-y-4">
            <div>
                <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Useraccess plugin Links</h5>
                <div class="flex flex-wrap gap-2">
                    @if (Route::has('useraccess.interface-access.list'))
                    <a class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-700 transition" href="{{ route('useraccess.interface-access.list') }}">Access For</a>
                    @endif
                    @if (Route::has('useraccess.menu.list'))
                    <a class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-700 transition" href="{{ route('useraccess.menu.list') }}">Menu</a>
                    @endif
                    @if (Route::has('useraccess.role.list'))
                    <a class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-700 transition" href="{{ route('useraccess.role.list') }}">Roles</a>
                    @endif
                    @if (Route::has('useraccess.user.list'))
                    <a class="px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs hover:bg-indigo-700 transition" href="{{ route('useraccess.user.list') }}">Users</a>
                    @endif
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Migrate Routes Links / Menu Json</h5>
                <div class="flex flex-wrap gap-2">
                    @if (Route::has('menu.json'))
                        <a class="px-3 py-1.5 bg-cyan-600 text-white rounded-md text-xs hover:bg-cyan-700 transition" target="_blank" href="{{ route('menu.json') }}">Menu Json</a>
                    @endif
                    @if (Route::has('useraccess.menu.migrate'))
                        @php $isMenuMigratedYes = (($content['menu_migrated'] ?? 'no') === 'yes'); @endphp
                        <button type="button" 
                                id="btnOpenMigrateModal" 
                                data-migrated="{{ $isMenuMigratedYes ? 'yes' : 'no' }}" 
                                class="px-3 py-1.5 bg-cyan-600 text-white rounded-md text-xs hover:bg-cyan-700 transition cursor-pointer">
                            Migrate Current Routes
                        </button>

                        <!-- Modal 1: Confirmation Modal (when menu_migrated is 'no') -->
                        <div id="migrateConfirmModal" 
                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 overflow-y-auto"
                             style="display: none;">
                            <div class="bg-white dark:bg-gray-800 rounded-lg max-w-md w-full p-6 shadow-xl border border-gray-200 dark:border-gray-700 transform transition-all"
                                 onclick="event.stopPropagation()">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Confirm Migration</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
                                    Are you sure you want to migrate current routes to menu?
                                </p>
                                <div class="flex justify-end gap-3">
                                    <button type="button" 
                                            id="btnCloseMigrateModal" 
                                            class="px-4 py-2 text-sm rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition cursor-pointer">
                                        Cancel
                                    </button>
                                    <a href="{{ route('useraccess.menu.migrate') }}" 
                                       class="px-4 py-2 text-sm rounded-md bg-cyan-600 text-white hover:bg-cyan-700 transition font-medium cursor-pointer">
                                        Migrate
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Modal 2: Warning / Inform Modal (when menu_migrated is 'yes') -->
                        <div id="migrateWarningModal" 
                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 overflow-y-auto"
                             style="display: none;">
                            <div class="bg-white dark:bg-gray-800 rounded-lg max-w-md w-full p-6 shadow-xl border border-amber-200 dark:border-amber-700 transform transition-all"
                                 onclick="event.stopPropagation()">
                                <div class="flex items-center gap-2 mb-2 text-amber-600 dark:text-amber-400">
                                    <i class="bi bi-exclamation-triangle-fill text-xl"></i>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Please Set Migrated Menu to "No"</h3>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
                                    Migrated Menu is currently set to <strong>"Yes"</strong>. Please change <strong>Migrated Menu</strong> to <strong>"No"</strong> in the settings form and click <strong>Update</strong> before running migration.
                                </p>
                                <div class="flex justify-end">
                                    <button type="button" 
                                            id="btnCloseWarningModal" 
                                            class="px-4 py-2 text-sm rounded-md bg-amber-600 text-white hover:bg-amber-700 transition font-medium cursor-pointer">
                                        OK
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <p class="text-xs text-red-500 mt-2">Note: This package will migrate routes which have both a controller and a method. The route, which directly returns a view, will not be migrated.</p>
        </div>
    </div>

    <!-- Replace Code in Layout File Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Replace code in selected layout path file</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
            <p><strong class="text-gray-950 dark:text-gray-200">Replace Code,</strong></p>
            <pre class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 p-3 rounded-md text-xs overflow-x-auto"><code>&lt;main&gt;
    @{{ $slot }}
&lt;/main&gt;</code></pre>
            <p><strong class="text-gray-950 dark:text-gray-200">With below code</strong></p>
            <pre class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 p-3 rounded-md text-xs overflow-x-auto"><code>&lt;main&gt;
    @@if (request()-&gt;is('useraccess/*') || request()-&gt;is('useraccess'))
        &lt;div class="container mx-auto"&gt;
            @@yield('content')
        &lt;/div&gt;
    @@else
        &lt;div class="container mx-auto"&gt;
            @{{ $slot }}
        &lt;/div&gt;
    @@endif
&lt;/main&gt;</code></pre>
        </div>
    </div>
</div>

<!-- Available Commands Card -->
<div class="mt-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Available Commands</h4>
        <hr class="border-gray-200 dark:border-gray-700 mb-4">
        <ul class="divide-y divide-gray-200 dark:divide-gray-700 text-sm text-gray-600 dark:text-gray-400">
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">To install package :</strong><br>
                <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- composer require techaxion/user-roleright-laravel</code><br>
                <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- php artisan useraccess:init-config</code>
            </li>
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">To update package :</strong><br>
                <div class="flex items-center justify-between w-full mt-1">
                    <div>
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- composer update techaxion/user-roleright-laravel</code><br>
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- php artisan useraccess:update</code>
                    </div>
                    <div class="text-center px-4 font-bold text-gray-700 dark:text-gray-300">
                        OR
                    </div>
                    <div class="text-right">
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- composer run update-useraccess</code>
                    </div>
                </div>
            </li>
            <li class="py-3">
                <strong class="text-gray-950 dark:text-gray-200">To remove package :</strong><br>
                <div class="flex items-center justify-between w-full mt-1">
                    <div>
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- php artisan useraccess:remove</code><br>
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- composer remove techaxion/user-roleright-laravel</code>
                    </div>
                    <div class="text-center px-4 font-bold text-gray-700 dark:text-gray-300">
                        OR
                    </div>
                    <div class="text-right">
                        <code class="bg-gray-100 dark:bg-gray-700 px-1 py-0.5 rounded text-indigo-600 dark:text-indigo-400">- composer run remove-useraccess</code>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</div>

<div class="mt-6">
    <label for="html_content" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">HTML Content</label>
    <textarea class="language-php w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900" name="html_content" rows="30" id="html_content">
        @php 
            echo '@if (is_dir(base_path("vendor/techaxion")))' . PHP_EOL;
                echo '@if (class_exists(\Techaxion\UserAccess\Controllers\SettingController::class))'. PHP_EOL;
                echo '@ php
                    $menujson = new Techaxion\UserAccess\Controllers\SettingController();
                    $menu_list = json_decode($menujson->useraccessmenujson(), true);
                    @ endphp';

                    echo '
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">
                            @foreach ($menu_list as $menukey => $menuvalue)
                                @ php $newMenuValue = array_values($menuvalue); @ endphp
                                @ php $extra_options = json_decode($newMenuValue[0]["extra_options"],1); @ endphp
                                @ php $route_name= $extra_options["route_name"] ?? ""; @ endphp
                                @ php $prefix= $extra_options["prefix"] ?? ""; @ endphp
                                @if (count($newMenuValue) == 1 && $newMenuValue[0]["menu_order"] == "0")
                                    <a class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700 focus:outline-none focus:text-gray-700 dark:focus:text-gray-300 focus:border-gray-300 dark:focus:border-gray-700 transition duration-150 ease-in-out" href="{{ url($prefix.$newMenuValue[0]["action"]) }}">
                                        @if (isset($newMenuValue[0]["menu_icon"] ))
                                            <i class="{{ $newMenuValue[0]["menu_icon"] }} me-2"></i>
                                        @else
                                            <i class="fas fa-tools me-2"></i>
                                        @endif
                                        <span>{{ $newMenuValue[0]["module_label"] }}</span>
                                    </a>
                                @else
                                    <div class="relative inline-flex items-center" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
                                        <button @click="open = ! open" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-700 focus:outline-none transition duration-150 ease-in-out">
                                            @if (isset($newMenuValue[0]["menu_icon"] ))
                                                <i class="{{ $newMenuValue[0]["menu_icon"] }} me-2"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name,"role"))
                                                <i class="fas fa-lock me-2"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name, "user"))
                                                <i class="fas fa-users me-2"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name, "menu"))
                                                <i class="fas fa-list me-2"></i>
                                            @else
                                                <i class="fas fa-tools me-2"></i>
                                            @endif
                                            <span>{{ $newMenuValue[0]["module_label"] }}</span>
                                            <svg class="ms-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <div x-show="open"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 scale-95"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            x-transition:leave="transition ease-in duration-75"
                                            x-transition:leave-start="opacity-100 scale-100"
                                            x-transition:leave-end="opacity-0 scale-95"
                                            class="absolute left-0 top-full z-50 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-700 ring-1 ring-black ring-opacity-5"
                                            style="display: none;"
                                            @click="open = false">
                                            @foreach ($newMenuValue as $imkey => $imvalue)
                                                @ php $extra_options_imvalue = json_decode($imvalue["extra_options"],1); @ endphp
                                                @ php $prefix_imvalue = $extra_options_imvalue["prefix"] ?? ""; @ endphp
                                                <a class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-800 transition duration-150 ease-in-out" href="{{ url($prefix_imvalue.$imvalue["action"]) }}" title="{{ $imvalue["menu_label"] }}">
                                                    {{ $imvalue["menu_label"] }}
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>';
                echo '@endif'. PHP_EOL;
            echo '@endif'. PHP_EOL;
        @endphp
    </textarea>
</div>

@endsection

@push('scripts')
<!-- Include CodeMirror -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/theme/monokai.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/htmlmixed/htmlmixed.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/xml/xml.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/javascript/javascript.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.13/mode/css/css.min.js"></script>

<script>
    var editor = CodeMirror.fromTextArea(document.getElementById("html_content"), {
        mode: "php",
        lineWrapping: true,
        fontsize: "18px",
        lineNumbers: true,
        theme: "monokai"
    });

    let code = editor.getValue();
    code = code.replaceAll(/\@ php/g, '@php');
    code = code.replaceAll(/\@ endphp/g, '@endphp');
    editor.setValue(code);

    setTimeout(() => {
        let code1 = editor.getValue();
        code1 = code1.replaceAll(/<\?/g, '@');
        code1 = code1.replaceAll(/\?>/g, '@endphp');
        editor.setValue(code1);
    }, 100);

    // Modal functions
    function openMigrateConfirmModal() {
        const modal = document.getElementById('migrateConfirmModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeMigrateConfirmModal() {
        const modal = document.getElementById('migrateConfirmModal');
        if (modal) modal.style.display = 'none';
    }

    function openMigrateWarningModal() {
        const modal = document.getElementById('migrateWarningModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeMigrateWarningModal() {
        const modal = document.getElementById('migrateWarningModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnOpen = document.getElementById('btnOpenMigrateModal');
        const btnClose = document.getElementById('btnCloseMigrateModal');
        const btnCloseWarning = document.getElementById('btnCloseWarningModal');
        const confirmModal = document.getElementById('migrateConfirmModal');
        const warningModal = document.getElementById('migrateWarningModal');
        const selectMenuMigrated = document.getElementById('menu_migrated');

        if (btnOpen) {
            btnOpen.addEventListener('click', function(e) {
                e.preventDefault();
                // Check currently selected/saved value for menu_migrated
                const currentVal = selectMenuMigrated ? selectMenuMigrated.value : (btnOpen.getAttribute('data-migrated') || 'no');
                if (currentVal === 'yes') {
                    openMigrateWarningModal();
                } else {
                    openMigrateConfirmModal();
                }
            });
        }

        if (btnClose) {
            btnClose.addEventListener('click', function(e) {
                e.preventDefault();
                closeMigrateConfirmModal();
            });
        }

        if (btnCloseWarning) {
            btnCloseWarning.addEventListener('click', function(e) {
                e.preventDefault();
                closeMigrateWarningModal();
            });
        }

        if (confirmModal) {
            confirmModal.addEventListener('click', function(e) {
                if (e.target === confirmModal) {
                    closeMigrateConfirmModal();
                }
            });
        }

        if (warningModal) {
            warningModal.addEventListener('click', function(e) {
                if (e.target === warningModal) {
                    closeMigrateWarningModal();
                }
            });
        }
    });
</script>
@endpush
