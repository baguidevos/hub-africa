<div
    class="flex items-center gap-x-3 px-4 py-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
    <label for="currency-selector" class="text-sm font-medium text-gray-700 dark:text-gray-300">
        Devise :
    </label>
    <select id="currency-selector" wire:model.live="selectedCurrency"
        class="block w-full pl-3 pr-10 py-1 text-sm border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-primary-500 focus:border-primary-500 rounded-md dark:bg-gray-800 dark:text-gray-200">
        <option value="XOF">XOF (FCFA)</option>
        <option value="USD">USD ($)</option>
        <option value="EUR">EUR (€)</option>
    </select>
</div>
