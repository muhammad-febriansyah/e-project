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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OperasionalExpensesExport;

class OperasionalExpensesRelationManager extends RelationManager
{
    protected static string $relationship = 'expenses';

    protected static ?string $title = 'Operasional';

    public static function isVisible(): bool
    {
        return auth()->user()->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Hidden::make('category_id')
                    ->default(fn() => \App\Models\ExpenseCategory::where('category_name', 'Operasional')->first()?->id),
                Forms\Components\TextInput::make('item_name')
                    ->label('Nama Item Operasional')
                    ->placeholder('Contoh: BBM, Listrik, Konsumsi, dll')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->label('Rincian Item')
                    ->placeholder('Rincian item detail operasional')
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
                        $set('amount', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('unit')
                    ->label('Satuan')
                    ->placeholder('m2, m3, kg, sak, batang, dll')
                    ->maxLength(50),
                Forms\Components\TextInput::make('unit_price')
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
                        $set('amount', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('amount')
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
                Forms\Components\DatePicker::make('expense_date')
                    ->label('Tanggal')
                    ->required()
                    ->native(false)
                    ->default(now()),
                Forms\Components\TextInput::make('vendor_name')
                    ->label('Nama Vendor/Supplier')
                    ->placeholder('Nama toko/supplier')
                    ->maxLength(255),
                Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'check' => 'Cek',
                        'credit' => 'Kredit',
                    ])
                    ->native(false),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ])
                    ->required()
                    ->default('approved')
                    ->native(false),
                Forms\Components\FileUpload::make('file_path')
                    ->label('Upload File (Opsional)')
                    ->disk('public')
                    ->directory('expense-files')
                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->whereHas('category', fn($q) => $q->where('category_name', 'Operasional')))
            ->recordTitleAttribute('item_name')
            ->columns([
                Tables\Columns\TextColumn::make('No')
                    ->rowIndex()
                    ->extraHeaderAttributes(['style' => 'width: 40px; max-width: 40px;'])
                    ->extraCellAttributes(['style' => 'width: 40px; max-width: 40px;']),
                Tables\Columns\TextColumn::make('item_name')
                    ->label('Nama Item')
                    ->searchable()
                    ->wrap()
                    ->extraHeaderAttributes(['style' => 'min-width: 280px;'])
                    ->extraCellAttributes(['style' => 'min-width: 280px;']),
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
                Tables\Columns\TextColumn::make('amount')
                    ->label('Total')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total Keseluruhan')),
                Tables\Columns\TextColumn::make('expense_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vendor_name')
                    ->label('Vendor')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'check' => 'Cek',
                        'credit' => 'Kredit',
                        default => '-',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => '-',
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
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
                        $filename = 'Operasional_' . str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $project->project_code) . '_' . date('Y-m-d') . '.xlsx';
                        return Excel::download(new OperasionalExpensesExport($project), $filename);
                    }),
                Action::make('print_pdf')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->color('danger')
                    ->action(function () {
                        $project = $this->getOwnerRecord();
                        $expenses = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Operasional'))->get();

                        $pdf = Pdf::loadView('pdf.operasional-expenses', [
                            'project' => $project,
                            'expenses' => $expenses,
                            'date' => now()->format('d F Y'),
                        ]);

                        $pdf->setPaper('a4', 'landscape');
                        $pdf->setOptions([
                            'defaultFont' => 'DejaVu Sans',
                        ]);

                        $filename = 'Operasional_' . str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $project->project_code) . '_' . date('Y-m-d') . '.pdf';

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
            ])
            ->defaultSort('expense_date', 'desc');
    }
}
