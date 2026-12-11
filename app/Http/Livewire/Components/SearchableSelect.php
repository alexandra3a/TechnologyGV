<?php

namespace App\Http\Livewire\Components;

use Illuminate\Support\Collection;
use Livewire\Component;

class SearchableSelect extends Component
{
    public string $label = '';
    public string $name = '';
    public string $placeholder = 'Selecciona una opcion';
    public string $searchPlaceholder = 'Buscar...';
    public string $emptyText = 'No se encontraron resultados.';
    public string $search = '';
    public string $selected = '';
    public string $selectedLabel = '';

    public array $options = [];

    public function mount(
        string $label,
        string $name,
        array $options = [],
        $selected = null,
        string $placeholder = 'Selecciona una opcion',
        string $searchPlaceholder = 'Buscar...'
    ): void {
        $this->label = $label;
        $this->name = $name;
        $this->placeholder = $placeholder;
        $this->searchPlaceholder = $searchPlaceholder;
        $this->options = $this->normalizeOptions($options);
        $this->selected = $selected !== null ? (string) $selected : '';
        $this->selectedLabel = $this->resolveSelectedLabel($this->selected);
    }

    public function selectOption($value): void
    {
        $this->selected = (string) $value;
        $this->selectedLabel = $this->resolveSelectedLabel($this->selected);
        $this->search = '';

        $this->dispatchBrowserEvent('searchable-select-updated', [
            'name' => $this->name,
            'value' => $this->selected,
            'label' => $this->selectedLabel,
        ]);
    }

    public function getFilteredOptionsProperty(): array
    {
        if (trim($this->search) === '') {
            return $this->options;
        }

        return Collection::make($this->options)
            ->filter(function (array $option) {
                return mb_stripos($option['label'], $this->search) !== false;
            })
            ->values()
            ->all();
    }

    public function render()
    {
        return view('livewire.components.searchable-select');
    }

    protected function normalizeOptions(array $options): array
    {
        return Collection::make($options)
            ->map(function ($option) {
                return [
                    'value' => (string) data_get($option, 'value', ''),
                    'label' => (string) data_get($option, 'label', ''),
                ];
            })
            ->filter(function (array $option) {
                return $option['value'] !== '' && $option['label'] !== '';
            })
            ->values()
            ->all();
    }

    protected function resolveSelectedLabel(string $value): string
    {
        return (string) (Collection::make($this->options)->firstWhere('value', $value)['label'] ?? '');
    }
}
