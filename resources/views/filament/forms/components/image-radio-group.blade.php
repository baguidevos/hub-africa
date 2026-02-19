<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>

@dump($field->est_coach)
    <div
        x-data="{ state: $wire.$entangle(@js($getStatePath())) }"
        {{ $getExtraAttributeBag() }}
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3"
    >
        {{-- Interact with the `state` property in Alpine.js --}}
{{--        @ds($field->isDisabled())--}}

        @foreach($field->options as $sae)

        <div class="relative space-y-4">
            <input x-on:click="state = $event.target.value" type="{{ $field->est_coach ? 'checkbox' : 'radio' }}" id="alpine-checkbox-{{$sae['id']}}" @disabled($field->isDisabled())  name="sea_selection" value="{{$sae['id']}}" class="hidden peer">

            <label for="alpine-checkbox-{{$sae['id']}}" class="relative inline-flex items-center justify-between w-full p-5 border rounded-lg cursor-pointer group border-neutral-800/50 dark:border-neutral-200/50 dark:text-white dark:bg-blue-200/20 peer-disabled:border-neutral-800 dark:peer-disabled:text-neutral-100/30 peer-disabled:cursor-not-allowed peer-checked:bg-blue-200/50 peer-checked:border-blue-700 dark:peer-checked:text-white">
            <svg class="absolute right-0 top-0 p-0 peer-checked:block hidden" width="30px" height="30px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path  fill="#117C6F" d="M16.0303 10.0303C16.3232 9.73744 16.3232 9.26256 16.0303 8.96967C15.7374 8.67678 15.2626 8.67678 14.9697 8.96967L10.5 13.4393L9.03033 11.9697C8.73744 11.6768 8.26256 11.6768 7.96967 11.9697C7.67678 12.2626 7.67678 12.7374 7.96967 13.0303L9.96967 15.0303C10.2626 15.3232 10.7374 15.3232 11.0303 15.0303L16.0303 10.0303Z"/>
                <path  fill="#117C6F" fill-rule="evenodd" clip-rule="evenodd" d="M12 1.25C6.06294 1.25 1.25 6.06294 1.25 12C1.25 17.9371 6.06294 22.75 12 22.75C17.9371 22.75 22.75 17.9371 22.75 12C22.75 6.06294 17.9371 1.25 12 1.25ZM2.75 12C2.75 6.89137 6.89137 2.75 12 2.75C17.1086 2.75 21.25 6.89137 21.25 12C21.25 17.1086 17.1086 21.25 12 21.25C6.89137 21.25 2.75 17.1086 2.75 12Z"/>
            </svg>
                <div class="flex items-center space-x-5">
                    <img class="w-16 h-auto" src="{{asset('')}}/storage/{{$sae['logo']}}" alt="">
                    <div class="flex flex-col justify-start">
                        <div class="w-full text-lg font-semibold">SAE : {{$sae['nom_sae']}}</div>
                        <div class="w-full text-sm opacity-60">Université : {{$sae['nom_universite']}}</div>
                    </div>
                </div>
            </label>
        </div>
        @endforeach
    </div>
</x-dynamic-component>
