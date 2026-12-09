<div class="flex items-center gap-1 mr-2">
    <a href="{{ route('locale.switch', 'en') }}"
       class="px-2 py-1 text-xs font-semibold rounded-md transition {{ app()->getLocale() === 'en' ? 'bg-emerald-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
        EN
    </a>
    <a href="{{ route('locale.switch', 'bn') }}"
       class="px-2 py-1 text-xs font-semibold rounded-md transition {{ app()->getLocale() === 'bn' ? 'bg-emerald-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
        বাংলা
    </a>
</div>
