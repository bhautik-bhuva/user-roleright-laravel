@extends('laravelMain::' . $layout_file)

@section('title', 'Useraccess Panel')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"> -->
@endpush
@section('content')
@include('useraccess::package-update', ['tailwind' => false])
@if(session('success'))
<div class="row mt-3">
    <div class="col-md-12">
        <div class="alert alert-success mb-0" role="alert">{{ session('success') }}</div>
    </div>
</div>
@endif
@if(session('error'))
<div class="row mt-3">
    <div class="col-md-12">
        <div class="alert alert-danger mb-0" role="alert">{{ session('error') }}</div>
    </div>
</div>
@endif
<div class="row mt-4">
    <div class="col-md-4 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>Change Useraccess Settings</h4>
                <hr>
                @if(Route::has('useraccess.update.setting'))
                    <form action="{{ route('useraccess.update.setting') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="form-group">
                                <label for="nameuser_table" class="text-black">User Table</label>
                                <input type="text" name="user_table" id="user_table" class="form-control @error('user_table') is-invalid @enderror" placeholder="User Table" value="{{ old('user_table',  $content['user_table'])  }}">
                                @error('user_table')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                @php $layout_path = str_replace(str_replace('\\', '/', base_path()). "/" , '', str_replace('\\', '/', $content['layout_path'])) @endphp
                                <label for="layout_path" class="text-black">Layout Path</label>
                                <input type="text" name="layout_path" id="layout_path" class="form-control @error('layout_path') is-invalid @enderror" placeholder="Layout Path" value="{{ old('layout_path', $layout_path) }}">
                                @error('layout_path')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label for="yield_container" class="text-black">Yield container</label>
                                <input type="text" name="yield_container" id="yield_container" class="form-control @error('yield_container') is-invalid @enderror"
                                    placeholder="Yield container" value="{{ old('yield_container', $content['yield_container']) }}">
                                @error('yield_container')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label for="frontend" class="text-black">Frontend Framework</label>
                                <select name="frontend" id="frontend" class="form-control @error('frontend') is-invalid @enderror">
                                    <option value="bootstrap" {{ old('frontend', $content['frontend'] ?? 'bootstrap') == 'bootstrap' ? 'selected' : '' }}>Bootstrap</option>
                                    <option value="tailwind" {{ old('frontend', $content['frontend'] ?? 'bootstrap') == 'tailwind' ? 'selected' : '' }}>Tailwind</option>
                                </select>
                                @error('frontend')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <label for="menu_migrated" class="text-black">Migrated Menu</label>
                                <select name="menu_migrated" id="menu_migrated" class="form-control @error('menu_migrated') is-invalid @enderror">
                                    <option value="no" {{ old('menu_migrated', $content['menu_migrated'] ?? 'no') == 'no' ? 'selected' : '' }}>No</option>
                                    <option value="yes" {{ old('menu_migrated', $content['menu_migrated'] ?? 'no') == 'yes' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('menu_migrated')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-sm mb-0">Update</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>File Explanation</h4>
                <hr>
                <ul class="list-group list-group-flush">                    
                    <li class="list-group-item px-0"><strong>public/assets/vendor/useraccess/hierarchical/images/</strong> - Used to store package assets.</li>
                </ul>
                <br>
                <h4>Bootstrap Frontend Framework css and js</h4>
                <hr>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0"><strong>- public/assets/vendor/useraccess/hierarchical/hierarchical-bootstrap.css</strong></li>
                    <li class="list-group-item px-0"><strong>- public/assets/vendor/useraccess/hierarchical/hierarchical-checkboxes.js</strong></li> 
                </ul>                
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>Menu Structure</h4>
                <hr>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0"><strong>icon_class</strong> - Used for icon in menu</li>
                    <li class="list-group-item px-0"><strong>module_label</strong> - Used for Main menu</li>
                    <li class="list-group-item px-0"><strong>menu_sequence</strong> - Used for sequence of Main menu</li>
                    <li class="list-group-item px-0"><strong>menu_label</strong> - Used for menu label located under main menu</li>
                    <li class="list-group-item px-0"><strong>menu_order</strong> - Used for sequence of sub menu</li>
                    <li class="list-group-item px-0"><strong>menu_type</strong> - Contain Role access or user access</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="row mt-2">
    <div class="col-md-4 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>Usefull Links</h4>
                <hr>
                <div>
                    <h4>Useraccess plugin Links</h4>
                    @if (Route::has('useraccess.interface-access.list'))
                        <a class="btn btn-primary btn-sm mb-0" href="{{ route('useraccess.interface-access.list') }}">Access For</a>
                    @endif
                    @if (Route::has('useraccess.menu.list'))
                        <a class="btn btn-primary btn-sm mb-0" href="{{ route('useraccess.menu.list') }}">Menu</a>
                    @endif
                    @if (Route::has('useraccess.role.list'))
                        <a class="btn btn-primary btn-sm mb-0" href="{{ route('useraccess.role.list') }}">Roles</a>
                    @endif
                    @if (Route::has('useraccess.user.list'))
                        <a class="btn btn-primary btn-sm mb-0" href="{{ route('useraccess.user.list') }}">Users</a>
                    @endif
                </div>
                <div class="mt-3">
                    <h4>Migrate Routes Links / Menu Json</h4>

                    @if (Route::has('menu.json'))
                        <a class="btn btn-info btn-sm mb-0" target="_blank" href="{{ route('menu.json') }}">Menu Json</a>
                    @endif
                    @if (Route::has('useraccess.menu.migrate'))
                        @php $isMenuMigratedYes = (($content['menu_migrated'] ?? 'no') === 'yes'); @endphp
                        <button type="button" 
                                id="btnOpenMigrateModal" 
                                data-migrated="{{ $isMenuMigratedYes ? 'yes' : 'no' }}" 
                                class="btn btn-info btn-sm mb-0">
                            Migrate Current Routes
                        </button>

                        <!-- Modal 1: Confirmation Modal (when menu_migrated is 'no') -->
                        <div class="modal fade" id="migrateConfirmModal" tabindex="-1" aria-labelledby="migrateConfirmModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="migrateConfirmModalLabel">Confirm Migration</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to migrate current routes to menu?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <a href="{{ route('useraccess.menu.migrate') }}" class="btn btn-primary btn-sm">Migrate</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal 2: Warning / Inform Modal (when menu_migrated is 'yes') -->
                        <div class="modal fade" id="migrateWarningModal" tabindex="-1" aria-labelledby="migrateWarningModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header text-warning">
                                        <h5 class="modal-title" id="migrateWarningModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please Set Migrated Menu to "No"</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Migrated Menu is currently set to <strong>"Yes"</strong>. Please change <strong>Migrated Menu</strong> to <strong>"No"</strong> in the settings form and click <strong>Update</strong> before running migration.
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-dismiss="modal">OK</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <small class="d-block mt-2 text-danger">Note: This package will migrate routes which have both a controller and a method. The route, which direct returns a view will not be migrated.</small>
            </div>
        </div>
    </div>
    <div class="col-md-8 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>Replace code in selected layout path file</h4>
                <hr>
                <strong>Replace Code,</strong>
                <code class="p-0">
                    <main>
                        @{{ $slot }} 
                    <main>
                </code>
                <strong>With below code</strong>
                <code class="p-0">
                    <main>
                        @@if (request()->is('useraccess/*') || request()->is('useraccess'))
                            <div class="container mx-auto">
                                @@yield('content')
                            </div>
                        @@else
                            <div class="container mx-auto">
                                @{{ $slot }} 
                            </div>
                        @@endif
                    <main>
                </code>
            </div>
        </div>
    </div> 
</div>
<div class="row mt-2">
    <div class="col-md-12 mb-2">
        <div class="card h-100">
            <div class="card-body">
                <h4>Available Commands</h4>
                <hr>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">
                        <strong>To install package :</strong><br>
                        <code class="p-0">- composer require techaxion/user-roleright-laravel</code><br>
                        <code class="p-0">- php artisan useraccess:init-config</code>
                    </li>
                    <li class="list-group-item px-0">
                        <strong>To update package :</strong><br>
                        <div class="row align-items-center mt-1 w-100">
                            <div class="col">
                                <code class="p-0">- composer update techaxion/user-roleright-laravel</code><br>
                                <code class="p-0">- php artisan useraccess:update</code>
                            </div>
                            <div class="col-auto text-center px-3">
                                <strong>OR</strong>
                            </div>
                            <div class="col text-end">
                                <code class="p-0">- composer run update-useraccess</code>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item px-0">
                        <strong>To remove package :</strong><br>
                        <div class="row align-items-center mt-1 w-100">
                            <div class="col">
                                <code class="p-0">- php artisan useraccess:remove</code><br>
                                <code class="p-0">- composer remove techaxion/user-roleright-laravel</code>
                            </div>
                            <div class="col-auto text-center px-3">
                                <strong>OR</strong>
                            </div>
                            <div class="col text-end">
                                <code class="p-0">- composer run remove-useraccess</code>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="row mt-3">
    <div class="col-md-12">
        <label for="html_content" class="form-label">HTML Content</label>
        <textarea class="language-php form-control" name="html_content" rows="30" id="html_content">
            @php 
                echo '@if (is_dir(base_path("vendor/techaxion")))' . PHP_EOL;
                    echo '@if (class_exists(\Techaxion\UserAccess\Controllers\SettingController::class))'. PHP_EOL;
                        echo '@ php
                        $menujson = new Techaxion\UserAccess\Controllers\SettingController();
                        $menu_list = json_decode($menujson->useraccessmenujson(), true);
                        @ endphp';
                        echo PHP_EOL;

                        echo '
                        <ul class="navbar-nav px-3">
                            @foreach ($menu_list as $menukey => $menuvalue)
                                @ php $newMenuValue = array_values($menuvalue); @ endphp
                                @ php $extra_options = json_decode($newMenuValue[0]["extra_options"],1); @ endphp
                                @ php $route_name= $extra_options["route_name"] ?? ""; @ endphp
                                @ php $prefix= $extra_options["prefix"] ?? ""; @ endphp
                                @if (count($newMenuValue) == 1 && $newMenuValue[0]["menu_order"] == "0")
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ url($prefix.$newMenuValue[0]["action"]) }}" >
                                            @if (isset($newMenuValue[0]["menu_icon"] ))
                                                <i class="{{ $newMenuValue[0]["menu_icon"] }}"></i>
                                            @else
                                                <i class="fas fa-tools me-2"></i>
                                            @endif
                                            <span class="menu-title">{{ $newMenuValue[0]["module_label"] }}</span>
                                        </a>
                                    </li>
                                @else
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" data-bs-target="#topnav-{{ str_replace(" ", "_", $newMenuValue[0]["module_label"]) }}" role="button" data-bs-toggle="collapse" aria-expanded="false">
                                            @if (isset($newMenuValue[0]["menu_icon"] ))
                                                <i class="{{ $newMenuValue[0]["menu_icon"] }}"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name,"role"))
                                                <i class="fas fa-lock me-2"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name, "user"))
                                                <i class="fas fa-users me-2"></i>
                                            @elseif (isset($route_name ) && str_contains($route_name, "menu"))
                                                <i class="fas fa-list me-2"></i>
                                            @else
                                                <i class="fas fa-tools me-2"></i>
                                            @endif
                                            <span class="menu-title">{{ $newMenuValue[0]["module_label"] }}</span>
                                        </a>
                                        <ul class="navbar-nav collapse text-bg-light px-3" id="topnav-{{ str_replace(" ", "_", $newMenuValue[0]["module_label"]) }}">
                                            @foreach ($newMenuValue as $imkey => $imvalue)
                                                @ php $extra_options_imvalue = json_decode($imvalue["extra_options"],1); @ endphp
                                                @ php $prefix_imvalue = $extra_options_imvalue["prefix"] ?? ""; @ endphp
                                                <li class="nav-item"><a class="nav-link" href="{{ url($prefix_imvalue.$imvalue["action"]) }}" title="{{ $imvalue["menu_label"] }}">{{ $imvalue["menu_label"] }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @endif
                            @endforeach
                        </ul>' . PHP_EOL;
                    echo '@endif'. PHP_EOL;
                echo '@endif'. PHP_EOL;
            @endphp
        </textarea>
    </div>
</div>

@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
        theme: "monokai" // Changed theme to "eclpse"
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

    document.addEventListener('DOMContentLoaded', function() {
        const btnOpen = document.getElementById('btnOpenMigrateModal');
        const selectMenuMigrated = document.getElementById('menu_migrated');

        if (btnOpen) {
            btnOpen.addEventListener('click', function(e) {
                e.preventDefault();
                const currentVal = selectMenuMigrated ? selectMenuMigrated.value : (btnOpen.getAttribute('data-migrated') || 'no');
                if (currentVal === 'yes') {
                    const warningModal = new bootstrap.Modal(document.getElementById('migrateWarningModal'));
                    warningModal.show();
                } else {
                    const confirmModal = new bootstrap.Modal(document.getElementById('migrateConfirmModal'));
                    confirmModal.show();
                }
            });
        }
    });
</script>
@endpush
