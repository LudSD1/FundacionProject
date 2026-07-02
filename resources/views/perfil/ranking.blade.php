@extends('layout')

@section('titulo', 'Ranking de Estudiantes')

@section('content')
<style>
    /* Premium aesthetics */
    .bg-gradient-premium {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .gradient-text {
        background: linear-gradient(135deg, #102a43 0%, #334e68 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .podium-card {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        backdrop-filter: blur(10px);
    }
    
    .podium-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    
    .podium-rank {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 3.5rem;
        font-weight: 800;
        opacity: 0.1;
        z-index: 0;
    }
    
    .podium-1 { border-top: 5px solid #FFD700; background: linear-gradient(to bottom, #fffdf0, #ffffff); }
    .podium-2 { border-top: 5px solid #C0C0C0; background: linear-gradient(to bottom, #f8f9fa, #ffffff); }
    .podium-3 { border-top: 5px solid #CD7F32; background: linear-gradient(to bottom, #fffaf6, #ffffff); }
    
    .podium-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        position: relative;
        z-index: 1;
    }
    
    .podium-name {
        font-weight: 700;
        font-size: 1.2rem;
        margin-top: 15px;
        color: #2d3748;
    }

    .xp-badge {
        background: rgba(102, 126, 234, 0.1);
        color: #5a67d8;
        font-weight: 700;
        padding: 5px 15px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 5px;
    }
    
    .level-badge {
        font-size: 0.8rem;
        background-color: #2d3748;
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .table-ranking {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    .table-ranking tr {
        background-color: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: transform 0.2s;
    }
    
    .table-ranking tr:hover {
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .table-ranking td, .table-ranking th {
        border: none;
        padding: 15px;
        vertical-align: middle;
    }
    
    .table-ranking td:first-child, .table-ranking th:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    
    .table-ranking td:last-child, .table-ranking th:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .achievement-icon {
        font-size: 1.2rem;
        margin-right: 2px;
        display: inline-block;
        transition: transform 0.2s;
    }

    .achievement-icon:hover {
        transform: scale(1.3);
    }
</style>

<div class="container py-5">
    <div class="text-center mb-5 fade-in">
        <h1 class="display-4 fw-bold gradient-text mb-3">Salón de la Fama</h1>
        <p class="lead text-secondary">Descubre a los estudiantes más sobresalientes por su experiencia y logros.</p>
    </div>

    @if($users->count() > 0)
    <!-- PODIUM (Top 3) -->
    <div class="row justify-content-center mb-5 align-items-end g-4">
        
        <!-- Segundo Lugar -->
        @if(isset($users[1]))
        <div class="col-md-3 order-2 order-md-1">
            <div class="card podium-card podium-2 text-center p-4">
                <span class="podium-rank text-secondary">2</span>
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <img src="{{ $users[1]->avatar ? asset('storage/'.$users[1]->avatar) : asset('./assets/img/user.png') }}" class="podium-avatar">
                    <span class="position-absolute bottom-0 end-0 bg-light rounded-circle shadow-sm p-1 fs-4">🥈</span>
                </div>
                <h3 class="podium-name">{{ $users[1]->name }} {{ $users[1]->lastname1 }}</h3>
                <span class="level-badge mb-2 d-inline-block">Lvl {{ $users[1]->current_level_number }} - {{ $users[1]->current_level_title }}</span>
                <div class="xp-badge">{{ number_format($users[1]->total_xp_score) }} XP</div>
                <div class="mt-3 text-start d-flex justify-content-center flex-wrap">
                    @foreach($users[1]->achievements->take(3) as $logro)
                        <span class="achievement-icon" title="{{ $logro->title }}">{{ $logro->icon }}</span>
                    @endforeach
                    @if($users[1]->achievements->count() > 3)
                        <span class="badge bg-secondary ms-1">+{{ $users[1]->achievements->count() - 3 }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Primer Lugar -->
        @if(isset($users[0]))
        <div class="col-md-4 order-1 order-md-2" style="z-index: 2;">
            <div class="card podium-card podium-1 text-center p-4 shadow-lg py-5">
                <span class="podium-rank" style="color: #FFD700;">1</span>
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <img src="{{ $users[0]->avatar ? asset('storage/'.$users[0]->avatar) : asset('./assets/img/user.png') }}" class="podium-avatar" style="width: 130px; height: 130px; border-width: 5px; border-color: #FFD700;">
                    <span class="position-absolute bottom-0 end-0 bg-light rounded-circle shadow-sm p-1 fs-3">🥇</span>
                </div>
                <h3 class="podium-name fs-4">{{ $users[0]->name }} {{ $users[0]->lastname1 }}</h3>
                <span class="level-badge mb-2 d-inline-block bg-warning text-dark fw-bold">Lvl {{ $users[0]->current_level_number }} - {{ $users[0]->current_level_title }}</span>
                <div class="xp-badge fs-5" style="background: rgba(255, 215, 0, 0.2); color: #b8860b;">{{ number_format($users[0]->total_xp_score) }} XP</div>
                <div class="mt-3 text-start d-flex justify-content-center flex-wrap">
                    @foreach($users[0]->achievements->take(5) as $logro)
                        <span class="achievement-icon fs-4" title="{{ $logro->title }}">{{ $logro->icon }}</span>
                    @endforeach
                    @if($users[0]->achievements->count() > 5)
                        <span class="badge bg-secondary ms-1">+{{ $users[0]->achievements->count() - 5 }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Tercer Lugar -->
        @if(isset($users[2]))
        <div class="col-md-3 order-3 order-md-3">
            <div class="card podium-card podium-3 text-center p-4">
                <span class="podium-rank" style="color: #CD7F32;">3</span>
                <div class="position-relative d-inline-block mx-auto mb-3">
                    <img src="{{ $users[2]->avatar ? asset('storage/'.$users[2]->avatar) : asset('./assets/img/user.png') }}" class="podium-avatar">
                    <span class="position-absolute bottom-0 end-0 bg-light rounded-circle shadow-sm p-1 fs-4">🥉</span>
                </div>
                <h3 class="podium-name">{{ $users[2]->name }} {{ $users[2]->lastname1 }}</h3>
                <span class="level-badge mb-2 d-inline-block">Lvl {{ $users[2]->current_level_number }} - {{ $users[2]->current_level_title }}</span>
                <div class="xp-badge">{{ number_format($users[2]->total_xp_score) }} XP</div>
                <div class="mt-3 text-start d-flex justify-content-center flex-wrap">
                    @foreach($users[2]->achievements->take(3) as $logro)
                        <span class="achievement-icon" title="{{ $logro->title }}">{{ $logro->icon }}</span>
                    @endforeach
                    @if($users[2]->achievements->count() > 3)
                        <span class="badge bg-secondary ms-1">+{{ $users[2]->achievements->count() - 3 }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Resto del Ranking -->
    @if($users->count() > 3)
    <div class="table-responsive mt-5">
        <table class="table table-borderless table-ranking text-center align-middle">
            <thead class="text-secondary small text-uppercase">
                <tr>
                    <th width="10%">Posición</th>
                    <th width="35%" class="text-start">Estudiante</th>
                    <th width="20%">Nivel</th>
                    <th width="20%">Logros Obtenidos</th>
                    <th width="15%">Puntos XP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users->skip(3) as $index => $user)
                <tr>
                    <td>
                        <span class="fw-bold text-secondary fs-5">#{{ $index + 4 }}</span>
                    </td>
                    <td class="text-start">
                        <div class="d-flex align-items-center">
                            <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('./assets/img/user.png') }}" class="rounded-circle me-3 border shadow-sm" width="45" height="45" style="object-fit: cover;">
                            <div>
                                <div class="fw-bold text-dark">{{ $user->name }} {{ $user->lastname1 }} {{ $user->lastname2 }}</div>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="level-badge d-inline-block bg-primary bg-opacity-10 text-primary fw-bold">
                            Lvl {{ $user->current_level_number }}
                        </div>
                        <div class="small text-muted mt-1">{{ $user->current_level_title }}</div>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center flex-wrap">
                            @forelse($user->achievements->take(4) as $logro)
                                <span class="achievement-icon" title="{{ $logro->title }}">{{ $logro->icon }}</span>
                            @empty
                                <span class="text-muted small">Sin logros aún</span>
                            @endforelse
                            @if($user->achievements->count() > 4)
                                <span class="badge bg-secondary ms-1">+{{ $user->achievements->count() - 4 }}</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="xp-badge">{{ number_format($user->total_xp_score) }} XP</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    
    @else
    <div class="text-center py-5">
        <img src="{{ asset('assets/img/empty-box.png') }}" alt="No hay datos" style="width: 150px; opacity: 0.5;">
        <h3 class="text-muted mt-4">Aún no hay estudiantes en el ranking</h3>
        <p class="text-secondary">Los puntajes y logros de experiencia aparecerán aquí en cuanto comiencen a interactuar con los cursos.</p>
    </div>
    @endif
</div>
@endsection
