@extends('layouts.app')

@section('content')
<div class="container py-5">
    
    <div class="row justify-content-center text-center mb-5">
        <div class="col-lg-8">
            <h1 class="display-4 fw-bold mb-3 text-primary">Get in Touch</h1>
            <p class="lead text-dark">
                Have questions or feedback? We are here to help.
                Reach out to our development team or support.
            </p>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="p-5 bg-white rounded-3 h-100 shadow-sm border-0 card-journal">
                <h3 class="h4 fw-bold mb-4 text-dark">General Inquiries</h3>
                
                <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-1">Email Us</h5>
                    <p class="text-secondary mb-0">lbaw2584@fe.up.pt</p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-1">Location</h5>
                    <p class="text-secondary mb-0">
                        Faculdade de Engenharia da Universidade do Porto<br>
                        Rua Dr. Roberto Frias, 4200-465 Porto
                    </p>
                </div>

                <div>
                    <h5 class="fw-bold text-primary mb-1">Support Hours</h5>
                    <p class="text-secondary mb-0">Mon-Fri, 9am - 6pm (WET)</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <h3 class="h4 fw-bold mb-4 ms-2">Development Team</h3>
            <p class="text-secondary mb-4 ms-2">For technical issues, you can contact the developers directly:</p>

            <div class="list-group shadow-sm border-0">
                
                <div class="list-group-item border-0 border-bottom py-3">
                    <div class="d-flex align-items-center">
                    
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm fs-5 fw-bold" style="width: 45px; height: 45px;">
                            DM
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Daniel Marques</h6>
                            <small class="text-muted">up202306365@up.pt</small>
                        </div>
                    </div>
                </div>

                <div class="list-group-item border-0 border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm fs-5 fw-bold" style="width: 45px; height: 45px;">
                            HS
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Hugo Silva</h6>
                            <small class="text-muted">up202307383@up.pt</small>
                        </div>
                    </div>
                </div>

                <div class="list-group-item border-0 border-bottom py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm fs-5 fw-bold" style="width: 45px; height: 45px;">
                            JS
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">João Sousa</h6>
                            <small class="text-muted">up201904739@up.pt</small>
                        </div>
                    </div>
                </div>

                <div class="list-group-item border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm fs-5 fw-bold" style="width: 45px; height: 45px;">
                            TF
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Tomás Ferreira</h6>
                            <small class="text-muted">up202305823@up.pt</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection