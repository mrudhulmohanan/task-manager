@extends('layouts\app')
@section('content')
@section('title')
    {{ __('Dashboard') }}
@endsection

<div class="p-4">
    <div class="row c">
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ auth()->user()->projects()->count() }}</h3>

                    <p>My Projects</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ auth()->user()->assignedTasks()->count() }}</h3>

                    <p>Tasks Assigned to me</p>
                </div>
                <div class="icon">
                    <i class="ion ion-stats-bars fw-bold"></i>
                </div>
            </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ auth()->user()->assignedTasks()->whereIn('status', ['todo', 'in_progress'])->count() }}</h3>

                    <p>My Open Tasks</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-add"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
