@if (!empty($packageUpdate))
    <div class="{{ $tailwind ? 'my-4 rounded-md border border-amber-300 bg-amber-50 p-4 text-amber-900 dark:border-amber-600 dark:bg-gray-800 dark:text-amber-200' : 'alert alert-warning mt-3' }}" role="status">
        <strong>UserAccess {{ $packageUpdate['latest'] }} is available.</strong>
        Installed version {{ $packageUpdate['installed'] }}.
        <a href="{{ $packageUpdate['url'] }}" class="{{ $tailwind ? 'font-medium underline' : 'alert-link' }}">View on Packagist</a>
    </div>
@endif
