<?php

namespace App\Http\Livewire\Components;

use App\Models\Productos;

class ProductSelect extends SearchableSelect
{
    public int $visibleCount = 100;
    public bool $hasMore = false;

    public function updatingSearch(): void
    {
        $this->visibleCount = 100;
    }

    public function loadMore(): void
    {
        $this->visibleCount += 100;
    }

    public function getFilteredOptionsProperty(): array
    {
        $query = Productos::where('state', 1);
        $term = trim($this->search);
        if ($term !== '') {
            $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($query) use ($term, $operator) {
                $query->where('producto', $operator, '%'.$term.'%')
                    ->orWhere('numero_parte', $operator, '%'.$term.'%')
                    ->orWhere('descripcion', $operator, '%'.$term.'%');
                if (ctype_digit($term)) {
                    $query->orWhere('id', (int) $term);
                }
            });
        }

        $products = $query->orderBy('id')->limit($this->visibleCount + 1)
            ->get(['id', 'numero_parte', 'producto']);
        $this->hasMore = $products->count() > $this->visibleCount;

        return $products->take($this->visibleCount)->map(function ($product) {
            return ['value' => (string) $product->id, 'label' => $this->productLabel($product)];
        })->all();
    }

    public function selectOption($value): void
    {
        abort_unless(is_scalar($value) && ctype_digit((string) $value), 404);
        abort_unless(Productos::where('state', 1)->whereKey($value)->exists(), 404);
        parent::selectOption($value);
        $this->visibleCount = 100;
    }

    protected function resolveSelectedLabel(string $value): string
    {
        if ($value === '' || !ctype_digit($value)) {
            return '';
        }

        $product = Productos::where('state', 1)->find($value);
        return $product ? $this->productLabel($product) : '';
    }

    protected function productLabel(Productos $product): string
    {
        return $product->id.' - '.$product->numero_parte.' - '.$product->producto;
    }
}
