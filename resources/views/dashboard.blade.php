@extends('layouts.app')

@php
    $title = 'Dashboard - BudgetCore';
    $headerTitle = 'Dashboard';
    $headerSubtitle = 'Visao clara do caixa, entradas e saidas.';
@endphp

@section('content')
    <div class="space-y-6">
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                title="Saldo atual"
                :value="'R$ ' . number_format($totalBalance ?? 0, 2, ',', '.')"
                hint="Soma das contas ativas"
                icon="R$"
            />

            <x-stat-card
                title="Saldo projetado"
                :value="'R$ ' . number_format($projectedBalance ?? 0, 2, ',', '.')"
                hint="Saldo + recebiveis - pagaveis"
                icon="+/-"
            />

            <x-stat-card
                title="Entradas do mes"
                :value="'R$ ' . number_format($monthlyIncome ?? 0, 2, ',', '.')"
                hint="Receitas ja registradas"
                icon="+"
            />

            <x-stat-card
                title="Saidas do mes"
                :value="'R$ ' . number_format($monthlyExpenses ?? 0, 2, ',', '.')"
                hint="Despesas ja registradas"
                icon="-"
            />
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="app-card-soft p-4">
                <p class="text-sm font-medium app-muted">A receber</p>
                <p class="mt-2 text-2xl font-bold">{{ $pendingReceivablesCount ?? 0 }}</p>
                <p class="mt-1 text-sm app-muted">R$ {{ number_format($pendingReceivablesTotal ?? 0, 2, ',', '.') }}</p>
            </div>

            <div class="app-card-soft p-4">
                <p class="text-sm font-medium app-muted">A pagar</p>
                <p class="mt-2 text-2xl font-bold">{{ $pendingPayablesCount ?? 0 }}</p>
                <p class="mt-1 text-sm app-muted">R$ {{ number_format($pendingPayablesTotal ?? 0, 2, ',', '.') }}</p>
            </div>

            <div class="app-card-soft p-4">
                <p class="text-sm font-medium app-muted">Contas financeiras</p>
                <p class="mt-2 text-2xl font-bold">{{ $accountsCount ?? 0 }}</p>
            </div>

            <div class="app-card-soft p-4">
                <p class="text-sm font-medium app-muted">Movimentacoes</p>
                <p class="mt-2 text-2xl font-bold">{{ $cashFlowsCount ?? 0 }}</p>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-2">
            <div class="app-card p-6">
                <div class="mb-5">
                    <h2 class="text-lg font-semibold">Proximos recebimentos</h2>
                    <p class="text-sm app-muted">Entradas pendentes ordenadas por vencimento.</p>
                </div>

                <div class="space-y-3">
                    @forelse(($upcomingReceivables ?? []) as $receivable)
                        <div class="app-card-soft p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold">{{ $receivable->description }}</p>
                                    <p class="mt-1 text-sm app-muted">
                                        {{ $receivable->client->name ?? 'Cliente' }} · {{ $receivable->due_date->format('d/m/Y') }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold">R$ {{ number_format($receivable->amount, 2, ',', '.') }}</p>
                                    @if($receivable->isOverdue())
                                        <span class="badge-danger">Vencido</span>
                                    @else
                                        <span class="badge-warning">Pendente</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="app-card-soft p-4">
                            <p class="text-sm app-muted">Nenhum recebimento pendente.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="app-card p-6">
                <div class="mb-5">
                    <h2 class="text-lg font-semibold">Proximos pagamentos</h2>
                    <p class="text-sm app-muted">Saidas pendentes ordenadas por vencimento.</p>
                </div>

                <div class="space-y-3">
                    @forelse(($upcomingPayables ?? []) as $payable)
                        <div class="app-card-soft p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold">{{ $payable->description }}</p>
                                    <p class="mt-1 text-sm app-muted">
                                        {{ $payable->supplier->name ?? 'Fornecedor' }} · {{ $payable->due_date->format('d/m/Y') }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold">R$ {{ number_format($payable->amount, 2, ',', '.') }}</p>
                                    @if($payable->isOverdue())
                                        <span class="badge-danger">Vencido</span>
                                    @else
                                        <span class="badge-warning">Pendente</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="app-card-soft p-4">
                            <p class="text-sm app-muted">Nenhum pagamento pendente.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
@endsection
