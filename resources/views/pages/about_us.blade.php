@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="row mb-5 justify-content-center">
        <div class="col-lg-8 text-center">
            <h1 class="display-4 fw-bold mb-3">About NewSync</h1>
            <p class="lead text-secondary mb-4">
                Redefining how we consume, create, and interact with news collaboratively.
            </p>
            <p class="text-muted">
                The NewSync system is a web-based information platform that empowers the community.
                Unlike traditional media, we enable users to submit news, vote on relevance, and 
                manage content through a democratic process.
            </p>
        </div>
    </div>

    <hr class="my-5 text-muted opacity-25">

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-light">
                <div class="card-body">
                    <h3 class="h5 fw-bold mb-3">Community Driven</h3>
                    <p class="card-text text-muted small">
                        A reputation system based on votes. The community decides what is trending 
                        and relevant, ensuring a democratic news feed.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-light">
                <div class="card-body">
                    <h3 class="h5 fw-bold mb-3">Collaborative Groups</h3>
                    <p class="card-text text-muted small">
                        Create or join public and private groups. Share news with specific communities 
                        and discuss topics that matter to you.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm text-center p-4 bg-light">
                <div class="card-body">
                    <h3 class="h5 fw-bold mb-3">Trusted Platform</h3>
                    <p class="card-text text-muted small">
                        Advanced moderation tools, reporting systems, and admin oversight ensure 
                        content integrity and constructive discussions.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 justify-content-center">
        <div class="col-12 text-center mb-5">
            <h2 class="h3 fw-bold">The Team</h2>
            <p class="text-secondary">Developed by LBAW Group 2584</p>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-secondary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow-sm" style="width: 4rem; height: 4rem;">
                DM
            </div>
            <h5 class="h6 fw-bold mb-1">Daniel Marques</h5>
            <span class="badge bg-light text-dark border">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-secondary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow-sm" style="width: 4rem; height: 4rem;">
                HS
            </div>
            <h5 class="h6 fw-bold mb-1">Hugo Silva</h5>
            <span class="badge bg-light text-dark border">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-secondary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow-sm" style="width: 4rem; height: 4rem;">
                JS
            </div>
            <h5 class="h6 fw-bold mb-1">João Sousa</h5>
            <span class="badge bg-light text-dark border">Developer</span>
        </div>

        <div class="col-6 col-md-3 text-center mb-4">
            <div class="bg-secondary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center p-4 fs-4 fw-bold shadow-sm" style="width: 4rem; height: 4rem;">
                TF
            </div>
            <h5 class="h6 fw-bold mb-1">Tomás Ferreira</h5>
            <span class="badge bg-light text-dark border">Developer</span>
        </div>
    </div>
</div>
@endsection