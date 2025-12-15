@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-8 text-center">
            <h1 class="display-4 fw-bold mb-3 text-primary">About NewSync</h1>
            <p class="lead text-dark mb-4 fst-italic">
                "Redefining how we consume, create, and interact with news collaboratively."
            </p>
            <p class="text-secondary fs-5">
                The NewSync system is a web-based information platform that empowers the community.
                Unlike traditional media, we enable users to submit news, vote on relevance, and 
                manage content through a democratic process.
            </p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">

            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-white card-journal">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Community Driven</h3>
                    <p class="card-text text-secondary">
                        A reputation system based on votes. The community decides what is trending 
                        and relevant, ensuring a democratic news feed.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-white card-journal">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-collection-fill fs-1 text-primary"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Collaborative Groups</h3>
                    <p class="card-text text-secondary">
                        Create or join public and private groups. Share news with specific communities 
                        and discuss topics that matter to you.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-white card-journal">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bi bi-shield-check fs-1 text-primary"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Trusted Platform</h3>
                    <p class="card-text text-secondary">
                        Advanced moderation tools, reporting systems, and admin oversight ensure 
                        content integrity and constructive discussions.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 justify-content-center">
        <div class="col-12 text-center mb-5">
            <h2 class="h2 fw-bold text-dark">The Team</h2>
            {{-- Substituído style="..." pela classe .divider-primary --}}
            <div class="divider-primary"></div>
            <p class="text-secondary">Developed by LBAW Group 2584</p>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            {{-- Substituído style="width: 5rem..." pela classe .team-avatar --}}
            <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow team-avatar">
                DM
            </div>
            <h5 class="h5 fw-bold mb-1">Daniel Marques</h5>
            <span class="badge bg-light text-primary border border-primary-subtle">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow team-avatar">
                HS
            </div>
            <h5 class="h5 fw-bold mb-1">Hugo Silva</h5>
            <span class="badge bg-light text-primary border border-primary-subtle">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow team-avatar">
                JS
            </div>
            <h5 class="h5 fw-bold mb-1">João Sousa</h5>
            <span class="badge bg-light text-primary border border-primary-subtle">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow team-avatar">
                TF
            </div>
            <h5 class="h5 fw-bold mb-1">Tomás Ferreira</h5>
            <span class="badge bg-light text-primary border border-primary-subtle">Developer</span>
        </div>
    </div>
</div>
@endsection