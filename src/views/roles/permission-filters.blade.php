<div class="{{ $tailwind ? 'grid gap-3 sm:grid-cols-2 mb-4' : 'row g-3 mb-3' }}">
    @foreach (['module' => 'Module', 'route' => 'Route Name'] as $key => $label)
        <div @class(['col-sm-6' => !$tailwind])>
            <label for="permission-filter-{{ $key }}" class="{{ $tailwind ? 'block text-sm font-medium mb-1' : 'form-label' }}">{{ $label }}</label>
            <input type="search" id="permission-filter-{{ $key }}" autocomplete="off"
                placeholder="Search by {{ strtolower($label) }}"
                class="{{ $tailwind ? 'w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300' : 'form-control' }}">
        </div>
    @endforeach
</div>
<p id="permission-filter-empty" role="status" hidden>No permissions match the filters.</p>

@push('styles')
<style>
    #roleAccesstree.permissions-filtering .hierarchy-root-child,
    #roleAccesstree.permissions-filtering .leaf {
        display: block !important;
    }

    #roleAccesstree.permissions-filtering .leaf.flex:not(.permission-filter-miss) {
        display: flex !important;
    }

    #roleAccesstree.permissions-filtering .permission-filter-miss {
        display: none !important;
    }

    #roleAccesstree.permissions-filtering .hierarchy-root-checkbox,
    #roleAccesstree.permissions-filtering .hierarchy-root-child > .hierarchy-node > .hierarchy-checkbox {
        visibility: hidden;
    }
</style>
@endpush

@push('scripts')
<script>
    (() => {
        const tree = document.getElementById('roleAccesstree');
        const moduleFilter = document.getElementById('permission-filter-module');
        const routeFilter = document.getElementById('permission-filter-route');
        const empty = document.getElementById('permission-filter-empty');

        function filterPermissions() {
            const moduleQuery = moduleFilter.value.trim().toLowerCase();
            const routeQuery = routeFilter.value.trim().toLowerCase();
            const filtering = Boolean(moduleQuery || routeQuery);
            let hasMatch = false;

            tree.classList.toggle('permissions-filtering', filtering);
            for (const module of tree.querySelectorAll('.hierarchy-root-child > .hierarchy-node')) {
                const moduleName = module.querySelector(':scope > .hierarchy-label').textContent.toLowerCase();
                const moduleMatches = moduleName.includes(moduleQuery);
                let moduleHasMatch = false;

                for (const permission of module.querySelectorAll('.leaf')) {
                    const routeName = permission.querySelector('.permission-route-name')?.textContent.toLowerCase() ?? '';
                    const matches = moduleMatches && routeName.includes(routeQuery);
                    permission.classList.toggle('permission-filter-miss', !matches);
                    moduleHasMatch ||= matches;
                }

                module.classList.toggle('permission-filter-miss', !moduleHasMatch);
                hasMatch ||= moduleHasMatch;
            }

            empty.hidden = !filtering || hasMatch;
        }

        moduleFilter.addEventListener('input', filterPermissions);
        routeFilter.addEventListener('input', filterPermissions);
        new MutationObserver(filterPermissions).observe(tree, { childList: true, subtree: true });
        filterPermissions();
    })();
</script>
@endpush
