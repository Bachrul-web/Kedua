
    {{-- resources/views/components/number-input-temp.blade.php --}}
<div>
    <x-input-label for="{{ $name }}" :value="$label" />
    <x-text-input id="{{ $name }}"
                  class="block mt-1 w-full"
                  type="number"
                  min="0"
                  name="{{ $name }}"
                  :value="$value"
                  required />
    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
