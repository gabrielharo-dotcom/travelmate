@extends('layouts.user')

@section('title', 'Dashboard - TravelMate AI')

@section('user-content')
<h2>Dashboard de Viajes</h2>
<p class="text-muted mb-4">Resumen de tu actividad de viajes y recomendaciones personalizadas</p>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3>5</h3>
            <p>Viajes Planificados</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3>12</h3>
            <p>Destinos Explorados</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3>$2,450</h3>
            <p>Ahorros Totales</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card">
            <h3>3</h3>
            <p>Alertas Activas</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="info-card">
            <h4>Próximos Viajes</h4>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="trip-card">
                        <div class="trip-image" style="background-image: url('https://images.unsplash.com/photo-1502602898657-3e91760cbb34?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80')"></div>
                        <div class="trip-content">
                            <h5>París, Francia</h5>
                            <p class="text-muted">15-22 Oct 2023</p>
                            <span class="badge bg-success">Confirmado</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="trip-card">
                        <div class="trip-image" style="background-image: url('https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80')"></div>
                        <div class="trip-content">
                            <h5>Bali, Indonesia</h5>
                            <p class="text-muted">5-12 Nov 2023</p>
                            <span class="badge bg-warning">Pendiente</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="info-card">
            <h4>Recomendaciones de IA</h4>
            <div class="d-flex align-items-center mb-3">
                <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="rounded me-3" width="60" height="60">
                <div>
                    <h6 class="mb-0">Kyoto, Japón</h6>
                    <small class="text-muted">92% de compatibilidad</small>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" class="rounded me-3" width="60" height="60">
                <div>
                    <h6 class="mb-0">Reykjavik, Islandia</h6>
                    <small class="text-muted">87% de compatibilidad</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
