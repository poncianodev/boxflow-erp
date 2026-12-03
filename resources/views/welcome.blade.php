@extends('layouts.app')

@section('title', 'Início')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-5xl flex-col justify-center gap-8 px-6 py-16">
        <div class="space-y-4">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600">Boxflow ERP</p>
            <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-slate-950 sm:text-5xl">
                Gestão clara para cada etapa da operação.
            </h1>
            <p class="max-w-2xl text-lg leading-8 text-slate-600">
                Base para organizar pedidos de compra em duas vias, estoque de caixas de papelão e clientes, com espaço
                para futuros indicadores de e-commerce.
            </p>
        </div>

        <div id="app" class="max-w-md">
            <app-example></app-example>
        </div>
    </main>
@endsection
