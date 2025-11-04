<?php

namespace App\Filament\Resources\Incomes\Widgets;

use App\Models\Income;
use App\Support\IncomeTotals;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class ProjectIncomesTable extends TableWidget
{
    protected static ?string $heading = 'Detail Pemasukan Proyek';

    protected int|string|array $columnSpan = 'full';

    public ?Income $income = null;

    public string $typeTab = 'progress';

    protected function getTableQuery(): Builder
    {
        if (! $this->income?->project_id) {
            return Income::query()->whereRaw('0 = 1');
        }

        $query = Income::query()
            ->where('project_id', $this->income->project_id);

        return $this->applyTypeFilter($query)
            ->orderByDesc('income_date');
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('No')
                ->label('No')
                ->rowIndex(),
            TextColumn::make('income_date')
                ->label('Tanggal')
                ->date('d M Y')
                ->sortable(),
            TextColumn::make('item_name')
                ->label('Nama Item')
                ->wrap()
                ->searchable(),
            TextColumn::make('type')
                ->label('Jenis')
                ->formatStateUsing(fn (?string $state) => match ($state) {
                    'progress' => 'Investor',
                    'pencairan' => 'Pencairan Project',
                    default => '-'
                })
                ->badge()
                ->color(fn (?string $state) => $state === 'pencairan' ? 'primary' : 'info'),
            TextColumn::make('amount')
                ->label('Total')
                ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                ->sortable()
                ->summarize(
                    Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total Tipe'),
                ),
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'Belum ada pemasukan untuk proyek ini.';
    }

    public function table(Table $table): Table
    {
        return parent::table($table)
            ->header(
                view('filament.widgets.project-income-tabs', [
                    'active' => $this->typeTab,
                    'counts' => $this->getTypeCounts(),
                    'tabs' => $this->getTypeTabLabels(),
                    'setAction' => 'setTypeTab',
                    'totals' => $this->getTypeTotals(),
                ])
            );
    }

    public function setTypeTab(string $tab): void
    {
        if (! array_key_exists($tab, $this->getTypeTabLabels())) {
            return;
        }

        $this->typeTab = $tab;
        $this->resetTable();
    }

    protected function applyTypeFilter(Builder $query): Builder
    {
        if (! $this->shouldFilterByType()) {
            return $query;
        }

        return $query->where('type', $this->typeTab);
    }

    protected function shouldFilterByType(): bool
    {
        return array_key_exists($this->typeTab, $this->getTypeTabLabels());
    }

    protected function getTypeCounts(): array
    {
        $counts = [];

        foreach ($this->getTypeTabLabels() as $type => $label) {
            $counts[$type] = $this->getTabCount($type);
        }

        return $counts;
    }

    protected function getTypeTabLabels(): array
    {
        return [
            'progress' => 'Investor',
            'pencairan' => 'Pencairan Project',
        ];
    }

    protected function getTabCount(string $type): int
    {
        if (! $this->income?->project_id) {
            return 0;
        }

        return Income::query()
            ->where('project_id', $this->income->project_id)
            ->where('type', $type)
            ->count();
    }

    protected function getTypeTotals(): array
    {
        return IncomeTotals::forProject($this->income?->project);
    }

}
