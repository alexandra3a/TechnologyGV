<div data-livewire-module="{{ $moduleName }}" data-module-mode="{{ $mode }}" @if($isQuotationCopy ?? false) data-quotation-copy @endif @if($mode !== 'index') wire:ignore @endif>
    @if(!isset($redirectTo))
        @include($modulePartial)
    @endif
</div>
