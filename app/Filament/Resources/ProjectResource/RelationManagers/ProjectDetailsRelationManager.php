<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProjectDetailsExport;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ProjectDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'projectDetails';

    public static function isVisible(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('item_name')
                    ->label('Nama Item Pekerjaan')
                    ->placeholder('Contoh: Pondasi Lantai 1, Struktur Beton, dll')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->placeholder('Deskripsi detail pekerjaan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('quantity')
                    ->label('Kuantitas')
                    ->numeric()
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                        $quantity = max(1, (float) ($state ?? 1));
                        $unitPrice = (float) str_replace('.', '', ($get('unit_price') ?? '0'));
                        $total = $unitPrice * $quantity;
                        $set('total_price', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('unit')
                    ->label('Satuan')
                    ->placeholder('m2, m3, unit, ls, dll')
                    ->required()
                    ->maxLength(50),
                TextInput::make('unit_price')
                    ->label('Harga Satuan')
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->live()
                    ->mask(RawJs::make("value => {
                        let digits = value.replace(/\\D/g, '');
                        if (!digits) return '';
                        return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                    }"))
                    ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                    ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null)
                    ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                        $unitPrice = (float) str_replace('.', '', ($state ?? '0'));
                        $quantity = max(1, (float) ($get('quantity') ?? 1));
                        $total = $unitPrice * $quantity;
                        $set('total_price', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('total_price')
                    ->label('Total Harga')
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->readOnly()
                    ->mask(RawJs::make("value => {
                        let digits = value.replace(/\\D/g, '');
                        if (!digits) return '';
                        return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                    }"))
                    ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                    ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('item_name')
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('item_name')
                    ->label('Item Pekerjaan')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total Keseluruhan')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah'),
                Action::make('export_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->action(function () {
                        $project = $this->getOwnerRecord();
                        $filename = 'Detail_Proyek_' . str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $project->project_code) . '_' . date('Y-m-d') . '.xlsx';
                        return Excel::download(new ProjectDetailsExport($project), $filename);
                    }),
                Action::make('print_pdf')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(function () {
                        $project = $this->getOwnerRecord();
                        $projectDetails = $project->projectDetails;

                        $pdf = Pdf::loadView('pdf.project-details', [
                            'project' => $project,
                            'projectDetails' => $projectDetails,
                            'date' => now()->format('d F Y'),
                        ]);

                        $pdf->setPaper('a4', 'portrait');
                        $pdf->setOptions([
                            'defaultFont' => 'DejaVu Sans',
                        ]);

                        $filename = 'Detail_Proyek_' . str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $project->project_code) . '_' . date('Y-m-d') . '.pdf';

                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, $filename, ['Content-Type' => 'application/pdf']);
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
